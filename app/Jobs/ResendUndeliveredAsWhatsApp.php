<?php

namespace App\Jobs;

use App\Services\SmsSender;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ResendUndeliveredAsWhatsApp implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function __construct(
        public string $to,
        public string $body
    ) {}

    public function handle(SmsSender $sms): void
    {
        $sms->sendWhatsApp($this->to, $this->body ?: 'Reenvío por WhatsApp (Sistema GPS)');
    }
}
