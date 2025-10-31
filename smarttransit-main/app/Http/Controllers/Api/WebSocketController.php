<?php
// File: app/Http/Controllers/api/WebSocketController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Events\UbicacionEnTiempoReal;
use App\Models\Turno;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class WebSocketController extends Controller
{
    /**
     * Transmite ubicación en tiempo real con mínimas consultas DB
     * OPTIMIZACIÓN: Los datos estáticos vienen desde la app
     */
    public function transmitirUbicacion(Request $request)
    {
        Log::info('📍 WEBSOCKET: Transmitiendo ubicación', [
            'user_id' => Auth::id(),
            'request_data' => $request->all()
        ]);

        $request->validate([
            'turno_id' => 'required|integer',
            'ruta_id' => 'required|integer',
            'ubicacion.latitud' => 'required|numeric',
            'ubicacion.longitud' => 'required|numeric',
            // NUEVOS: Datos estáticos enviados desde la app
            'nombre_conductor' => 'required|string|max:255',
            'placa_vehiculo' => 'required|string|max:20',
            'vehiculo_id' => 'required|integer',
        ]);

        $conductor = Auth::user()->conductor;
        $turnoId = $request->turno_id;
        
        // Usar cache para reducir DB queries en validación de turno
        $cacheKey = "turno_activo_{$turnoId}_{$conductor->id}";
        $turnoValido = Cache::remember($cacheKey, 30, function () use ($turnoId, $conductor, $request) {
            return Turno::where('id', $turnoId)
                ->where('conductor_id', $conductor->id)
                ->where('ruta_id', $request->ruta_id)
                ->where('isActive', true)
                ->exists();
        });

        if (!$turnoValido) {
            // Invalidar cache si el turno no es válido
            Cache::forget($cacheKey);
            
            Log::warning('📍 WEBSOCKET: Turno no válido', [
                'turno_id' => $turnoId,
                'conductor_id' => $conductor->id,
                'ruta_id' => $request->ruta_id
            ]);
            return response()->json(['message' => 'Turno no válido o inactivo.'], 403);
        }

        // ⚡ OPTIMIZACIÓN: Datos estáticos vienen desde la app, sin query DB
        $broadcastData = [
            'turno_id' => $turnoId,
            'conductor_id' => $conductor->id,
            'vehiculo_id' => $request->vehiculo_id,
            'ruta_id' => $request->ruta_id,
            'ubicacion' => $request->ubicacion,
            'timestamp' => now()->toISOString(),
            'nombre_conductor' => $request->nombre_conductor,
            'placa_vehiculo' => $request->placa_vehiculo,
        ];

        // 📊 SISTEMA HÍBRIDO para detección de abandono:
        // Solo actualizamos timestamp cada 5 transmisiones para balance performance/robustez
        $this->actualizarTimestampTurno($turnoId, $conductor->id);

        Log::info('📍 WEBSOCKET: Enviando broadcast', [
            'channel' => "ruta.{$request->ruta_id}",
            'event' => 'ubicacion.actualizada',
            'data' => $broadcastData
        ]);

        // Transmitir ubicación (sin consultar datos relacionados)
        broadcast(new UbicacionEnTiempoReal($broadcastData));

        Log::info('📍 WEBSOCKET: Broadcast enviado exitosamente');

        return response()->json(['status' => 'transmitted']);
    }

    /**
     * Sistema híbrido para actualizar timestamp: 
     * Solo actualiza cada 5 transmisiones (reducir 80% las writes DB)
     */
    private function actualizarTimestampTurno($turnoId, $conductorId)
    {
        $cacheKey = "timestamp_counter_{$turnoId}_{$conductorId}";
        $contador = Cache::get($cacheKey, 0) + 1;
        
        // Actualizar timestamp cada 5 transmisiones (12 segundos aprox si se envía cada 2-3s)
        if ($contador >= 5) {
            Turno::where('id', $turnoId)
                ->where('conductor_id', $conductorId)
                ->where('isActive', true)
                ->update(['updated_at' => now()]);
            
            Cache::put($cacheKey, 0, 300); // Reset contador
            
            Log::debug("📍 Timestamp actualizado para turno {$turnoId}");
        } else {
            Cache::put($cacheKey, $contador, 300); // Cache por 5 minutos
        }
    }
}