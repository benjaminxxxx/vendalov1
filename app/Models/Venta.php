<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'ventas';

    protected $fillable = [
        'cliente_id',
        'user_id',
        'sucursal_id',
        'fecha_venta',
        'total',
        'margen_ganancia',
        'estado',
    ];

    /* =======================
        RELACIONES
    ======================= */

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class);
    }

    // Relación con las salidas generadas por la venta
    public function salidas()
    {
        return $this->hasMany(Salida::class);
    }
}
