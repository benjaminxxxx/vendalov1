<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductoColor extends Model
{
    protected $table = 'producto_colores';

    protected $fillable = [
        'nombre',
    ];
}
