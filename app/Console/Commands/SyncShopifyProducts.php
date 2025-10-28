<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\Shade;
use App\Models\Variant;
use App\Services\ColorUtils;
use App\Services\ShopifyService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SyncShopifyProducts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:shopify';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sincroniza productos foundation desde Shopify y mapea sus tonos';

    /**
     * Shopify service instance.
     */
    private ShopifyService $shopify;

    /**
     * Statistics counters.
     */
    private int $productsCount = 0;
    private int $variantsCount = 0;
    private int $shadesCount = 0;
    private int $errorsCount = 0;

    /**
     * Shades mapping from CSV.
     */
    private array $shadesMapping = [];

    /**
     * Execute the console command.
     */
    public function handle(ShopifyService $shopify): int
    {
        $this->shopify = $shopify;

        // 1. Show initialization message
        $this->info('🚀 Iniciando sincronización con Shopify...');
        $this->newLine();

        // Check if Shopify is configured
        if (!$this->shopify->isConfigured()) {
            $this->error('❌ Shopify no está configurado.');
            $this->warn('Por favor, configura SHOPIFY_SHOP_DOMAIN y SHOPIFY_ACCESS_TOKEN en .env');
            return Command::FAILURE;
        }

        // Load shades mapping from CSV
        $this->loadShadesMapping();

        // 2. Get products from Shopify (filter by foundation/base)
        $this->info('📦 Obteniendo productos de Shopify...');
        
        $products = $this->shopify->getAllProducts([
            'title_contains' => ['foundation', 'base'],
        ]);

        if (empty($products)) {
            $this->warn('⚠️  No se encontraron productos de tipo foundation/base.');
            return Command::SUCCESS;
        }

        $this->info("✓ Se encontraron " . count($products) . " productos");
        $this->newLine();

        // Create progress bar
        $progressBar = $this->output->createProgressBar(count($products));
        $progressBar->start();

        // 3. Process each product
        foreach ($products as $shopifyProduct) {
            try {
                $this->syncProduct($shopifyProduct);
            } catch (\Exception $e) {
                $this->errorsCount++;
                $this->error("\n❌ Error procesando producto {$shopifyProduct['title']}: {$e->getMessage()}");
            }

            $progressBar->advance();
        }

        $progressBar->finish();
        $this->newLine(2);

        // 8. Show statistics
        $this->displayStatistics();

        return Command::SUCCESS;
    }

    /**
     * Sync a single product with its variants and shades.
     */
    private function syncProduct(array $shopifyProduct): void
    {
        // 3. Create or update Product
        $product = Product::updateOrCreate(
            ['shopify_product_id' => $shopifyProduct['id']],
            [
                'handle' => $shopifyProduct['handle'] ?? '',
                'title' => $shopifyProduct['title'] ?? '',
                'image_url' => $shopifyProduct['image']['src'] ?? ($shopifyProduct['images'][0]['src'] ?? null),
            ]
        );

        $this->productsCount++;

        // 4. Process variants
        $variants = $shopifyProduct['variants'] ?? [];
        
        foreach ($variants as $shopifyVariant) {
            try {
                $this->syncVariant($product, $shopifyVariant);
            } catch (\Exception $e) {
                $this->errorsCount++;
                Log::warning('Error syncing variant', [
                    'variant_id' => $shopifyVariant['id'] ?? 'unknown',
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    /**
     * Sync a variant with its shade information.
     */
    private function syncVariant(Product $product, array $shopifyVariant): void
    {
        // 4. Create or update Variant
        $variant = Variant::updateOrCreate(
            ['shopify_variant_id' => $shopifyVariant['id']],
            [
                'product_id' => $product->id,
                'sku' => $shopifyVariant['sku'] ?? '',
                'title' => $shopifyVariant['title'] ?? '',
                'price' => $shopifyVariant['price'] ?? 0,
                'available' => $shopifyVariant['available'] ?? true,
            ]
        );

        $this->variantsCount++;

        // 5. Try to get metafields from Shopify (namespace "tone")
        $toneMetafields = $this->shopify->getVariantMetafieldsByNamespace(
            $shopifyVariant['id'],
            'tone'
        );

        // 6. If metafields exist, create/update Shade from them
        if ($this->hasRequiredMetafields($toneMetafields)) {
            $this->createShadeFromMetafields($variant, $toneMetafields);
            return;
        }

        // 7. If no metafields, try to find in CSV mapping
        $this->createShadeFromMapping($variant);
    }

    /**
     * Check if required metafields exist.
     */
    private function hasRequiredMetafields(array $metafields): bool
    {
        return isset($metafields['hex']) && 
               isset($metafields['undertone']) && 
               isset($metafields['name']);
    }

    /**
     * Create or update shade from Shopify metafields.
     */
    private function createShadeFromMetafields(Variant $variant, array $metafields): void
    {
        $hex = $metafields['hex'];
        $undertone = $metafields['undertone'];
        $shadeName = $metafields['name'];

        // Convert hex to RGB
        $rgb = $this->hexToRgb($hex);
        if (!$rgb) {
            Log::warning('Invalid hex color in metafields', [
                'variant_id' => $variant->id,
                'hex' => $hex,
            ]);
            return;
        }

        // Convert RGB to LAB
        $lab = ColorUtils::rgb2lab($rgb['r'], $rgb['g'], $rgb['b']);

        // Create or update Shade
        Shade::updateOrCreate(
            ['variant_id' => $variant->id],
            [
                'shade_name' => $shadeName,
                'hex' => $hex,
                'undertone' => $undertone,
                'lab_L' => $lab['L'],
                'lab_a' => $lab['a'],
                'lab_b' => $lab['b'],
            ]
        );

        $this->shadesCount++;
    }

    /**
     * Create or update shade from CSV mapping.
     */
    private function createShadeFromMapping(Variant $variant): void
    {
        // 7. Look for mapping by SKU
        if (empty($variant->sku)) {
            return;
        }

        $mapping = $this->shadesMapping[$variant->sku] ?? null;
        if (!$mapping) {
            return;
        }

        // Convert hex to RGB
        $rgb = $this->hexToRgb($mapping['hex']);
        if (!$rgb) {
            Log::warning('Invalid hex color in CSV mapping', [
                'sku' => $variant->sku,
                'hex' => $mapping['hex'],
            ]);
            return;
        }

        // Convert RGB to LAB
        $lab = ColorUtils::rgb2lab($rgb['r'], $rgb['g'], $rgb['b']);

        // Create or update Shade
        Shade::updateOrCreate(
            ['variant_id' => $variant->id],
            [
                'shade_name' => $mapping['shade_name'],
                'hex' => $mapping['hex'],
                'undertone' => $mapping['undertone'],
                'lab_L' => $lab['L'],
                'lab_a' => $lab['a'],
                'lab_b' => $lab['b'],
            ]
        );

        $this->shadesCount++;
    }

    /**
     * Load shades mapping from CSV file.
     */
    private function loadShadesMapping(): void
    {
        $csvPath = 'shades_mapping.csv';
        
        if (!Storage::exists($csvPath)) {
            $this->warn('⚠️  Archivo shades_mapping.csv no encontrado en storage/app/');
            return;
        }

        try {
            $csvContent = Storage::get($csvPath);
            $lines = explode("\n", $csvContent);
            
            // Skip header
            array_shift($lines);

            foreach ($lines as $line) {
                $line = trim($line);
                if (empty($line)) {
                    continue;
                }

                $columns = str_getcsv($line);
                if (count($columns) >= 4) {
                    $this->shadesMapping[$columns[0]] = [
                        'sku' => $columns[0],
                        'shade_name' => $columns[1],
                        'hex' => $columns[2],
                        'undertone' => $columns[3],
                    ];
                }
            }

            $this->info('✓ Cargadas ' . count($this->shadesMapping) . ' filas de mapeo desde CSV');
            $this->newLine();

        } catch (\Exception $e) {
            $this->error('❌ Error cargando CSV: ' . $e->getMessage());
        }
    }

    /**
     * Convert hex color to RGB.
     */
    private function hexToRgb(string $hex): ?array
    {
        // Remove # if present
        $hex = ltrim($hex, '#');

        // Validate hex format
        if (!preg_match('/^[0-9A-Fa-f]{6}$/', $hex)) {
            return null;
        }

        return [
            'r' => hexdec(substr($hex, 0, 2)),
            'g' => hexdec(substr($hex, 2, 2)),
            'b' => hexdec(substr($hex, 4, 2)),
        ];
    }

    /**
     * Display synchronization statistics.
     */
    private function displayStatistics(): void
    {
        $this->info('📊 Estadísticas de sincronización:');
        $this->newLine();

        $this->table(
            ['Métrica', 'Cantidad'],
            [
                ['Productos sincronizados', $this->productsCount],
                ['Variantes procesadas', $this->variantsCount],
                ['Tonos mapeados', $this->shadesCount],
                ['Errores encontrados', $this->errorsCount],
            ]
        );

        $this->newLine();

        if ($this->errorsCount > 0) {
            $this->warn("⚠️  Se encontraron {$this->errorsCount} errores. Revisa los logs para más detalles.");
        } else {
            $this->info('✅ Sincronización completada sin errores!');
        }
    }
}
