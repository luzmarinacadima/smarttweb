<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Turno extends Model
{
    protected $fillable = [
        'fechaInicio',
        'fechaFin',
        'totalPasaje',
        'cantidadPasaje',
        'isActive',
        'conductor_id',
        'vehiculo_id',
        'ruta_id'
    ];

    protected $casts = [
        'fechaInicio' => 'datetime',
        'fechaFin' => 'datetime',
        'isActive' => 'boolean',
        'totalPasaje' => 'decimal:2'
    ];

    public function conductor()
    {
        return $this->belongsTo(Conductor::class);
    }

    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class);
    }

    public function ruta()
    {
        return $this->belongsTo(Ruta::class);
    }

    public function pasajes()
    {
        return $this->hasMany(Pasaje::class, 'turno_id');
    }

    // Método para obtener el nombre de la sala de WebSocket
    public function getSalaAttribute()
    {
        return "ruta_{$this->ruta_id}";
    }
}
