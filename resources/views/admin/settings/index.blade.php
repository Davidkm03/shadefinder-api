<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            ⚙️ Configuración del Sistema
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.settings.update') }}">
                @csrf
                @method('PUT')

                <div class="space-y-6">

                    @foreach($settingsByGroup as $group => $settings)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                {{-- Título del grupo --}}
                                <h3 class="text-lg font-bold text-gray-900 mb-4 pb-2 border-b border-gray-200">
                                    @switch($group)
                                        @case('general') 🏢 General @break
                                        @case('shopify') 🛍️ Shopify @break
                                        @case('openai') 🤖 OpenAI @break
                                        @case('widget') 🎨 Widget @break
                                        @case('privacy') 🔒 Privacidad @break
                                        @default {{ ucfirst($group) }}
                                    @endswitch
                                </h3>

                                {{-- Campos del grupo --}}
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    @foreach($settings as $setting)
                                        <div class="@if($setting->type === 'textarea') md:col-span-2 @endif">
                                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                                {{ $setting->label }}
                                                @if($setting->description)
                                                    <span class="block text-xs text-gray-500 font-normal mt-1">
                                                        {{ $setting->description }}
                                                    </span>
                                                @endif
                                            </label>

                                            @switch($setting->type)
                                                @case('textarea')
                                                    <textarea 
                                                        name="{{ $setting->key }}"
                                                        rows="3"
                                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                                    >{{ $setting->value }}</textarea>
                                                    @break

                                                @case('boolean')
                                                    <label class="flex items-center">
                                                        <input 
                                                            type="checkbox" 
                                                            name="{{ $setting->key }}"
                                                            value="true"
                                                            {{ $setting->value === 'true' ? 'checked' : '' }}
                                                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                        <span class="ml-2 text-sm text-gray-600">Sí, habilitar</span>
                                                    </label>
                                                    @break

                                                @case('password')
                                                    <input 
                                                        type="password" 
                                                        name="{{ $setting->key }}"
                                                        value="{{ $setting->value }}"
                                                        placeholder="••••••••"
                                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                    @break

                                                @case('color')
                                                    <div class="flex items-center gap-3">
                                                        <input 
                                                            type="color" 
                                                            name="{{ $setting->key }}"
                                                            value="{{ $setting->value }}"
                                                            class="h-10 w-20 rounded border-gray-300">
                                                        <input 
                                                            type="text" 
                                                            value="{{ $setting->value }}"
                                                            readonly
                                                            class="flex-1 rounded-md border-gray-300 bg-gray-50">
                                                    </div>
                                                    @break

                                                @case('select')
                                                    @if($setting->key === 'openai_model')
                                                        <select 
                                                            name="{{ $setting->key }}"
                                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                            <option value="gpt-4o-mini" {{ $setting->value === 'gpt-4o-mini' ? 'selected' : '' }}>
                                                                GPT-4o Mini (Económico)
                                                            </option>
                                                            <option value="gpt-4o" {{ $setting->value === 'gpt-4o' ? 'selected' : '' }}>
                                                                GPT-4o (Alta Calidad)
                                                            </option>
                                                            <option value="gpt-3.5-turbo" {{ $setting->value === 'gpt-3.5-turbo' ? 'selected' : '' }}>
                                                                GPT-3.5 Turbo (Más económico)
                                                            </option>
                                                        </select>
                                                    @endif
                                                    @break

                                                @case('number')
                                                    <input 
                                                        type="number" 
                                                        name="{{ $setting->key }}"
                                                        value="{{ $setting->value }}"
                                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                    @break

                                                @default
                                                    <input 
                                                        type="text" 
                                                        name="{{ $setting->key }}"
                                                        value="{{ $setting->value }}"
                                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            @endswitch
                                        </div>
                                    @endforeach
                                </div>

                                {{-- Botones de test para Shopify y OpenAI --}}
                                @if($group === 'shopify')
                                    <div class="mt-4 pt-4 border-t border-gray-200">
                                        <button 
                                            type="button"
                                            onclick="testShopifyConnection()"
                                            class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm">
                                            🔌 Probar Conexión con Shopify
                                        </button>
                                        <span id="shopify-test-result" class="ml-3 text-sm"></span>
                                    </div>
                                @endif

                                @if($group === 'openai')
                                    <div class="mt-4 pt-4 border-t border-gray-200">
                                        <button 
                                            type="button"
                                            onclick="testOpenAIConnection()"
                                            class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm">
                                            🔌 Probar Conexión con OpenAI
                                        </button>
                                        <span id="openai-test-result" class="ml-3 text-sm"></span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach

                </div>

                {{-- Botón de guardar --}}
                <div class="mt-6 flex justify-end">
                    <button 
                        type="submit"
                        class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-semibold">
                        💾 Guardar Configuración
                    </button>
                </div>
            </form>

        </div>
    </div>

    @push('scripts')
    <script>
        async function testShopifyConnection() {
            const resultEl = document.getElementById('shopify-test-result');
            resultEl.innerHTML = '<span class="text-gray-600">⏳ Probando...</span>';

            try {
                const response = await fetch('{{ route("admin.settings.test-shopify") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    resultEl.innerHTML = '<span class="text-green-600">✓ ' + data.message + '</span>';
                } else {
                    resultEl.innerHTML = '<span class="text-red-600">✗ ' + data.message + '</span>';
                }
            } catch (error) {
                resultEl.innerHTML = '<span class="text-red-600">✗ Error de conexión</span>';
            }
        }

        async function testOpenAIConnection() {
            const resultEl = document.getElementById('openai-test-result');
            resultEl.innerHTML = '<span class="text-gray-600">⏳ Probando...</span>';

            try {
                const response = await fetch('{{ route("admin.settings.test-openai") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    resultEl.innerHTML = '<span class="text-green-600">✓ ' + data.message + ' (Modelo: ' + data.model + ')</span>';
                } else {
                    resultEl.innerHTML = '<span class="text-red-600">✗ ' + data.message + '</span>';
                }
            } catch (error) {
                resultEl.innerHTML = '<span class="text-red-600">✗ Error de conexión</span>';
            }
        }
    </script>
    @endpush
</x-app-layout>
