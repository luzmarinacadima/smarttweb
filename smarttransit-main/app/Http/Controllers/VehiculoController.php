<?php
// File: app/Http/Controllers/VehiculoController.php
namespace App\Http\Controllers;

use App\Models\Vehiculo;
use App\Models\Linea;
use App\Models\SolicitudVehiculo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class VehiculoController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->isAdmin) {
            $vehiculos = Vehiculo::with('linea', 'conductor')->get();
        } elseif ($user->isGerente) {
            $lineas = $user->gerente->asociacion->lineas->pluck('id');
            $vehiculos = Vehiculo::with('linea', 'conductor')
                ->whereIn('linea_id', $lineas)->get();
        } else {
            abort(403);
        }
        return view('vehiculos.index', compact('vehiculos'));
    }

    public function create()
    {
        $user = Auth::user();
        if ($user->isAdmin) {
            $lineas = Linea::all();
            return view('vehiculos.create', compact('lineas'));
        } elseif ($user->isGerente) {
            $lineas = $user->gerente->asociacion->lineas;
            return view('vehiculos.create', compact('lineas'));
        } else {
            abort(403);
        }
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'modelo'    => 'required|string|max:50',
            'año'       => 'required|string|max:10',
            'placa'     => 'required|string|max:20|unique:vehiculos,placa',
            'color'     => 'nullable|string|max:20',
            'linea_id'  => 'required|exists:lineas,id',
            'fotoPlaca' => 'required|image|mimes:jpeg,png,jpg|max:4096',
            'fotoFrontalLateral' => 'required|image|mimes:jpeg,png,jpg|max:4096',
        ]);

        // Almacenar fotos para el vehículo y la solicitud (con nombres únicos)
        $rutaPlaca = $request->file('fotoPlaca')->store('vehiculos', 'public');
        $rutaPlacaSolicitud = $request->file('fotoPlaca')->store('solicitud_vehiculos', 'public');
        $rutaFrontal = $request->file('fotoFrontalLateral')->store('vehiculos', 'public');
        $rutaFrontalSolicitud = $request->file('fotoFrontalLateral')->store('solicitud_vehiculos', 'public');

        if ($user->isAdmin) {
            $vehiculo = Vehiculo::create([
                'modelo'    => $request->modelo,
                'año'       => $request->año,
                'placa'     => $request->placa,
                'color'     => $request->color,
                'linea_id'  => $request->linea_id,
                'fotoPlaca' => $rutaPlaca,
                'fotoFrontalLateral' => $rutaFrontal,
                'isApproved' => true,
                'isActive'  => true,
            ]);
            return redirect()->route('vehiculos.index')->with('success', 'Vehículo creado y aprobado correctamente.');
        } elseif ($user->isGerente) {
            $linea = Linea::find($request->linea_id);
            $asociacion = $linea ? $linea->asociacion : null;
            // Crear vehículo en estado pendiente
            $vehiculo = Vehiculo::create([
                'modelo'    => $request->modelo,
                'año'       => $request->año,
                'placa'     => $request->placa,
                'color'     => $request->color,
                'linea_id'  => $request->linea_id,
                'fotoPlaca' => $rutaPlacaSolicitud,
                'fotoFrontalLateral' => $rutaFrontalSolicitud,
                'isApproved' => false,
                'isActive'  => false,
            ]);
            // Crear la solicitud de alta
            SolicitudVehiculo::create([
                'vehiculo_id' => $vehiculo->id,
                'tipoSolicitud' => 'alta',
                'fotoPlacaNueva' => $rutaPlaca,
                'fotoFrontalLateralNueva' => $rutaFrontal,
                'isPending' => true,
                'isApproved' => false,
                // Datos relevantes:
                'modelo' => $vehiculo->modelo,
                'año' => $vehiculo->año,
                'placa' => $vehiculo->placa,
                'color' => $vehiculo->color,
                'linea_nombre' => $linea ? $linea->numero : null,
                'asociacion_nombre' => $asociacion ? $asociacion->nombre : null,
            ]);
            return redirect()->route('vehiculos.index')->with('success', 'Solicitud de alta enviada. El vehículo será revisado por el administrador.');
        }
        abort(403);
    }

    public function edit($id)
    {
        $vehiculo = Vehiculo::findOrFail($id);
        $user = Auth::user();

        if ($user->isAdmin) {
            $lineas = Linea::all();
            return view('vehiculos.edit', compact('vehiculo', 'lineas'));
        } elseif ($user->isGerente) {
            $lineas = $user->gerente->asociacion->lineas;
            // Solo puede editar si pertenece a su asociación
            if (!$lineas->contains('id', $vehiculo->linea_id)) {
                abort(403);
            }
            return view('vehiculos.edit', compact('vehiculo', 'lineas'));
        }
        abort(403);
    }

    public function show($id)
    {
        $vehiculo = Vehiculo::with('linea', 'conductor')->findOrFail($id);
        return view('vehiculos.show', compact('vehiculo'));
    }

    public function update(Request $request, $id)
    {
        $vehiculo = Vehiculo::findOrFail($id);
        $user = Auth::user();

        $request->validate([
            'modelo'    => 'required|string|max:50',
            'año'       => 'required|string|max:10',
            'placa'     => 'required|string|max:20|unique:vehiculos,placa,' . $vehiculo->id,
            'color'     => 'nullable|string|max:20',
            'linea_id'  => 'required|exists:lineas,id',
            'fotoPlaca' => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
            'fotoFrontalLateral' => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
        ]);

        if ($user->isAdmin) {
            // Si sube nuevas fotos, reemplazar
            if ($request->hasFile('fotoPlaca')) {
                Storage::disk('public')->delete($vehiculo->fotoPlaca);
                $vehiculo->fotoPlaca = $request->file('fotoPlaca')->store('vehiculos', 'public');
            }
            if ($request->hasFile('fotoFrontalLateral')) {
                Storage::disk('public')->delete($vehiculo->fotoFrontalLateral);
                $vehiculo->fotoFrontalLateral = $request->file('fotoFrontalLateral')->store('vehiculos', 'public');
            }
            $vehiculo->update([
                'modelo' => $request->modelo,
                'año' => $request->año,
                'placa' => $request->placa,
                'color' => $request->color,
                'linea_id' => $request->linea_id,
            ]);
            $vehiculo->save();

            return redirect()->route('vehiculos.index')->with('success', 'Vehículo actualizado correctamente.');
        } elseif ($user->isGerente) {
            // Solo permite editar si es de su asociación
            $lineas = $user->gerente->asociacion->lineas;
            if (!$lineas->contains('id', $vehiculo->linea_id)) {
                abort(403);
            }

            // Subir solo las fotos cambiadas (pueden ser nulas)
            $rutaPlacaNueva = null;
            $rutaFrontalNueva = null;
            if ($request->hasFile('fotoPlaca')) {
                $rutaPlacaNueva = $request->file('fotoPlaca')->store('vehiculos', 'public');
            }
            if ($request->hasFile('fotoFrontalLateral')) {
                $rutaFrontalNueva = $request->file('fotoFrontalLateral')->store('vehiculos', 'public');
            }
            // Crear solicitud de edición
            SolicitudVehiculo::create([
                'vehiculo_id' => $vehiculo->id,
                'tipoSolicitud' => 'edicion',
                'fotoPlacaNueva' => $rutaPlacaNueva,
                'fotoFrontalLateralNueva' => $rutaFrontalNueva,
                'isPending' => true,
                'isApproved' => false,
                'observacion' => $request->input('observacion', null),
            ]);
            // No se actualiza el registro real del vehículo hasta que apruebe el admin
            return redirect()->route('vehiculos.index')->with('success', 'Solicitud de edición enviada. El administrador revisará los cambios.');
        }
        abort(403);
    }

    public function destroy($id)
    {
        $vehiculo = Vehiculo::findOrFail($id);
        $user = Auth::user();

        if ($user->isAdmin) {
            // Elimina fotos del storage
            Storage::disk('public')->delete([$vehiculo->fotoPlaca, $vehiculo->fotoFrontalLateral]);
            $vehiculo->delete();
            return redirect()->route('vehiculos.index')->with('success', 'Vehículo eliminado correctamente.');
        }
        abort(403);
    }

    // Método para activar/desactivar (opcional)
    public function toggleActive($id)
    {
        $vehiculo = Vehiculo::findOrFail($id);
        $vehiculo->isActive = !$vehiculo->isActive;
        $vehiculo->save();
        return redirect()->route('vehiculos.index')->with('success', 'Estado actualizado correctamente.');
    }

    // Mostrar formulario de asignación
    public function asignarConductorForm($id)
    {
        $vehiculo = Vehiculo::findOrFail($id);
        $user = Auth::user();

        if (!$vehiculo->isApproved) {
            abort(403, 'Solo se puede asignar conductor a un vehículo aprobado.');
        }

        // Solo admin o gerente de la asociación pueden hacerlo
        if ($user->isGerente && !$user->gerente->asociacion->lineas->contains('id', $vehiculo->linea_id)) {
            abort(403);
        }

        // Obtener conductores de la asociación de la línea del vehículo
        $asociacion = $vehiculo->linea->asociacion;

        // Solo conductores de la asociación que NO tengan vehículo asignado,
        // o el conductor actualmente asignado a este vehículo
        $conductores = $asociacion->conductores()
            ->where(function ($q) use ($vehiculo) {
                $q->whereDoesntHave('vehiculo')
                    ->orWhere('id', $vehiculo->conductor_id);
            })
            ->get();

        return view('vehiculos.asignar_conductor', compact('vehiculo', 'conductores', 'asociacion'));
    }

    // Asignar o quitar conductor
    public function asignarConductor(Request $request, $id)
    {
        $vehiculo = Vehiculo::findOrFail($id);
        $user = Auth::user();

        if (!$vehiculo->isApproved) {
            abort(403, 'Solo se puede asignar conductor a un vehículo aprobado.');
        }

        if ($user->isGerente && !$user->gerente->asociacion->lineas->contains('id', $vehiculo->linea_id)) {
            abort(403);
        }

        $request->validate([
            'conductor_id' => 'nullable|exists:conductors,id',
        ]);

        // Validar que el conductor no esté en otro vehículo
        if ($request->conductor_id) {
            $yaAsignado = Vehiculo::where('conductor_id', $request->conductor_id)
                ->where('id', '!=', $vehiculo->id)
                ->exists();
            if ($yaAsignado) {
                return back()->with('error', 'El conductor ya está asignado a otro vehículo.');
            }
        }

        $vehiculo->conductor_id = $request->conductor_id; // Puede ser null para quitar conductor
        $vehiculo->save();

        return redirect()->route('vehiculos.index')->with('success', 'Conductor asignado correctamente.');
    }
}
