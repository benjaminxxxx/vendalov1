<div class="space-y-4">

    {{-- INPUT DE BÚSQUEDA --}}
    <div class="flex items-justify gap-5">
        <flux:input icon="magnifying-glass" placeholder="Buscar productos..." x-model="busqueda" />
        <flux:button wire:click="cambiarSucursal">
            Cambiar Sucursal
        </flux:button>
    </div>

    {{-- CHECKBOXES DE FILTRO --}}
    <div class="flex gap-4 *:gap-x-2 flex-wrap text-sm">

        <flux:checkbox value="incluir_eliminados" label="Eliminados" x-model="filtros.incluirEliminados" />

        <flux:checkbox value="incluir_vendidos" label="Vendidos" x-model="filtros.incluirVendidos" />

        <flux:checkbox value="incluir_alquilados" label="Alquilados" x-model="filtros.incluirAlquilados" />

        <flux:checkbox value="incluir_baja" label="Dados de baja" x-model="filtros.incluirBaja" />

    </div>
</div>