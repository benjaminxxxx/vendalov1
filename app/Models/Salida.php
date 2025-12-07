<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salida extends Model
{
    protected $table = 'salidas';

    protected $fillable = [
        'sucursal_id',
        'producto_id',
        'venta_id',
        'tipo',
        'estado_final',
        'descripcion',
        'costo_compra',
        'costo_extra',
        'ingreso',
        'margen',
        'fecha_salida',
    ];

    /* =======================
        RELACIONES
    ======================= */

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    public function venta()
    {
        return $this->belongsTo(Venta::class);
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class);
    }
}
