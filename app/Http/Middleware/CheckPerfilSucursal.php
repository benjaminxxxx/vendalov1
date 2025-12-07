<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPerfilSucursal
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $cuentaId = session('cuenta_id');
        $perfilId = session('perfil_id');
        $sucursalId = session('sucursal_id');

        // 1) Validar cuenta
        if (!$cuentaId) {
            return redirect()->route('selector.index')
                ->with('mensaje', 'Seleccione una cuenta para continuar.');
        }

        // 2) Validar perfil activo del usuario en esa cuenta
        $asignacion = $user->perfiles()
            ->where('cuenta_id', $cuentaId)
            ->where('perfil_id', $perfilId)
            ->where('activo', true)
            ->first();

        if (!$asignacion) {
            return redirect()->route('selector.index')
                ->with('mensaje', 'Su perfil no está autorizado para esta cuenta.');
        }

        //dd($cuentaId, $perfilId, $sucursalId,$asignacion,$asignacion->perfil->slug);
        // 3) Validaciones según tipo de perfil
        switch ($asignacion->perfil->slug) {
            case 'seller':
                // El vendedor **sí necesita sucursal**
                if (!$sucursalId) {
                    return redirect()->route('selector.index')
                        ->with('mensaje', 'Seleccione una sucursal para continuar.');
                }

                // Validar que el usuario esté asignado a esa sucursal
                $sucursalAsignada = $user->sucursales()
                    ->where('sucursal_id', $sucursalId)
                    ->first();

                if (!$sucursalAsignada) {
                    return redirect()->route('selector.index')
                        ->with('mensaje', 'No tiene acceso a esta sucursal.');
                }
                break;

            case 'owner':
                // El dueño **no necesita sucursal** → nada que validar
                break;

            case 'admin':
                // Admin puede acceder sin restricciones
                break;

            default:
                // Otros perfiles si quisieras agregar validaciones futuras
                break;
        }

        return $next($request);
    }
}
