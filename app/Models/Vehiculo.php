<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehiculo extends Model
{
    use HasFactory;

    protected $table = 'vehiculos';

    protected $fillable = [
        'conductor_id','numero_movil','placa','marca','modelo','tipo','color','foto',
    ];

    /** Para exponer automáticamente la URL de la foto */
    protected $appends = ['foto_url'];

    // Relaciones
    public function conductor()
    {
        return $this->belongsTo(Conductor::class, 'conductor_id');
    }

    public function dispositivo()
    {
        return $this->hasOne(Dispositivo::class, 'vehiculo_id');
    }

    /** Accessor: URL de la imagen (o placeholder si no hay) */
    public function getFotoUrlAttribute(): string
    {
        if ($this->foto) {
            return asset('storage/'.$this->foto);
        }
        // Pon un placeholder propio si quieres (por ahora, un PNG vacío data URI o un asset)
        return asset('images/vehiculo-placeholder.png');
    }
}
