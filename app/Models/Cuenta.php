<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cuenta extends Model
{
    protected $table = 'cuentas';
    protected $fillable = [
        'created_by',
        'nombre',
        'activo'
    ];
    public function creador()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
