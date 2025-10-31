<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitudVehiculo extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehiculo_id',
        'tipoSolicitud',
        'observacion',
        'isPending',
        'isApproved',
        'fotoPlacaNueva',
        'fotoFrontalLateralNueva',
        'modelo',
        'año',
        'placa',
        'color',
        'linea_nombre',
        'asociacion_nombre',
    ];

    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class, 'vehiculo_id');
    }
}
