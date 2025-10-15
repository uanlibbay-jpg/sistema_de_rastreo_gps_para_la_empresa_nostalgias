<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ConductorCuentaCreada extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private readonly string $nombreCompleto,
        private readonly ?string $emailDestino,
        private readonly ?string $celularDestino,
        private readonly string $resetUrl
    ) {}

    public function via($notifiable): array
    {
        $channels = [];
        if (!empty($this->emailDestino)) {
            $channels[] = 'mail';
        }
        if (!empty($this->celularDestino)) {
            $channels[] = \App\Notifications\Channels\SmsChannel::class;
        }
        return $channels;
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Tu cuenta de chofer ha sido creada')
            ->greeting("Hola {$this->nombreCompleto}")
            ->line('¡Bienvenido! Hemos creado tu cuenta de acceso.')
            ->action('Definir / activar tu contraseña', $this->resetUrl)
            ->line('Si no solicitaste esta cuenta, ignora este mensaje.');
    }

    public function toSms($notifiable): string
    {
        // Mantén corto y neutro (evita filtros)
        return "Hola {$this->nombreCompleto}, tu cuenta está lista. Activa tu contraseña: {$this->resetUrl}";
    }
}
