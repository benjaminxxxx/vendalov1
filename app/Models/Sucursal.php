<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sucursal extends Model
{
    protected $table = 'sucursales';
    protected $fillable = [
        'cuenta_id',
        'nombre',
        'direccion',
        'telefono_primario',
        'telefono_secundario',
        'logo_url',
        'email_contacto',
        'hora_apertura',
        'hora_cierre',
        'configuracion_extra',
    ];
    protected $casts = ['configuracion_extra' => 'array'];

    public function cuenta()
    {
        return $this->belongsTo(Cuenta::class);
    }
}
