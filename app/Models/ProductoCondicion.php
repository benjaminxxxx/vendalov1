<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductoCondicion extends Model
{
    protected $table = 'producto_condiciones';

    protected $fillable = [
        'nombre',
    ];
}
