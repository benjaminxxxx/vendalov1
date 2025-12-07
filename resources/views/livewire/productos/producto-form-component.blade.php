<div x-data="frmProducto">
    <x-dialog-modal wire:model="mostrarFormularioProducto">
        <x-slot name="title">

        </x-slot>
        <x-slot name="content">
            <form wire:submit="guardarProducto" id="frmProducto" class="space-y-4">

                <!-- Tabs -->
                <div x-data="{ tab: 'general' }" class="w-full">

                    <!-- Tab buttons -->
                    <div class="flex border-b mb-4 gap-4">
                        <button type="button" class="pb-2 border-b-2"
                            :class="tab === 'general' ? 'border-blue-600 text-blue-600' : 'border-transparent'"
                            @click="tab = 'general'">
                            General
                        </button>

                        <button type="button" class="pb-2 border-b-2"
                            :class="tab === 'detalles' ? 'border-blue-600 text-blue-600' : 'border-transparent'"
                            @click="tab = 'detalles'">
                            Detalles
                        </button>

                        <button type="button" class="pb-2 border-b-2"
                            :class="tab === 'medidas' ? 'border-blue-600 text-blue-600' : 'border-transparent'"
                            @click="tab = 'medidas'">
                            Medidas
                        </button>

                        <button type="button" class="pb-2 border-b-2"
                            :class="tab === 'condicion' ? 'border-blue-600 text-blue-600' : 'border-transparent'"
                            @click="tab = 'condicion'">
                            Condición
                        </button>

                        <button type="button" class="pb-2 border-b-2"
                            :class="tab === 'imagenes' ? 'border-blue-600 text-blue-600' : 'border-transparent'"
                            @click="tab = 'imagenes'">
                            Imágenes
                        </button>
                    </div>


                    <!-- ===================================================== -->
                    <!-- TAB 1: GENERAL -->
                    <!-- ===================================================== -->
                    <div x-show="tab === 'general'" x-transition>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                            <flux:select id="sucursal" wire:model.live="producto.sucursal_id" label="Sucursal" required>
                                <flux:select.option value="">Seleccionar</flux:select.option>
                                @foreach ($sucursalesDisponibles as $sucursaleDisponible)
                                    <flux:select.option value="{{ $sucursaleDisponible->id }}">
                                        {{ ucfirst($sucursaleDisponible->nombre) }}
                                    </flux:select.option>
                                @endforeach
                            </flux:select>

                            <flux:input label="Descripción" wire:model="producto.descripcion" />
                            <flux:input label="Precio Compra" type="number" wire:model="producto.precio_compra" />
                            <flux:input label="Precio Venta" type="number" wire:model="producto.precio_venta" />
                            <flux:input label="Talla" wire:model="producto.talla" />
                            <flux:input label="Precio Alquiler Sugerido" type="number"
                                wire:model="producto.precio_alquiler_sugerido" />

                        </div>
                    </div>


                    <!-- ===================================================== -->
                    <!-- TAB 2: DETALLES -->
                    <!-- ===================================================== -->
                    <div x-show="tab === 'detalles'" x-transition>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                            <flux:input label="Marca" wire:model="producto.marca" />
                            <flux:input label="Modelo" wire:model="producto.modelo" />

                            <flux:input label="Tipo de Producto" wire:model="producto.tipo_producto" />
                            <flux:input label="Categoría" wire:model="producto.categoria" />

                            <flux:input label="Tag" wire:model="producto.tag" />
                            <flux:input label="Género" wire:model="producto.genero" />

                            <flux:input label="Fecha Compra" type="date" wire:model="producto.fecha_compra" />

                            <flux:select label="Permitir Alquiler" wire:model="producto.permitir_alquiler">
                                <option value="1">Sí</option>
                                <option value="0">No</option>
                            </flux:select>

                            <flux:select label="Permitir Venta" wire:model="producto.permitir_venta">
                                <option value="1">Sí</option>
                                <option value="0">No</option>
                            </flux:select>

                            <flux:select label="Es Estreno" wire:model="producto.es_estreno">
                                <option value="1">Sí</option>
                                <option value="0">No</option>
                            </flux:select>

                            <flux:input label="Código único" wire:model="producto.codigo_unico" />
                            <flux:input label="Material" wire:model="producto.material" />
                            <flux:input label="Color" wire:model="producto.color" />
                            <flux:input label="Color Secundario" wire:model="producto.color_secundario" />

                            <flux:textarea label="Notas internas" wire:model="producto.notas_internas" rows="4" />

                        </div>
                    </div>


                    <!-- ===================================================== -->
                    <!-- TAB 3: MEDIDAS -->
                    <!-- ===================================================== -->
                    <div x-show="tab === 'medidas'" x-transition>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                            <flux:input label="Talla Número" wire:model="producto.talla_numero" />
                            <flux:input label="Altura Taco" wire:model="producto.altura_taco" />
                            <flux:input label="Busto (cm)" type="number" wire:model="producto.busto_cm" />
                            <flux:input label="Cintura (cm)" type="number" wire:model="producto.cintura_cm" />
                            <flux:input label="Cadera (cm)" type="number" wire:model="producto.cadera_cm" />
                            <flux:input label="Hombros (cm)" type="number" wire:model="producto.hombros_cm" />
                            <flux:input label="Largo Total (cm)" type="number" wire:model="producto.largo_total_cm" />

                        </div>
                    </div>

                    <!-- ===================================================== -->
                    <!-- TAB 4: IMÁGENES -->
                    <!-- ===================================================== -->
                    <div x-show="tab === 'imagenes'" x-transition class="space-y-4">

                        <flux:label class="font-semibold">Imágenes del Producto</flux:label>

                        <!-- LISTA DE INPUTS DINÁMICOS -->
                        <template x-for="(img, index) in imagenes" :key="index">
                            <div class="flex items-center gap-2">

                                <!-- INPUT DE RUTA -->
                                <flux:input type="text" x-model="imagenes[index]" placeholder="Ruta de la imagen..." />

                                <!-- BOTÓN PARA ABRIR GALERÍA -->
                                <flux:button type="button" @click="abrirGaleria(index)" variant="filled">
                                    <i class="fa-solid fa-image"></i>
                                </flux:button>

                                <!-- ELIMINAR INPUT -->
                                <flux:button type="button" @click="eliminar(index)" variant="danger">
                                    <i class="fa-solid fa-trash"></i>
                                </flux:button>

                            </div>
                        </template>

                        <!-- BOTÓN PARA AGREGAR NUEVO INPUT -->
                        <flux:button type="button" @click="agregar()" variant="outline">
                            + Agregar imagen
                        </flux:button>

                    </div>

                    <!-- ===================================================== -->
                    <!-- TAB 5: CONDICION -->
                    <!-- ===================================================== -->
                    <div x-show="tab === 'condicion'" x-transition>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                            <!-- CONDICIÓN FÍSICA -->
                            <flux:input label="Condición Física" placeholder="Ej: Buen estado, con detalles..."
                                wire:model="producto.condicion_fisica" />

                            <!-- ESTADO DEL PRODUCTO -->
                            <flux:select label="Estado" wire:model="producto.estado">
                                <option value="">Seleccionar</option>
                                <option value="disponible">Disponible</option>
                                <option value="alquilado">Alquilado</option>
                                <option value="reservado">Reservado</option>
                                <option value="mantenimiento">Mantenimiento</option>
                                <option value="baja">De Baja</option>
                            </flux:select>

                            <!-- UBICACIÓN EN TIENDA -->
                            <flux:input label="Ubicación en Tienda" placeholder="Ej: Rack A3, Estante 2"
                                wire:model="producto.ubicacion_tienda" />

                            <!-- MOTIVO DE BAJA -->
                            <div class="col-span-3">

                                <flux:textarea label="Motivo de Baja" rows="3" wire:model="producto.motivo_baja" />
                            </div>

                            <!-- CONTADOR DE ALQUILERES (readonly) -->
                            <flux:input label="Contador de Alquileres" type="number"
                                wire:model="producto.contador_alquileres" readonly />

                            <!-- ÚLTIMO ALQUILER (readonly) -->
                            <flux:input label="Último Alquiler" type="datetime-local"
                                wire:model="producto.ultimo_alquiler" readonly />

                            <!-- COSTO MANTENIMIENTO ACUMULADO (readonly) -->
                            <flux:input label="Costo Mantenimiento Acumulado" type="number"
                                wire:model="producto.costo_mantenimiento_acumulado" readonly />

                        </div>
                    </div>


                </div>

            </form>
        </x-slot>
        <x-slot name="footer">
            <flux:button variant="filled" @click="$wire.set('mostrarFormularioProducto',false)">
                Cancelar
            </flux:button>
            <flux:button variant="primary" wire:click="guardarProducto">
                Guardar Producto
            </flux:button>
        </x-slot>

    </x-dialog-modal>
</div>
@script

<script>
    Alpine.data('frmProducto', () => ({
        imagenes: @entangle('imagenes'),     // Inicia con un input vacío
        inputActivo: null,  // Para saber a qué input regresar

        agregar() {
            this.imagenes.push('');
        },

        eliminar(index) {
            this.imagenes.splice(index, 1);
        },

        abrirGaleria(index) {
            this.inputActivo = index;
            window.dispatchEvent(new CustomEvent('abrirGaleria')); // Abrir el modal
        },

        // Se ejecuta cuando la galería devuelve imágenes
        init() {
            window.addEventListener('aceptadoDesdeGaleria', (event) => {
                const rutas = event.detail[0];  // array de rutas seleccionadas

                if (rutas.length === 1) {
                    // Si es solo una → rellenar input activo
                    this.imagenes[this.inputActivo] = rutas[0].url;
                } else {
                    // Varias rutas → insertar las que faltan
                    rutas.forEach((ruta, i) => {
                        if (i === 0) {
                            this.imagenes[this.inputActivo] = ruta.url;
                        } else {
                            this.imagenes.push(ruta.url);
                        }
                    });
                }
            });
        }
    }
    ));
</script>
@endscript