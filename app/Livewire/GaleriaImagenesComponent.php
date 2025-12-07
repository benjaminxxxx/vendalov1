<?php

namespace App\Livewire;

use App\Services\Producto\GaleriaServicio;
use App\Traits\LivewireAlert;
use Livewire\Component;
use Livewire\WithFileUploads;

class GaleriaImagenesComponent extends Component
{
    use WithFileUploads, LivewireAlert; // Asumo que el trait LivewireAlert está disponible

    protected GaleriaServicio $galeriaServicio;
    public $mostrarGaleria = false;
    public $imagenes = []; // Archivos a subir
    public $biblioteca = []; // Imágenes no eliminadas
    public $papelera = []; // Imágenes eliminadas (soft-deleted)
    public $tabActivo = 'galeria'; // 'cargar', 'galeria', 'papelera'
    public $busqueda = ''; // Para el buscador en el tab 'galeria'

    protected $listeners = ['abrirGaleria' => 'abrirGaleria'];

    public function boot(GaleriaServicio $galeriaServicio)
    {
        $this->galeriaServicio = $galeriaServicio;
    }

    public function mount()
    {
        $this->cargarTodo();
    }

    /**
     * Carga la biblioteca y la papelera.
     * @param string|null $busqueda
     * @return void
     */
    public function cargarTodo(?string $busqueda = null): void
    {
        $cuentaId = session('cuenta_id');
        $this->biblioteca = $this->galeriaServicio->cargarBiblioteca($cuentaId, false, $busqueda); // No eliminadas
        $this->papelera = $this->galeriaServicio->cargarBiblioteca($cuentaId, true); // Eliminadas (papelera)
    }

    public function abrirGaleria(): void
    {
        $this->mostrarGaleria = true;
        $this->tabActivo = 'galeria'; // Por defecto abre la galería
        $this->cargarTodo();
        $this->dispatch('recargarGaleria', $this->biblioteca);
    }

    /**
     * Maneja la subida de imágenes después de seleccionarlas.
     * @return void
     */
    public function updatedImagenes(): void
    {
        $this->validate(['imagenes.*' => 'image|max:10240']); // Validación básica de imagen (10MB)

        try {
            $cuentaId = session('cuenta_id');
            $this->galeriaServicio->subirImagenes($cuentaId, $this->imagenes);

            // Limpiar y recargar
            $this->imagenes = [];
            $this->cargarTodo();
            $this->dispatch('recargarGaleria', $this->biblioteca);
            $this->toast('success', 'Carga correcta');

            // Cambiar a la pestaña de galería para ver las subidas
            $this->tabActivo = 'galeria';

        } catch (\Throwable $e) {
            // Manejo de error más robusto, pero por simplicidad se deja el mensaje
            $this->toast('error', 'Error al subir: ' . $e->getMessage());
        }
    }

    /**
     * Realiza una búsqueda en tiempo real solo en la galería principal.
     * @return void
     */
    public function updatedBusqueda(): void
    {
        $this->cargarTodo($this->busqueda);
        $this->dispatch('recargarGaleria', $this->biblioteca);
    }

    public function moverAPapelera(int $imagenId): void
    {
        try {
            $this->galeriaServicio->moverAPapelera($imagenId, session('cuenta_id'));
            $this->cargarTodo();
            $this->dispatch('recargarGaleria', $this->biblioteca);
            $this->toast('success', 'Imagen movida a la papelera.');
        } catch (\Throwable $e) {
            $this->toast('error', $e->getMessage());
        }
    }

    public function restaurarImagen(int $imagenId): void
    {
        try {
            $this->galeriaServicio->restaurarImagen($imagenId, session('cuenta_id'));
            $this->cargarTodo();
            $this->dispatch('recargarGaleria', $this->biblioteca); // Notifica el cambio a la galería
            $this->toast('success', 'Imagen restaurada con éxito.');
        } catch (\Throwable $e) {
            $this->toast('error', $e->getMessage());
        }
    }

    public function eliminarPermanentemente(int $imagenId): void
    {
        try {
            $this->galeriaServicio->eliminarImagenPermanentemente($imagenId, session('cuenta_id'));
            $this->cargarTodo();
            // No hay necesidad de notificar 'recargarGaleria' ya que la papelera no se usa para seleccionar.
            $this->toast('success', 'Imagen eliminada permanentemente.');
        } catch (\Throwable $e) {
            $this->toast('error', $e->getMessage());
        }
    }

    public function guardarPropiedadesImagen(?array $data = null): void
    {
        if (!$data) {
            return;
        }

        try {
            $this->galeriaServicio->guardarPropiedades($data['id'], session('cuenta_id'), $data);
            $this->cargarTodo();
            $this->dispatch('recargarGaleria', $this->biblioteca);
            $this->toast('success', 'Propiedades guardadas.');
        } catch (\Throwable $e) {
            $this->toast('error', $e->getMessage());
        }
    }

    public function insertarSeleccionadasDesdeGaleria(array $seleccionadas): void
    {
        $this->mostrarGaleria = false;
        $this->dispatch('aceptadoDesdeGaleria', $seleccionadas);
    }

    public function render()
    {
        return view('livewire.galeria-imagenes-component');
    }
}