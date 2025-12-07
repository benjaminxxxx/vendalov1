<div x-data="modalGaleria(@js($biblioteca), @js($papelera))">
    <x-dialog-modal wire:model.live="mostrarGaleria" id="modalGaleria" maxWidth="complete"
        x-on:click.self="$wire.set('mostrarGaleria', false)">

        <x-slot name="title">

            <flux:heading size="lg">Biblioteca de Medios</flux:heading>
        </x-slot>

        <x-slot name="content">
            <div class="flex h-full">
                <div class="flex-1 p-2 md:p-4">

                    <div class="border-b border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-700">
                        <nav class="flex space-x-6 px-2" aria-label="Tabs">

                            <!-- TAB: Cargar Archivos -->
                            <button type="button" wire:click="$set('tabActivo', 'cargar')"
                                class="relative py-3 px-2 text-sm font-medium transition-colors duration-150" :class="{
                'text-blue-600 dark:text-blue-400': $wire.tabActivo === 'cargar',
                'text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-white': $wire.tabActivo !== 'cargar'
            }">
                                Cargar Archivos

                                <!-- Línea inferior (indicador) -->
                                <span
                                    class="absolute inset-x-0 -bottom-px h-0.5 bg-blue-600 dark:bg-blue-400 transition-opacity duration-200"
                                    :class="{ 'opacity-100': $wire.tabActivo === 'cargar', 'opacity-0': $wire.tabActivo !== 'cargar' }"></span>
                            </button>

                            <!-- TAB: Galería -->
                            <button type="button" wire:click="$set('tabActivo', 'galeria')"
                                class="relative py-3 px-2 text-sm font-medium transition-colors duration-150" :class="{
                'text-blue-600 dark:text-blue-400': $wire.tabActivo === 'galeria',
                'text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-white': $wire.tabActivo !== 'galeria'
            }">
                                Galería

                                <!-- Badge -->
                                <span x-show="$wire.biblioteca.length > 0" class="ml-2 inline-flex items-center rounded-full bg-blue-100 dark:bg-blue-900 px-2 py-0.5 
                       text-xs font-semibold text-blue-800 dark:text-blue-200" x-text="$wire.biblioteca.length">
                                </span>

                                <span
                                    class="absolute inset-x-0 -bottom-px h-0.5 bg-blue-600 dark:bg-blue-400 transition-opacity duration-200"
                                    :class="{ 'opacity-100': $wire.tabActivo === 'galeria', 'opacity-0': $wire.tabActivo !== 'galeria' }"></span>
                            </button>

                            <!-- TAB: Papelera -->
                            <button type="button" wire:click="$set('tabActivo', 'papelera')"
                                class="relative py-3 px-2 text-sm font-medium transition-colors duration-150" :class="{
                'text-blue-600 dark:text-blue-400': $wire.tabActivo === 'papelera',
                'text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-white': $wire.tabActivo !== 'papelera'
            }">
                                Eliminadas

                                <!-- Badge -->
                                <span x-show="$wire.papelera.length > 0" class="ml-2 inline-flex items-center rounded-full bg-red-100 dark:bg-red-800 px-2 py-0.5 
                       text-xs font-semibold text-red-700 dark:text-red-200" x-text="$wire.papelera.length">
                                </span>

                                <span
                                    class="absolute inset-x-0 -bottom-px h-0.5 bg-blue-600 dark:bg-blue-400 transition-opacity duration-200"
                                    :class="{ 'opacity-100': $wire.tabActivo === 'papelera', 'opacity-0': $wire.tabActivo !== 'papelera' }"></span>
                            </button>

                        </nav>
                    </div>


                    <div class="pt-4 overflow-hidden">

                        <div x-show="$wire.tabActivo === 'cargar'" class="h-full">
                            <div
                                class="h-full flex flex-col justify-center items-center border-2 border-dashed border-gray-300 rounded-lg p-6 hover:border-blue-400 transition duration-300">
                                <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v8">
                                    </path>
                                </svg>
                                <p class="mt-4 text-lg text-gray-600">Arrastra y suelta o</p>
                                <label for="file-upload"
                                    class="cursor-pointer font-medium text-blue-600 hover:text-blue-500">
                                    selecciona archivos
                                    <input id="file-upload" type="file" wire:model="imagenes" multiple class="sr-only">
                                </label>

                                <div wire:loading wire:target="imagenes" class="mt-4 text-sm text-blue-500">
                                    Subiendo... Por favor espera.
                                </div>

                                @if (count($imagenes) > 0)
                                    <div class="mt-4 text-sm text-gray-500">
                                        {{ count($imagenes) }} archivo(s) seleccionado(s) listos para subir.
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div x-show="$wire.tabActivo === 'galeria'" class="h-full p-2 md:p-4">

                            <flux:input wire:model.live.debounce.300ms="busqueda" icon="magnifying-glass"
                                placeholder="Buscar por nombre, descripción o tags..." />
                            <div class="text-sm text-gray-500 pt-2">
                                <span x-text="filtradasLista.length"></span> imágenes encontradas.
                            </div>

                            <div class="w-2/4 overflow-y-auto max-h-full grid grid-cols-4 gap-4 p-1">
                                <template x-for="img in filtradasLista" :key="img.id">
                                    <div class="relative group rounded-lg overflow-hidden border transition-all duration-200 cursor-pointer bg-white shadow-sm hover:shadow-md"
                                        :class="seleccion.some(i => i.id === img.id)
            ? 'ring-2 ring-blue-500 border-blue-500'
            : 'border-gray-300'" @click="toggleSeleccion(img); $wire.guardarPropiedadesImagen(img)"
                                        style="aspect-ratio: 3 / 4;" <!-- proporción vertical -->
                                        >

                                        <!-- Imagen -->
                                        <img :src="img.url"
                                            class="w-full h-full object-cover object-center transition-opacity duration-200"
                                            :class="seleccion.some(i => i.id === img.id) ? 'opacity-90' : ''">

                                        <!-- Tira inferior con nombre -->
                                        <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/60 to-black/0 text-white 
                   text-xs px-2 py-1 truncate transition-opacity duration-200">
                                            <span x-text="img.nombre"></span>
                                        </div>

                                        <!-- Check estilo WordPress -->
                                        <div class="absolute top-2 right-2 w-6 h-6 rounded-full bg-blue-600 text-white flex items-center 
                   justify-center shadow-md transition-all duration-200 pointer-events-none" :class="seleccion.some(i => i.id === img.id)
                ? 'opacity-100 scale-100'
                : 'opacity-0 scale-75'">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                    d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </div>

                                    </div>
                                </template>

                                <p x-show="filtradasLista.length === 0"
                                    class="col-span-4 text-center text-gray-500 py-10">
                                    No se encontraron imágenes en la galería.
                                </p>
                            </div>
                        </div>

                        <div x-show="$wire.tabActivo === 'papelera'" class="h-full">
                            <div class="grid grid-cols-6 gap-4 overflow-y-auto max-h-full p-1">
                                <template x-for="img in $wire.papelera" :key="img.id">
                                    <div
                                        class="border rounded-lg overflow-hidden relative group opacity-60 hover:opacity-100 transition duration-200">
                                        <img :src="img.url"
                                            class="w-full h-24 object-cover object-center filter grayscale">

                                        <div
                                            class="absolute inset-0 bg-black bg-opacity-40 flex flex-col justify-center items-center text-white p-2">
                                            <p class="text-xs font-semibold truncate w-full text-center"
                                                x-text="img.nombre"></p>

                                            <div class="mt-2 flex space-x-2">
                                                <button @click="$wire.restaurarImagen(img.id)" type="button"
                                                    title="Restaurar"
                                                    class="text-green-400 hover:text-green-300 transition duration-150">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2.11M15 15h3m-6 3h.01">
                                                        </path>
                                                    </svg>
                                                </button>
                                                <button
                                                    @click="if(confirm('¿Estás seguro de ELIMINAR ESTA IMAGEN PERMANENTEMENTE? Esta acción no se puede deshacer.')) $wire.eliminarPermanentemente(img.id)"
                                                    type="button" title="Eliminar Permanentemente"
                                                    class="text-red-400 hover:text-red-300 transition duration-150">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                        </path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                                <p x-show="$wire.papelera.length === 0"
                                    class="col-span-6 text-center text-gray-500 py-10">
                                    La papelera está vacía.
                                </p>
                            </div>
                        </div>

                    </div>

                </div>
                <div class="w-[18rem] bg-gray-700 p-2 md:p-4">
                    <template x-if="seleccion.length === 1">
                        <div x-effect="$wire.guardarPropiedadesImagen(seleccion[0])">
                            <flux:heading size="lg">Detalles del Archivo</flux:heading>
                            <img :src="seleccion[0].url"
                                class="w-full h-40 object-contain rounded mb-4 border border-gray-200 p-1 bg-white">

                            <div class="space-y-3">

                                <flux:input label="Nombre" x-model.debounce.500ms="seleccion[0].nombre"
                                    class="w-full" />

                                <flux:textarea label="Descripción" rows="3"
                                    x-model.debounce.500ms="seleccion[0].descripcion" class="w-full" />

                                <flux:input label="Tags (Separados por coma)" placeholder="tag1, tag2..."
                                    x-model.debounce.500ms="seleccion[0].tags" class="w-full" />

                            </div>

                            <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-500 space-y-2">
                                <flux:button type="button">
                                    Guardar
                                </flux:button>
                                <flux:button type="button" variant="danger"
                                    @click="$wire.moverAPapelera(seleccion[0].id); seleccion = []">
                                    Mover a la Papelera
                                </flux:button>
                            </div>
                        </div>
                    </template>

                    <template x-if="seleccion.length > 1">
                        <div class="p-4 bg-blue-50 rounded-lg">
                            <p class="text-sm font-medium text-blue-800"><strong x-text="seleccion.length"></strong>
                                archivos seleccionados.</p>
                            <p class="text-xs text-blue-700 mt-1">Inserta múltiples elementos o deselecciona
                                para editar individualmente.</p>
                        </div>
                    </template>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <flux:button type="button" @click="$wire.set('mostrarGaleria', false)">
                Cancelar
            </flux:button>

            <flux:button variant="primary" type="button" x-show="$wire.tabActivo === 'galeria' && seleccion.length > 0"
                @click="$wire.insertarSeleccionadasDesdeGaleria(seleccion);">
                Insertar <span x-text="seleccion.length > 0 ? '(' + seleccion.length + ')' : ''"
                    class="ml-1 font-bold"></span> Seleccionada(s)
            </flux:button>
        </x-slot>

    </x-dialog-modal>
