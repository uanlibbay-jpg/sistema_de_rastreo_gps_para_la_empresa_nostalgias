<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class LocalizacionController extends Controller
{
    public function index()
    {
        return view('admin.localizacion.index');
    }

    /**
     * Última posición por dispositivo (para el mapa).
     */
    public function ultimas()
    {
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

            $rows = $q->select($selects)
                ->orderByDesc('u.recibido_at')
                ->get();

            return response()->json($rows);
        } catch (\Throwable $e) {
            \Log::error('[ultimas] '.$e->getMessage());
            return response()->json([], 200);
        }
    }

    /**
     * Vista del trazo por dispositivo.
     */
    public function trayectoDisp(Request $request, int $id)
    {
        $from = $request->get('from', Carbon::today()->format('Y-m-d\T00:00'));
        $to   = $request->get('to',   Carbon::now()->format('Y-m-d\TH:i'));

        $disp = DB::table('dispositivos')->find($id);

        return view('admin.localizacion.trayecto', [
            'disp' => $disp,
            'from' => $from,
            'to'   => $to,
        ]);
    }

    /**
     * Datos JSON del trazo (puntos entre 'from' y 'to').
     * Ruta: admin.gps.trayecto.disp.data
     */
    public function trayectoDispData(Request $request, int $id)
    {
        try {
            $from = $request->query('from');
            $to   = $request->query('to');

            $from = $from ? Carbon::parse($from) : Carbon::today();
            $to   = $to   ? Carbon::parse($to)   : Carbon::now();

            $rows = DB::table('ubicaciones')
                ->where('dispositivo_id', $id)
                ->whereBetween('fecha_gps', [$from, $to])
                ->whereNotNull('lat')->whereNotNull('lng')
                ->orderBy('fecha_gps')
                ->get([
                    'lat',
                    'lng',
                    DB::raw('COALESCE(velocidad_kmh,0) as velocidad_kmh'),
                    DB::raw('COALESCE(rumbo,0) as rumbo'),
                    'fecha_gps',
                    'recibido_at'
                ]);

            $pts = [];
            $maxVel = 0.0; $sumVel = 0.0; $n = 0;
            $distKm = 0.0;

            $prev = null;
            foreach ($rows as $r) {
                $lat = (float)$r->lat; $lng = (float)$r->lng;
                $vel = (float)$r->velocidad_kmh;
                $rum = (float)$r->rumbo;

                $pts[] = [
                    'lat' => $lat,
                    'lng' => $lng,
                    'v'   => $vel,
                    'rumbo' => $rum,
                    't'   => $r->fecha_gps,
                    'r'   => $r->recibido_at,
                ];

                $maxVel = max($maxVel, $vel);
                $sumVel += $vel; $n++;

                if ($prev) {
                    $distKm += $this->haversineKm($prev['lat'], $prev['lng'], $lat, $lng);
                }
                $prev = ['lat'=>$lat, 'lng'=>$lng];
            }

            $avgVel = $n ? ($sumVel / $n) : 0.0;

            return response()->json([
                'points' => $pts,
                'stats'  => [
                    'count'      => count($pts),
                    'dist_km'    => round($distKm, 2),
                    'vmax_kmh'   => round($maxVel, 1),
                    'vavg_kmh'   => round($avgVel, 1),
                    'from'       => $from->toIso8601String(),
                    'to'         => $to->toIso8601String(),
                ],
            ]);
        } catch (\Throwable $e) {
            \Log::error('[trayectoDispData] '.$e->getMessage());
            return response()->json(['points'=>[], 'stats'=>[
                'count'=>0,'dist_km'=>0,'vmax_kmh'=>0,'vavg_kmh'=>0,'from'=>null,'to'=>null
            ]]);
        }
    }

    /**
     * Exporta el trazo a CSV.
     * Ruta: admin.gps.trayecto.disp.csv
     * Parámetros GET: from, to (ISO o 'Y-m-d\TH:i')
     */
    public function trayectoDispCsv(Request $request, int $id)
    {
        $from = $request->query('from');
        $to   = $request->query('to');

        $from = $from ? Carbon::parse($from) : Carbon::today();
        $to   = $to   ? Carbon::parse($to)   : Carbon::now();

        $rows = DB::table('ubicaciones')
            ->where('dispositivo_id', $id)
            ->whereBetween('fecha_gps', [$from, $to])
            ->whereNotNull('lat')->whereNotNull('lng')
            ->orderBy('fecha_gps')
            ->get([
                'lat','lng',
                DB::raw('COALESCE(velocidad_kmh,0) as velocidad_kmh'),
                DB::raw('COALESCE(rumbo,0) as rumbo'),
                'fecha_gps','recibido_at'
            ]);

        $filename = sprintf('trayecto_disp_%d_%s_%s.csv',
            $id,
            $from->format('Ymd_His'),
            $to->format('Ymd_His')
        );

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['lat','lng','velocidad_kmh','rumbo','fecha_gps','recibido_at']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    (string)$r->lat,
                    (string)$r->lng,
                    (string)$r->velocidad_kmh,
                    (string)$r->rumbo,
                    (string)$r->fecha_gps,
                    (string)$r->recibido_at,
                ]);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function haversineKm($lat1, $lon1, $lat2, $lon2): float
    {
        $R = 6371.0; // km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        return $R * $c;
    }
}
