<?php

return [
    'tcp' => [
        'host' => env('GPS_TCP_HOST', '0.0.0.0'),
        'port' => (int) env('GPS_TCP_PORT', 5023),
        'log_raw' => (bool) env('GPS_LOG_RAW', true),   // guarda tramas en tabla raw
        'protocol' => env('GPS_PROTOCOL', 'gt06'),      // por ahora 'gt06'
        'save_unknown' => (bool) env('GPS_SAVE_UNKNOWN', true), // guarda aunque no decodifique
    ],
];