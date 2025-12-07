<div x-data="CarritoVenta" x-show="carrito?.length > 0" class="p-4 space-y-4">

    <!-- Título -->
    <h2 class="text-lg font-bold text-gray-800 dark:text-white">Carrito de venta</h2>

    <!-- LISTA DEL CARRITO -->
    <template x-for="(item, index) in carrito" :key="index">
        <div class="flex items-center gap-3 p-3 bg-white dark:bg-gray-900 rounded-xl shadow">

            <!-- Imagen -->
            <img :src="item.foto_principal ?? '/img/sin-imagen.png'" class="w-16 h-16 rounded-lg object-cover">

            <!-- Info -->
            <div class="flex-1">
                <p class="font-semibold text-gray-900 dark:text-gray-100" x-text="item.descripcion"></p>

                <!-- Precio editable -->
                <flux:input size="sm" type="number" class="mt-1" x-model="item.precio_final" />

                <!-- Precio sugerido -->
                <p class="text-xs text-gray-600 mt-1 dark:text-gray-300">
                    Precio base:
                    <span class="font-semibold text-gray-800 dark:text-gray-200"
                        x-text="`S/ ${item.precio_venta}`"></span>
                </p>
            </div>

            <!-- Quitar -->
            <flux:button @click="quitarDelCarrito(index)" variant="danger" icon="trash">
            </flux:button>
        </div>
    </template>


    <!-- TOTAL -->
    <div class="p-3 rounded-xl bg-gray-100 dark:bg-gray-700">
        <p class="text-sm text-gray-700 dark:text-gray-300">Total productos</p>
        <p class="text-2xl font-bold text-gray-900 dark:text-white" x-text="`S/ ${totalCarrito}`"></p>
    </div>


    <!-- MÉTODOS DE PAGO -->
    <div class="space-y-3">

        <h3 class="text-md font-semibold text-gray-800 dark:text-gray-200">
            Métodos de pago
        </h3>

        <!-- Lista de métodos de pago -->
        <template x-for="(pago, indexPago) in pagos" :key="indexPago">

            <flux:input.group class="w-full">

                <!-- SELECT del método de pago -->
                <flux:select class="max-w-fit" x-model="pago.tipo">

                    <template x-for="(label, key) in tiposPago" :key="key">
                        <flux:select.option x-bind:value="key" x-text="label"></flux:select.option>
                    </template>
                </flux:select>

                <!-- MONTO -->
                <flux:input type="number" x-model="pago.monto" placeholder="0.00" />

                <!-- ELIMINAR -->
                <flux:button icon="trash" variant="danger" class="px-3" @click="eliminarPago(indexPago)" />
            </flux:input.group>

        </template>
        <x-flex class="w-full justify-end">
            <!-- Botón agregar método -->
            <flux:button icon="plus" size="sm" variant="primary" @click="agregarPago()">
                Añadir Método de Pago
            </flux:button>
        </x-flex>


    </div>



    <!-- RESUMEN -->
    <div class="p-3 rounded-xl bg-gray-100 dark:bg-gray-700 space-y-1">
        <p class="flex justify-between text-gray-800 dark:text-gray-200">
            <span>Total Pagado:</span>
            <span class="font-semibold" x-text="`S/ ${totalPagado}`"></span>
        </p>

        <p class="flex justify-between text-gray-800 dark:text-gray-200">
            <span>Vuelto:</span>
            <span class="font-semibold" x-text="`S/ ${vuelto}`"></span>
        </p>
    </div>


    <!-- BOTÓN FINAL -->
    <flux:button variant="primary" class="w-full" @click="procesarVenta()">
        Procesar Venta
    </flux:button>

</div>