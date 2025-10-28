<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Variant;
use App\Models\Shade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['variants.shade']);

        // Búsqueda
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('handle', 'like', "%{$search}%");
            });
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.products.index', compact('products'));
    }

    public function show(Product $product)
    {
        $product->load(['variants.shade']);

        return view('admin.products.show', compact('product'));
    }

    public function syncShopify(Request $request)
    {
        try {
            // Ejecutar comando de sincronización
            Artisan::call('sync:shopify');
            
            $output = Artisan::output();

            return redirect()
                ->route('admin.products.index')
                ->with('success', 'Sincronización completada. ' . $output);

        } catch (\Exception $e) {
            return redirect()
                ->route('admin.products.index')
                ->with('error', 'Error en la sincronización: ' . $e->getMessage());
        }
    }

    public function destroy(Product $product)
    {
        try {
            $product->delete();

            return redirect()
                ->route('admin.products.index')
                ->with('success', 'Producto eliminado correctamente');

        } catch (\Exception $e) {
            return redirect()
                ->route('admin.products.index')
                ->with('error', 'Error al eliminar: ' . $e->getMessage());
        }
    }
}
