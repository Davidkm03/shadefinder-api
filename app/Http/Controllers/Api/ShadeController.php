<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MatchLog;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Shade;
use App\Services\ColorUtils;
use App\Services\OpenAIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ShadeController extends Controller
{
    protected $openAIService;

    public function __construct(OpenAIService $openAIService)
    {
        $this->openAIService = $openAIService;
    }

    /**
     * Analyze uploaded image to find matching makeup shades.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function analyze(Request $request)
    {
        // 1. Validation
        $validated = $request->validate([
            'image_base64' => 'required|string',
            'product_handle' => 'nullable|string|max:255',
        ]);

        $imageBase64 = $validated['image_base64'];
        $productHandle = $validated['product_handle'] ?? null;

        try {
            // 2. Image processing - decode base64
            // Remove data:image/... prefix if present
            if (preg_match('/^data:image\/[a-z]+;base64,/', $imageBase64)) {
                $imageBase64 = preg_replace('/^data:image\/[a-z]+;base64,/', '', $imageBase64);
            }

            $imageData = base64_decode($imageBase64);
            if ($imageData === false) {
                return response()->json(['error' => 'Invalid base64 image data'], 422);
            }

            // Create image from string
            $image = @imagecreatefromstring($imageData);
            if ($image === false) {
                return response()->json(['error' => 'Could not process image'], 422);
            }

            // Get original dimensions
            $originalWidth = imagesx($image);
            $originalHeight = imagesy($image);

            // Resize if larger than 640px (maintain aspect ratio)
            $maxDimension = 640;
            if ($originalWidth > $maxDimension || $originalHeight > $maxDimension) {
                if ($originalWidth > $originalHeight) {
                    $newWidth = $maxDimension;
                    $newHeight = (int) ($originalHeight * ($maxDimension / $originalWidth));
                } else {
                    $newHeight = $maxDimension;
                    $newWidth = (int) ($originalWidth * ($maxDimension / $originalHeight));
                }

                $resizedImage = imagecreatetruecolor($newWidth, $newHeight);
                imagecopyresampled($resizedImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $originalWidth, $originalHeight);
                imagedestroy($image);
                $image = $resizedImage;
            }

            // Apply light blur to reduce noise
            imagefilter($image, IMG_FILTER_GAUSSIAN_BLUR);

            $width = imagesx($image);
            $height = imagesy($image);

            // 3. Skin sampling (central 25%-75% region)
            $startX = (int) ($width * 0.25);
            $endX = (int) ($width * 0.75);
            $startY = (int) ($height * 0.25);
            $endY = (int) ($height * 0.75);

            $samples = [];

            // Iterate every 2 pixels in central region
            for ($y = $startY; $y < $endY; $y += 2) {
                for ($x = $startX; $x < $endX; $x += 2) {
                    $rgb = imagecolorat($image, $x, $y);
                    
                    // Extract RGB components
                    $r = ($rgb >> 16) & 0xFF;
                    $g = ($rgb >> 8) & 0xFF;
                    $b = $rgb & 0xFF;

                    // Convert to YCbCr
                    $ycbcr = ColorUtils::rgb2ycbcr($r, $g, $b);

                    // Filter pixels that match skin tones
                    // Cb between 77 and 127, Cr between 133 and 173
                    if ($ycbcr['cb'] >= 77 && $ycbcr['cb'] <= 127 &&
                        $ycbcr['cr'] >= 133 && $ycbcr['cr'] <= 173) {
                        
                        // Convert valid pixels to LAB
                        $lab = ColorUtils::rgb2lab($r, $g, $b);
                        $samples[] = $lab;
                    }
                }
            }

            // Free memory
            imagedestroy($image);

            // 4. Validate samples
            if (empty($samples)) {
                return response()->json(['error' => 'No se detectó piel en la imagen'], 422);
            }

            // Warn if fewer than 50 samples but continue
            if (count($samples) < 50) {
                Log::warning('Low skin sample count detected', [
                    'sample_count' => count($samples),
                    'ip' => $request->ip(),
                ]);
            }

            // 5. Calculate average tone
            $avgLab = ColorUtils::labAverage($samples);
            $detectedUndertone = ColorUtils::estimateUndertone($avgLab);

            // 6. Find matches
            $shades = Shade::with('variant.product')->get();
            
            $candidates = [];
            foreach ($shades as $shade) {
                $shadeLab = [
                    'L' => $shade->lab_L,
                    'a' => $shade->lab_a,
                    'b' => $shade->lab_b,
                ];

                $deltaE = ColorUtils::deltaE2000($avgLab, $shadeLab);

                $candidates[] = [
                    'variant_id' => $shade->variant->id, // ID interno para foreign key
                    'shade_name' => $shade->shade_name,
                    'hex' => $shade->hex,
                    'undertone' => $shade->undertone,
                    'deltaE' => round($deltaE, 2),
                    'shopify_variant_id' => $shade->variant->shopify_variant_id,
                    'product_handle' => $shade->variant->product->handle,
                    'variant_title' => $shade->variant->title,
                    'price' => $shade->variant->price,
                ];
            }

            // Sort by deltaE ascending and take top 3
            usort($candidates, function ($a, $b) {
                return $a['deltaE'] <=> $b['deltaE'];
            });

            $topCandidates = array_slice($candidates, 0, 3);

            // 7. Log the match
            // Generate a unique session ID for API requests (no session middleware)
            $sessionId = Str::uuid()->toString();
            
            MatchLog::create([
                'session_id' => $sessionId,
                'user_ip' => $request->ip(),
                'detected_lab_L' => $avgLab['L'],
                'detected_lab_a' => $avgLab['a'],
                'detected_lab_b' => $avgLab['b'],
                'best_variant_id' => $topCandidates[0]['variant_id'] ?? null,
                'best_deltaE' => $topCandidates[0]['deltaE'] ?? null,
                'json_candidates' => $topCandidates,
            ]);

            // 8. Generate AI explanation (optional, doesn't block if fails)
            $message = null;
            if (config('services.openai.api_key') && count($topCandidates) > 0) {
                try {
                    $message = $this->openAIService->explainShadeMatch(
                        $avgLab,
                        $detectedUndertone,
                        $topCandidates,
                        ['product_handle' => $productHandle]
                    );
                } catch (\Exception $e) {
                    Log::error('OpenAI explain failed: ' . $e->getMessage());
                    // Continue without AI explanation
                }
            }

            // 9. JSON response
            return response()->json([
                'product_handle' => $productHandle,
                'detected_lab' => [
                    'L' => round($avgLab['L'], 2),
                    'a' => round($avgLab['a'], 2),
                    'b' => round($avgLab['b'], 2),
                ],
                'detected_undertone' => $detectedUndertone,
                'candidates' => $topCandidates,
                'message' => $message,
                'shopify_storefront_url' => Setting::get('shopify_storefront_url', ''),
            ]);

        } catch (\Exception $e) {
            Log::error('Image analysis error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'error' => 'Error processing image: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get products with their variants and shades.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function products(Request $request)
    {
        $handle = $request->query('handle');

        // 1. If handle is provided, return specific product
        if ($handle) {
            $product = Product::with(['variants.shade'])
                ->where('handle', $handle)
                ->first();

            if (!$product) {
                return response()->json(['error' => 'Product not found'], 404);
            }

            // Format product data
            $productData = [
                'id' => $product->id,
                'title' => $product->title,
                'handle' => $product->handle,
                'image_url' => $product->image_url,
                'variants' => $product->variants->map(function ($variant) {
                    return [
                        'id' => $variant->id,
                        'title' => $variant->title,
                        'sku' => $variant->sku,
                        'price' => $variant->price,
                        'shade' => $variant->shade ? [
                            'id' => $variant->shade->id,
                            'shade_name' => $variant->shade->shade_name,
                            'hex' => $variant->shade->hex,
                            'undertone' => $variant->shade->undertone,
                            'lab_L' => $variant->shade->lab_L,
                            'lab_a' => $variant->shade->lab_a,
                            'lab_b' => $variant->shade->lab_b,
                        ] : null,
                    ];
                })->values()->all(),
            ];

            return response()->json(['product' => $productData]);
        }

        // 2. If no handle, return paginated list of all products
        $products = Product::with(['variants.shade'])
            ->paginate(20);

        // Format products data
        $productsData = $products->map(function ($product) {
            return [
                'id' => $product->id,
                'title' => $product->title,
                'handle' => $product->handle,
                'image_url' => $product->image_url,
                'variants' => $product->variants->map(function ($variant) {
                    return [
                        'id' => $variant->id,
                        'title' => $variant->title,
                        'sku' => $variant->sku,
                        'price' => $variant->price,
                        'shade' => $variant->shade ? [
                            'id' => $variant->shade->id,
                            'shade_name' => $variant->shade->shade_name,
                            'hex' => $variant->shade->hex,
                            'undertone' => $variant->shade->undertone,
                            'lab_L' => $variant->shade->lab_L,
                            'lab_a' => $variant->shade->lab_a,
                            'lab_b' => $variant->shade->lab_b,
                        ] : null,
                    ];
                })->values()->all(),
            ];
        });

        return response()->json([
            'data' => $productsData,
            'meta' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'total' => $products->total(),
            ],
        ]);
    }
}
