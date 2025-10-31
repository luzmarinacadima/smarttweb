<?php
// File: app/Http/Controllers/Api/PagoNFCController.php (OPTIMIZADO)
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Turno;
use App\Models\Pasajero;
use App\Models\Tarjeta;
use App\Models\Pasaje;
use App\Models\Asociacion;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Notifications\PagoRecibidoConductorNotification;
use App\Notifications\PagoProcesadoPasajeroNotification;

class PagoNFCController extends Controller
{
    public function pagar(Request $request)
    {
        // Log para debugging
        Log::info('💳 PAGO NFC: Solicitud recibida', $request->all());

        // Validación inicial - solo requiere turno_id y uno de los identificadores
        $request->validate([
            'turno_id' => 'required|integer|exists:turnos,id',
            // Debe tener EXACTAMENTE uno de estos dos
            'tarjeta_uid' => 'required_without:pasajero_id|string',
            'pasajero_id' => 'required_without:tarjeta_uid|integer|exists:pasajeros,id',
            
            // OPTIMIZACIÓN: Datos del conductor para evitar consultas adicionales
            'conductor_id' => 'sometimes|integer',
            'conductor_nombre' => 'sometimes|string',
            'asociacion_id' => 'sometimes|integer',
            'asociacion_nombre' => 'sometimes|string',
            'vehiculo_id' => 'sometimes|integer',
            'vehiculo_placa' => 'sometimes|string',
            'linea_numero' => 'sometimes|string',
            'ruta_id' => 'sometimes|integer',
            'ruta_descripcion' => 'sometimes|string',
        ]);

        // 1. Validar turno activo (consulta optimizada)
        $turno = Turno::with(['conductor.usuario', 'vehiculo.linea', 'conductor.asociacion'])
                     ->where('id', $request->turno_id)
                     ->where('isActive', true)
                     ->first();

        if (!$turno) {
            Log::warning('💳 PAGO NFC: Turno inactivo o no encontrado', ['turno_id' => $request->turno_id]);
            return response()->json([
                'success' => false, 
                'message' => 'Turno inactivo o no encontrado'
            ], 400);
        }

        // 2. Obtener pasajero según método de pago
        $pasajero = null;
        $metodoPago = null;

        if ($request->has('tarjeta_uid')) {
            // Método 1: Tarjeta NFC física
            $metodoPago = 'nfc_card';
            
            $tarjeta = Tarjeta::where('codigo', $request->tarjeta_uid)
                            ->where('isActive', true)
                            ->with('pasajero.usuario')
                            ->first();

            if (!$tarjeta) {
                Log::warning('💳 PAGO NFC: Tarjeta no válida', ['uid' => $request->tarjeta_uid]);
                return response()->json([
                    'success' => false, 
                    'message' => 'Tarjeta no válida o inactiva'
                ], 400);
            }

            $pasajero = $tarjeta->pasajero;
            Log::info('💳 PAGO NFC: Tarjeta encontrada', [
                'tarjeta_id' => $tarjeta->id,
                'pasajero_id' => $pasajero->id,
                'pasajero_name' => $pasajero->usuario->name
            ]);

        } else {
            // Método 2: Celular del pasajero
            $metodoPago = 'nfc_phone';
            
            $pasajero = Pasajero::with('usuario')
                              ->where('id', $request->pasajero_id)
                              ->first();

            if (!$pasajero) {
                Log::warning('💳 PAGO NFC: Pasajero no encontrado', ['pasajero_id' => $request->pasajero_id]);
                return response()->json([
                    'success' => false, 
                    'message' => 'Pasajero no encontrado'
                ], 400);
            }

            Log::info('💳 PAGO NFC: Pago con celular', [
                'pasajero_id' => $pasajero->id,
                'pasajero_name' => $pasajero->usuario->name
            ]);
        }

        // 3. Validar que el pasajero esté activo
        if (!$pasajero->usuario || !$pasajero->usuario->isActive) {
            Log::warning('💳 PAGO NFC: Pasajero inactivo', ['pasajero_id' => $pasajero->id]);
            return response()->json([
                'success' => false, 
                'message' => 'Cuenta de pasajero inactiva'
            ], 400);
        }

        // 4. Calcular tarifa (con descuento estudiantil)
        $tarifa = $pasajero->isEstudiante ? 1.00 : 2.50;
        
        Log::info('💳 PAGO NFC: Tarifa calculada', [
            'pasajero_id' => $pasajero->id,
            'es_estudiante' => $pasajero->isEstudiante,
            'tarifa' => $tarifa,
            'saldo_actual' => $pasajero->saldo
        ]);

        // 5. Validar saldo suficiente
        if ($pasajero->saldo < $tarifa) {
            Log::warning('💳 PAGO NFC: Saldo insuficiente', [
                'pasajero_id' => $pasajero->id,
                'saldo' => $pasajero->saldo,
                'tarifa_requerida' => $tarifa
            ]);
            return response()->json([
                'success' => false, 
                'message' => 'Saldo insuficiente',
                'saldo_actual' => $pasajero->saldo,
                'tarifa_requerida' => $tarifa
            ], 400);
        }

        // 6. Procesar pago en transacción
        DB::beginTransaction();
        try {
            // Descontar saldo del pasajero
            $saldoAnterior = $pasajero->saldo;
            $pasajero->saldo -= $tarifa;
            $pasajero->save();

            // OPTIMIZACIÓN: Usar datos del conductor si están disponibles
            $numeroLinea = $request->input('linea_numero') ?? 
                          $turno->vehiculo->linea->numero ?? 
                          'Sin línea';

            // Crear registro de pasaje
            $pasaje = Pasaje::create([
                'turno_id' => $turno->id,
                'pasajero_id' => $pasajero->id,
                'costo' => $tarifa,
                'fecha' => now(),
                'numeroLinea' => $numeroLinea,
                'tipoPago' => $metodoPago,
            ]);

            // Actualizar totales del turno
            $turno->cantidadPasaje = ($turno->cantidadPasaje ?? 0) + 1;
            $turno->totalPasaje = ($turno->totalPasaje ?? 0) + $tarifa;
            $turno->save();

            // NUEVA FUNCIONALIDAD: Actualizar saldo de la asociación
            $this->actualizarSaldoAsociacion($turno, $tarifa, $request);

            DB::commit();

            Log::info('💳 PAGO NFC: Pago procesado exitosamente', [
                'pasaje_id' => $pasaje->id,
                'turno_id' => $turno->id,
                'pasajero_id' => $pasajero->id,
                'metodo' => $metodoPago,
                'tarifa' => $tarifa,
                'saldo_anterior' => $saldoAnterior,
                'saldo_nuevo' => $pasajero->saldo,
                'total_pasajes_turno' => $turno->cantidadPasaje,
                'total_dinero_turno' => $turno->totalPasaje
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('💳 PAGO NFC: Error en transacción', [
                'error' => $e->getMessage(),
                'turno_id' => $turno->id,
                'pasajero_id' => $pasajero->id
            ]);
            return response()->json([
                'success' => false, 
                'message' => 'Error interno al procesar el pago'
            ], 500);
        }

        // 7. Enviar notificaciones asíncronas
        $this->enviarNotificaciones($turno, $pasajero, $pasaje, $metodoPago);

        // 8. Respuesta exitosa
        return response()->json([
            'success' => true,
            'message' => 'Pago procesado exitosamente',
            'data' => [
                'transaction_id' => $pasaje->id,
                'amount' => $tarifa,
                'payment_method' => $metodoPago,
                'passenger_name' => $pasajero->usuario->name,
                'is_student' => $pasajero->isEstudiante,
                'new_balance' => $pasajero->saldo,
                'timestamp' => $pasaje->fecha->toIso8601String(),
                'line_number' => $numeroLinea,
                'total_passengers_turn' => $turno->cantidadPasaje,
                'total_amount_turn' => $turno->totalPasaje,
            ]
        ]);
    }

    /**
     * NUEVA FUNCIÓN: Actualizar saldo de la asociación
     */
    private function actualizarSaldoAsociacion($turno, $tarifa, $request)
    {
        try {
            $asociacionId = null;
            
            // OPTIMIZACIÓN: Usar asociacion_id del request si está disponible
            if ($request->has('asociacion_id')) {
                $asociacionId = $request->input('asociacion_id');
                Log::info('💳 OPTIMIZACIÓN: Usando asociacion_id del request', [
                    'asociacion_id' => $asociacionId
                ]);
            } else {
                // Fallback: obtener de la relación del conductor
                $asociacionId = $turno->conductor->asociacion_id ?? null;
                Log::info('💳 FALLBACK: Obteniendo asociacion_id de la BD', [
                    'asociacion_id' => $asociacionId
                ]);
            }
            
            if ($asociacionId) {
                $asociacion = Asociacion::find($asociacionId);
                if ($asociacion) {
                    $saldoAnterior = $asociacion->saldo ?? 0;
                    $asociacion->saldo = $saldoAnterior + $tarifa;
                    $asociacion->save();
                    
                    Log::info('💳 ASOCIACIÓN: Saldo actualizado', [
                        'asociacion_id' => $asociacion->id,
                        'asociacion_nombre' => $asociacion->nombre,
                        'saldo_anterior' => $saldoAnterior,
                        'tarifa_agregada' => $tarifa,
                        'saldo_nuevo' => $asociacion->saldo
                    ]);
                } else {
                    Log::warning('💳 ASOCIACIÓN: No encontrada', ['asociacion_id' => $asociacionId]);
                }
            } else {
                Log::warning('💳 ASOCIACIÓN: ID no disponible para actualizar saldo');
            }
        } catch (\Throwable $e) {
            // No fallar el pago por error en asociación
            Log::error('💳 ASOCIACIÓN: Error actualizando saldo', [
                'error' => $e->getMessage(),
                'turno_id' => $turno->id
            ]);
        }
    }

    /**
     * Enviar notificaciones push de forma asíncrona
     */
    private function enviarNotificaciones($turno, $pasajero, $pasaje, $metodoPago)
    {
        try {
            // Notificar al conductor
            if ($turno->conductor && $turno->conductor->push_token) {
                $turno->conductor->notify(new PagoRecibidoConductorNotification($pasaje, $pasajero));
                Log::info('💳 NOTIFICACIÓN: Enviada al conductor', [
                    'conductor_id' => $turno->conductor->id,
                    'pasaje_id' => $pasaje->id
                ]);
            }

            // Notificar al pasajero
            if ($pasajero->push_token) {
                $pasajero->notify(new PagoProcesadoPasajeroNotification($pasaje, $turno));
                Log::info('💳 NOTIFICACIÓN: Enviada al pasajero', [
                    'pasajero_id' => $pasajero->id,
                    'pasaje_id' => $pasaje->id
                ]);
            }
        } catch (\Throwable $e) {
            // Las notificaciones no deben fallar el pago
            Log::warning('💳 NOTIFICACIÓN: Error enviando notificaciones', [
                'error' => $e->getMessage(),
                'pasaje_id' => $pasaje->id
            ]);
        }
    }
}
