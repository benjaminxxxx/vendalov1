<?php

namespace App\Livewire\Ventas;

use App\Models\Producto;
use App\Services\Producto\VentaServicio;
use App\Traits\LivewireAlert;
use App\Traits\RequiereSucursalTrait;
use Livewire\Component;

class VenderComponent extends Component
{
    use LivewireAlert, RequiereSucursalTrait;
    public $productos = [];
    public $carrito = [];
    public $mostrarResumenVenta = false;
    protected $listeners = ['procesarVentaConfirmada'];
    protected function sucursalSeleccionado(){
       $this->cargarProductos();
    }
    public function mount(){
        $this->cargarProductos();
    }
    public function cargarProductos(){
        $session = session('sucursal_id');
        if (!$session) {
            return;
        }
        try {
            
            $this->productos = Producto::get()->toArray();
        } catch (\Throwable $th) {
            $this->alert('error',$th->getMessage());
        }
    }
    public function procesarVentaConfirmada($detalle,$pagos,$total,$vuelto){
        
        try {
            app(VentaServicio::class)->procesarVentaConfirmada($detalle,$pagos,$total,$vuelto);
            $this->toast('success','Venta Realizada Exitosamente.');
            $this->dispatch('limpiarCarrito');
            $this->mostrarResumenVenta = false;
        } catch (\Throwable $th) {
            $this->toast('error',$th->getMessage());
        }
    }
    public function render()
    {
        return view('livewire.ventas.vender-component');
    }
}

