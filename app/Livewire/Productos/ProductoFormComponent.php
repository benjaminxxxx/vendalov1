<?php

namespace App\Livewire\Productos;

use App\Models\Producto;
use App\Models\Sucursal;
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
use Livewire\WithFileUploads;

class ProductoFormComponent extends Component
{
    use ConProductosCategoriasTrait;
    use ConProductosTiposTrait;
    use ConProductosColoresTrait;
    use ConProductosTallasTrait;
    use ConProductosTallasNumeroTrait;
    use ConProductosCondicionesTrait;
    use ConProductosEstadosTrait;
    use WithFileUploads;
    public $mostrarFormularioProducto = false;
    public $imagenes = [];
    public $producto = [];
    public $sucursalesDisponibles = [];
    protected $listeners = ['nuevoProducto', 'editarProducto'];
    public $productoId = null;
    public function mount()
    {
        $this->obtenerProductosCategorias();
        $this->obtenerProductosTipos();
        $this->obtenerProductosColores();
        $this->obtenerProductosTallas();
        $this->obtenerProductosTallasNumero();
        $this->obtenerProductosCondiciones();
        $this->obtenerProductosEstados();
        $cuentaId = session('cuenta_id');
        $this->sucursalesDisponibles = Sucursal::where('cuenta_id', $cuentaId)->get();
    }
    public function nuevoProducto()
    {
        $this->resetForm();
        $this->mostrarFormularioProducto = true;
    }
    public function editarProducto($productoId)
    {
        $this->nuevoProducto(); // limpia estado

        $producto = Producto::with('imagenes')->findOrFail($productoId);

        $this->productoId = $productoId;

        $this->producto = [
            // ============================
            // TAB GENERAL
            // ============================
            'sucursal_id' => $producto->sucursal_id,
            'descripcion' => $producto->descripcion,
            'precio_compra' => $producto->precio_compra,
            'precio_venta' => $producto->precio_venta,
            'talla' => $producto->talla,
            'precio_alquiler_sugerido' => $producto->precio_alquiler_sugerido,

            // ============================
            // TAB DETALLES
            // ============================
            'marca' => $producto->marca,
            'modelo' => $producto->modelo,
            'tipo_producto' => $producto->tipo_producto,
            'categoria' => $producto->categoria,
            'tag' => $producto->tag,
            'genero' => $producto->genero,
            'fecha_compra' => $producto->fecha_compra,
            'permitir_alquiler' => $producto->permitir_alquiler,
            'permitir_venta' => $producto->permitir_venta,
            'es_estreno' => $producto->es_estreno,
            'codigo_unico' => $producto->codigo_unico,
            'material' => $producto->material,
            'color' => $producto->color,
            'color_secundario' => $producto->color_secundario,
            'notas_internas' => $producto->notas_internas,

            // ============================
            // TAB MEDIDAS
            // ============================
            'talla_numero' => $producto->talla_numero,
            'altura_taco' => $producto->altura_taco,
            'busto_cm' => $producto->busto_cm,
            'cintura_cm' => $producto->cintura_cm,
            'cadera_cm' => $producto->cadera_cm,
            'hombros_cm' => $producto->hombros_cm,
            'largo_total_cm' => $producto->largo_total_cm,

            // ============================
            // TAB CONDICIÓN (nuevo)
            // ============================
            'condicion_fisica' => $producto->condicion_fisica,
            'estado' => $producto->estado,
            'motivo_baja' => $producto->motivo_baja,
            'ubicacion_tienda' => $producto->ubicacion_tienda,

            // Readonly
            'contador_alquileres' => $producto->contador_alquileres,
            'ultimo_alquiler' => $producto->ultimo_alquiler,
            'costo_mantenimiento_acumulado' => $producto->costo_mantenimiento_acumulado,
        ];

        // ============================
        // IMÁGENES PARA EL TAB IMÁGENES
        // ============================
        $this->imagenes = $producto->imagenes->pluck('url')->toArray();
    }

    public function guardarProducto()
    {
        try {
            app(ProductoServicio::class)->guardarProducto($this->producto, $this->imagenes, $this->productoId);
            $this->dispatch('gestionProductosRefrescar');
            $this->mostrarFormularioProducto = false;
            LivewireAlert::toast('success', 'Guardando producto...');
        } catch (\Throwable $th) {
            LivewireAlert::toast('error', $th->getMessage());
        }
    }
    public function resetForm()
    {
        $this->resetErrorBag();
        $this->reset(['imagenes', 'producto']);
    }
    public function render()
    {
        return view('livewire.productos.producto-form-component');
    }
}

