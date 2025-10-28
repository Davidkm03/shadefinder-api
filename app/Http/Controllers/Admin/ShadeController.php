<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shade;
use App\Models\Variant;
use App\Services\ColorUtils;
use Illuminate\Http\Request;

class ShadeController extends Controller
{
    public function index(Request $request)
    {
        $query = Shade::with('variant.product');

        // Filtro por subtono
        if ($request->has('undertone') && !empty($request->undertone)) {
            $query->where('undertone', $request->undertone);
        }

        // Búsqueda
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('shade_name', 'like', "%{$search}%");
        }

        $shades = $query->orderBy('shade_name')->paginate(20);

        return view('admin.shades.index', compact('shades'));
    }

    public function create()
    {
        $variants = Variant::with('product')
            ->doesntHave('shade')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.shades.create', compact('variants'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'variant_id' => 'required|exists:variants,id|unique:shades,variant_id',
            'shade_name' => 'required|string|max:255',
            'hex' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'undertone' => 'required|in:cool,neutral,warm,olive',
        ]);

        // Convertir hex a LAB
        $hex = $validated['hex'];
        $r = hexdec(substr($hex, 1, 2));
        $g = hexdec(substr($hex, 3, 2));
        $b = hexdec(substr($hex, 5, 2));
        
        $lab = ColorUtils::rgb2lab($r, $g, $b);

        Shade::create([
            'variant_id' => $validated['variant_id'],
            'shade_name' => $validated['shade_name'],
            'hex' => strtoupper($validated['hex']),
            'lab_L' => $lab['L'],
            'lab_a' => $lab['a'],
            'lab_b' => $lab['b'],
            'undertone' => $validated['undertone'],
        ]);

        return redirect()
            ->route('admin.shades.index')
            ->with('success', 'Tono creado correctamente');
    }

    public function edit(Shade $shade)
    {
        return view('admin.shades.edit', compact('shade'));
    }

    public function update(Request $request, Shade $shade)
    {
        $validated = $request->validate([
            'shade_name' => 'required|string|max:255',
            'hex' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'undertone' => 'required|in:cool,neutral,warm,olive',
        ]);

        // Convertir hex a LAB
        $hex = $validated['hex'];
        $r = hexdec(substr($hex, 1, 2));
        $g = hexdec(substr($hex, 3, 2));
        $b = hexdec(substr($hex, 5, 2));
        
        $lab = ColorUtils::rgb2lab($r, $g, $b);

        $shade->update([
            'shade_name' => $validated['shade_name'],
            'hex' => strtoupper($validated['hex']),
            'lab_L' => $lab['L'],
            'lab_a' => $lab['a'],
            'lab_b' => $lab['b'],
            'undertone' => $validated['undertone'],
        ]);

        return redirect()
            ->route('admin.shades.index')
            ->with('success', 'Tono actualizado correctamente');
    }

    public function destroy(Shade $shade)
    {
        $shade->delete();

        return redirect()
            ->route('admin.shades.index')
            ->with('success', 'Tono eliminado correctamente');
    }
}
