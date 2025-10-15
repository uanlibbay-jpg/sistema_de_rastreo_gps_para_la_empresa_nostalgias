<?php

namespace App\Services;

use Twilio\Rest\Client;

class TwilioClientFactory
{
    public static function make(): Client
    {
        $sid   = config('services.twilio.sid');
        $token = config('services.twilio.token');

        if (!$sid || !$token) {
            throw new \Exception("Faltan credenciales de Twilio en config/services.php");
        }

        return new Client($sid, $token);
    }
}
