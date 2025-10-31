<?php
// File: app/Events/TurnoFinalizado.php
namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class TurnoFinalizado implements ShouldBroadcast
{
    public $turnoId;
    public $rutaId;
    public $conductorId;
    public $vehiculoId;

    public function __construct($turnoId, $rutaId, $conductorId, $vehiculoId)
    {
        $this->turnoId = $turnoId;
        $this->rutaId = $rutaId;
        $this->conductorId = $conductorId;
        $this->vehiculoId = $vehiculoId;
    }

    public function broadcastOn()
    {
        return new Channel("ruta.{$this->rutaId}");
    }

    public function broadcastAs()
    {
        return 'turno.finalizado';
    }

    public function broadcastWith()
    {
        return [
            'turno_id' => $this->turnoId,
            'ruta_id' => $this->rutaId,
            'conductor_id' => $this->conductorId,
            'vehiculo_id' => $this->vehiculoId,
            'timestamp' => now()->toISOString(),
        ];
    }
}
