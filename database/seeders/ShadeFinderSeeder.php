<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Variant;
use App\Models\Shade;

class ShadeFinderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Producto 1: Base de Maquillaje Líquida
        $product1 = Product::create([
            'shopify_product_id' => 1001,
            'title' => 'Base de Maquillaje Líquida HD',
            'handle' => 'base-maquillaje-liquida-hd',
            'image_url' => 'https://via.placeholder.com/300x300/f5d0c5/000000?text=Base+HD',
        ]);

        // Variantes para Producto 1
        $variants1 = [
            ['name' => 'Porcelana', 'lab_l' => 85, 'lab_a' => 5, 'lab_b' => 15],
            ['name' => 'Marfil', 'lab_l' => 80, 'lab_a' => 6, 'lab_b' => 18],
            ['name' => 'Beige Claro', 'lab_l' => 75, 'lab_a' => 7, 'lab_b' => 20],
            ['name' => 'Beige Natural', 'lab_l' => 70, 'lab_a' => 8, 'lab_b' => 22],
            ['name' => 'Beige Medio', 'lab_l' => 65, 'lab_a' => 9, 'lab_b' => 24],
            ['name' => 'Tan', 'lab_l' => 60, 'lab_a' => 10, 'lab_b' => 26],
            ['name' => 'Caramelo', 'lab_l' => 55, 'lab_a' => 11, 'lab_b' => 28],
            ['name' => 'Moka', 'lab_l' => 50, 'lab_a' => 12, 'lab_b' => 30],
            ['name' => 'Chocolate', 'lab_l' => 45, 'lab_a' => 13, 'lab_b' => 32],
            ['name' => 'Espresso', 'lab_l' => 40, 'lab_a' => 14, 'lab_b' => 34],
        ];

        foreach ($variants1 as $index => $variantData) {
            $variant = Variant::create([
                'product_id' => $product1->id,
                'shopify_variant_id' => 2001 + $index,
                'title' => $variantData['name'],
                'sku' => "BHD-" . str_pad($index, 3, '0', STR_PAD_LEFT),
                'price' => 29.99,
                'available' => true,
            ]);

            Shade::create([
                'variant_id' => $variant->id,
                'shade_name' => $variantData['name'],
                'lab_L' => $variantData['lab_l'],
                'lab_a' => $variantData['lab_a'],
                'lab_b' => $variantData['lab_b'],
                'hex' => $this->labToHex($variantData['lab_l'], $variantData['lab_a'], $variantData['lab_b']),
                'undertone' => $this->determineUndertone($variantData['lab_a'], $variantData['lab_b']),
            ]);
        }

        // Producto 2: Base Compacta
        $product2 = Product::create([
            'shopify_product_id' => 1002,
            'title' => 'Base Compacta Mate',
            'handle' => 'base-compacta-mate',
            'image_url' => 'https://via.placeholder.com/300x300/e8c4b0/000000?text=Base+Compacta',
        ]);

        // Variantes para Producto 2
        $variants2 = [
            ['name' => 'Fair', 'lab_l' => 82, 'lab_a' => 4, 'lab_b' => 16],
            ['name' => 'Light', 'lab_l' => 73, 'lab_a' => 7, 'lab_b' => 21],
            ['name' => 'Medium', 'lab_l' => 63, 'lab_a' => 10, 'lab_b' => 25],
            ['name' => 'Tan', 'lab_l' => 58, 'lab_a' => 11, 'lab_b' => 27],
            ['name' => 'Deep', 'lab_l' => 48, 'lab_a' => 13, 'lab_b' => 31],
            ['name' => 'Ebony', 'lab_l' => 38, 'lab_a' => 15, 'lab_b' => 35],
        ];

        foreach ($variants2 as $index => $variantData) {
            $variant = Variant::create([
                'product_id' => $product2->id,
                'shopify_variant_id' => 3001 + $index,
                'title' => $variantData['name'],
                'sku' => "BCM-" . str_pad($index, 3, '0', STR_PAD_LEFT),
                'price' => 24.99,
                'available' => true,
            ]);

            Shade::create([
                'variant_id' => $variant->id,
                'shade_name' => $variantData['name'],
                'lab_L' => $variantData['lab_l'],
                'lab_a' => $variantData['lab_a'],
                'lab_b' => $variantData['lab_b'],
                'hex' => $this->labToHex($variantData['lab_l'], $variantData['lab_a'], $variantData['lab_b']),
                'undertone' => $this->determineUndertone($variantData['lab_a'], $variantData['lab_b']),
            ]);
        }

        // Producto 3: BB Cream
        $product3 = Product::create([
            'shopify_product_id' => 1003,
            'title' => 'BB Cream SPF 30',
            'handle' => 'bb-cream-spf-30',
            'image_url' => 'https://via.placeholder.com/300x300/d4a594/000000?text=BB+Cream',
        ]);

        // Variantes para Producto 3
        $variants3 = [
            ['name' => 'Light', 'lab_l' => 78, 'lab_a' => 6, 'lab_b' => 19],
            ['name' => 'Medium', 'lab_l' => 67, 'lab_a' => 9, 'lab_b' => 23],
            ['name' => 'Medium-Dark', 'lab_l' => 57, 'lab_a' => 11, 'lab_b' => 28],
            ['name' => 'Dark', 'lab_l' => 47, 'lab_a' => 13, 'lab_b' => 32],
        ];

        foreach ($variants3 as $index => $variantData) {
            $variant = Variant::create([
                'product_id' => $product3->id,
                'shopify_variant_id' => 4001 + $index,
                'title' => $variantData['name'],
                'sku' => "BBC-" . str_pad($index, 3, '0', STR_PAD_LEFT),
                'price' => 19.99,
                'available' => true,
            ]);

            Shade::create([
                'variant_id' => $variant->id,
                'shade_name' => $variantData['name'],
                'lab_L' => $variantData['lab_l'],
                'lab_a' => $variantData['lab_a'],
                'lab_b' => $variantData['lab_b'],
                'hex' => $this->labToHex($variantData['lab_l'], $variantData['lab_a'], $variantData['lab_b']),
                'undertone' => $this->determineUndertone($variantData['lab_a'], $variantData['lab_b']),
            ]);
        }

        $this->command->info('✅ Se crearon 3 productos con ' . Shade::count() . ' tonos en total');
    }

    /**
     * Determinar el subtono basado en valores LAB
     */
    private function determineUndertone($a, $b): string
    {
        if ($a > 0 && $b > 0) {
            if ($b > $a * 1.5) {
                return 'warm'; // Amarillo dominante
            } elseif ($a > $b * 1.5) {
                return 'cool'; // Rojo dominante
            } else {
                return 'neutral';
            }
        }
        return 'neutral';
    }

    /**
     * Convertir LAB a HEX aproximado (simplificado)
     */
    private function labToHex($l, $a, $b): string
    {
        // Esta es una conversión simplificada para propósitos de demo
        // En producción, usarías una librería completa de conversión de color
        
        // Aproximación básica: convertir L*a*b* a RGB
        $y = ($l + 16) / 116;
        $x = $a / 500 + $y;
        $z = $y - $b / 200;

        $x = 0.95047 * (($x ** 3 > 0.008856) ? $x ** 3 : ($x - 16/116) / 7.787);
        $y = 1.00000 * (($y ** 3 > 0.008856) ? $y ** 3 : ($y - 16/116) / 7.787);
        $z = 1.08883 * (($z ** 3 > 0.008856) ? $z ** 3 : ($z - 16/116) / 7.787);

        $r = $x *  3.2406 + $y * -1.5372 + $z * -0.4986;
        $g = $x * -0.9689 + $y *  1.8758 + $z *  0.0415;
        $b_rgb = $x *  0.0557 + $y * -0.2040 + $z *  1.0570;

        $r = ($r > 0.0031308) ? (1.055 * ($r ** (1/2.4)) - 0.055) : 12.92 * $r;
        $g = ($g > 0.0031308) ? (1.055 * ($g ** (1/2.4)) - 0.055) : 12.92 * $g;
        $b_rgb = ($b_rgb > 0.0031308) ? (1.055 * ($b_rgb ** (1/2.4)) - 0.055) : 12.92 * $b_rgb;

        $r = max(0, min(1, $r)) * 255;
        $g = max(0, min(1, $g)) * 255;
        $b_rgb = max(0, min(1, $b_rgb)) * 255;

        return sprintf("#%02x%02x%02x", (int)$r, (int)$g, (int)$b_rgb);
    }
}
