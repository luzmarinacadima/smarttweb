<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarjeta extends Model
{
    protected $fillable = ['pasajero_id', 'codigo', 'isActive'];

    public function pasajero()
    {
        return $this->belongsTo(Pasajero::class);
    }
}
