<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VentaController extends Controller
{
    public function vender(){
        return view('livewire.ventas.vender');
    }
}
