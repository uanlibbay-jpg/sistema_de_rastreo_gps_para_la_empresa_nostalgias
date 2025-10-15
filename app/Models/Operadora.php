<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Operadora extends Model
{
    use HasFactory;

    protected $table = 'operadoras';

    protected $fillable = [
        'nombre',
        'apellido',
        'ci',
        'celular',
        'fecha_ingreso',
        'horario',
        'foto',
        'user_id', // <-- IMPORTANTE
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
