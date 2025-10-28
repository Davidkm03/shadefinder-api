<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $product->title }}
            </h2>
            <a href="{{ route('admin.products.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">
                ← Volver al listado
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                {{-- Información del producto --}}
                <div class="lg:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            @if($product->image_url)
                                <img src="{{ $product->image_url }}" alt="{{ $product->title }}" class="w-full rounded-lg mb-4">
                            @else
                                <div class="w-full h-64 bg-gray-200 flex items-center justify-center rounded-lg mb-4">
                                    <span class="text-gray-400 text-6xl">📦</span>
                                </div>
                            @endif

                            <h3 class="font-bold text-lg mb-3">Información General</h3>
                            
                            <dl class="space-y-2 text-sm">
                                <div>
                                    <dt class="text-gray-600">ID Shopify:</dt>
                                    <dd class="font-mono text-gray-900">{{ $product->shopify_product_id }}</dd>
                                </div>
                                <div>
                                    <dt class="text-gray-600">Handle:</dt>
                                    <dd class="font-mono text-gray-900">{{ $product->handle }}</dd>
                                </div>
                                <div>
                                    <dt class="text-gray-600">Variantes:</dt>
                                    <dd class="font-semibold text-gray-900">{{ $product->variants->count() }}</dd>
                                </div>
                                <div>
                                    <dt class="text-gray-600">Tonos mapeados:</dt>
                                    <dd class="font-semibold text-gray-900">{{ $product->variants->where('shade')->count() }}</dd>
                                </div>
                                <div>
                                    <dt class="text-gray-600">Sincronizado:</dt>
                                    <dd class="text-gray-900">{{ $product->updated_at->diffForHumans() }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                </div>

                {{-- Variantes y tonos --}}
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="font-bold text-lg mb-4">Variantes y Tonos</h3>

                            @if($product->variants->count() > 0)
                                <div class="space-y-4">
                                    @foreach($product->variants as $variant)
                                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                                            <div class="flex items-start gap-4">
                                                {{-- Swatch de color --}}
                                                @if($variant->shade)
                                                    <div 
                                                        class="w-16 h-16 rounded-lg border-2 border-gray-300 flex-shrink-0" 
                                                        style="background-color: {{ $variant->shade->hex }}">
                                                    </div>
                                                @else
                                                    <div class="w-16 h-16 rounded-lg bg-gray-200 flex items-center justify-center flex-shrink-0">
                                                        <span class="text-gray-400">?</span>
                                                    </div>
                                                @endif

                                                {{-- Info de la variante --}}
                                                <div class="flex-1">
                                                    <h4 class="font-semibold text-gray-900 mb-1">
                                                        {{ $variant->title }}
                                                    </h4>
                                                    
                                                    @if($variant->sku)
                                                        <p class="text-sm text-gray-600">
                                                            SKU: <code class="bg-gray-100 px-2 py-1 rounded">{{ $variant->sku }}</code>
                                                        </p>
                                                    @endif

                                                    <p class="text-sm text-gray-600">
                                                        Precio: <span class="font-semibold">${{ number_format($variant->price, 2) }}</span>
                                                    </p>

                                                    @if($variant->shade)
                                                        <div class="mt-3 p-3 bg-gray-50 rounded">
                                                            <p class="text-sm font-semibold text-gray-900 mb-2">
                                                                🎨 {{ $variant->shade->shade_name }}
                                                            </p>
                                                            <div class="grid grid-cols-2 gap-2 text-xs">
                                                                <div>
                                                                    <span class="text-gray-600">Hex:</span>
                                                                    <code class="ml-1 bg-white px-2 py-1 rounded">{{ $variant->shade->hex }}</code>
                                                                </div>
                                                                <div>
                                                                    <span class="text-gray-600">Subtono:</span>
                                                                    <span class="ml-1 font-medium capitalize">{{ $variant->shade->undertone }}</span>
                                                                </div>
                                                                <div>
                                                                    <span class="text-gray-600">L*:</span>
                                                                    <span class="ml-1">{{ number_format($variant->shade->lab_L, 1) }}</span>
                                                                </div>
                                                                <div>
                                                                    <span class="text-gray-600">a*:</span>
                                                                    <span class="ml-1">{{ number_format($variant->shade->lab_a, 1) }}</span>
                                                                </div>
                                                                <div>
                                                                    <span class="text-gray-600">b*:</span>
                                                                    <span class="ml-1">{{ number_format($variant->shade->lab_b, 1) }}</span>
                                                                </div>
                                                                <div>
                                                                    <span class="text-gray-600">Estado:</span>
                                                                    <span class="ml-1">
                                                                        @if($variant->available)
                                                                            <span class="text-green-600 font-semibold">✓ Disponible</span>
                                                                        @else
                                                                            <span class="text-red-600">✗ No disponible</span>
                                                                        @endif
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <div class="mt-3 p-3 bg-yellow-50 border border-yellow-200 rounded">
                                                            <p class="text-sm text-yellow-800">
                                                                ⚠️ Esta variante no tiene tono mapeado
                                                            </p>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-center text-gray-500 py-8">
                                    Este producto no tiene variantes
                                </p>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
