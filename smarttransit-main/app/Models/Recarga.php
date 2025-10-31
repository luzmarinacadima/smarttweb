<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Recarga extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'pasajero_id', 'monto', 'fecha',
    ];

    public function pasajero()
    {
        return $this->belongsTo(Pasajero::class, 'pasajero_id');
    }
}
