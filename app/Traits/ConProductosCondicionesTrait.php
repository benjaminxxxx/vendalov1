<?php

namespace App\Traits;

use App\Models\ProductoCondicion;

trait ConProductosCondicionesTrait
{
    public $productosCondiciones = [];

    public function obtenerProductosCondiciones()
    {
        $this->productosCondiciones = ProductoCondicion::orderBy('nombre')
            ->get()
            ->pluck('nombre')
            ->toArray();
    }
}
