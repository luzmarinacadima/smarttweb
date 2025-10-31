<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Linea extends Model
{
    protected $fillable = [
        'numero', 'horaInicio', 'horaFin', 'asociacion_id', 'foto'
    ];

    public function asociacion()
    {
        return $this->belongsTo(Asociacion::class);
    }

    public function rutas()
    {
        return $this->hasMany(Ruta::class); // Para cuando se implementen rutas
    }

    public function vehiculos()
    {
        return $this->hasMany(Vehiculo::class); // Para cuando se implementen vehículos
    }
}
