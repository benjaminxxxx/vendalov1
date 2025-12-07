<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VentaAdelanto extends Model
{
    protected $table = 'ventas_adelantos';
    protected $fillable = [
        'venta_id',
        'monto',
        'fecha',
    ];
}
