<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Producto extends Model
{
    use SoftDeletes;
    protected $table = 'productos';
    protected $fillable = [
        // Relacionales
        'sucursal_id',
        'registrador_id',

        // Información del producto
        'codigo_unico',
        'descripcion',
        'marca',
        'modelo',

        // Clasificación
        'tipo_producto',
        'categoria',
        'tag',
        'genero',

        // Atributos físicos generales
        'material',
        'color',
        'color_secundario',
        'talla',
        'talla_numero',
        'altura_taco',

        // Medidas específicas
        'busto_cm',
        'cintura_cm',
        'cadera_cm',
        'hombros_cm',
        'largo_total_cm',

        // Datos financieros
        'precio_compra',
        'precio_venta',
        'precio_alquiler_sugerido',
        'fecha_compra',

        // Vida útil del producto
        'contador_alquileres',
        'ultimo_alquiler',
        'costo_mantenimiento_acumulado',

        // Configuración de negocio
        'permitir_alquiler',
        'permitir_venta',
        'es_estreno',
        'condicion_fisica',
        'estado',

        // Auditoría y medios
        'motivo_baja',
        'ubicacion_tienda',
        'foto_principal',
        'notas_internas',

        'eliminado_por'
    ];

    // Relación N a N con Galeria a través de la tabla pivote nueva
    public function imagenes()
    {
        return $this->hasMany(ProductoImagen::class);
    }
    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class);
    }
}
