<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlquilerPago extends Model
{
    protected $table = 'alquiler_pagos';
    protected $fillable = [
        'alquiler_id',
        'monto',
        'metodo_pago',
        'fecha_pago',
    ];
    public function alquiler()
    {
        return $this->belongsTo(Alquiler::class);
    }
}
