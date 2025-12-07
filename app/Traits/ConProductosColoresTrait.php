<?php

namespace App\Traits;

use App\Models\ProductoColor;

trait ConProductosColoresTrait
{
    public $productosColores = [];

    public function obtenerProductosColores()
    {
        $this->productosColores = ProductoColor::orderBy('nombre')
            ->get()
            ->pluck('nombre')
            ->toArray();
    }
}
