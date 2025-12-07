<flux:modal wire:model="mostrarSeleccionarSucursal" focusable class="max-w-lg">
    <form wire:submit.prevent="confirmarSucursal" class="space-y-6">

        <div>
            <flux:heading size="lg">Seleccionar Sucursal</flux:heading>
            <p class="text-sm text-gray-500 mt-1">
                Elige la sucursal donde se realizará la venta o las operaciones actuales.
            </p>
        </div>

        {{-- LISTA DE SUCURSALES COMO RADIOS --}}
        <flux:fieldset>
            <flux:legend>Sucursales disponibles</flux:legend>

            <flux:radio.group wire:model="sucursalSeleccionada">

                @foreach ($sucursalesDisponibles as $suc)
                    <flux:radio
                        value="{{ $suc->id }}"
                        label="{{ $suc->nombre }}"
                        description="{{ $suc->direccion ?? 'Sin dirección registrada' }}"
                    />
                @endforeach

            </flux:radio.group>
        </flux:fieldset>

        <div class="flex justify-end space-x-2 rtl:space-x-reverse">
            <flux:modal.close>
                <flux:button variant="filled">
                    Cerrar
                </flux:button>
            </flux:modal.close>

            <flux:button type="submit">
                Confirmar Selección
            </flux:button>
        </div>

    </form>
</flux:modal>
