<?php
// File: app/Http/Controllers/SolicitudVehiculoController.php
namespace App\Http\Controllers;

use App\Models\SolicitudVehiculo;
use App\Models\Vehiculo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SolicitudVehiculoController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin) {
            $solicitudes = SolicitudVehiculo::with(['vehiculo.linea.asociacion'])->latest()->get();
        } elseif ($user->isGerente) {
            $asociacionNombre = $user->gerente->asociacion->nombre;
            $solicitudes = SolicitudVehiculo::where(function ($q) use ($asociacionNombre) {
                $q->whereHas('vehiculo.linea.asociacion', function ($q2) use ($asociacionNombre) {
                    $q2->where('nombre', $asociacionNombre);
                })
                    ->orWhere('asociacion_nombre', $asociacionNombre);
            })->with(['vehiculo.linea.asociacion'])->latest()->get();
        } else {
            abort(403);
        }

        return view('solicitud_vehiculos.index', compact('solicitudes'));
    }

    public function show($id)
    {
        $user = Auth::user();
        $solicitud = SolicitudVehiculo::with('vehiculo.linea.asociacion')->findOrFail($id);

        // Solo admin o gerente de la asociación pueden ver
        if ($user->isAdmin) {
            return view('solicitud_vehiculos.show', compact('solicitud'));
        }

        if ($user->isGerente) {
            $asociacionGerente = $user->gerente->asociacion->nombre;
            // Si el vehículo existe, compara por la relación
            if ($solicitud->vehiculo && $solicitud->vehiculo->asociacion && $solicitud->vehiculo->asociacion->nombre == $asociacionGerente) {
                return view('solicitud_vehiculos.show', compact('solicitud'));
            }
            // Si el vehículo fue eliminado, compara por el campo guardado en la solicitud
            if (!$solicitud->vehiculo && $solicitud->asociacion_nombre == $asociacionGerente) {
                return view('solicitud_vehiculos.show', compact('solicitud'));
            }
        }

        abort(403);
    }

    public function aprobar($id)
    {
        $solicitud = SolicitudVehiculo::findOrFail($id);
        $vehiculo = $solicitud->vehiculo;

        if ($solicitud->tipoSolicitud === 'alta') {
            $vehiculo->isApproved = true;
            $vehiculo->isActive = true;
            $vehiculo->save();
            // Las fotos ya están en el vehículo
        } elseif ($solicitud->tipoSolicitud === 'edicion') {
            // Si hay fotos nuevas, reemplaza y elimina las viejas
            if ($solicitud->fotoPlacaNueva) {
                Storage::disk('public')->delete($vehiculo->fotoPlaca);
                $vehiculo->fotoPlaca = $solicitud->fotoPlacaNueva;
            }
            if ($solicitud->fotoFrontalLateralNueva) {
                Storage::disk('public')->delete($vehiculo->fotoFrontalLateral);
                $vehiculo->fotoFrontalLateral = $solicitud->fotoFrontalLateralNueva;
            }
            $vehiculo->save();
        }

        $solicitud->isPending = false;
        $solicitud->isApproved = true;
        $solicitud->observacion = $solicitud->tipoSolicitud === 'alta'
            ? 'Alta de vehículo aprobada automáticamente.'
            : 'Edición de vehículo aprobada automáticamente.';
        $solicitud->save();

        return redirect()->route('solicitud-vehiculos.index')->with('success', 'Solicitud aprobada correctamente.');
    }

    public function rechazar(Request $request, $id)
    {
        $solicitud = SolicitudVehiculo::findOrFail($id);
        $vehiculo = $solicitud->vehiculo;

        $request->validate([
            'observacion' => 'required|string|max:255',
        ]);

        if ($solicitud->tipoSolicitud === 'alta') {
            // Elimina fotos y el vehículo, pero NO la solicitud
            if ($vehiculo) {
                Storage::disk('public')->delete([$vehiculo->fotoPlaca, $vehiculo->fotoFrontalLateral]);
                $vehiculo->delete();
            }
        } elseif ($solicitud->tipoSolicitud === 'edicion') {
            // Solo elimina las fotos nuevas de la solicitud
            if ($solicitud->fotoPlacaNueva) Storage::disk('public')->delete($solicitud->fotoPlacaNueva);
            if ($solicitud->fotoFrontalLateralNueva) Storage::disk('public')->delete($solicitud->fotoFrontalLateralNueva);
            // El vehículo queda igual
        }

        $solicitud->isPending = false;
        $solicitud->isApproved = false;
        $solicitud->observacion = $request->observacion;
        $solicitud->save();

        // NO elimines la solicitud aquí

        return redirect()->route('solicitud-vehiculos.index')->with('success', 'Solicitud rechazada correctamente.');
    }
}
