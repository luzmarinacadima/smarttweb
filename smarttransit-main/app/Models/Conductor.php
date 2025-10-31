<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Conductor extends Model
{
    use HasFactory, Notifiable;
    protected $primaryKey = 'id';
    public $incrementing = false; // Para herencia

    protected $fillable = ['id', 'ci', 'nroLicencia','push_token','asociacion_id'];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'id');
    }

    public function asociacion()
    {
        return $this->belongsTo(Asociacion::class, 'asociacion_id');
    }

    public function vehiculo()
    {
        return $this->hasOne(Vehiculo::class, 'conductor_id');
    }
    // Relacion con turnos
    public function turnos()
    {
        return $this->hasMany(Turno::class, 'conductor_id');
    }

    public function routeNotificationForFcm()
    {
        return $this->push_token;
    }
}
