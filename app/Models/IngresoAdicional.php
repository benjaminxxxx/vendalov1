<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IngresoAdicional extends Model
{
    protected $table = 'ingresos_adicionales';
    protected $fillable = [
        'descripcion',
        'monto',
        'fecha',
    ];
}
