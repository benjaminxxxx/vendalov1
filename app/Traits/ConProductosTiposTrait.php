<?php

namespace App\Traits;

use App\Models\ProductoTipo;

trait ConProductosTiposTrait
{
    public $productosTipos = [];
    public function obtenerProductosTipos()
    {
        $this->productosTipos = ProductoTipo::orderBy('nombre')
        ->get()
        ->pluck('nombre')
        ->toArray();
    }
}