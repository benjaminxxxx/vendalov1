<?php

namespace App\Services\Producto;

use App\Models\Producto;
use App\Models\Salida;
use App\Models\Venta;
use App\Models\VentaDetalle;
use App\Models\VentaMetodo;
use DB;
use Illuminate\Support\Carbon;

class VentaServicio
{
    public function procesarVentaConfirmada($detalle, $pagos, $total, $vuelto)
    {
        return DB::transaction(function () use ($detalle, $pagos, $total, $vuelto) {

            $sucursalId = session('sucursal_id');

            // 1. Registrar la venta
            $venta = Venta::create([
                'cliente_id' => null,
                'user_id' => auth()->id(),
                'sucursal_id' => $sucursalId,
                'fecha_venta' => now(),
                'total' => $total,
                'estado' => 'pagado',
            ]);

            // 2. Registrar los detalles y las salidas
            foreach ($detalle as $item) {

                $producto = Producto::findOrFail($item['id']);

                // 2.1 Detalle de venta
                VentaDetalle::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $producto->id,
                    'precio_venta_final' => $item['precio_final'],
                ]);

                // 2.2 Calcular costos
                $costoCompra = $producto->precio_compra ?? 0;
                $costoExtra = $producto->costo_extra ?? 0;
                $ingreso = $item['precio_final'];

                $margen = $ingreso - ($costoCompra + $costoExtra);

                // 2.3 Registrar salida
                Salida::create([
                    'producto_id' => $producto->id,
                    'venta_id' => $venta->id,
                    'tipo' => 'venta',
                    'estado_final' => 'vendido',

                    'descripcion' => $this->generarSnapshot($producto),

                    'costo_compra' => $costoCompra,
                    'costo_extra' => $costoExtra,
                    'ingreso' => $ingreso,
                    'margen' => $margen,

                    'fecha_salida' => now(),
                ]);

                // 2.4 Marcar producto como vendido
                $producto->update([
                    'estado' => 'vendido',
                ]);
            }

            // 3. Métodos de pago
            foreach ($pagos as $pago) {
                VentaMetodo::create([
                    'venta_id' => $venta->id,
                    'codigo' => $pago['tipo'],
                    'monto' => $pago['monto'],
                ]);
            }

            return $venta;
        });
    }


    private function generarSnapshot($producto)
    {
        return implode(' | ', [
            $producto->descripcion,
            $producto->marca,
            $producto->modelo,
            $producto->talla,
            $producto->color,
            "Precio venta: " . $producto->precio_venta,
        ]);
    }
}