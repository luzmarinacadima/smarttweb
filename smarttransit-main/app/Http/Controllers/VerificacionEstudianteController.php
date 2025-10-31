<?php
// File: app/Http/Controllers/VerificacionEstudianteController.php
namespace App\Http\Controllers;

use App\Models\SolicitudEstudiante;
use App\Notifications\EstudianteVerificadoNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class VerificacionEstudianteController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user->isAdmin) abort(403);

        $solicitudes = SolicitudEstudiante::with('pasajero.usuario')->latest()->get();
        return view('verificacion_estudiantes.index', compact('solicitudes'));
    }

    public function show($id)
    {
        $user = Auth::user();
        if (!$user->isAdmin) abort(403);

        $solicitud = SolicitudEstudiante::with('pasajero.usuario')->findOrFail($id);
        return view('verificacion_estudiantes.show', compact('solicitud'));
    }

    public function aprobar($id)
    {
        $solicitud = SolicitudEstudiante::findOrFail($id);
        $solicitud->isPending = false;
        $solicitud->isApproved = true;
        $solicitud->observacion = 'Verificación de estudiante aprobada automáticamente.';
        $solicitud->save();

        // Marca al pasajero como estudiante
        $pasajero = $solicitud->pasajero;
        $pasajero->isEstudiante = true;
        $pasajero->save();

        // Notifica push si tiene token
        if ($pasajero->push_token) {
            try {
                $pasajero->notify(new EstudianteVerificadoNotification(true));
            } catch (\Throwable $e) {
                Log::warning('Error enviando notificación de verificación aprobada', [
                    'error' => $e->getMessage(),
                    'pasajero_id' => $pasajero->id,
                ]);
            }
        }

        return redirect()->route('verificacion-estudiantes.index')->with('success', 'Verificación aprobada correctamente.');
    }

    // En rechazar()
    public function rechazar(Request $request, $id)
    {
        $solicitud = SolicitudEstudiante::findOrFail($id);

        $request->validate([
            'observacion' => 'required|string|max:255',
        ]);

        $solicitud->isPending = false;
        $solicitud->isApproved = false;
        $solicitud->observacion = $request->observacion;
        $solicitud->save();

        // Notifica push al pasajero si tiene token
        $pasajero = $solicitud->pasajero;
        if ($pasajero->push_token) {
            try {
                $pasajero->notify(new EstudianteVerificadoNotification(false, $request->observacion));
            } catch (\Throwable $e) {
                Log::warning('Error enviando notificación de verificación rechazada', [
                    'error' => $e->getMessage(),
                    'pasajero_id' => $pasajero->id,
                ]);
            }
        }

        return redirect()->route('verificacion-estudiantes.index')->with('success', 'Verificación rechazada correctamente.');
    }
}
