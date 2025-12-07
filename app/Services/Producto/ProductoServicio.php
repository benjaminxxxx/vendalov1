<?php

namespace App\Services\Producto;

use App\Models\Producto;
use App\Models\ProductoImagen;
use App\Models\User;
use App\Notifications\ProductoEliminadoNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
// Importaciones requeridas para la validación manual
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ProductoServicio
{
    /**
     * Guarda o actualiza un producto y sincroniza sus imágenes.
     *
     * @param array $data Los datos del formulario del producto.
     * @param array $imagenes Array de URLs de imágenes (ya subidas).
     * @param int|null $productoId ID del producto a actualizar (null para crear uno nuevo).
     * @return Producto
     * @throws ValidationException
     */
    public function guardarProducto(array $data, array $imagenes, ?int $productoId = null): Producto
    {
        // 1. VALIDACIÓN
        $rules = [
            'sucursal_id' => ['required', 'integer'],
            'descripcion' => ['required', 'string', 'max:255'],

            'precio_compra' => ['required', 'numeric', 'min:0'],
            'precio_venta' => ['required', 'numeric', 'min:0'],
            'precio_alquiler_sugerido' => ['nullable', 'numeric', 'min:0'],

            'talla' => ['nullable', 'string', 'max:25'],

            // booleanos
            'permitir_alquiler' => ['nullable', 'boolean'],
            'permitir_venta' => ['nullable', 'boolean'],
            'es_estreno' => ['nullable', 'boolean'],

            // condición
            'condicion_fisica' => ['nullable', 'string', 'max:100'],
            'estado' => ['nullable', 'in:disponible,alquilado,vendido,en_limpieza,mantenimiento,separado,baja'],
            'motivo_baja' => ['nullable', 'string', 'max:1000'],
            'ubicacion_tienda' => ['nullable', 'string', 'max:255'],

            // readonlys (si vienen, validamos tipo)
            'contador_alquileres' => ['nullable', 'integer', 'min:0'],
            'ultimo_alquiler' => ['nullable', 'date'], // acepta YYYY-MM-DD or datetime según tu uso
            'costo_mantenimiento_acumulado' => ['nullable', 'numeric', 'min:0'],
        ];

        $messages = [
            'required' => 'El campo :attribute es obligatorio.',
            'numeric' => 'El campo :attribute debe ser un número válido.',
            'min' => 'El campo :attribute no puede ser negativo.',
            'in' => 'El valor seleccionado para :attribute no es válido.',
        ];

        Validator::make($data, $rules, $messages)->validate();

        // 2. PREPARAR DATA
        $sucursalId = $data['sucursal_id'];
        $registradorId = auth()->id();

        // Si estamos editando, cargamos el producto existente para preservar campos readonly si no vienen en $data
        $productoExistente = null;
        if ($productoId) {
            $productoExistente = Producto::find($productoId);
            if (!$productoExistente) {
                throw new \Exception("Producto a editar no encontrado.");
            }
        }

        $productoData = [
            'descripcion' => $data['descripcion'],
            'precio_compra' => $this->limpiarDecimal($data['precio_compra']),
            'precio_venta' => $this->limpiarDecimal($data['precio_venta']),
            'precio_alquiler_sugerido' => $this->limpiarDecimal($data['precio_alquiler_sugerido'] ?? null),
            'talla' => $data['talla'] ?? null,

            // --- DETALLES ---
            'marca' => $data['marca'] ?? null,
            'modelo' => $data['modelo'] ?? null,
            'tipo_producto' => $data['tipo_producto'] ?? null,
            'categoria' => $data['categoria'] ?? null,
            'tag' => $data['tag'] ?? null,
            'genero' => $data['genero'] ?? null,
            'fecha_compra' => $data['fecha_compra'] ?? null,

            // --- SWITCHES ---
            'permitir_alquiler' => isset($data['permitir_alquiler']) ? (bool) $data['permitir_alquiler'] : 0,
            'permitir_venta' => isset($data['permitir_venta']) ? (bool) $data['permitir_venta'] : 0,
            'es_estreno' => isset($data['es_estreno']) ? (bool) $data['es_estreno'] : 0,

            'codigo_unico' => $data['codigo_unico'] ?? null,
            'material' => $data['material'] ?? null,
            'color' => $data['color'] ?? null,
            'color_secundario' => $data['color_secundario'] ?? null,
            'notas_internas' => $data['notas_internas'] ?? null,

            // --- MEDIDAS ---
            'talla_numero' => $data['talla_numero'] ?? null,
            'altura_taco' => $this->limpiarDecimal($data['altura_taco'] ?? null),
            'busto_cm' => $this->limpiarEntero($data['busto_cm'] ?? null),
            'cintura_cm' => $this->limpiarEntero($data['cintura_cm'] ?? null),
            'cadera_cm' => $this->limpiarEntero($data['cadera_cm'] ?? null),
            'hombros_cm' => $this->limpiarEntero($data['hombros_cm'] ?? null),
            'largo_total_cm' => $this->limpiarEntero($data['largo_total_cm'] ?? null),

            // --- CONDICION (nuevo tab) ---
            'condicion_fisica' => $data['condicion_fisica'] ?? null,
            'estado' => $data['estado'] ?? null,
            'motivo_baja' => $data['motivo_baja'] ?? null,
            'ubicacion_tienda' => $data['ubicacion_tienda'] ?? null,
        ];

        // readonlys: si vienen en $data, los usamos; si no y estamos editando, preservamos; si no y estamos creando, ponemos default.
        if (array_key_exists('contador_alquileres', $data)) {
            $productoData['contador_alquileres'] = (int) $data['contador_alquileres'];
        } elseif ($productoExistente) {
            $productoData['contador_alquileres'] = $productoExistente->contador_alquileres;
        } else {
            $productoData['contador_alquileres'] = 0;
        }

        if (array_key_exists('ultimo_alquiler', $data)) {
            $productoData['ultimo_alquiler'] = $data['ultimo_alquiler'];
        } elseif ($productoExistente) {
            $productoData['ultimo_alquiler'] = $productoExistente->ultimo_alquiler;
        } else {
            $productoData['ultimo_alquiler'] = null;
        }

        if (array_key_exists('costo_mantenimiento_acumulado', $data)) {
            $productoData['costo_mantenimiento_acumulado'] = $this->limpiarDecimal($data['costo_mantenimiento_acumulado']);
        } elseif ($productoExistente) {
            $productoData['costo_mantenimiento_acumulado'] = $productoExistente->costo_mantenimiento_acumulado;
        } else {
            $productoData['costo_mantenimiento_acumulado'] = 0;
        }

        // SISTEMA
        $productoData['sucursal_id'] = $sucursalId;
        $productoData['registrador_id'] = $registradorId;

        // 3. TRANSACCIÓN
        try {
            DB::beginTransaction();

            $producto = Producto::updateOrCreate(
                ['id' => $productoId],
                $productoData
            );

            // Sincronizar imágenes (asumes que este método existe)
            $this->sincronizarImagenes($producto, $imagenes);

            // Foto principal
            $producto->foto_principal = $imagenes[0] ?? null;
            $producto->save();

            DB::commit();

            return $producto;
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("Error al guardar producto: " . $e->getMessage());
            throw new \Exception("Error al procesar el producto: " . $e->getMessage());
        }
    }

    /**
     * Sincroniza las imágenes de la galería con la tabla producto_imagenes.
     *
     * @param Producto $producto
     * @param array $imagenes
     * @return void
     */
    private function sincronizarImagenes(Producto $producto, array $imagenes): void
    {
        // 1. Eliminar imágenes existentes (para una sincronización completa)
        $producto->imagenes()->delete();

        // 2. Insertar las nuevas imágenes
        if (!empty($imagenes)) {
            $nuevasImagenes = [];
            foreach ($imagenes as $index => $url) {
                $nuevasImagenes[] = [
                    'producto_id' => $producto->id,
                    'url' => $url,
                    'es_portada' => ($index === 0), // La primera imagen es la portada
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            // Inserción masiva para eficiencia
            ProductoImagen::insert($nuevasImagenes);
        }
    }

    /**
     * Limpia y convierte un valor a decimal si no es null.
     * @param mixed $value
     * @return float|null
     */
    private function limpiarDecimal($value): ?float
    {
        if (is_numeric($value)) {
            return (float) $value;
        }
        return null;
    }

    /**
     * Limpia y convierte un valor a entero si no es null.
     * @param mixed $value
     * @return int|null
     */
    private function limpiarEntero($value): ?int
    {
        if (is_numeric($value)) {
            return (int) $value;
        }
        return null;
    }
    public function eliminarProducto(int $productoId): void
    {
        $user = auth()->user();
        $cuentaIdSesion = session('cuenta_id');

        // 1. Obtener el producto
        $producto = Producto::where('id', $productoId)->first();

        if (!$producto) {
            throw new \Exception("El producto no existe.");
        }
        // 2. Validar que el producto pertenece a la cuenta en sesión
        if ($producto->sucursal->cuenta_id !== $cuentaIdSesion) {
            throw new \Exception("No tienes permiso para eliminar este producto.");
        }

        // 3. Validar que el usuario sea owner Y dueño de la cuenta
        // (si tienes tabla cuenta_usuario || role == 'owner')
        if (!$user->esOwnerDeCuenta($cuentaIdSesion)) {
            throw new \Exception("Solo los dueños de la cuenta pueden eliminar productos.");
        }

        $producto->eliminado_por = $user->id;
        $producto->save();
        // 4. SoftDelete
        $producto->delete();

        // 5. Notificar a todos los owners de esa cuenta
        $owners = $this->obtenerOwnersDeCuenta($cuentaIdSesion);

        foreach ($owners as $owner) {
            try {
                $owner->notify(new ProductoEliminadoNotification($producto, $user));
            } catch (\Throwable $e) {
                Log::warning("No se pudo enviar notificación a Owner ID {$owner->id}");
            }
        }
    }
    private function obtenerOwnersDeCuenta(int $cuentaId)
    {
        return User::whereHas('perfiles', function ($q) use ($cuentaId) {
            $q->where('cuenta_id', $cuentaId)
                ->where('activo', 1)
                ->whereHas('perfil', function ($p) {
                    $p->where('slug', 'owner');
                });
        })->get();
    }


}