{{-- Filtro de productos --}}
<x-flex>

    {{-- Categoría --}}
    <div>
        <flux:label for="categoria">Categoría</flux:label>
        <flux:select id="categoria" wire:model.live="filtros.categoria" placeholder="Todas" wire:change="filtrar">
            <flux:select.option value="">Todas</flux:select.option>
            @foreach ($productosCategorias as $cat)
                <flux:select.option value="{{ $cat }}">{{ ucfirst($cat) }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    {{-- Tipo de prenda --}}
    <div>
        <flux:label for="tipo_producto">Tipo de prenda</flux:label>
        <flux:select id="tipo_producto" wire:model.live="filtros.tipo" placeholder="Todos" wire:change="filtrar">
            <flux:select.option value="">Todos</flux:select.option>
            @foreach ($productosTipos as $tipo)
                <flux:select.option value="{{ $tipo }}">{{ ucfirst($tipo) }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    {{-- Modo --}}
    <div>
        <flux:label for="modo">Modo</flux:label>
        <flux:select id="modo" wire:model.live="filtros.condicion" placeholder="Todos" wire:change="filtrar">
            <flux:select.option value="">Todos</flux:select.option>
            <flux:select.option value="venta">Venta</flux:select.option>
            <flux:select.option value="alquiler">Alquiler</flux:select.option>
        </flux:select>
    </div>

    {{-- Estado --}}
    <div>
        <flux:label for="estado">Estado</flux:label>
        <flux:select id="estado" wire:model.live="filtros.estado" placeholder="Todos" wire:change="filtrar">
            <flux:select.option value="">Todos</flux:select.option>
            @foreach ($productosEstados as $estado)
                <flux:select.option value="{{ $estado }}">{{ ucfirst($estado) }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    {{-- Color --}}
    <div>
        <flux:label for="color">Color</flux:label>
        <flux:select id="color" wire:model.live="filtros.color" placeholder="Todos" wire:change="filtrar">
            <flux:select.option value="">Todos</flux:select.option>
            @foreach ($productosColores as $color)
                <flux:select.option value="{{ $color }}">{{ ucfirst($color) }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    {{-- Talla --}}
    <div>
        <flux:label for="talla">Talla</flux:label>
        <flux:select id="talla" wire:model.live="filtros.talla" placeholder="Todas" wire:change="filtrar">
            <flux:select.option value="">Todas</flux:select.option>
            @foreach ($productosTallas as $talla)
                <flux:select.option value="{{ $talla }}">{{ $talla }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    {{-- Marca --}}
    @if(!empty($marcas))
        <div>
            <flux:label for="marca">Marca</flux:label>
            <flux:select id="marca" wire:model.live="filtros.marca" placeholder="Todas" wire:change="filtrar">
                <flux:select.option value="">Todas</flux:select.option>
                @foreach ($marcas as $marca)
                    <flux:select.option value="{{ $marca }}">{{ ucfirst($marca) }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>
    @endif

</x-flex>
