<?php

namespace App\Services\Producto;

use App\Models\GaleriaImagen;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class GaleriaServicio
{
    /**
     * Carga las imágenes de la biblioteca de medios para una cuenta.
     * @param int $cuentaId
     * @param bool $incluirEliminadas Si es true, carga las imágenes soft-deleted.
     * @param string|null $terminoBusqueda Opcional: término para buscar en nombre, descripción o tags.
     * @return array
     */
    public function cargarBiblioteca(int $cuentaId, bool $incluirEliminadas = false, ?string $terminoBusqueda = null): array
    {
        $query = GaleriaImagen::where('cuenta_id', $cuentaId);

        if ($incluirEliminadas) {
            $query->onlyTrashed();
        } else {
            $query->withoutTrashed();
        }

        if ($terminoBusqueda) {
            $query->where(function ($q) use ($terminoBusqueda) {
                $q->where('titulo', 'like', "%{$terminoBusqueda}%")
                    ->orWhere('descripcion', 'like', "%{$terminoBusqueda}%")
                    ->orWhere('tags', 'like', "%{$terminoBusqueda}%");
            });
        }

        return $query->latest()->get()
            ->map(fn($img) => $this->formatearImagen($img))
            ->toArray();
    }

    /**
     * Sube múltiples imágenes al disco y las registra en la base de datos.
     * @param int $cuentaId
     * @param array<TemporaryUploadedFile> $imagenes
     * @return void
     */
    public function subirImagenes(int $cuentaId, array $imagenes): void
    {
        foreach ($imagenes as $img) {
            // Preparar directorio dinámico (Año/Mes)
            $folder = now()->format('Y/m');

            // Nombre único y guardar
            $extension = $img->getClientOriginalExtension();
            $uniqueName = Str::uuid() . '.' . $extension;
            $ruta = $img->storeAs($folder, $uniqueName, 'public');

            // Registrar en BD
            GaleriaImagen::create([
                'cuenta_id' => $cuentaId,
                'titulo' => pathinfo($img->getClientOriginalName(), PATHINFO_FILENAME),
                'ruta_archivo' => $ruta,
                'tipo_archivo' => 'imagen',
                'descripcion' => null,
                'origen' => 'local',
                'mime' => $img->getMimeType(),
                'tamano_bytes' => $img->getSize(),
            ]);
        }
    }

    /**
     * Realiza un soft-delete de una imagen (enviarla a la papelera).
     * @param int $imagenId
     * @param int $cuentaId
     * @return void
     */
    public function moverAPapelera(int $imagenId, int $cuentaId): void
    {
        $imagen = $this->obtenerImagen($imagenId, $cuentaId, false);
        if ($imagen) {
            $imagen->delete(); // Soft delete
        }
    }

    /**
     * Restaura una imagen soft-deleted desde la papelera.
     * @param int $imagenId
     * @param int $cuentaId
     * @return void
     */
    public function restaurarImagen(int $imagenId, int $cuentaId): void
    {
        $imagen = $this->obtenerImagen($imagenId, $cuentaId, true);
        if ($imagen) {
            $imagen->restore();
        }
    }

    /**
     * Elimina una imagen físicamente del disco y de la BD (Permanentemente).
     * @param int $imagenId
     * @param int $cuentaId
     * @return void
     */
    public function eliminarImagenPermanentemente(int $imagenId, int $cuentaId): void
    {
        $imagen = $this->obtenerImagen($imagenId, $cuentaId, true); // Busca en soft-deleted también

        if ($imagen) {
            Storage::disk('public')->delete($imagen->ruta_archivo);
            $imagen->forceDelete();
        }
    }

    /**
     * Guarda las propiedades (título, descripción, tags) de una imagen.
     * @param int $imagenId
     * @param int $cuentaId
     * @param array $data
     * @return void
     */
    public function guardarPropiedades(int $imagenId, int $cuentaId, array $data): void
    {
        $imagen = $this->obtenerImagen($imagenId, $cuentaId, false);

        if ($imagen) {
            $imagen->fill([
                'titulo' => $data['nombre'] ?? $imagen->titulo,
                'descripcion' => $data['descripcion'] ?? $imagen->descripcion,
                'tags' => $data['tags'] ?? $imagen->tags,
            ])->save();
        }
    }

    /**
     * Obtiene una instancia de GaleriaImagen.
     * @param int $imagenId
     * @param int $cuentaId
     * @param bool $incluirEliminadas
     * @return GaleriaImagen|null
     */
    private function obtenerImagen(int $imagenId, int $cuentaId, bool $incluirEliminadas = false): ?GaleriaImagen
    {
        $query = GaleriaImagen::where('id', $imagenId)
            ->where('cuenta_id', $cuentaId);

        if ($incluirEliminadas) {
            $query->withTrashed();
        }

        $imagen = $query->first();

        if (!$imagen) {
            throw new \Exception("Imagen no encontrada o no pertenece a esta cuenta.");
        }

        return $imagen;
    }

    /**
     * Formatea un modelo GaleriaImagen en un array amigable para la vista.
     * @param GaleriaImagen $img
     * @return array
     */
    private function formatearImagen(GaleriaImagen $img): array
    {
        return [
            'id' => $img->id,
            'nombre' => $img->titulo ?? pathinfo($img->ruta_archivo, PATHINFO_FILENAME),
            'url' => Storage::disk('public')->url($img->ruta_archivo),
            'ruta' => $img->ruta_archivo,
            'mime' => $img->mime,
            'tags' => $img->tags ?? '',
            'descripcion' => $img->descripcion,
            'esta_eliminada' => $img->trashed(), // Nuevo campo
        ];
    }
}