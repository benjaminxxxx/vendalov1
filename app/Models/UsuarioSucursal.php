<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsuarioSucursal extends Model
{
    protected $table = 'usuario_sucursales';
    protected $fillable = [
        'user_id',
        'sucursal_id',
        'es_sucursal_actual'
    ];
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function sucursal(){
        return $this->belongsTo(Sucursal::class, 'sucursal_id');
    }
}
