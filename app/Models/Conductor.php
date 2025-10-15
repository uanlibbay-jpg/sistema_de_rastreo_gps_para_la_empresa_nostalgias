<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conductor extends Model
{
    protected $table = 'conductors';

    protected $fillable = [
        'nombre','apellido','ci','celular','licencia','numero_movil','foto',
    ];

    public function user()
    {
        return $this->hasOne(User::class, 'conductor_id');
    }

    // ✅ un conductor TIENE UN vehículo (clave foránea en 'vehiculos.conductor_id')
    public function vehiculo()
    {
        return $this->hasOne(Vehiculo::class, 'conductor_id');
    }



    // app/Models/Conductor.php

public function getMovilGrupoAttribute(): int
{
    $n = (string)($this->numero_movil ?? '');

    // Grupo 3: N0...N100 (prefijo N/n)
    if (preg_match('/^[Nn]\s*0*\d+$/', $n)) {
        return 3;
    }

    // Grupo 2: 01...0100 (con cero a la izquierda)
    if (preg_match('/^0\d+$/', $n)) {
        return 2;
    }

    // Grupo 1: 0...100 (solo dígitos, sin prefijo, sin 0 a la izquierda salvo el 0 solo)
    if (preg_match('/^\d+$/', $n) && !(strlen($n) > 1 && $n[0] === '0')) {
        return 1;
    }

    // Cualquier otro formato queda al final
    return 9;
}

public function getMovilNumeroNormalizadoAttribute(): int
{
    $raw = (string)($this->numero_movil ?? '');
    // quita prefijo N/n, espacios y ceros a la izquierda
    $num = preg_replace('/^[Nn]\s*/', '', $raw); // quita N
    $num = ltrim($num, '0');                     // quita ceros a la izquierda
    if ($num === '' || !ctype_digit($num)) return 999999; // manda al final si no es número
    return (int)$num;
}

/**
 * Ordena colecciones por grupo (1,2,3,9) y luego por número normalizado.
 * Útil si ya tienes la colección cargada.
 */
public function scopeOrderByMovil($q)
{
    // Si prefieres hacerlo a nivel SQL, puedes usar un CASE.
    // Aquí hacemos orden SQL aproximado y luego afinamos en PHP si lo deseas.
    return $q->orderByRaw("
        CASE
          WHEN numero_movil REGEXP '^[0-9]+$' AND NOT(numero_movil REGEXP '^0[0-9]+') THEN 1
          WHEN numero_movil REGEXP '^0[0-9]+$' THEN 2
          WHEN numero_movil REGEXP '^[Nn][ ]*0*[0-9]+$' THEN 3
          ELSE 9
        END
    ")->orderByRaw("
        CAST(
          CASE
            WHEN numero_movil REGEXP '^[Nn][ ]*0*[0-9]+$' THEN REPLACE(LTRIM(SUBSTRING(numero_movil, 2)), ' ', '')
            WHEN numero_movil REGEXP '^0[0-9]+$' THEN LTRIM(numero_movil, '0')
            WHEN numero_movil REGEXP '^[0-9]+$' THEN numero_movil
            ELSE '999999'
          END
        AS UNSIGNED)
    ");
}

}