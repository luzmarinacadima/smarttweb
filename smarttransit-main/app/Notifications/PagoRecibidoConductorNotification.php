<?php
// File: app/Notifications/PagoRecibidoConductorNotification.php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;
use App\Models\Pasaje;
use App\Models\Pasajero;

class PagoRecibidoConductorNotification extends Notification
{
    use Queueable;

    public function __construct(public Pasaje $pasaje, public Pasajero $pasajero) {}

    public function via($notifiable)
    {
        return [FcmChannel::class];
    }

    public function toFcm($notifiable)
    {
        return FcmMessage::create()
            ->notification(
                FcmNotification::create()
                    ->title('Pago recibido')
                    ->body('Recibiste un pago de Bs' . number_format($this->pasaje->costo, 2) . ' de ' . ($this->pasajero->usuario->name ?? 'Pasajero'))
            )
            ->data([
                'tipo' => 'pago_recibido',
                'pasaje_id' => (string)$this->pasaje->id,
                'monto' => (string)$this->pasaje->costo,
            ]);
    }
}