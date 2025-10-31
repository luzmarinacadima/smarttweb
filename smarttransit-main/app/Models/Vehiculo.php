<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehiculo extends Model
{
    use HasFactory;

    protected $fillable = [
        'modelo',
        'año',
        'placa',
        'color',
        'fotoPlaca',
        'fotoFrontalLateral',
        'isActive',
        'isApproved',
        'linea_id',
        'conductor_id',
    ];

    public function linea()
    {
        return $this->belongsTo(Linea::class, 'linea_id');
    }

    public function conductor()
    {
        return $this->belongsTo(Conductor::class, 'conductor_id');
    }

    public function solicitudes()
    {
        return $this->hasMany(SolicitudVehiculo::class, 'vehiculo_id');
    }

    public function getAsociacionAttribute()
    {
        return $this->linea ? $this->linea->asociacion : null;
    }
}
