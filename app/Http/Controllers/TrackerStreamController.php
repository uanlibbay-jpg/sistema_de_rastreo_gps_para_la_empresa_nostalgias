<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TrackerStreamController extends Controller
{
    public function latest()
    {
        $response = response()->stream(function () {
            try {
                $sub = DB::table('ubicaciones as u1')
                    ->select(DB::raw('MAX(u1.id) as id'))
                    ->groupBy('u1.dispositivo_id');

                $q = DB::table('ubicaciones as u')
                    ->joinSub($sub, 'm', 'm.id', '=', 'u.id')
                    ->join('dispositivos as d', 'd.id', '=', 'u.dispositivo_id');

                $selects = [
                    'u.dispositivo_id',
                    'd.imei',
                    'u.lat', 'u.lng',
                    'u.velocidad_kmh',
                    'u.rumbo',
                    'u.fecha_gps',
                    'u.recibido_at',
                ];

                if (Schema::hasTable('vehiculos') && Schema::hasColumn('dispositivos','vehiculo_id')) {
                    $q->leftJoin('vehiculos as v', 'v.id', '=', 'd.vehiculo_id');
                    $selects[] = 'v.placa';

                    if (Schema::hasTable('conductores') && Schema::hasColumn('vehiculos','conductor_id')) {
                        $q->leftJoin('conductores as c', 'c.id', '=', 'v.conductor_id');
                        $selects[] = DB::raw("CONCAT(COALESCE(c.nombre,''),' ',COALESCE(c.apellido,'')) as conductor");
                    }
                }

                $rows = $q->select($selects)->orderByDesc('u.recibido_at')->get();
            } catch (\Throwable $e) {
                \Log::error('[SSE latest] ' . $e->getMessage());
                $rows = collect([]);
            }

            echo "retry: 5000\n";
            echo "event: positions\n";
            echo "data: " . $rows->toJson() . "\n\n";
            @ob_flush(); @flush();
        }, 200, [
            'Content-Type'      => 'text/event-stream',
            'Cache-Control'     => 'no-cache, no-store, must-revalidate',
            'X-Accel-Buffering' => 'no',
        ]);

        return $response;
    }
}
