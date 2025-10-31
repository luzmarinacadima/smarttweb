<?php
// File: app/Models/SolicitudEstudiante.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitudEstudiante extends Model
{
    use HasFactory;

    protected $fillable = [
        'pasajero_id', 'fotoComprobante', 'observacion', 'isPending', 'isApproved'
    ];

    public function pasajero()
    {
        return $this->belongsTo(Pasajero::class, 'pasajero_id');
    }
}
