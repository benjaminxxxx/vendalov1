<?php

namespace Database\Seeders;

use App\Models\Cuenta;
use App\Models\Perfil;
use App\Models\Sucursal;
use App\Models\User;
use App\Models\UsuarioPerfil;
use App\Models\UsuarioSucursal;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SystemInitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Crear Perfiles Base
        $perfilAdmin = Perfil::create([
            'nombre' => 'Administrador',
            'slug' => 'admin',
            'descripcion' => 'Acceso total al sistema y configuración.'
        ]);

        $perfilDueno = Perfil::create([
            'nombre' => 'Dueño de Cuenta',
            'slug' => 'owner',
            'descripcion' => 'Gestión completa de su negocio y sucursales.'
        ]);

        $perfilVendedor = Perfil::create([
            'nombre' => 'Vendedor',
            'slug' => 'seller',
            'descripcion' => 'Acceso a ventas, alquileres y caja.'
        ]);

        // 2. Crear Usuarios
        // Usuario Admin/Dueño Principal
        $adminUser = User::create([
            'name' => 'Benjamin Quispe',
            'email' => 'benuserxxx@gmail.com',
            'password' => Hash::make('12345678'),
            'email_verified_at' => now(),
        ]);

        // Usuario Vendedor de Prueba
        $vendedorUser = User::create([
            'name' => 'Maria Ventas', // Nombre aleatorio
            'email' => 'benjamin_unitek@hotmail.com',
            'password' => Hash::make('12345678'),
            'email_verified_at' => now(),
        ]);

        // 3. Crear Cuenta (Empresa)
        $cuenta = Cuenta::create([
            'created_by' => $adminUser->id,
            'nombre' => 'Glamour y Estilo',
            'activo' => true
        ]);

        // 4. Crear Sucursal Principal
        $sucursal = Sucursal::create([
            'cuenta_id' => $cuenta->id,
            'nombre' => 'Principal 2da Calle',
            'direccion' => 'Av. Siempre Viva 123, 2da Calle',
            'telefono_primario' => '999888777',
            'hora_apertura' => '09:00:00',
            'hora_cierre' => '21:00:00',
            'configuracion_extra' => [
                'color_ticket' => '#ff0000',
                'mensaje_bienvenida' => 'Gracias por su preferencia'
            ]
        ]);

        // 5. Asignar Perfiles (Vincular usuarios a la cuenta)

        // Asignar Benjamin como Dueño de "Glamour y Estilo"
        UsuarioPerfil::create([
            'user_id' => $adminUser->id,
            'cuenta_id' => $cuenta->id,
            'perfil_id' => $perfilDueno->id,
            'activo' => true
        ]);

        // Asignar Maria como Vendedora de "Glamour y Estilo"
        UsuarioPerfil::create([
            'user_id' => $vendedorUser->id,
            'cuenta_id' => $cuenta->id,
            'perfil_id' => $perfilVendedor->id,
            'activo' => true
        ]);

        // 6. Asignar Vendedor a la Sucursal Física (Para saber dónde trabaja hoy)
        // Esto podría ser dinámico en el login, pero lo dejamos seteado.
        UsuarioSucursal::create([
            'user_id' => $vendedorUser->id,
            'sucursal_id' => $sucursal->id,
            'es_sucursal_actual' => true
        ]);
    }
}
