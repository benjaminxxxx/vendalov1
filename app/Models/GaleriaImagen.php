<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GaleriaImagen extends Model
{
    use SoftDeletes;
    protected $table = 'galeria_imagenes';

    protected $fillable = [
        'cuenta_id',
        'titulo',
        'ruta_archivo',
        'tipo_archivo',
        'descripcion',
        'origen',        // local, aws, digitalocean, gdrive, url_externa, etc.
        'mime',          // image/jpeg, video/mp4, etc.
        'tamano_bytes',  // tamaño en bytes
        'anchura',       // ancho en px (solo imágenes)
        'altura',        // alto en px (solo imágenes)
        'duracion_seg',  // para videos
        'tags'
    ];
}
