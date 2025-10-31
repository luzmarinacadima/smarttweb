<?php
// File: app/Models/Pasajero.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Pasajero extends Model
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'id';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'saldo',
        'isEstudiante',
        'fotoCarnet',
        'push_token'
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'id');
    }

    public function solicitudEstudiantes()
    {
        return $this->hasMany(SolicitudEstudiante::class, 'pasajero_id');
    }

    public function solicitudEstudiantePendiente()
    {
        return $this->hasOne(SolicitudEstudiante::class)->where('isPending', true);
    }

    public function routeNotificationForFcm()
    {
        return $this->push_token;
    }

    public function recargas()
    {
        return $this->hasMany(Recarga::class, 'pasajero_id');
    }

    public function tarjeta()
    {
        return $this->hasOne(Tarjeta::class, 'pasajero_id');
    }

    public function pasajes()
    {
        return $this->hasMany(Pasaje::class, 'pasajero_id');
    }
}
