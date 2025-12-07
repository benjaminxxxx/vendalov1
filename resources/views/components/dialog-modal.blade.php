@props(['id' => null, 'maxWidth' => null])

<x-modal :id="$id" :maxWidth="$maxWidth" {{ $attributes }}>

    {{-- 🛑 DISEÑO COMPLETO: Header/Footer Fijos, Contenido Scrollable --}}
    @if ($maxWidth === 'complete')
        {{-- Establecemos una altura máxima para que se pueda distribuir el espacio --}}
        <div class="flex flex-col h-[100vh] max-h-full">

            {{-- 📚 HEADER (Título) - Fijo --}}
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex-shrink-0">
                <div class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    {{ $title }}
                </div>
            </div>

            {{-- 📝 CONTENT (Contenido Principal) - Ocupa el espacio restante y es scrollable --}}
            <div class="flex-grow overflow-y-auto">
                {{ $content }}
            </div>

            {{-- 👣 FOOTER (Pie de página/Botones) - Fijo --}}
            <div
                class="flex flex-row justify-end px-6 py-4 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 text-end gap-3 flex-shrink-0">
                {{ $footer }}
            </div>
        </div>

    {{-- 📐 DISEÑO ESTÁNDAR: Contenido y Footer fluyen normalmente --}}
    @else
        <div class="px-6 py-4">
            {{-- Título (Header) --}}
            <div class="text-lg font-medium text-gray-900 dark:text-gray-100">
                {{ $title }}
            </div>

            {{-- Contenido --}}
            <div class="mt-4 text-sm text-gray-600 dark:text-gray-400">
                {{ $content }}
            </div>
        </div>

        {{-- Footer - Siempre al final --}}
        <div
            class="flex flex-row justify-end px-6 py-4 bg-white dark:bg-gray-800 border-t border-gray-700 text-end rounded-b-lg gap-3">
            {{ $footer }}
        </div>
    @endif

</x-modal>