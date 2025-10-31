<?php

namespace App\Http\Controllers;

use App\Models\Asociacion;
use App\Models\Linea;
use App\Models\Ruta;
use App\Models\Conductor;
use App\Models\Vehiculo;
use App\Models\Turno;
use App\Models\Pasaje;
use App\Models\Gerente;
use App\Models\Pasajero;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    // Vista principal de reportes
    public function index()
    {
        $user = Auth::user();
        return view('reportes.index', compact('user'));
    }

    public function recaudacionActividad(Request $request)
    {
        $user = Auth::user();

        // Filtros
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');
        $lineaId = $request->input('linea_id');
        $rutaId = $request->input('ruta_id');
        $conductorId = $request->input('conductor_id');
        $vehiculoId = $request->input('vehiculo_id');

        // Base query: solo turnos activos en rango de fechas
        $query = \App\Models\Turno::with(['ruta.linea', 'vehiculo', 'conductor', 'pasajes'])
            ->whereBetween('fechaInicio', [$fechaInicio ?? now()->startOfMonth(), $fechaFin ?? now()]);

        // Filtros por rol
        if ($user->isGerente) {
            $asociacionId = $user->gerente->asociacion->id;
            $query->whereHas('ruta.linea', function ($q) use ($asociacionId) {
                $q->where('asociacion_id', $asociacionId);
            });
        }
        // Filtros personalizados
        if ($lineaId) $query->whereHas('ruta.linea', fn($q) => $q->where('id', $lineaId));
        if ($rutaId) $query->where('ruta_id', $rutaId);
        if ($conductorId) $query->where('conductor_id', $conductorId);
        if ($vehiculoId) $query->where('vehiculo_id', $vehiculoId);

        $turnos = $query->get();

        // Agrupación y resumen
        $resumen = $turnos->groupBy(fn($t) => $t->ruta->linea->numero ?? 'Sin Línea')->map(function ($grupo) {
            return [
                'cantidad_turnos' => $grupo->count(),
                'cantidad_pasajes' => $grupo->sum('cantidadPasaje'),
                'total_recaudado' => $grupo->sum('totalPasaje'),
            ];
        });

        // Para filtros dinámicos en la vista
        $lineas = $user->isAdmin ? \App\Models\Linea::all() : $user->gerente->asociacion->lineas;
        $rutas = $lineaId ? \App\Models\Ruta::where('linea_id', $lineaId)->get() : [];
        $conductores = $user->isAdmin ? \App\Models\Conductor::all() : $user->gerente->asociacion->conductores;
        $vehiculos = $lineaId ? \App\Models\Vehiculo::where('linea_id', $lineaId)->get() : [];

        return view('reportes.recaudacion_actividad', compact('turnos', 'resumen', 'lineas', 'rutas', 'conductores', 'vehiculos', 'user'));
    }

    public function pasajerosRecargas(Request $request)
    {
        $user = Auth::user();

        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');
        $tipo = $request->input('tipo'); // estudiante/no

        if ($user->isAdmin) {
            $query = \App\Models\Pasajero::with(['usuario', 'pasajes', 'recargas']);
            if ($tipo !== null) {
                $query->where('isEstudiante', $tipo === 'estudiante');
            }
            $pasajeros = $query->get();
            return view('reportes.pasajeros_recargas_admin', compact('pasajeros', 'fechaInicio', 'fechaFin', 'tipo'));
        } else {
            // Gerente: solo estadísticas agregadas de pasajeros que han usado sus líneas/rutas
            $asociacionId = $user->gerente->asociacion->id;
            $turnosIds = \App\Models\Turno::whereHas('ruta.linea', function ($q) use ($asociacionId) {
                $q->where('asociacion_id', $asociacionId);
            })->pluck('id');
            $pasajes = \App\Models\Pasaje::whereIn('turno_id', $turnosIds)
                ->when($fechaInicio, fn($q) => $q->whereDate('created_at', '>=', $fechaInicio))
                ->when($fechaFin, fn($q) => $q->whereDate('created_at', '<=', $fechaFin))
                ->get();

            $totalViajes = $pasajes->count();
            $totalPasajeros = $pasajes->unique('pasajero_id')->count();
            $totalMonto = $pasajes->sum('costo');
            $promedioViajesPorPasajero = $totalPasajeros ? round($totalViajes / $totalPasajeros, 2) : 0;
            $promedioMontoPorPasajero = $totalPasajeros ? round($totalMonto / $totalPasajeros, 2) : 0;

            return view('reportes.pasajeros_recargas_gerente', compact(
                'totalViajes',
                'totalPasajeros',
                'totalMonto',
                'promedioViajesPorPasajero',
                'promedioMontoPorPasajero',
                'fechaInicio',
                'fechaFin'
            ));
        }
    }
}
