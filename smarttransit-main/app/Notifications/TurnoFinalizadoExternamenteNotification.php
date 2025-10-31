<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;

class TurnoFinalizadoExternamenteNotification extends Notification
{
    use Queueable;

    public function __construct(public $turno) {}

    public function via($notifiable): array
    {
        return [FcmChannel::class];
    }

    public function toFcm($notifiable): FcmMessage
    {
        $title = 'Turno finalizado automáticamente';
        $body = 'Tu turno fue finalizado por inactividad o abandono.';

        return FcmMessage::create()
            ->notification(
                FcmNotification::create()
                    ->title($title)
                    ->body($body)
            )
            ->data([
                'tipo' => 'turno_finalizado',
                'turno_id' => (string)$this->turno->id,
                'mensaje' => $body,
            ])
            ->custom([
                'android' => [
                    'notification' => [
                        'sound'      => 'default',
                        'channel_id' => 'high_importance_channel',
                    ],
                ],
            ]);
    }
}