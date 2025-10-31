<?php
// app/Notifications/EstudianteVerificadoNotification.php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification; // 👈 nuevo import
use NotificationChannels\Fcm\Resources\AndroidConfig;
use NotificationChannels\Fcm\Resources\AndroidNotification;


class EstudianteVerificadoNotification extends Notification
{
    use Queueable;

    public function __construct(
        public bool   $aprobado,
        public ?string $observacion = null
    ) {}

    public function via($notifiable): array
    {
        return [FcmChannel::class];
    }

    public function toFcm($notifiable): FcmMessage
    {
        $title = $this->aprobado
            ? '¡Verificación aprobada!'
            : 'Verificación rechazada';

        $body = $this->aprobado
            ? 'Tu verificación de estudiante fue aprobada. ¡Ya puedes disfrutar de los beneficios!'
            : 'Tu verificación de estudiante fue rechazada. Motivo: '
            . ($this->observacion ?: 'Consulta tu perfil para más detalles.');

        return (new FcmMessage(
            notification: new FcmNotification(
                title: $title,
                body: $body,
            )
        ))
            ->data([
                'tipo'    => 'verificacion',
                'estado'  => $this->aprobado ? 'aprobado' : 'rechazado',
                'mensaje' => $body,
            ])
            ->custom([
                // ⚡️ Android 8+ obtiene el sonido desde el canal;
                //    Android < 8 usará esta clave `sound`.
                'android' => [
                    'notification' => [
                        'sound'      => 'default',
                        'channel_id' => 'high_importance_channel',
                    ],
                ],
                // 🔔 iOS (opcional, si algún día lo necesitas)
                'apns' => [
                    'payload' => [
                        'aps' => [
                            'sound' => 'default',
                        ],
                    ],
                ],
            ]);
    }
}
