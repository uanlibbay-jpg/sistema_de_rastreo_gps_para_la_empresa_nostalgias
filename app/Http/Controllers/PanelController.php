<?php

namespace App\Http\Controllers;

use App\Models\Conductor;
use App\Models\Vehiculo;
use App\Models\Dispositivo;
use App\Models\Operadora; // si tu modelo se llama Operadora
use Illuminate\Http\Request;

class PanelController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function moviles()
    {
        $total_conductores = Conductor::count();
        $total_vehiculos   = Vehiculo::count();
        $total_dispositivos= Dispositivo::count();
        $total_operadoras  = class_exists(\App\Models\Operadora::class)
            ? \App\Models\Operadora::count()
            : 0;

        return view('admin.panel.moviles', compact(
            'total_conductores','total_vehiculos','total_dispositivos','total_operadoras'
        ));
    }
}
