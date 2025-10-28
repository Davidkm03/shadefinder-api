<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tonos') }}
            </h2>
            <a href="{{ route('admin.shades.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                + Crear Tono
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            {{-- Filtros --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('admin.shades.index') }}" class="flex gap-4 flex-wrap">
                        <div class="flex-1 min-w-[200px]">
                            <input 
                                type="text" 
                                name="search" 
                                value="{{ request('search') }}"
                                placeholder="Buscar por nombre de tono..."
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                        </div>
                        <div class="min-w-[150px]">
                            <select name="undertone" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Todos los subtonos</option>
                                <option value="cool" {{ request('undertone') === 'cool' ? 'selected' : '' }}>Cool (Frío)</option>
                                <option value="neutral" {{ request('undertone') === 'neutral' ? 'selected' : '' }}>Neutral</option>
                                <option value="warm" {{ request('undertone') === 'warm' ? 'selected' : '' }}>Warm (Cálido)</option>
                                <option value="olive" {{ request('undertone') === 'olive' ? 'selected' : '' }}>Olive</option>
                            </select>
                        </div>
                        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700">
                            🔍 Buscar
                        </button>
                        @if(request('search') || request('undertone'))
                            <a href="{{ route('admin.shades.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                                Limpiar
                            </a>
                        @endif
                    </form>
                </div>
            </div>

            {{-- Listado de tonos --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                        @forelse($shades as $shade)
                            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-lg transition-shadow">
                                {{-- Color Swatch --}}
                                <div class="w-full h-32 rounded-lg mb-3 border-2 border-gray-300" 
                                     style="background-color: {{ $shade->hex }}">
                                </div>

                                {{-- Shade Info --}}
                                <h3 class="font-bold text-gray-900 mb-2">
                                    {{ $shade->shade_name }}
                                </h3>

                                <div class="space-y-1 text-xs mb-3">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Hex:</span>
                                        <code class="bg-gray-100 px-2 py-0.5 rounded">{{ $shade->hex }}</code>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Subtono:</span>
                                        <span class="font-medium capitalize">{{ $shade->undertone }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">LAB:</span>
                                        <span class="font-mono">
                                            L{{ number_format($shade->lab_L, 0) }} 
                                            a{{ number_format($shade->lab_a, 0) }} 
                                            b{{ number_format($shade->lab_b, 0) }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Product & Variant Info --}}
                                @if($shade->variant && $shade->variant->product)
                                    <div class="text-xs text-gray-600 mb-3 pb-3 border-b">
                                        <p class="font-semibold">{{ $shade->variant->product->title }}</p>
                                        <p>{{ $shade->variant->title }}</p>
                                    </div>
                                @endif

                                {{-- Actions --}}
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.shades.edit', $shade) }}" 
                                       class="flex-1 text-center px-3 py-2 bg-indigo-100 text-indigo-700 rounded hover:bg-indigo-200 text-xs font-semibold">
                                        Editar
                                    </a>
                                    <form action="{{ route('admin.shades.destroy', $shade) }}" 
                                          method="POST" 
                                          class="flex-1"
                                          onsubmit="return confirm('¿Estás seguro de eliminar este tono?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="w-full px-3 py-2 bg-red-100 text-red-700 rounded hover:bg-red-200 text-xs font-semibold">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full text-center py-12 text-gray-500">
                                @if(request('search') || request('undertone'))
                                    No se encontraron tonos con los filtros aplicados.
                                @else
                                    No hay tonos creados. Haz clic en "Crear Tono" para agregar uno.
                                @endif
                            </div>
                        @endforelse
                    </div>

                    {{-- Paginación --}}
                    @if($shades->hasPages())
                        <div class="mt-6">
                            {{ $shades->links() }}
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
