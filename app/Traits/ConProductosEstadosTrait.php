<?php

namespace App\Traits;

use App\Models\ProductoEstado;

trait ConProductosEstadosTrait
{
    public $productosEstados = [];

    public function obtenerProductosEstados()
    {
        $this->productosEstados = ProductoEstado::orderBy('nombre')
            ->get()
            ->pluck('nombre')
            ->toArray();
    }
}
