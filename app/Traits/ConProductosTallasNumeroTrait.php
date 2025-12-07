<?php

namespace App\Traits;

use App\Models\ProductoTallaNumero;

trait ConProductosTallasNumeroTrait
{
    public $productosTallasNumero = [];

    public function obtenerProductosTallasNumero()
    {
        $this->productosTallasNumero = ProductoTallaNumero::orderBy('nombre')
            ->get()
            ->pluck('nombre')
            ->toArray();
    }
}
