<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasaje extends Model
{
    protected $fillable = [
        'turno_id',
        'pasajero_id',
        'costo',
        'fecha',
        'numeroLinea',
        'tipoPago',
    ];

    protected $casts = [
        'fecha' => 'datetime',
        'costo' => 'double',
    ];

    public function turno()
    {
        return $this->belongsTo(Turno::class, 'turno_id');
    }

    public function pasajero()
    {
        return $this->belongsTo(Pasajero::class, 'pasajero_id');
    }
}
