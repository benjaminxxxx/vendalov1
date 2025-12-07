<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlquilerDetalle extends Model
{
    protected $table = 'alquiler_detalles';
    protected $fillable = [
        'alquiler_id',
        'producto_id',
        'cantidad',
        'precio_unitario',
        'subtotal',
    ];
    public function alquiler()
    {
        return $this->belongsTo(Alquiler::class);
    }
    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}
