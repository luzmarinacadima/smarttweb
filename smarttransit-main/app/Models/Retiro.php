<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Retiro extends Model
{
    protected $fillable = [
        'asociacion_id',
        'monto',
        'tipoRetiro',
        'datosBancarios',
        'fecha',
    ];

    public function asociacion()
    {
        return $this->belongsTo(Asociacion::class);
    }
}
