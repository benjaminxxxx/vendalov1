{{-- resources/views/livewire/ventas/partials/modal-confirmar-venta.blade.php --}}

<x-dialog-modal wire:model="mostrarResumenVenta">
    <x-slot name="title">
        <flux:heading size="lg">Confirmar Venta</flux:heading>
        <p class="text-sm text-gray-500 mt-1">
            Revisa el detalle de la venta antes de confirmarla.
        </p>
    </x-slot>

    <x-slot name="content">
        {{-- RESUMEN DE PRODUCTOS --}}
        <flux:fieldset>
            <flux:legend>Productos en el carrito</flux:legend>

            <div class="space-y-3">

                <template x-for="item in carrito" :key="item.id">

                    <div class="flex gap-3 p-3 rounded-xl bg-white dark:bg-gray-900 shadow">

                        {{-- Imagen --}}
                        <img :src="item.foto_principal ?? '/img/sin-imagen.png'"
                            class="w-14 h-14 rounded-lg object-cover">

                        <div class="flex-1">
                            <p class="font-semibold text-gray-900 dark:text-gray-100" x-text="item.descripcion"></p>

                            <p class="text-sm text-gray-600 mt-1 dark:text-gray-300">
                                Precio final:
                                <span class="font-bold text-gray-800 dark:text-gray-200"
                                    x-text="`S/ ${item.precio_final}`"></span>
                            </p>
                        </div>

                    </div>

                </template>

            </div>
        </flux:fieldset>


        {{-- RESUMEN DE PAGOS --}}
        <flux:fieldset>
            <flux:legend>Métodos de Pago</flux:legend>

            <div class="space-y-2">

                <template x-for="(pago, idx) in pagos" :key="idx">

                    <div class="flex justify-between items-center p-3 bg-white dark:bg-gray-900 rounded-xl shadow">

                        <div class="flex items-center gap-2">
                            <flux:badge color="gray" x-text="tiposPago[pago.tipo]"></flux:badge>
                        </div>

                        <span class="font-semibold text-gray-800 dark:text-gray-100"
                            x-text="`S/ ${Number(pago.monto).toFixed(2)}`"></span>

                    </div>

                </template>

            </div>

        </flux:fieldset>

        {{-- TOTALES --}}
        <div class="bg-gray-100 dark:bg-gray-800 p-4 rounded-xl space-y-2">

            <div class="flex justify-between">
                <span class="text-gray-600 dark:text-gray-300">Total productos:</span>
                <span class="font-semibold text-gray-900 dark:text-gray-100"
                    x-text="`S/ ${totalCarrito}`"></span>
            </div>

            <div class="flex justify-between">
                <span class="text-gray-600 dark:text-gray-300">Total pagado:</span>
                <span class="font-semibold text-gray-900 dark:text-gray-100"
                    x-text="`S/ ${totalPagado}`"></span>
            </div>

            <div class="flex justify-between text-lg font-bold">
                <span class="text-gray-800 dark:text-gray-100">Vuelto:</span>
                <span class="text-gray-900 dark:text-white"
                    x-text="`S/ ${vuelto}`"></span>
            </div>

        </div>
    </x-slot>

    <x-slot name="footer">
        <flux:button variant="filled" @click="$wire.set('mostrarResumenVenta',false)">
            Cancelar
        </flux:button>
        <flux:button variant="primary" @click="confirmarVenta()">
            Confirmar Venta
        </flux:button>
    </x-slot>

</x-dialog-modal>