</div>

@script
<script>
    Alpine.data('modalGaleria', (bibliotecaInicial, papeleraInicial) => ({
        biblioteca: bibliotecaInicial,
        papelera: papeleraInicial, // No se usa para selección, solo para visualización
        seleccion: [],

        // Inicialización y Listeners
        init() {
            // Escuchar Livewire: recargarGaleria (solo recarga la 'biblioteca', no la papelera)
            Livewire.on('recargarGaleria', (data) => {
                this.recargar(data[0]);
            });
        },

        // Recarga completa
        recargar(data) {
            this.biblioteca = data;
            // No resetear 'seleccion' si solo hay un cambio menor (ej: edición), pero sí si la galería se abre.
            // Para la búsqueda se necesita filtrar el array local
        },

        // Alternar selección de una imagen
        toggleSeleccion(img) {
            const index = this.seleccion.findIndex(i => i.id === img.id);
            if (index > -1) {
                this.seleccion.splice(index, 1); // Deseleccionar
            } else {
                this.seleccion.push(img); // Seleccionar
            }
        },

        // GETTER filtrado dinámico (usa $wire.busqueda)
        get filtradasLista() {
            // La lógica de filtrado se ha movido al componente Livewire (updatedBusqueda)
            // Aquí solo usamos el array $wire.biblioteca que ya viene filtrado
            return this.biblioteca;
        }

    }));
</script>
@endscript