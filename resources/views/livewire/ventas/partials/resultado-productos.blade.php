<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">

    <template x-for="producto in productosFiltrados" :key="producto.id">
        <div class="relative bg-white dark:bg-gray-800 rounded-lg shadow-lg hover:shadow-lg transition">

            {{-- Cintas según estado --}}
            <template x-if="producto.estado === 'vendido'">
                <div class="absolute top-2 left-2 bg-red-600 text-white text-xs px-2 py-1 rounded-full">
                    Vendido
                </div>
            </template>

            <template x-if="producto.estado === 'alquilado'">
                <div class="absolute top-2 left-2 bg-yellow-500 text-white text-xs px-2 py-1 rounded-full">
                    Alquilado
                </div>
            </template>

            <template x-if="producto.estado === 'agotado'">
                <div class="absolute top-2 left-2 bg-gray-500 text-white text-xs px-2 py-1 rounded-full">
                    Agotado
                </div>
            </template>

            {{-- Imagen --}}
            <div
                class="w-full h-50 bg-gray-200 dark:bg-gray-700 rounded-lg overflow-hidden flex items-center justify-center">
                <img :src="producto.foto_principal ?? '/images/no-image.png'" alt="" class="object-cover w-full h-full">
            </div>

            <div class="p-2 md:p-4">

                {{-- Nombre --}}
                <flux:heading size="sm" class="mt-2" x-text="producto.descripcion"></flux:heading>

                {{-- Etiquetas principales --}}
                <div class="mt-2 flex flex-wrap gap-1">
                    {{-- Género --}}
                    <template x-if="producto.genero">
                        <flux:badge variant="subtle" size="sm" class="bg-blue-100 text-blue-700" x-text="producto.genero"></flux:badge>
                    </template>

                    {{-- Condición física --}}
                    <template x-if="producto.condicion_fisica">
                        <flux:badge size="sm" x-text="producto.condicion_fisica">
                        </flux:badge>
                    </template>

                    {{-- Estado (disponible, vendido, alquilado, baja) --}}
                    <template x-if="producto.estado">
                        <flux:badge size="sm" x-text="producto.estado">
                        </flux:badge>
                    </template>
                </div>

                {{-- Propiedades adicionales --}}
                <div class="mt-3 space-y-1 text-xs text-gray-700 dark:text-gray-300">

                    <template x-if="producto.marca">
                        <p><strong>Marca:</strong> <span x-text="producto.marca"></span></p>
                    </template>

                    <template x-if="producto.material">
                        <p><strong>Material:</strong> <span x-text="producto.material"></span></p>
                    </template>

                    <template x-if="producto.color">
                        <p><strong>Color principal:</strong> <span x-text="producto.color"></span></p>
                    </template>

                    <template x-if="producto.color_secundario">
                        <p><strong>Color secundario:</strong> <span x-text="producto.color_secundario"></span></p>
                    </template>

                    <template x-if="producto.talla">
                        <p><strong>Talla:</strong> <span x-text="producto.talla"></span></p>
                    </template>

                    <template x-if="!producto.talla">
                        <p><strong>Talla:</strong> <span class="text-gray-500">Sin talla</span></p>
                    </template>

                    <template x-if="producto.talla_numero">
                        <p><strong>Número:</strong> <span x-text="producto.talla_numero"></span></p>
                    </template>

                    <template x-if="producto.motivo_baja">
                        <p><strong>Motivo de baja:</strong> <span x-text="producto.motivo_baja"></span></p>
                    </template>

                    <template x-if="producto.notas_internas">
                        <p><strong>Notas internas:</strong> <span x-text="producto.notas_internas"></span></p>
                    </template>

                    {{-- Precios --}}
                    <template x-if="producto.precio_venta">
                        <p class="font-semibold text-green-700">
                            Precio venta: S/ <span x-text="producto.precio_venta"></span>
                        </p>
                    </template>

                    <template x-if="producto.precio_alquiler_sugerido">
                        <p class="font-semibold text-blue-700">
                            Precio alquiler: S/ <span x-text="producto.precio_alquiler_sugerido"></span>
                        </p>
                    </template>

                </div>

                {{-- Botones --}}
                <div class="mt-4 flex gap-2 justify-between">
                    <flux:button variant="primary" size="sm" @click="vender(producto)">Vender</flux:button>
                    <flux:button variant="filled" size="sm" class="w-full">Alquilar</flux:button>
                </div>

            </div>



        </div>
    </template>

</div>