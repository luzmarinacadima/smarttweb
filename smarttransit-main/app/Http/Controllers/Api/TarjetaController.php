<?php
// File: app/Http/Controllers/Api/TarjetaController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tarjeta;
use App\Models\Pasaje;
use Illuminate\Support\Facades\Log;

class TarjetaController extends Controller
{
    /**
     * Activar/Desactivar tarjeta NFC del pasajero
     */
    public function toggleStatus(Request $request)
    {
        $request->validate([
            'is_active' => 'required|boolean'
        ]);

        $user = $request->user();
        
        if (!$user->isPasajero || !$user->pasajero) {
            return response()->json([
                'success' => false,
                'message' => 'Solo los pasajeros pueden gestionar tarjetas NFC'
            ], 403);
        }

        $tarjeta = $user->pasajero->tarjeta;
        
        if (!$tarjeta) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes una tarjeta NFC registrada'
            ], 404);
        }

        $tarjeta->isActive = $request->is_active;
        $tarjeta->save();

        Log::info('📱 TARJETA NFC: Estado cambiado', [
            'pasajero_id' => $user->pasajero->id,
            'tarjeta_id' => $tarjeta->id,
            'nuevo_estado' => $request->is_active ? 'ACTIVA' : 'INACTIVA'
        ]);

        return response()->json([
            'success' => true,
            'message' => $request->is_active ? 'Tarjeta activada' : 'Tarjeta desactivada',
            'tarjeta' => [
                'id' => $tarjeta->id,
                'codigo' => $tarjeta->codigo,
                'isActive' => $tarjeta->isActive,
                'updated_at' => $tarjeta->updated_at,
            ]
        ]);
    }

    /**
     * Obtener historial de pagos optimizado con paginación
     */
    public function historialPagos(Request $request)
    {
        $request->validate([
            'page' => 'sometimes|integer|min:1',
            'per_page' => 'sometimes|integer|min:5|max:50',
            'desde' => 'sometimes|date',
            'hasta' => 'sometimes|date|after_or_equal:desde',
        ]);

        $user = $request->user();
        
        if (!$user->isPasajero || !$user->pasajero) {
            return response()->json([
                'success' => false,
                'message' => 'Solo los pasajeros pueden ver historial de pagos'
            ], 403);
        }

        $perPage = $request->input('per_page', 20);
        $desde = $request->input('desde');
        $hasta = $request->input('hasta');

        // Query optimizada con índices
        $query = Pasaje::where('pasajero_id', $user->pasajero->id)
                      ->select('id', 'costo', 'fecha', 'numeroLinea', 'tipoPago', 'created_at')
                      ->orderBy('fecha', 'desc');

        // Filtros de fecha si se proporcionan
        if ($desde) {
            $query->whereDate('fecha', '>=', $desde);
        }
        if ($hasta) {
            $query->whereDate('fecha', '<=', $hasta);
        }

        // Paginación
        $pagos = $query->paginate($perPage);

        // Estadísticas rápidas (últimos 30 días)
        $estadisticas = $this->obtenerEstadisticas($user->pasajero->id);

        Log::info('📊 HISTORIAL PAGOS: Consulta realizada', [
            'pasajero_id' => $user->pasajero->id,
            'total_registros' => $pagos->total(),
            'pagina' => $pagos->currentPage(),
            'filtros' => compact('desde', 'hasta')
        ]);

        return response()->json([
            'success' => true,
            'pagos' => [
                'data' => $pagos->items(),
                'current_page' => $pagos->currentPage(),
                'last_page' => $pagos->lastPage(),
                'per_page' => $pagos->perPage(),
                'total' => $pagos->total(),
                'from' => $pagos->firstItem(),
                'to' => $pagos->lastItem(),
            ],
            'estadisticas' => $estadisticas
        ]);
    }

    /**
     * Obtener estadísticas de pagos (últimos 30 días)
     */
    private function obtenerEstadisticas($pasajeroId)
    {
        $fechaInicio = now()->subDays(30);
        
        // Consulta optimizada para estadísticas
        $estadisticas = Pasaje::where('pasajero_id', $pasajeroId)
                             ->where('fecha', '>=', $fechaInicio)
                             ->selectRaw('
                                 COUNT(*) as total_viajes,
                                 SUM(costo) as total_gastado,
                                 AVG(costo) as promedio_por_viaje,
                                 COUNT(CASE WHEN tipoPago = "nfc_card" THEN 1 END) as pagos_tarjeta,
                                 COUNT(CASE WHEN tipoPago = "nfc_phone" THEN 1 END) as pagos_celular
                             ')
                             ->first();

        return [
            'ultimos_30_dias' => [
                'total_viajes' => $estadisticas->total_viajes ?? 0,
                'total_gastado' => round($estadisticas->total_gastado ?? 0, 2),
                'promedio_por_viaje' => round($estadisticas->promedio_por_viaje ?? 0, 2),
                'pagos_con_tarjeta' => $estadisticas->pagos_tarjeta ?? 0,
                'pagos_con_celular' => $estadisticas->pagos_celular ?? 0,
            ]
        ];
    }
}
