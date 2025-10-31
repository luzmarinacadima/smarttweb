<?php
// File: app/Events/UbicacionEnTiempoReal.php
namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class UbicacionEnTiempoReal implements ShouldBroadcast
{
    public $payload;

    public function __construct(array $payload)
    {
        $this->payload = $payload;
    }

    public function broadcastOn()
    {
        return new Channel("ruta.{$this->payload['ruta_id']}");
    }

    public function broadcastAs()
    {
        return 'ubicacion.actualizada';
    }

    public function broadcastWith()
    {
        return $this->payload;
    }
}