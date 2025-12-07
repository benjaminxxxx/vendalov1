<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsuarioPerfil extends Model
{
    protected $table = 'usuario_perfiles';
    protected $fillable = [
        'user_id',
        'cuenta_id',
        'perfil_id',
        'activo',
    ];
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function cuenta()
    {
        return $this->belongsTo(Cuenta::class, 'cuenta_id');
    }
    public function perfil(){
        return $this->belongsTo(Perfil::class, 'perfil_id');
    }
}
