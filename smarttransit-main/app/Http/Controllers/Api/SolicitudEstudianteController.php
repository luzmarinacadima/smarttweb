<?php
// File: app/Http/Controllers/api/SolicitudEstudianteController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SolicitudEstudiante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SolicitudEstudianteController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'fotoComprobante' => 'required|image|mimes:jpeg,png,jpg|max:4096'
        ]);

        $pasajero = Auth::user()->pasajero;
        if (!$pasajero) {
            return response()->json(['message' => 'Solo pasajeros pueden solicitar verificación'], 403);
        }

        $rutaComprobante = $request->file('fotoComprobante')->store('verificacion/estudiantes', 'public');

        $verificacion = SolicitudEstudiante::create([
            'pasajero_id' => $pasajero->id,
            'fotoComprobante' => $rutaComprobante,
            'isPending' => true,
            'isApproved' => false,
        ]);

        return response()->json(['message' => 'Solicitud enviada', 'verificacion' => $verificacion]);
    }
}
