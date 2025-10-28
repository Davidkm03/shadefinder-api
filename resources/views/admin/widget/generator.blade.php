<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📝 Generador de Código de Widget
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Instrucciones --}}
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800">
                            ¿Cómo usar el generador?
                        </h3>
                        <div class="mt-2 text-sm text-blue-700">
                            <ol class="list-decimal list-inside space-y-1">
                                <li>Personaliza los parámetros del widget (opcional)</li>
                                <li>Click en "Generar Código"</li>
                                <li>Copia el código generado</li>
                                <li>Pega el código en tu tienda Shopify según las instrucciones</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Formulario de personalización --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">
                        🎨 Personalizar Widget
                    </h3>

                    <form method="POST" action="{{ route('admin.widget.generate') }}">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            {{-- Product Handle --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Product Handle (Opcional)
                                    <span class="block text-xs text-gray-500 font-normal mt-1">
                                        Si lo dejas vacío, detectará automáticamente el producto
                                    </span>
                                </label>
                                <input 
                                    type="text" 
                                    name="product_handle"
                                    value="{{ $productHandle ?? '' }}"
                                    placeholder="foundation-base-liquida"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>

                            {{-- Título personalizado --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Título del Widget
                                    <span class="block text-xs text-gray-500 font-normal mt-1">
                                        Texto que verá el usuario
                                    </span>
                                </label>
                                <input 
                                    type="text" 
                                    name="custom_title"
                                    value="{{ $customTitle ?? '' }}"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>

                            {{-- Color personalizado --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Color Principal
                                    <span class="block text-xs text-gray-500 font-normal mt-1">
                                        Color de botones y elementos
                                    </span>
                                </label>
                                <div class="flex gap-2">
                                    <input 
                                        type="color" 
                                        name="custom_color"
                                        value="{{ $customColor ?? '#000000' }}"
                                        class="h-10 w-16 rounded border-gray-300">
                                    <input 
                                        type="text" 
                                        value="{{ $customColor ?? '#000000' }}"
                                        readonly
                                        class="flex-1 rounded-md border-gray-300 bg-gray-50 text-sm">
                                </div>
                            </div>
                        </div>

                        <div class="mt-6">
                            <button 
                                type="submit"
                                class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-semibold">
                                🔧 Generar Código
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            @if(isset($embedCode))
                {{-- Código generado --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">
                            📋 Código Generado
                        </h3>

                        {{-- Tabs --}}
                        <div class="border-b border-gray-200 mb-4">
                            <nav class="-mb-px flex space-x-8">
                                <button 
                                    onclick="showTab('basic')"
                                    class="tab-button border-b-2 py-2 px-1 text-sm font-medium border-indigo-500 text-indigo-600"
                                    data-tab="basic">
                                    Código Básico
                                </button>
                                <button 
                                    onclick="showTab('theme')"
                                    class="tab-button border-b-2 border-transparent py-2 px-1 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300"
                                    data-tab="theme">
                                    Para theme.liquid
                                </button>
                                <button 
                                    onclick="showTab('product')"
                                    class="tab-button border-b-2 border-transparent py-2 px-1 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300"
                                    data-tab="product">
                                    Para Página de Producto
                                </button>
                            </nav>
                        </div>

                        {{-- Tab: Código Básico --}}
                        <div id="tab-basic" class="tab-content">
                            <div class="mb-4">
                                <h4 class="font-semibold text-gray-800 mb-2">Instrucciones:</h4>
                                <ol class="list-decimal list-inside text-sm text-gray-600 space-y-1">
                                    <li>Copia el código de abajo</li>
                                    <li>Pégalo en cualquier lugar de tu HTML/Liquid donde quieras que aparezca el widget</li>
                                    <li>¡Listo! El widget se mostrará automáticamente</li>
                                </ol>
                            </div>

                            <div class="relative">
                                <pre class="bg-gray-900 text-gray-100 p-4 rounded-lg overflow-x-auto text-sm"><code id="code-basic">{{ $embedCode }}</code></pre>
                                <button 
                                    onclick="copyToClipboard('code-basic')"
                                    class="absolute top-2 right-2 px-3 py-1 bg-gray-700 hover:bg-gray-600 text-white text-xs rounded">
                                    📋 Copiar
                                </button>
                            </div>
                        </div>

                        {{-- Tab: theme.liquid --}}
                        <div id="tab-theme" class="tab-content hidden">
                            <div class="mb-4">
                                <h4 class="font-semibold text-gray-800 mb-2">Instrucciones:</h4>
                                <ol class="list-decimal list-inside text-sm text-gray-600 space-y-1">
                                    <li>Ve a Online Store → Themes → Actions → Edit code</li>
                                    <li>Abre el archivo <code class="bg-gray-100 px-2 py-1 rounded">theme.liquid</code></li>
                                    <li>Busca la etiqueta <code class="bg-gray-100 px-2 py-1 rounded">&lt;/body&gt;</code></li>
                                    <li>Pega este código JUSTO ANTES de <code class="bg-gray-100 px-2 py-1 rounded">&lt;/body&gt;</code></li>
                                    <li>Guarda los cambios</li>
                                </ol>
                            </div>

                            <div class="relative">
                                <pre class="bg-gray-900 text-gray-100 p-4 rounded-lg overflow-x-auto text-sm"><code id="code-theme">{{ $themeLiquidCode }}</code></pre>
                                <button 
                                    onclick="copyToClipboard('code-theme')"
                                    class="absolute top-2 right-2 px-3 py-1 bg-gray-700 hover:bg-gray-600 text-white text-xs rounded">
                                    📋 Copiar
                                </button>
                            </div>
                        </div>

                        {{-- Tab: Página de Producto --}}
                        <div id="tab-product" class="tab-content hidden">
                            <div class="mb-4">
                                <h4 class="font-semibold text-gray-800 mb-2">Instrucciones:</h4>
                                <ol class="list-decimal list-inside text-sm text-gray-600 space-y-1">
                                    <li>Ve a Online Store → Themes → Actions → Edit code</li>
                                    <li>Abre el archivo <code class="bg-gray-100 px-2 py-1 rounded">sections/product-template.liquid</code> o <code class="bg-gray-100 px-2 py-1 rounded">templates/product.liquid</code></li>
                                    <li>Busca un lugar apropiado (después de la descripción o antes del botón "Add to cart")</li>
                                    <li>Pega este código</li>
                                    <li>Guarda los cambios</li>
                                </ol>
                            </div>

                            <div class="relative">
                                <pre class="bg-gray-900 text-gray-100 p-4 rounded-lg overflow-x-auto text-sm"><code id="code-product">{{ $productPageCode }}</code></pre>
                                <button 
                                    onclick="copyToClipboard('code-product')"
                                    class="absolute top-2 right-2 px-3 py-1 bg-gray-700 hover:bg-gray-600 text-white text-xs rounded">
                                    📋 Copiar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Vista previa --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">
                            👁️ Vista Previa
                        </h3>
                        <div class="border border-gray-300 rounded-lg p-6 bg-gray-50">
                            {!! $embedCode !!}
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>

    @push('scripts')
    <script>
        function showTab(tabName) {
            // Ocultar todos los tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.add('hidden');
            });

            // Remover clase activa de todos los botones
            document.querySelectorAll('.tab-button').forEach(btn => {
                btn.classList.remove('border-indigo-500', 'text-indigo-600');
                btn.classList.add('border-transparent', 'text-gray-500');
            });

            // Mostrar tab seleccionado
            document.getElementById('tab-' + tabName).classList.remove('hidden');

            // Activar botón
            const activeBtn = document.querySelector(`[data-tab="${tabName}"]`);
            activeBtn.classList.add('border-indigo-500', 'text-indigo-600');
            activeBtn.classList.remove('border-transparent', 'text-gray-500');
        }

        function copyToClipboard(elementId) {
            const code = document.getElementById(elementId).textContent;
            navigator.clipboard.writeText(code).then(() => {
                alert('✓ Código copiado al portapapeles');
            });
        }
    </script>
    @endpush
</x-app-layout>
