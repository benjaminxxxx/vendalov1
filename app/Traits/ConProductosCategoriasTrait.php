<?php

namespace App\Traits;

use App\Models\ProductoCategoria;

trait ConProductosCategoriasTrait
{
    public $productosCategorias = [];
    public function obtenerProductosCategorias()
    {
        $this->productosCategorias = ProductoCategoria::orderBy('nombre')
        ->get()
        ->pluck('nombre')
        ->toArray();
    }
}