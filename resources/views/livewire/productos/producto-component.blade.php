<x-card class="">

    {{-- Header --}}
    <div class="flex justify-between items-start mb-6">
        <div>
            <flux:heading size="xl">Administración de Productos</flux:heading>
            <flux:subheading>
                Gestiona tu inventario de ropa elegante
            </flux:subheading>
        </div>

        <div>
            <flux:button @click="$wire.dispatch('nuevoProducto')" icon="plus">
                Nuevo Producto
            </flux:button>
        </div>
    </div>

    {{-- Filtros --}}
    @include('livewire.productos.partials.filtros')

    {{-- Tabla de productos --}}
    @include('livewire.productos.partials.tabla-productos')

    {{-- Modal CRUD --}}
    @include('livewire.productos.partials.modal-producto')

    <x-loading wire:loading />

</x-card>
