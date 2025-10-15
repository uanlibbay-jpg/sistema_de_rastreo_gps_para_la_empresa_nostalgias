<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dispositivo extends Model
{
    protected $table = 'dispositivos';

    protected $fillable = [
        'imei',
        'numero_serie',
        'tipo',
        'estado',
        'numero_movil',
        'lat',
        'lng',
        'last_seen',
        'last_fix_at',
        'homologado_at',
    ];

    protected $casts = [
        'lat'           => 'float',
        'lng'           => 'float',
        'last_seen'     => 'datetime',
        'last_fix_at'   => 'datetime',
        'homologado_at' => 'datetime',
    ];

    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class, 'vehiculo_id');
    }

}
