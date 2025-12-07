<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alquiler extends Model
{
    protected $table = 'alquileres';
    protected $fillable = [
        'cliente_id',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'total',
    ];
    public function detalles()
    {
        return $this->hasMany(AlquilerDetalle::class);
    }
    public function pagos()
    {
        return $this->hasMany(AlquilerPago::class);
    }
    public function ingresosAdicionales()
    {
        return $this->hasMany(IngresoAdicional::class);
    }
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}
