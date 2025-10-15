<?php
// app/Services/SmsSender.php
namespace App\Services;

use Twilio\Rest\Client as TwilioClient;
use Illuminate\Support\Facades\Log;

class SmsSender
{
    public function __construct(
        private TwilioClient $twilio,
        private string $from = '',
        private string $msSid = '',
        private ?string $defaultCountryCode = '+591',
    ) {
        $this->from = $this->from ?: (string) config('services.twilio.from');
        $this->msSid = $this->msSid ?: (string) config('services.twilio.messaging_service_sid');
        $this->defaultCountryCode = $this->defaultCountryCode ?: (string) config('services.twilio.default_country_code', '+591');
    }

    public function send(string $to, string $body): ?string
    {
        $to = $this->formatE164($to);
        $body = trim($body);
        if ($to === '' || $body === '') return null;

        $payload = [
            'body'           => $body,
            'statusCallback' => url('/twilio/status-callback'),
        ];

        if ($this->msSid) $payload['messagingServiceSid'] = $this->msSid;
        elseif ($this->from) $payload['from'] = $this->from;

        try {
            $m = $this->twilio->messages->create($to, $payload);
            Log::info('Twilio SMS enviado', ['to'=>$to,'sid'=>$m->sid,'status'=>$m->status ?? null,'msSid'=>$this->msSid ?: null]);
            return $m->sid;
        } catch (\Throwable $e) {
            Log::error('Error enviando SMS Twilio', ['to'=>$to,'from'=>$this->from ?: null,'msSid'=>$this->msSid ?: null,'error'=>$e->getMessage()]);
            return null;
        }
    }

    private function formatE164(string $raw): string
    {
        $raw = trim($raw);
        if (preg_match('/^\+\d{6,15}$/', $raw)) return $raw;
        $digits = preg_replace('/\D+/', '', $raw) ?? '';
        if (str_starts_with($digits, '00')) return '+' . substr($digits, 2);
        $cc = ltrim((string) ($this->defaultCountryCode ?: '+591'), '+');
        if (str_starts_with($digits, $cc)) return '+' . $digits;
        if (strlen($digits) >= 7 && strlen($digits) <= 9) return '+' . $cc . $digits;
        return '+' . $digits;
    }
}
