<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VentaDetalle extends Model
{
    protected $table = 'venta_detalles';
    protected $fillable = [
        'venta_id',
        'producto_id',
        'precio_venta_final',
    ];
}
