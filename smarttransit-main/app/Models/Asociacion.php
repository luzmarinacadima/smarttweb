<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asociacion extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'ubicacion',
        'saldo',
        'gerente_id',
        'isActive'
    ];

    // Relación: Una asociación pertenece a UN gerente
    public function gerente()
    {
        return $this->belongsTo(Gerente::class, 'gerente_id');
    }

    public function lineas()
    {
        return $this->hasMany(Linea::class, 'asociacion_id');
    }

    public function conductores()
    {
        return $this->hasMany(Conductor::class, 'asociacion_id');
    }

    public function retiros()
    {
        return $this->hasMany(Retiro::class, 'asociacion_id');
    }
}
