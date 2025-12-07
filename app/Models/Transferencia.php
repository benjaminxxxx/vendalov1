<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transferencia extends Model
{
    protected $table = 'transferencias';
    protected $fillable = [
        'cuenta_origen',
        'cuenta_destino',
        'monto',
        'fecha',
        'estado',
    ];
}
