<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruta extends Model
{
    protected $fillable = [
        'linea_id', 'descripcion', 'longitud', 'frecuencia', 'duracionRecorrido', 'sentido'
    ];

    public function linea()
    {
        return $this->belongsTo(Linea::class);
    }

    public function puntos()
    {
        return $this->hasMany(PuntoRuta::class);
    }
}
