<?php

namespace App\Livewire\Productos;

use App\Models\Producto;
use App\Services\Producto\ProductoServicio;
use App\Traits\ConProductosCategoriasTrait;
use App\Traits\ConProductosColoresTrait;
use App\Traits\ConProductosCondicionesTrait;
use App\Traits\ConProductosEstadosTrait;
use App\Traits\ConProductosTallasNumeroTrait;
use App\Traits\ConProductosTallasTrait;
use App\Traits\ConProductosTiposTrait;
use App\Traits\LivewireAlert;
use Livewire\Component;

class ProductoComponent extends Component
{
    use LivewireAlert;
    use ConProductosCategoriasTrait;
    use ConProductosTiposTrait;
    use ConProductosColoresTrait;
    use ConProductosTallasTrait;
    use ConProductosTallasNumeroTrait;
    use ConProductosCondicionesTrait;
    use ConProductosEstadosTrait;
    public $filtros = [];
    protected $listeners = ['gestionProductosRefrescar'=>'$refresh'];
    public function mount()
    {
        $this->obtenerProductosCategorias();
        $this->obtenerProductosTipos();
        $this->obtenerProductosColores();
        $this->obtenerProductosTallas();
        $this->obtenerProductosTallasNumero();
        $this->obtenerProductosCondiciones();
        $this->obtenerProductosEstados();
    }
    public function eliminarProducto($productoId){
        try {
            app(ProductoServicio::class)->eliminarProducto($productoId);
            $this->toast('success','Producto Eliminado Correctamente');
        } catch (\Throwable $th) {
            $this->toast('error',$th->getMessage());
        }
    }
    public function render()
    {
        $query = Producto::query();
        if (isset($this->filtros['categoria']) && $this->filtros['categoria'] != '') {
            $query->where('categoria', $this->filtros['categoria']);
        }
        if (isset($this->filtros['tipo']) && $this->filtros['tipo'] != '') {
            $query->where('tipo', $this->filtros['tipo']);
        }
        if (isset($this->filtros['color']) && $this->filtros['color'] != '') {
            $query->where('color', $this->filtros['color']);
        }
        if (isset($this->filtros['talla']) && $this->filtros['talla'] != '') {
            $query->where('talla', $this->filtros['talla']);
        }
        if (isset($this->filtros['talla_numero']) && $this->filtros['talla_numero'] != '') {
            $query->where('talla_numero', $this->filtros['talla_numero']);
        }
        if (isset($this->filtros['condicion']) && $this->filtros['condicion'] != '') {
            $query->where('condicion', $this->filtros['condicion']);
        }
        if (isset($this->filtros['estado']) && $this->filtros['estado'] != '') {
            $query->where('estado', $this->filtros['estado']);
        }

        $productos = $query->orderBy('created_at', 'desc')->paginate(10);
        return view('livewire.productos.producto-component', [
            'productos' => $productos,
        ]);
    }
}

