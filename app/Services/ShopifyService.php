<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Service for interacting with Shopify Admin API.
 * 
 * Handles product retrieval, metafields, and pagination.
 */
class ShopifyService
{
    private string $shopDomain;
    private string $accessToken;
    private string $apiVersion;

    public function __construct()
    {
        $this->shopDomain = Setting::get('shopify_store_domain') ?: config('services.shopify.shop_domain');
        $this->accessToken = Setting::get('shopify_admin_token') ?: config('services.shopify.access_token');
        $this->apiVersion = config('services.shopify.api_version', '2024-10');
        
        if (empty($this->shopDomain) || empty($this->accessToken)) {
            Log::warning('Shopify no está configurado. Ve a Configuración → Shopify');
        }
    }

    /**
     * Get all products from Shopify with pagination.
     *
     * @param array $filters Optional filters (e.g., ['title' => 'foundation'])
     * @return array Array of products
     */
    public function getAllProducts(array $filters = []): array
    {
        $allProducts = [];
        $nextPageUrl = null;
        $limit = 250; // Maximum allowed by Shopify

        do {
            $response = $this->getProductsPage($nextPageUrl, $limit);
            
            if (!$response['success']) {
                Log::error('Failed to fetch products from Shopify', [
                    'error' => $response['error'] ?? 'Unknown error',
                ]);
                break;
            }

            $products = $response['products'] ?? [];
            
            // Apply filters if provided
            if (!empty($filters)) {
                $products = $this->filterProducts($products, $filters);
            }

            $allProducts = array_merge($allProducts, $products);
            $nextPageUrl = $response['next_page_url'] ?? null;

        } while ($nextPageUrl);

        return $allProducts;
    }

    /**
     * Get a page of products from Shopify.
     *
     * @param string|null $pageUrl URL for next page (from Link header)
     * @param int $limit Number of products per page
     * @return array Response with products and pagination info
     */
    private function getProductsPage(?string $pageUrl = null, int $limit = 250): array
    {
        try {
            $url = $pageUrl ?? $this->buildUrl('products.json', ['limit' => $limit]);

            $response = Http::withHeaders([
                'X-Shopify-Access-Token' => $this->accessToken,
                'Content-Type' => 'application/json',
            ])->get($url);

            if (!$response->successful()) {
                return [
                    'success' => false,
                    'error' => $response->body(),
                    'status' => $response->status(),
                ];
            }

            $data = $response->json();
            $products = $data['products'] ?? [];

            // Parse Link header for pagination
            $nextPageUrl = $this->parseNextPageUrl($response->header('Link'));

            return [
                'success' => true,
                'products' => $products,
                'next_page_url' => $nextPageUrl,
            ];

        } catch (\Exception $e) {
            Log::error('Shopify API error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Get metafields for a specific resource (product or variant).
     *
     * @param string $resourceType 'products' or 'variants'
     * @param int|string $resourceId Shopify resource ID
     * @return array Array of metafields
     */
    public function getMetafields(string $resourceType, $resourceId): array
    {
        try {
            $url = $this->buildUrl("{$resourceType}/{$resourceId}/metafields.json");

            $response = Http::withHeaders([
                'X-Shopify-Access-Token' => $this->accessToken,
                'Content-Type' => 'application/json',
            ])->get($url);

            if (!$response->successful()) {
                Log::warning('Failed to fetch metafields', [
                    'resource_type' => $resourceType,
                    'resource_id' => $resourceId,
                    'status' => $response->status(),
                ]);
                return [];
            }

            $data = $response->json();
            return $data['metafields'] ?? [];

        } catch (\Exception $e) {
            Log::error('Error fetching metafields', [
                'resource_type' => $resourceType,
                'resource_id' => $resourceId,
                'error' => $e->getMessage(),
            ]);
            return [];
        }
    }

    /**
     * Get metafields for a variant by namespace.
     *
     * @param int|string $variantId Shopify variant ID
     * @param string $namespace Metafield namespace (e.g., 'tone')
     * @return array Associative array of key => value
     */
    public function getVariantMetafieldsByNamespace($variantId, string $namespace): array
    {
        $metafields = $this->getMetafields('variants', $variantId);
        
        $result = [];
        foreach ($metafields as $metafield) {
            if ($metafield['namespace'] === $namespace) {
                $result[$metafield['key']] = $metafield['value'];
            }
        }

        return $result;
    }

    /**
     * Filter products based on criteria.
     *
     * @param array $products Array of products
     * @param array $filters Filters to apply
     * @return array Filtered products
     */
    private function filterProducts(array $products, array $filters): array
    {
        return array_filter($products, function ($product) use ($filters) {
            // Filter by title containing specific keywords
            if (isset($filters['title_contains'])) {
                $keywords = (array) $filters['title_contains'];
                $title = strtolower($product['title'] ?? '');
                
                $matches = false;
                foreach ($keywords as $keyword) {
                    if (str_contains($title, strtolower($keyword))) {
                        $matches = true;
                        break;
                    }
                }
                
                if (!$matches) {
                    return false;
                }
            }

            return true;
        });
    }

    /**
     * Parse the next page URL from Link header.
     *
     * @param string|null $linkHeader Link header from Shopify API
     * @return string|null Next page URL or null
     */
    private function parseNextPageUrl(?string $linkHeader): ?string
    {
        if (!$linkHeader) {
            return null;
        }

        // Link header format: <url>; rel="next", <url>; rel="previous"
        $links = explode(',', $linkHeader);
        
        foreach ($links as $link) {
            if (str_contains($link, 'rel="next"')) {
                preg_match('/<(.+?)>/', $link, $matches);
                return $matches[1] ?? null;
            }
        }

        return null;
    }

    /**
     * Build Shopify API URL.
     *
     * @param string $endpoint API endpoint
     * @param array $params Query parameters
     * @return string Full URL
     */
    private function buildUrl(string $endpoint, array $params = []): string
    {
        $baseUrl = "https://{$this->shopDomain}/admin/api/{$this->apiVersion}/{$endpoint}";
        
        if (!empty($params)) {
            $baseUrl .= '?' . http_build_query($params);
        }

        return $baseUrl;
    }

    /**
     * Check if Shopify credentials are configured.
     *
     * @return bool
     */
    public function isConfigured(): bool
    {
        return !empty($this->shopDomain) && !empty($this->accessToken);
    }
}
