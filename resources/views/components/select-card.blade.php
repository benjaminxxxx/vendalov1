@props([
    'value' => null,
    'label' => null,
])

@php
    // Obtener el wire:model.*, igual que Jetstream
    $wireModel = $attributes->wire('model');

    // Nombre del modelo (cuentaSeleccionada, perfilSeleccionado, etc.)
    $modelName = $wireModel?->value();

    // Key único
    $uniqueKey = 'select-card-' . md5($modelName . '-' . $value);
@endphp

<div wire:key="{{ $uniqueKey }}"
     x-data="{ model: @entangle($wireModel) }"
     @click="model = @js($value)"
     class="cursor-pointer select-none"
>
    <label
        class="relative flex items-center p-4 rounded-xl border-2 transition-all"
        :class="model == @js($value)
            ? 'border-indigo-500 bg-indigo-50 ring-1 ring-indigo-500'
            : 'border-gray-200 hover:border-indigo-300'"
    >
        {{-- Radio visual --}}
        <span class="h-5 w-5 rounded-full border flex items-center justify-center mr-3"
              :class="model == @js($value)
                    ? 'bg-indigo-600 border-transparent'
                    : 'bg-white border-gray-300'">
            <template x-if="model == @js($value)">
                <span class="h-2 w-2 rounded-full bg-white"></span>
            </template>
        </span>

        {{-- Contenido --}}
        <div class="flex-1">
            <span class="block font-medium text-gray-900">
                {{ $label }}
            </span>

            {{-- Slot opcional para descripción --}}
            @if(isset($slot) && trim($slot) !== '')
                <div class="text-xs text-gray-500 mt-1">
                    {{ $slot }}
                </div>
            @endif
        </div>

        {{-- Input real con wire:model.*, igual que Jetstream --}}
        <input type="radio"
               value="{{ $value }}"
               class="sr-only"
               {{ $attributes->merge() }}
        >
    </label>
</div>
