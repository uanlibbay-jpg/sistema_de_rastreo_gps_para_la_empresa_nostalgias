<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GpsListen extends Command
{
    protected $signature = 'gps:listen {--port=5600}';
    protected $description = 'Servidor TCP para recibir tramas GT06/GT06M y guardarlas en BD';

    public function handle()
    {
        $port = (int)$this->option('port');

        $server = @stream_socket_server("tcp://0.0.0.0:$port", $errno, $errstr);
        if (!$server) {
            $this->error("No se pudo abrir puerto $port: $errstr");
            return 1;
        }

        $this->info("Escuchando TCP en 0.0.0.0:$port ...");
        stream_set_blocking($server, false); // accept no bloqueante

        while (true) {
            $conn = @stream_socket_accept($server, 0);
            if ($conn) {
                // --- contexto por conexión ---
                $peer = stream_socket_get_name($conn, true);
                $this->line("Conexión: $peer");

                // Mantener viva la conexión para recibir múltiples frames (login, luego ubicación, etc.)
                stream_set_timeout($conn, 5);
                stream_set_blocking($conn, true);

                $buf = '';
                $dispositivoIdConn = null;  // se fija tras LOGIN
                $imeiConn          = null;

                while (!feof($conn)) {
                    // Lectura tolerante: NO cierres si llega cadena vacía por timeout
                    $chunk = fread($conn, 2048);
                    if ($chunk === false) {
                        break;
                    }
                    if ($chunk === '') {
                        $meta = stream_get_meta_data($conn);
                        if ($meta['timed_out']) {
                            usleep(20000);
                            continue;
                        }
                        if (feof($conn)) {
                            break;
                        }
                        usleep(20000);
                        continue;
                    }

                    $buf .= $chunk;

                    // Extraer múltiples frames en el buffer
                    while (($frame = $this->extractGt06($buf)) !== null) {
                        $hex  = bin2hex($frame);
                        $data = $this->decodeGt06($frame);

                        // Si trae IMEI (LOGIN), upsert de dispositivo y recordarlo por conexión
                        if (!empty($data['imei'])) {
                            $imeiConn = $data['imei'];
                            $dispositivoIdConn = DB::table('dispositivos')->where('imei', $imeiConn)->value('id');

                            if (!$dispositivoIdConn) {
                                $dispositivoIdConn = DB::table('dispositivos')->insertGetId([
                                    'imei'       => $imeiConn,
                                    'created_at' => Carbon::now(),
                                    'updated_at' => Carbon::now(),
                                ]);
                            } else {
                                // Solo marcamos updated_at; evita columnas que no existen en tu migración
                                DB::table('dispositivos')->where('id', $dispositivoIdConn)
                                    ->update(['updated_at' => Carbon::now()]);
                            }

                            $this->line("Login de IMEI {$imeiConn} (ID {$dispositivoIdConn})");
                        }

                        // Si el frame es de ubicación, insertarla (solo si ya conocemos el dispositivo)
                        $tieneFix = isset($data['lat'], $data['lng']);
                        if ($tieneFix) {
                            if (!$dispositivoIdConn) {
                                // Si no tenemos dispositivo asociado aún, no podemos insertar por FK
                                $this->warn("Ubicación recibida sin LOGIN previo en esta conexión. IMEI desconocido; se descarta.");
                            } else {
                                DB::table('ubicaciones')->insert([
                                    'dispositivo_id' => $dispositivoIdConn,
                                    'lat'            => $data['lat'],
                                    'lng'            => $data['lng'],
                                    'velocidad_kmh'  => $data['speed'] ?? null,
                                    'rumbo'          => $data['course'] ?? null,
                                    'sats'           => $data['sats'] ?? null,
                                    'fecha_gps'      => $data['datetime'] ?? null,
                                    'payload_hex'    => $hex,
                                    'recibido_at'    => Carbon::now(),
                                    'created_at'     => Carbon::now(),
                                    'updated_at'     => Carbon::now(),
                                ]);

                                $this->info(sprintf(
                                    "Ubicación guardada: disp=%s @ %s,%s v=%s km/h t=%s",
                                    $dispositivoIdConn,
                                    $data['lat'],
                                    $data['lng'],
                                    $data['speed'] ?? '0',
                                    isset($data['datetime']) ? $data['datetime']->toDateTimeString() : 'null'
                                ));
                            }
                        }

                        // Responder ACK cuando aplique
                        if (isset($data['ack'])) {
                            @fwrite($conn, $data['ack']);
                        }
                    }
                }

                @fclose($conn);
            }

            usleep(20000); // evita 100% CPU
        }
    }

    /**
     * Extrae un frame GT06 del buffer (7878 o 7979) según longitud indicada.
     * Devuelve el frame binario o null si no hay frame completo aún.
     */
    private function extractGt06(string &$buf): ?string
    {
        $len = strlen($buf);
        if ($len < 5) return null;

        // Buscar cabecera 7878 o 7979
        $pos = null;
        for ($i = 0; $i < $len - 1; $i++) {
            $h1 = ord($buf[$i]);
            $h2 = ord($buf[$i + 1]);
            if (($h1 === 0x78 && $h2 === 0x78) || ($h1 === 0x79 && $h2 === 0x79)) {
                $pos = $i; break;
            }
        }
        if ($pos === null) {
            // No hay header, descarta lo acumulado para no crecer infinito
            $buf = '';
            return null;
        }
        if ($pos > 0) {
            // descarta basura previa
            $buf = substr($buf, $pos);
        }

        $is7979 = (ord($buf[0]) === 0x79);
        if (!$is7979) {
            if (strlen($buf) < 4) return null;
            $lenField = ord($buf[2]);
            $frameLen = 2 /*hdr*/ + 1 /*len*/ + $lenField + 2 /*0D0A*/;
            if (strlen($buf) < $frameLen) return null;

            $frame = substr($buf, 0, $frameLen);
            $buf   = substr($buf, $frameLen);
            return $frame;
        } else {
            if (strlen($buf) < 5) return null;
            $lenField = (ord($buf[2]) << 8) + ord($buf[3]);
            $frameLen = 2 /*hdr*/ + 2 /*len*/ + $lenField + 2 /*0D0A*/;
            if (strlen($buf) < $frameLen) return null;

            $frame = substr($buf, 0, $frameLen);
            $buf   = substr($buf, $frameLen);
            return $frame;
        }
    }

    /**
     * Decodificador básico GT06: login (0x01), heartbeat (0x08) y localización (0x12/0x22).
     * Devuelve array con campos ['imei','lat','lng','speed','course','sats','datetime','ack'] según corresponda.
     */
    private function decodeGt06(string $frame): array
    {
        $b = array_values(unpack('C*', $frame));
        $is7878 = ($b[0] === 0x78 && $b[1] === 0x78);
        $idxLen = $is7878 ? 2 : 4;             // posición del campo length
        $protoIdx = $idxLen + 1;               // Protocol Number
        $protocol = $b[$protoIdx];
        $res = [];

        // --- LOGIN (0x01) ---
        if ($protocol === 0x01) {
            $p = $protoIdx + 1;                // arranca tras protocol
            // IMEI viene en 8 bytes BCD
            $imeiB = array_slice($b, $p, 8);
            $imei  = '';
            foreach ($imeiB as $x) {
                $imei .= sprintf('%02x', $x);
            }
            $imei = ltrim($imei, '0');         // Quita ceros iniciales
            $res['imei'] = $imei ?: null;

            // Serial está antes de CRC (en 7878: ... [serialHi][serialLo][crcHi][crcLo] 0D0A)
            $serialHi = $b[count($b) - 6];
            $serialLo = $b[count($b) - 5];
            $res['ack'] = $this->ack($is7878, 0x01, $serialHi, $serialLo);
        }

        // --- HEARTBEAT (0x08) ---
        if ($protocol === 0x08) {
            $serialHi = $b[count($b) - 6];
            $serialLo = $b[count($b) - 5];
            $res['ack'] = $this->ack($is7878, 0x08, $serialHi, $serialLo);
        }

        // --- LOCATION (0x12 / 0x22) ---
        if ($protocol === 0x12 || $protocol === 0x22) {
            $p = $protoIdx + 1;

            $yy = $b[$p++]; $MM = $b[$p++]; $dd = $b[$p++];
            $hh = $b[$p++]; $mm = $b[$p++]; $ss = $b[$p++];

            $sats  = $b[$p++];

            $latRaw = ($b[$p++] << 24) + ($b[$p++] << 16) + ($b[$p++] << 8) + $b[$p++];
            $lngRaw = ($b[$p++] << 24) + ($b[$p++] << 16) + ($b[$p++] << 8) + $b[$p++];

            $lat = $latRaw / 1800000;
            $lng = $lngRaw / 1800000;

            $speed     = $b[$p++];
$courseRaw = (($b[$p++] << 8) + $b[$p++]); // incluye flags N/E/S/W
$course    = $courseRaw & 0x03FF;          // 0..359

            // Flags hemisferio (bit15=W, bit14=S)
$isWest  = (bool)($courseRaw & 0x8000);
$isSouth = (bool)($courseRaw & 0x4000);
if ($isSouth) $lat = -$lat;
if ($isWest)  $lng = -$lng;

            // Construir fecha GPS (20yy)
            $year = 2000 + $yy;
            try {
                $dt = Carbon::createFromFormat('Y-m-d H:i:s',
                    sprintf('%04d-%02d-%02d %02d:%02d:%02d', $year, $MM, $dd, $hh, $mm, $ss),
                    'UTC'
                );
            } catch (\Throwable $e) {
                $dt = null;
            }

            $res += [
                'lat'      => round($lat, 6),
                'lng'      => round($lng, 6),
                'speed'    => $speed,
                'course'   => $course,
                'sats'     => ($sats & 0x0F),
                'datetime' => $dt,
            ];
        }

        return $res;
    }

    /**
     * Construye ACK para login/heartbeat GT06.
     * Nota: muchos equipos aceptan length=3 (proto+serial) con CRC sobre ese bloque.
     * Mantenemos ese esquema porque ya te funcionó el login.
     */
    private function ack(bool $is7878, int $proto, int $sh, int $sl): string
    {
        $body = pack('C*', $proto, $sh, $sl); // proto + serial(2)
        $len  = 3;

        $hdr = $is7878
            ? pack('C*', 0x78, 0x78, $len)
            : pack('C*', 0x79, 0x79, 0x00, $len);

        $crc = $this->crc16X25($body);

        return $hdr . $body . $crc . pack('C*', 0x0D, 0x0A);
    }

    /**
     * CRC-16/X25 (Kermit) sobre $data.
     */
    private function crc16X25(string $data): string
    {
        $crc = 0xFFFF; $poly = 0x8408;
        $n = strlen($data);
        for ($i = 0; $i < $n; $i++) {
            $crc ^= ord($data[$i]);
            for ($b = 0; $b < 8; $b++) {
                $crc = ($crc & 1) ? (($crc >> 1) ^ $poly) : ($crc >> 1);
            }
        }
        $crc = ~$crc & 0xFFFF;
        return pack('C*', $crc & 0xFF, ($crc >> 8) & 0xFF); // Low, High
    }
}
