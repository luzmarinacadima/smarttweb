<?php
// File: app/Notifications/RecargaExitosaNotification.php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;


class RecargaExitosaNotification extends Notification
{
    use Queueable;

    public function __construct(public float $monto) {}

    public function via($notifiable): array
    {
        return [FcmChannel::class];
    }

    public function toFcm($notifiable): FcmMessage
    {
        $title = '¡Recarga exitosa!';
        $body = "Tu recarga de Bs {$this->monto} fue procesada correctamente.";

        return FcmMessage::create()
            ->notification(
                FcmNotification::create()
                    ->title($title)
                    ->body($body)
            )
            ->data([
                'tipo' => 'recarga',
                'monto' => (string)$this->monto,
                'mensaje' => $body,
            ])->custom([
                'android' => [
                    'notification' => [
                        'sound'      => 'default',
                        'channel_id' => 'high_importance_channel',
                    ],
                ],
            ]);
    }
}
