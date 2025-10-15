<?php

return [

    'mailgun' => [
        'domain'   => env('MAILGUN_DOMAIN'),
        'secret'   => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme'   => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key'    => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    // === TWILIO ===
    'twilio' => [
        'sid'                   => env('TWILIO_SID'),
        'token'                 => env('TWILIO_AUTH_TOKEN'),
        'messaging_service_sid' => env('TWILIO_MESSAGING_SERVICE_SID'),
        'from'                  => env('TWILIO_PHONE'),
        'default_country_code'  => env('SMS_DEFAULT_COUNTRY_CODE', '+591'),
    ],

      'google_maps' => [
        'key' => env('GOOGLE_MAPS_KEY'),
    ],

    'traccar' => [
        'webhook_secret' => env('TRACCAR_WEBHOOK_SECRET'),
    ],

    // === TRACKER (VPS) ===
       'tracker' => [
        'base_url' => env('TRACKER_API_BASE'),
        'key'      => env('TRACKER_API_KEY'),
    ],
    'tracker_ingest' => [
    'token' => env('GPS_INGEST_TOKEN'),
],


];
