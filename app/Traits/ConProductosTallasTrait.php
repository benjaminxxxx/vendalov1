<?php

namespace App\Traits;

use App\Models\ProductoTalla;

trait ConProductosTallasTrait
{
    public $productosTallas = [];

    public function obtenerProductosTallas()
    {
        $this->productosTallas = ProductoTalla::orderBy('nombre')
            ->get()
            ->pluck('nombre')
            ->toArray();
    }
}
