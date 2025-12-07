<?php

namespace App\Traits;

use App\Models\Sucursal;
use App\Models\UsuarioPerfil;
use Auth;
use Session;


trait RequiereSucursalTrait
{
    public $mostrarSeleccionarSucursal = false;
    public $sucursalesDisponibles = [];
    public $sucursalSeleccionada;
    protected $sucursalIdKey = 'sucursal_id';
    public function bootRequiereSucursalTrait()
    {
        $cuentaId = session('cuenta_id');
        $userId = Auth::id();
        $esPropietario = session('perfil_slug') == 'owner';

        if ($esPropietario) {
            $existeRelacion = UsuarioPerfil::where('cuenta_id', $cuentaId)
                ->where('user_id', $userId)
                ->where('activo', true)
                ->exists();
            if ($existeRelacion) {
                $this->sucursalesDisponibles = Sucursal::where('cuenta_id', $cuentaId)->get();
            }

        }

        $session = Session::get($this->sucursalIdKey);
        if (!$session) {
            $this->mostrarSeleccionarSucursal = true;
        }
    }
    public function cambiarSucursal(){
        $this->mostrarSeleccionarSucursal = true;
    }
    public function confirmarSucursal()
    {
        if (!$this->sucursalSeleccionada) {
            $this->addError('sucursalSeleccionada', 'Debe seleccionar una sucursal.');
            return;
        }

        session([$this->sucursalIdKey => $this->sucursalSeleccionada]);

        $this->sucursalSeleccionado();
        $this->mostrarSeleccionarSucursal = false;
    }

    abstract protected function sucursalSeleccionado();
}
