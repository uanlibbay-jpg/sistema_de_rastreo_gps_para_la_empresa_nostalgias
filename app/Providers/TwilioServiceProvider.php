<?php
// app/Providers/TwilioServiceProvider.php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Twilio\Rest\Client as TwilioClient;
use App\Services\SmsSender;

class TwilioServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(TwilioClient::class, function () {
            $cfg = config('services.twilio');

            // Plan B (API Key) si ambos están presentes
            if (!empty($cfg['api_key_sid']) && !empty($cfg['api_key_secret'])) {
                // Firma: new Client($apiKeySid, $apiKeySecret, $accountSid)
                return new TwilioClient($cfg['api_key_sid'], $cfg['api_key_secret'], $cfg['sid']);
            }

            // Plan A (SID + Token)
            if (empty($cfg['sid']) || empty($cfg['token'])) {
                throw new \RuntimeException('Twilio SID/TOKEN no configurado. Revisa .env');
            }
            return new TwilioClient($cfg['sid'], $cfg['token']);
        });

        $this->app->singleton(SmsSender::class, function () {
            $cfg = config('services.twilio');
            $tw  = app(TwilioClient::class);

            $from  = (string)($cfg['from'] ?? '');
            $msSid = (string)($cfg['messaging_service_sid'] ?? '');
            $cc    = (string)($cfg['default_country_code'] ?? '+591');

            // constructor: SmsSender(TwilioClient $twilio, string $from, string $msSid='', ?string $defaultCountryCode='+591')
            return new SmsSender($tw, $from, $msSid, $cc);
        });
    }
}
