<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;           // <= IMPORTANTE
use Twilio\Rest\Client as TwilioClient;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Twilio listo como lo tenías
        $this->app->singleton(TwilioClient::class, function () {
            return new TwilioClient(
                config('services.twilio.sid'),
                config('services.twilio.token')
            );
        });
    }

    public function boot(): void
    {
        // Forzar https cuando usamos ngrok/dominio con SSL
        if (env('FORCE_HTTPS', false)) {
            URL::forceScheme('https');
        }
    }
}
