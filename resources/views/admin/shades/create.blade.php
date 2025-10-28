<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Crear Nuevo Tono
            </h2>
            <a href="{{ route('admin.shades.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">
                ← Volver al listado
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    
                    <form method="POST" action="{{ route('admin.shades.store') }}" class="space-y-6">
                        @csrf

                        {{-- Seleccionar Variante --}}
                        <div>
                            <label for="variant_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Variante de Producto *
                            </label>
                            <select 
                                name="variant_id" 
                                id="variant_id" 
                                required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('variant_id') border-red-500 @enderror"
                            >
                                <option value="">Selecciona una variante...</option>
                                @foreach($variants as $variant)
                                    <option value="{{ $variant->id }}" {{ old('variant_id') == $variant->id ? 'selected' : '' }}>
                                        {{ $variant->product->title }} - {{ $variant->title }}
                                        @if($variant->sku)
                                            (SKU: {{ $variant->sku }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('variant_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            @if($variants->count() === 0)
                                <p class="mt-2 text-sm text-gray-600">
                                    ℹ️ No hay variantes sin tono asignado. Todas las variantes ya tienen tonos mapeados.
                                </p>
                            @endif
                        </div>

                        {{-- Nombre del Tono --}}
                        <div>
                            <label for="shade_name" class="block text-sm font-medium text-gray-700 mb-2">
                                Nombre del Tono *
                            </label>
                            <input 
                                type="text" 
                                name="shade_name" 
                                id="shade_name" 
                                value="{{ old('shade_name') }}"
                                required
                                placeholder="Ej: Fair Ivory, Medium Beige, Deep Tan..."
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('shade_name') border-red-500 @enderror"
                            >
                            @error('shade_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Color Hex --}}
                        <div>
                            <label for="hex" class="block text-sm font-medium text-gray-700 mb-2">
                                Color (HEX) *
                            </label>
                            <div class="flex gap-3">
                                <input 
                                    type="color" 
                                    id="hex_picker" 
                                    value="{{ old('hex', '#F5D6C8') }}"
                                    class="h-10 w-20 rounded border-gray-300 cursor-pointer"
                                >
                                <input 
                                    type="text" 
                                    name="hex" 
                                    id="hex" 
                                    value="{{ old('hex', '#F5D6C8') }}"
                                    required
                                    pattern="^#[0-9A-Fa-f]{6}$"
                                    placeholder="#F5D6C8"
                                    class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('hex') border-red-500 @enderror font-mono"
                                >
                            </div>
                            <p class="mt-1 text-xs text-gray-500">
                                Formato: #RRGGBB (6 dígitos hexadecimales). El valor LAB se calculará automáticamente.
                            </p>
                            @error('hex')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Subtono --}}
                        <div>
                            <label for="undertone" class="block text-sm font-medium text-gray-700 mb-2">
                                Subtono *
                            </label>
                            <select 
                                name="undertone" 
                                id="undertone" 
                                required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('undertone') border-red-500 @enderror"
                            >
                                <option value="">Selecciona un subtono...</option>
                                <option value="cool" {{ old('undertone') === 'cool' ? 'selected' : '' }}>Cool (Frío) - Tonos rosados/azulados</option>
                                <option value="neutral" {{ old('undertone') === 'neutral' ? 'selected' : '' }}>Neutral - Balance entre cálido y frío</option>
                                <option value="warm" {{ old('undertone') === 'warm' ? 'selected' : '' }}>Warm (Cálido) - Tonos dorados/amarillos</option>
                                <option value="olive" {{ old('undertone') === 'olive' ? 'selected' : '' }}>Olive - Tonos verdosos</option>
                            </select>
                            @error('undertone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Vista Previa --}}
                        <div class="border-t pt-6">
                            <h3 class="text-sm font-medium text-gray-700 mb-3">Vista Previa</h3>
                            <div class="flex items-center gap-4">
                                <div 
                                    id="preview_swatch" 
                                    class="w-24 h-24 rounded-lg border-2 border-gray-300"
                                    style="background-color: {{ old('hex', '#F5D6C8') }}">
                                </div>
                                <div class="text-sm">
                                    <p class="font-medium" id="preview_name">{{ old('shade_name', 'Nombre del tono') }}</p>
                                    <p class="text-gray-600" id="preview_hex">{{ old('hex', '#F5D6C8') }}</p>
                                    <p class="text-gray-600 capitalize" id="preview_undertone">{{ old('undertone', 'Subtono') }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Botones --}}
                        <div class="flex gap-3 pt-6 border-t">
                            <button 
                                type="submit" 
                                class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                            >
                                Crear Tono
                            </button>
                            <a 
                                href="{{ route('admin.shades.index') }}" 
                                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300"
                            >
                                Cancelar
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

    @push('scripts')
    <script>
        // Sincronizar color picker con input hex
        const hexPicker = document.getElementById('hex_picker');
        const hexInput = document.getElementById('hex');
        const previewSwatch = document.getElementById('preview_swatch');
        const previewHex = document.getElementById('preview_hex');

        hexPicker.addEventListener('input', function() {
            hexInput.value = this.value.toUpperCase();
            previewSwatch.style.backgroundColor = this.value;
            previewHex.textContent = this.value.toUpperCase();
        });

        hexInput.addEventListener('input', function() {
            if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
                hexPicker.value = this.value;
                previewSwatch.style.backgroundColor = this.value;
                previewHex.textContent = this.value.toUpperCase();
            }
        });

        // Preview del nombre
        const nameInput = document.getElementById('shade_name');
        const previewName = document.getElementById('preview_name');
        nameInput.addEventListener('input', function() {
            previewName.textContent = this.value || 'Nombre del tono';
        });

        // Preview del subtono
        const undertoneSelect = document.getElementById('undertone');
        const previewUndertone = document.getElementById('preview_undertone');
        undertoneSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            previewUndertone.textContent = selectedOption.text || 'Subtono';
        });
    </script>
    @endpush
</x-app-layout>
