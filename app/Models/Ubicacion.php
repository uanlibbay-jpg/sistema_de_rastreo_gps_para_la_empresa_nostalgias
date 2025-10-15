<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ubicacion extends Model
{
    protected $fillable = [
        'dispositivo_id','lat','lng','velocidad_kmh','rumbo','sats',
        'fecha_gps','payload_hex','recibido_at'
    ];
    public function dispositivo() {
        return $this->belongsTo(Dispositivo::class);
    }
}
