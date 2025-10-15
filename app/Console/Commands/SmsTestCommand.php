<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\SmsSender;

class SmsTestCommand extends Command
{
    /**
     * El nombre y firma del comando (php artisan sms:test …).
     */
    protected $signature = 'sms:test {to : Número destino (+591xxxxxxx)} {message : Texto a enviar} 
                            {--wa : Forzar envío por WhatsApp en vez de SMS}';

    /**
     * Descripción.
     */
    protected $description = 'Envia un SMS (o WhatsApp con --wa) usando Twilio/SmsSender para pruebas';

    public function handle(SmsSender $sms): int
    {
        $to      = $this->argument('to');
        $message = $this->argument('message');
        $forceWa = $this->option('wa');

        if ($forceWa) {
            $sid = $sms->sendWhatsApp($to, $message);
            $this->info("WhatsApp enviado → SID: ".($sid ?? 'ERROR'));
        } else {
            $sid = $sms->send($to, $message, enableWhatsAppFallback: true);
            $this->info("SMS enviado → SID: ".($sid ?? 'ERROR'));
        }

        return Command::SUCCESS;
    }
}
