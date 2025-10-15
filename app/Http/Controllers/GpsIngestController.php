<?php

namespace App\Http\Controllers;

use App\Models\Position;
use App\Models\Dispositivo;
use Illuminate\Http\Request;

class GpsIngestController extends Controller
{
    public function ingest(Request $req, string $token)
    {
        if ($token !== config('services.tracker_ingest.token')) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        // A) Traccar webhook-like
        // B) Simple JSON o querystring ?imei=...&lat=...&lon=...
        $payload = $req->all();

        // Permitir GET con query params (por si tu GPS tira GET)
        if ($req->isMethod('get') && empty($payload)) {
            $payload = [
                'imei' => $req->query('imei'),
                'lat'  => $req->query('lat') ?? $req->query('latitude'),
                'lon'  => $req->query('lon') ?? $req->query('lng') ?? $req->query('longitude'),
                'speed'=> $req->query('speed'),
                'course'=>$req->query('course') ?? $req->query('heading'),
                'altitude'=>$req->query('alt') ?? $req->query('altitude'),
                'fixTime'=>$req->query('fixTime'),
                'satellites'=>$req->query('sat') ?? $req->query('satellites'),
                'accuracy'=>$req->query('accuracy'),
            ];
        }

        $imei = data_get($payload, 'device.uniqueId') ?? data_get($payload, 'imei');
        if (!$imei) return response()->json(['error'=>'IMEI requerido'], 422);

        $lat  = data_get($payload, 'position.latitude',  data_get($payload, 'lat'));
        $lon  = data_get($payload, 'position.longitude', data_get($payload, 'lon'));
        if (!is_numeric($lat) || !is_numeric($lon)) {
            return response()->json(['error'=>'Lat/Lon inválidos'], 422);
        }

        $speed  = data_get($payload, 'position.speed',  data_get($payload, 'speed'));   // km/h
        $course = data_get($payload, 'position.course', data_get($payload, 'course'));
        $alt    = data_get($payload, 'position.altitude', data_get($payload, 'altitude'));

        $fixRaw = data_get($payload, 'position.fixTime', data_get($payload, 'fixTime'));
        $fixAt  = $fixRaw ? date('Y-m-d H:i:s', strtotime($fixRaw)) : now()->toDateTimeString();

        $sat    = data_get($payload, 'position.sat', data_get($payload, 'satellites'));
        $acc    = data_get($payload, 'position.accuracy', data_get($payload, 'accuracy'));

        $disp = class_exists(\App\Models\Dispositivo::class)
            ? Dispositivo::where('imei', $imei)->first()
            : null;

        $pos = Position::create([
            'dispositivo_id' => $disp?->id,
            'imei'           => (string)$imei,
            'latitud'        => $lat,
            'longitud'       => $lon,
            'velocidad'      => $speed,
            'rumbo'          => $course,
            'altitud'        => $alt,
            'satelites'      => $sat,
            'precision'      => $acc,
            'fix_time'       => $fixAt,
            'server_time'    => now(),
            'attrs'          => isset($payload['position']) ? $payload['position'] : $payload,
        ]);

        return response()->json(['ok'=>true, 'id'=>$pos->id]);
    }
}
