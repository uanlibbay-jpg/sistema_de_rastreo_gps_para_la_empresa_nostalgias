<?php
namespace App\Notifications\Channels;

use App\Services\SmsSender;
use Illuminate\Notifications\Notification;

class SmsChannel
{
    public function __construct(private SmsSender $sms) {}

    public function send($notifiable, Notification $notification): void
    {
        if (!method_exists($notification, 'toSms')) {
            return;
        }

        $message = $notification->toSms($notifiable);
        if (!is_string($message) || trim($message) === '') {
            return;
        }

        // Ruta destino provista por el Notifiable
        $to = method_exists($notifiable, 'routeNotificationFor')
            ? $notifiable->routeNotificationFor('sms', $notification)
            : null;

        // Fallback simple
        if (!$to && property_exists($notifiable, 'phone')) {
            $to = $notifiable->phone;
        }

        if (!$to) return;

        // Enviar SMS (con fallback WA activado si falla por excepción)
        $this->sms->send($to, $message, enableWhatsAppFallback: true);
    }
}
