<?php

// app/Http/Controllers/AdminController.php
namespace App\Http\Controllers;

use App\Models\Conductor;
use App\Models\Vehiculo;
use App\Models\Dispositivo;
use App\Models\Operadora;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Dashboard simple
    public function index()
    {
        return view('admin.index');
    }

    // LISTA: una tarjeta por chofer
   // app/Http/Controllers/AdminController.php
// app/Http/Controllers/AdminController.php
// app/Http/Controllers/AdminController.php

public function moviles()
{
    $choferes = \App\Models\Conductor::query()
        ->with(['vehiculo.dispositivo'])
        // 1) Orden por GRUPO
        ->orderByRaw("
            CASE
                WHEN numero_movil REGEXP '^[0-9]+$' AND numero_movil NOT REGEXP '^0[0-9]+' THEN 1
                WHEN numero_movil REGEXP '^0[0-9]+$'                                         THEN 2
                WHEN numero_movil REGEXP '^[Nn][ ]*0*[0-9]+$'                               THEN 3
                ELSE 9
            END
        ")
        // 2) Orden DENTRO de cada grupo por valor numérico
        ->orderByRaw("
            CASE
                -- Grupo 1: números puros sin 0 inicial
                WHEN numero_movil REGEXP '^[0-9]+$' AND numero_movil NOT REGEXP '^0[0-9]+'
                    THEN CAST(numero_movil AS UNSIGNED)

                -- Grupo 2: con ceros a la izquierda -> quitar ceros antes de castear
                WHEN numero_movil REGEXP '^0[0-9]+$'
                    THEN CAST(TRIM(LEADING '0' FROM numero_movil) AS UNSIGNED)

                -- Grupo 3: empieza con N/n (posible espacio o ceros) -> quitar N y ceros
                WHEN numero_movil REGEXP '^[Nn][ ]*0*[0-9]+$'
                    THEN CAST(
                        TRIM(LEADING '0' FROM REPLACE(UPPER(numero_movil), 'N', ''))
                        AS UNSIGNED
                    )

                ELSE 999999
            END
        ")
        // 3) Por si quedara empate, un último ordenamiento estable
        ->orderBy('numero_movil')
        ->get();

    // contadores si los usas
    $total_conductores = $choferes->count();
    $total_vehiculos   = \App\Models\Vehiculo::count();
    $total_dispositivos= \App\Models\Dispositivo::count();
    $total_operadoras  = \App\Models\Operadora::count();

    return view('admin.moviles.index', compact(
        'choferes','total_conductores','total_vehiculos','total_dispositivos','total_operadoras'
    ));
}



public function movilShow(\App\Models\Conductor $conductor)
{
    $conductor->load(['vehiculo.dispositivo','user']);
    return view('admin.moviles.show', compact('conductor'));
}

}
