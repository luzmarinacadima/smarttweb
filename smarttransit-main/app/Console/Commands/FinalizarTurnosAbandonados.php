<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Turno;
use App\Events\TurnoFinalizado;
use App\Notifications\TurnoFinalizadoExternamenteNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class FinalizarTurnosAbandonados extends Command
{
    protected $signature = 'turnos:finalizar-abandonados';

    protected $description = 'Finaliza turnos que no han enviado ubicación por más de 2 minutos';

    public function handle()
    {
        // Buscar turnos activos que no han enviado ubicación por más de 2 minutos
        $tiempoLimite = Carbon::now()->subMinutes(2);

        $turnosAbandonados = Turno::where('isActive', true)
            ->where('updated_at', '<', $tiempoLimite)
            ->get();

        if ($turnosAbandonados->isEmpty()) {
            $this->info('No hay turnos abandonados para finalizar.');
            return;
        }

        foreach ($turnosAbandonados as $turno) {
            try {
                $this->info("Finalizando turno abandonado: {$turno->id}");

                // Actualizar el turno
                $turno->fechaFin = now();
                $turno->isActive = false;
                $turno->save();

                // Notificar al conductor
                $conductor = $turno->conductor;
                if ($conductor && $conductor->usuario && $conductor->push_token) {
                    try {
                        $conductor->notify(new TurnoFinalizadoExternamenteNotification($turno));
                    } catch (\Throwable $e) {
                        Log::warning('Error enviando notificación de turno finalizado externamente', [
                            'error' => $e->getMessage(),
                            'conductor_id' => $conductor->id,
                            'turno_id' => $turno->id,
                        ]);
                    }
                }

                // Emitir evento para notificar a los pasajeros
                broadcast(new TurnoFinalizado($turno->id, $turno->ruta_id, $turno->conductor_id, $turno->vehiculo_id));

                Log::info("Turno {$turno->id} finalizado automáticamente por abandono");
            } catch (\Exception $e) {
                $this->error("Error al finalizar turno {$turno->id}: {$e->getMessage()}");
                Log::error("Error al finalizar turno abandonado {$turno->id}: {$e->getMessage()}");
            }
        }

        $this->info("Finalizados {$turnosAbandonados->count()} turnos abandonados.");
    }
}
