<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class WidgetGeneratorController extends Controller
{
    public function index()
    {
        $apiUrl = url('/api');
        $widgetUrl = url('/widget.js');
        $customTitle = Setting::get('widget_title', 'Encuentra tu tono perfecto');
        $customColor = Setting::get('widget_primary_color', '#000000');
        
        return view('admin.widget.generator', compact('apiUrl', 'widgetUrl', 'customTitle', 'customColor'));
    }

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'product_handle' => 'nullable|string',
            'custom_title' => 'nullable|string',
            'custom_color' => 'nullable|string',
        ]);

        $apiUrl = url('/api');
        $widgetUrl = url('/widget.js');
        
        $productHandle = $validated['product_handle'] ?? '';
        $customTitle = $validated['custom_title'] ?? Setting::get('widget_title', 'Encuentra tu tono perfecto');
        $customColor = $validated['custom_color'] ?? Setting::get('widget_primary_color', '#000000');

        // Generar código de embebido
        $embedCode = $this->generateEmbedCode($widgetUrl, $apiUrl, $productHandle, $customTitle, $customColor);

        // Generar código para theme.liquid
        $themeLiquidCode = $this->generateThemeLiquidCode($widgetUrl, $apiUrl);

        // Generar código para página de producto
        $productPageCode = $this->generateProductPageCode($widgetUrl, $apiUrl);

        return view('admin.widget.generator', compact(
            'apiUrl',
            'widgetUrl',
            'embedCode',
            'themeLiquidCode',
            'productPageCode',
            'productHandle',
            'customTitle',
            'customColor'
        ));
    }

    private function generateEmbedCode($widgetUrl, $apiUrl, $productHandle, $title, $color)
    {
        return <<<HTML
<!-- Shade Finder Widget -->
<div 
    data-dnature-shadefinder 
    data-product-handle="{$productHandle}"
    data-title="{$title}"
    data-color="{$color}"
    data-api-url="{$apiUrl}">
</div>
<script src="{$widgetUrl}" defer></script>
<!-- Fin Shade Finder Widget -->
HTML;
    }

    private function generateThemeLiquidCode($widgetUrl, $apiUrl)
    {
        return <<<LIQUID
{% comment %}
  Agrega esto en theme.liquid, justo antes de </body>
  Para mostrar el widget en todas las páginas
{% endcomment %}

<script>
  window.DNatureConfig = {
    apiUrl: '{$apiUrl}',
    widgetUrl: '{$widgetUrl}'
  };
</script>
<script src="{$widgetUrl}" defer></script>
LIQUID;
    }

    private function generateProductPageCode($widgetUrl, $apiUrl)
    {
        return <<<LIQUID
{% comment %}
  Agrega esto en product.liquid o en tu template de producto
  El widget detectará automáticamente el handle del producto
{% endcomment %}

<div class="shade-finder-container">
  <div 
    data-dnature-shadefinder 
    data-product-handle="{{ product.handle }}"
    data-api-url="{$apiUrl}">
  </div>
</div>

<script src="{$widgetUrl}" defer></script>

{% comment %}
  Opcional: Estilos personalizados para el contenedor
{% endcomment %}
<style>
  .shade-finder-container {
    margin: 30px 0;
    padding: 20px;
    background: #f9f9f9;
    border-radius: 8px;
  }
</style>
LIQUID;
    }
}
