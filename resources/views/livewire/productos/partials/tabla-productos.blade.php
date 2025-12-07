<div class="overflow-x-auto mt-4">
    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
        {{-- CABECERA --}}
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th class="p-4 text-center">
                    N°
                </th>
                <th class="px-6 py-3">Sucursal</th>
                <th class="px-6 py-3 text-center">Imagen</th>
                <th class="px-6 py-3">Descripción</th>
                <th class="px-6 py-3 text-center">Precio Compra</th>
                <th class="px-6 py-3 text-center">Precio Venta</th>
                <th class="px-6 py-3 text-center">Precio Alquiler</th>
                <th class="px-6 py-3 text-center">Talla</th>
                <th class="px-6 py-3 text-center">Fecha Compra</th>
                <th class="px-6 py-3 text-right">Acciones</th>
            </tr>
        </thead>

        {{-- CUERPO --}}
        <tbody>
            @foreach($productos as $indice => $producto)
                <tr class="bg-white border-b hover:bg-gray-50 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-600">

                    <td class="w-4 p-4 text-center">
                        {{ $indice + 1 }}
                    </td>

                    <td class="w-4 p-4">
                        {{ $producto->sucursal->nombre }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        @php
                            $img = $producto->imagenes->first();
                        @endphp

                        @if($img)
                            <img src="{{ $img->url }}" alt="Imagen del producto"
                                class="w-8 h-8 object-cover rounded-lg border m-auto">
                        @else
                            <span class="text-gray-400 text-xs italic">Sin imagen</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-gray-900 dark:text-white font-medium">
                            {{ $producto->descripcion }}
                        </div>

                        @if($producto->es_estreno)
                            <span
                                class="inline-block mt-1 px-2 py-0.5 text-xs rounded bg-gray-200 dark:bg-gray-700 dark:text-gray-100">
                                Estreno
                            </span>
                        @endif
                    </td>

                    {{-- TALLA --}}
                    <td class="px-6 py-4 text-center">
                        S/ {{ number_format($producto->precio_compra, 2) }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        S/ {{ number_format($producto->precio_venta, 2) }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        S/ {{ number_format($producto->precio_alquiler, 2) }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        {{ $producto->talla }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        {{ $producto->fecha_compra }}
                    </td>

                    {{-- ACCIONES --}}
                    <td class="px-6 py-4 text-right">
                        <flux:dropdown>
                            <flux:button variant="subtle" icon="ellipsis-horizontal" size="sm" />
                            <flux:menu>
                                <flux:menu.item icon="pencil-square" @click="$wire.dispatch('editarProducto',{productoId:{{ $producto->id }}})">Editar</flux:menu.item>
                                <flux:menu.separator />
                                <flux:menu.item variant="danger" icon="trash"
                                    wire:click="eliminarProducto({{ $producto->id }})">Eliminar</flux:menu.item>
                            </flux:menu>
                        </flux:dropdown>
                    </td>

                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- PAGINACIÓN --}}
    <div class="mt-4">
        {{ $productos->links() }}
    </div>
</div>