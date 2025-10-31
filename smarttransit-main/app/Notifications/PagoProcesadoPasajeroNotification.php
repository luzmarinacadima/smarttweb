<?php
// File: app/Notifications/PagoProcesadoPasajeroNotification.php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;
use App\Models\Pasaje;
use App\Models\Turno;

class PagoProcesadoPasajeroNotification extends Notification
{
    use Queueable;

    public function __construct(public Pasaje $pasaje, public Turno $turno) {}

    public function via($notifiable)
    {
        return [FcmChannel::class];
    }

    public function toFcm($notifiable)
    {
        return FcmMessage::create()
            ->notification(
                FcmNotification::create()
                    ->title('Pago procesado')
                    ->body('Tu pago de Bs' . number_format($this->pasaje->costo, 2) . ' fue exitoso.')
            )
            ->data([
                'tipo' => 'pago_procesado',
                'pasaje_id' => (string)$this->pasaje->id,
                'monto' => (string)$this->pasaje->costo,
                'turno_id' => (string)$this->turno->id,
            ]);
    }
}