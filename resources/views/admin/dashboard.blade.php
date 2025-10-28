<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            {{-- Estadísticas principales --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Productos</dt>
                                    <dd class="text-2xl font-semibold text-gray-900">{{ $stats['total_products'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-pink-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Tonos</dt>
                                    <dd class="text-2xl font-semibold text-gray-900">{{ $stats['total_shades'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Análisis este mes</dt>
                                    <dd class="text-2xl font-semibold text-gray-900">{{ $stats['analyses_this_month'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Análisis hoy</dt>
                                    <dd class="text-2xl font-semibold text-gray-900">{{ $stats['analyses_today'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tono más recomendado y subtonos --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Tono Más Recomendado (30 días)</h3>
                        @if($topShade && $topShade->variant && $topShade->variant->shade)
                            <div class="flex items-center space-x-4">
                                <div class="w-16 h-16 rounded-lg border border-gray-200" style="background-color: {{ $topShade->variant->shade->hex }}"></div>
                                <div>
                                    <p class="text-xl font-semibold text-gray-900">{{ $topShade->variant->shade->shade_name }}</p>
                                    <p class="text-sm text-gray-600">Subtono: {{ ucfirst($topShade->variant->shade->undertone) }}</p>
                                    <p class="text-sm text-gray-500">{{ $topShade->variant->shade->hex }}</p>
                                    <p class="text-sm font-medium text-indigo-600 mt-1">{{ $topShade->count }} recomendaciones</p>
                                </div>
                            </div>
                        @else
                            <p class="text-gray-500 text-center py-8">No hay datos suficientes</p>
                        @endif
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Distribución de Subtonos (30 días)</h3>
                        @if(!empty($undertoneDistribution))
                            <div class="space-y-3">
                                @php
                                    $total = array_sum($undertoneDistribution);
                                    $colors = [
                                        'warm' => ['label' => 'Cálido', 'color' => 'bg-orange-500'],
                                        'cool' => ['label' => 'Frío', 'color' => 'bg-blue-500'],
                                        'neutral' => ['label' => 'Neutro', 'color' => 'bg-gray-500'],
                                        'olive' => ['label' => 'Oliva', 'color' => 'bg-green-500'],
                                    ];
                                @endphp
                                @foreach($undertoneDistribution as $undertone => $count)
                                    @php
                                        $percentage = $total > 0 ? round(($count / $total) * 100, 1) : 0;
                                        $config = $colors[$undertone] ?? ['label' => ucfirst($undertone), 'color' => 'bg-gray-400'];
                                    @endphp
                                    <div>
                                        <div class="flex justify-between text-sm mb-1">
                                            <span class="font-medium text-gray-700">{{ $config['label'] }}</span>
                                            <span class="text-gray-600">{{ $count }} ({{ $percentage }}%)</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="{{ $config['color'] }} h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-center py-8">No hay datos de subtonos</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Gráfica de análisis --}}
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Análisis por Día (Últimos 7 días)</h3>
                    <div class="flex items-end space-x-2 h-64">
                        @php $maxCount = $analysisChart->max() ?: 1; @endphp
                        @forelse($analysisChart as $date => $count)
                            @php $height = ($count / $maxCount) * 100; @endphp
                            <div class="flex-1 flex flex-col items-center">
                                <div class="text-sm font-semibold text-gray-700 mb-2">{{ $count }}</div>
                                <div class="w-full bg-indigo-500 rounded-t-lg hover:bg-indigo-600 transition-colors" style="height: {{ $height }}%"></div>
                                <div class="text-xs text-gray-600 mt-2">{{ \Carbon\Carbon::parse($date)->format('d/m') }}</div>
                            </div>
                        @empty
                            <div class="w-full text-center text-gray-500 py-8">No hay datos de los últimos 7 días</div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Últimas coincidencias --}}
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Últimas 10 Coincidencias</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha/Hora</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">LAB</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mejor Match</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ΔE</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">IP</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($recentMatches as $match)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $match->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            L:{{ number_format($match->detected_lab_L, 1) }}<br>
                                            a:{{ number_format($match->detected_lab_a, 1) }}<br>
                                            b:{{ number_format($match->detected_lab_b, 1) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($match->variant && $match->variant->shade)
                                                <div class="flex items-center">
                                                    <div class="w-8 h-8 rounded-full mr-2 border border-gray-300" style="background-color: {{ $match->variant->shade->hex }}"></div>
                                                    <span class="text-sm font-medium text-gray-900">{{ $match->variant->shade->shade_name }}</span>
                                                </div>
                                            @else
                                                <span class="text-sm text-gray-400">N/A</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $match->best_deltaE < 5 ? 'bg-green-100 text-green-800' : ($match->best_deltaE < 10 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                                {{ number_format($match->best_deltaE, 2) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400 font-mono">{{ $match->user_ip ?? 'N/A' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">No hay coincidencias registradas</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
