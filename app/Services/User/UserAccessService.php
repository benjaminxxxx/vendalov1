<?php

namespace App\Services\User;

use App\Models\Cuenta;
use App\Models\UsuarioPerfil;
use App\Models\UsuarioSucursal;
use Illuminate\Support\Collection;

class UserAccessService
{
    /**
     * Obtiene las cuentas activas asociadas al usuario.
     */
    public function getUserAccounts($user): Collection
    {
        return Cuenta::whereIn(
            'id',
            UsuarioPerfil::where('user_id', $user->id)
                ->where('activo', true)
                ->pluck('cuenta_id')
        )->get();
    }

    /**
     * Construye las opciones combinadas de Perfil + Sucursal.
     */
    public function getProfileOptions($userId, $cuentaId): array
    {
        $opciones = [];

        $perfiles = UsuarioPerfil::with('perfil')
            ->where('user_id', $userId)
            ->where('cuenta_id', $cuentaId)
            ->where('activo', true)
            ->get();

        foreach ($perfiles as $up) {
            $perfil = $up->perfil;

            // Lógica para vendedores (requieren sucursal)
            if ($perfil->slug === 'seller') {
                $sucursales = UsuarioSucursal::with('sucursal')
                    ->where('user_id', $userId)
                    ->get()
                    ->pluck('sucursal');

                foreach ($sucursales as $sucursal) {
                    $opciones[] = [
                        'id' => "p{$up->id}_s{$sucursal->id}", // ID compuesto
                        'usuario_perfil_id' => $up->id,
                        'sucursal_id' => $sucursal->id,
                        'texto' => "{$perfil->nombre} - {$sucursal->nombre}",
                        'tipo' => 'Vendedor'
                    ];
                }
            } else {
                // Lógica para administrativos/dueños
                $opciones[] = [
                    'id' => "p{$up->id}_s0",
                    'usuario_perfil_id' => $up->id,
                    'sucursal_id' => null,
                    'texto' => $perfil->nombre,
                    'tipo' => 'Administrativo'
                ];
            }
        }

        return $opciones;
    }

    /**
     * Procesa la selección y guarda en sesión.
     */
    public function setSessionAndRedirect($opcionId, array $opciones, $cuentaId)
    {
        $op = collect($opciones)->firstWhere('id', $opcionId);

        if (!$op) return false;

        $usuarioPerfil = UsuarioPerfil::find($op['usuario_perfil_id']);
        
        session([
            'cuenta_id' => $cuentaId,
            'perfil_id' => $usuarioPerfil->perfil_id,
            'usuario_perfil_id' => $op['usuario_perfil_id'],
            'perfil_slug' => $usuarioPerfil->perfil->slug,
            'sucursal_id' => $op['sucursal_id'],
        ]);

        return true;
    }
}