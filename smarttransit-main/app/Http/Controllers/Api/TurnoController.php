<?php
// File: app/Http/Controllers/Api/TurnoController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Turno;
use App\Models\Vehiculo;
use App\Events\TurnoFinalizado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class TurnoController extends Controller
{
    // Iniciar turno
    public function iniciar(Request $request)
    {
        $request->validate([
            'vehiculo_id' => 'required|integer|exists:vehiculos,id',
            'ruta_id' => 'required|integer|exists:rutas,id',
        ]);

        $conductor = Auth::user()->conductor;
        if (!$conductor) {
            return response()->json(['message' => 'Solo conductores pueden iniciar turnos.'], 403);
        }

        // ✅ OPTIMIZACIÓN: Solo verificar turnos activos con índice específico
        $turnoActivoExiste = Turno::where('conductor_id', $conductor->id)
            ->where('isActive', true)
            ->exists(); // exists() es más eficiente que count() o first()

        if ($turnoActivoExiste) {
            return response()->json(['message' => 'Ya tienes un turno activo.'], 409);
        }

        // ✅ OPTIMIZACIÓN: Validación de vehículo con select específico
        $vehiculoValido = Vehiculo::where('id', $request->vehiculo_id)
            ->where('conductor_id', $conductor->id)
            ->where('isActive', true) // Solo vehículos activos
            ->select('id') // Solo necesitamos el ID
            ->exists();

        if (!$vehiculoValido) {
            return response()->json(['message' => 'Vehículo no válido o inactivo.'], 403);
        }

        // ✅ OPTIMIZACIÓN: Crear turno con timestamps optimizados
        $turno = Turno::create([
            'conductor_id' => $conductor->id,
            'vehiculo_id' => $request->vehiculo_id,
            'ruta_id' => $request->ruta_id,
            'fechaInicio' => now(),
            'isActive' => true,
        ]);

        // ✅ OPTIMIZACIÓN: Limpiar cache del conductor
        Cache::forget("conductor_turno_activo_{$conductor->id}");

        return response()->json(['turno' => $turno], 201);
    }

    // Finalizar turno
    public function finalizar(Request $request, $id)
    {
        $conductor = Auth::user()->conductor;


        // ✅ OPTIMIZACIÓN: Búsqueda con índices específicos y select mínimo
        $turno = Turno::where('id', $id)
            ->where('conductor_id', $conductor->id)
            ->where('isActive', true)
            ->select('id', 'conductor_id', 'vehiculo_id', 'ruta_id', 'fechaInicio')
            ->firstOrFail();

        // ✅ OPTIMIZACIÓN: Update optimizado
        $turno->update([
            'fechaFin' => now(),
            'isActive' => false,
        ]);

        // Limpiar cache
        Cache::forget("conductor_turno_activo_{$conductor->id}");

        // Emitir evento
        Log::info('📍 TURNO: Emitiendo evento turno.finalizado', [
            'turno_id' => $turno->id,
            'ruta_id' => $turno->ruta_id,
        ]);

        broadcast(new TurnoFinalizado($turno->id, $turno->ruta_id, $turno->conductor_id, $turno->vehiculo_id));

        return response()->json(['message' => 'Turno finalizado']);
    }

    // Finalizar forzado - OPTIMIZADO
    public function finalizarForzado(Request $request, $id)
    {
        $conductor = Auth::user()->conductor;

        $turno = Turno::where('id', $id)
            ->where('conductor_id', $conductor->id)
            ->where('isActive', true)
            ->select('id', 'conductor_id', 'vehiculo_id', 'ruta_id')
            ->firstOrFail();

        $turno->update([
            'fechaFin' => now(),
            'isActive' => false,
        ]);

        Cache::forget("conductor_turno_activo_{$conductor->id}");
        broadcast(new TurnoFinalizado($turno->id, $turno->ruta_id, $turno->conductor_id, $turno->vehiculo_id));

        return response()->json(['message' => 'Turno finalizado forzadamente']);
    }

    // Finalizar turno activo forzado - OPTIMIZADO
    public function finalizarTurnoActivoForzado(Request $request)
    {
        $conductor = Auth::user()->conductor;

        // ✅ OPTIMIZACIÓN: Usar cache para turno activo
        $turnoActivo = Cache::remember("conductor_turno_activo_{$conductor->id}", 300, function () use ($conductor) {
            return Turno::where('conductor_id', $conductor->id)
                ->where('isActive', true)
                ->select('id', 'conductor_id', 'vehiculo_id', 'ruta_id')
                ->first();
        });

        if (!$turnoActivo) {
            return response()->json(['message' => 'No hay turno activo para finalizar.'], 200);
        }

        $turnoActivo->update([
            'fechaFin' => now(),
            'isActive' => false,
        ]);

        Cache::forget("conductor_turno_activo_{$conductor->id}");
        broadcast(new TurnoFinalizado($turnoActivo->id, $turnoActivo->ruta_id, $turnoActivo->conductor_id, $turnoActivo->vehiculo_id));

        return response()->json(['message' => 'Turno activo finalizado forzadamente']);
    }

    // Obtener turno activo - OPTIMIZADO CON CACHE
    public function obtenerTurnoActivo()
    {
        $conductor = Auth::user()->conductor;

        // ✅ MODIFICACIÓN: Incluir cantidadPasaje en la consulta
        $turno = Cache::remember("conductor_turno_activo_{$conductor->id}", 300, function () use ($conductor) {
            return Turno::where('conductor_id', $conductor->id)
                ->where('isActive', true)
                ->select('id', 'conductor_id', 'vehiculo_id', 'ruta_id', 'fechaInicio', 'isActive', 'cantidadPasaje', 'totalPasaje') // ✅ AGREGADO cantidadPasaje y totalPasaje
                ->first();
        });

        return response()->json(['turno' => $turno], 200);
    }

    // ✅ NUEVO: Historial de turnos con paginación para manejar el crecimiento
    public function historial(Request $request)
    {
        $conductor = Auth::user()->conductor;

        // Validar parámetros de paginación
        $request->validate([
            'page' => 'integer|min:1',
            'per_page' => 'integer|min:1|max:50',
            'desde' => 'date_format:Y-m-d',
            'hasta' => 'date_format:Y-m-d',
        ]);

        $perPage = $request->get('per_page', 15);

        // ✅ OPTIMIZACIÓN: Query con filtros de fecha para manejar volumen
        $query = Turno::where('conductor_id', $conductor->id)
            ->where('isActive', false) // Solo turnos finalizados
            ->select('id', 'fechaInicio', 'fechaFin', 'totalPasaje', 'cantidadPasaje', 'vehiculo_id', 'ruta_id')
            ->with(['vehiculo:id,placa', 'ruta:id,descripcion'])
            ->orderByDesc('fechaInicio');

        // Filtros de fecha
        if ($request->has('desde')) {
            $query->whereDate('fechaInicio', '>=', $request->desde);
        }

        if ($request->has('hasta')) {
            $query->whereDate('fechaInicio', '<=', $request->hasta);
        }

        // Si no hay filtros, limitar a últimos 30 días para rendimiento
        if (!$request->has('desde') && !$request->has('hasta')) {
            $query->where('fechaInicio', '>=', Carbon::now()->subDays(30));
        }

        $turnos = $query->paginate($perPage);

        return response()->json($turnos);
    }

    // ✅ NUEVO: Estadísticas del conductor (para dashboards)
    public function estadisticas(Request $request)
    {
        $conductor = Auth::user()->conductor;

        $request->validate([
            'periodo' => 'in:hoy,semana,mes',
        ]);

        $periodo = $request->get('periodo', 'mes');

        // Definir rango de fechas
        $fechaInicio = match ($periodo) {
            'hoy' => Carbon::today(),
            'semana' => Carbon::now()->startOfWeek(),
            'mes' => Carbon::now()->startOfMonth(),
        };

        // ✅ OPTIMIZACIÓN: Usar cache para estadísticas
        $cacheKey = "estadisticas_conductor_{$conductor->id}_{$periodo}_" . $fechaInicio->format('Y-m-d');

        $estadisticas = Cache::remember($cacheKey, 900, function () use ($conductor, $fechaInicio) { // 15 min cache
            return [
                'turnos_completados' => Turno::where('conductor_id', $conductor->id)
                    ->where('isActive', false)
                    ->where('fechaInicio', '>=', $fechaInicio)
                    ->count(),

                'total_pasajeros' => Turno::where('conductor_id', $conductor->id)
                    ->where('isActive', false)
                    ->where('fechaInicio', '>=', $fechaInicio)
                    ->sum('cantidadPasaje'),

                'total_ingresos' => Turno::where('conductor_id', $conductor->id)
                    ->where('isActive', false)
                    ->where('fechaInicio', '>=', $fechaInicio)
                    ->sum('totalPasaje'),

                'promedio_duracion' => Turno::where('conductor_id', $conductor->id)
                    ->where('isActive', false)
                    ->where('fechaInicio', '>=', $fechaInicio)
                    ->whereNotNull('fechaFin')
                    ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, fechaInicio, fechaFin)) as promedio')
                    ->value('promedio') ?? 0,
            ];
        });

        return response()->json($estadisticas);
    }
}
