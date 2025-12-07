<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VentaMetodo extends Model
{
    protected $table = 'venta_metodos';

    protected $fillable = [
        'venta_id',
        'codigo',
        'monto',
    ];

    public function venta()
    {
        return $this->belongsTo(Venta::class);
    }
}
