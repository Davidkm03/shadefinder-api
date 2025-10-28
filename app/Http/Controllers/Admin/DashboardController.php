<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Variant;
use App\Models\Shade;
use App\Models\MatchLog;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Estadísticas generales
        $stats = [
            'total_products' => Product::count(),
            'total_variants' => Variant::count(),
            'total_shades' => Shade::count(),
            'total_analyses' => MatchLog::count(),
        ];

        // Análisis de hoy
        $stats['analyses_today'] = MatchLog::whereDate('created_at', today())->count();
        
        // Análisis de esta semana
        $stats['analyses_this_week'] = MatchLog::whereBetween('created_at', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ])->count();

        // Análisis de este mes
        $stats['analyses_this_month'] = MatchLog::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Tono más recomendado (últimos 30 días)
        $topShade = MatchLog::where('created_at', '>=', now()->subDays(30))
            ->whereNotNull('best_variant_id')
            ->select('best_variant_id', DB::raw('count(*) as count'))
            ->groupBy('best_variant_id')
            ->orderByDesc('count')
            ->with('variant.shade')
            ->first();

        // Últimas 10 coincidencias
        $recentMatches = MatchLog::with('variant.shade')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        // Análisis por día (últimos 7 días)
        $analysisChart = MatchLog::whereBetween('created_at', [now()->subDays(7), now()])
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('count', 'date');

        // Distribución de subtonos detectados
        $undertoneDistribution = MatchLog::where('created_at', '>=', now()->subDays(30))
            ->select('json_candidates')
            ->get()
            ->map(function($log) {
                $candidates = $log->json_candidates; // Already an array due to model cast
                return $candidates[0]['undertone'] ?? null;
            })
            ->filter()
            ->countBy()
            ->toArray();

        return view('admin.dashboard', compact(
            'stats',
            'topShade',
            'recentMatches',
            'analysisChart',
            'undertoneDistribution'
        ));
    }
}
