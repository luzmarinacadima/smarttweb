<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gerente extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $fillable = ['id', 'ci'];

    // Relación: Un gerente es un usuario
    public function usuario()
    {
        return $this->belongsTo(User::class, 'id');
    }

    // Relación: Un gerente puede tener una asociación
    public function asociacion()
    {
        return $this->hasOne(Asociacion::class, 'gerente_id');
    }
}
