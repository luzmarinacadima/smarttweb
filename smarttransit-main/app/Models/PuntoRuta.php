<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PuntoRuta extends Model
{
    protected $fillable = [
        'ruta_id', 'orden', 'latitud', 'longitud', 'nombre'
    ];

    public function ruta()
    {
        return $this->belongsTo(Ruta::class);
    }
}
