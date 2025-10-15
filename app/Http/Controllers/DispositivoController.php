<?php

namespace App\Http\Controllers;

use App\Models\Dispositivo;
use App\Models\Vehiculo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DispositivoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /** LISTADO + BÚSQUEDA */
    public function index(Request $request)
    {
        $q = $request->query('q');

        $dispositivos = Dispositivo::with('vehiculo')
            ->when($q, function ($w) use ($q) {
                $w->where(function($s) use ($q) {
                    $s->where('imei', 'like', "%$q%")
                      ->orWhere('numero_serie', 'like', "%$q%")
                      ->orWhere('tipo', 'like', "%$q%")
                      ->orWhere('estado', 'like', "%$q%");
                });
            })
            ->latest('id')
            ->paginate(12)
            ->appends(['q' => $q]);

        return view('admin.dispositivos.index', compact('dispositivos','q'));
    }

    /** FORMULARIO DE ALTA */
    public function create()
    {
        $vehiculos = Vehiculo::with('conductor')->orderBy('placa')->get();
        return view('admin.dispositivos.create', compact('vehiculos'));
    }

    /** GUARDAR */
    public function store(Request $request)
    {
        $data = $request->validate([
            'imei'         => 'required|string|max:30|unique:dispositivos,imei',
            'numero_serie' => 'nullable|string|max:50',
            'tipo'         => 'required|string|max:30',
            'estado'       => 'required|in:activo,inactivo,mantenimiento',
            'asignado_at'  => 'nullable|date',
            'descripcion'  => 'nullable|string',
            'vehiculo_id'  => 'nullable|exists:vehiculos,id',
        ]);

        Dispositivo::create($data);

        return redirect()
            ->route('admin.dispositivos.index')
            ->with('success','Dispositivo registrado correctamente.');
    }

    /** DETALLE */
    public function show(Dispositivo $dispositivo)
    {
        return view('admin.dispositivos.show', compact('dispositivo'));
    }

    /** EDITAR */
    public function edit(Dispositivo $dispositivo)
    {
        $vehiculos = Vehiculo::with('conductor')->orderBy('placa')->get();
        return view('admin.dispositivos.edit', compact('dispositivo','vehiculos'));
    }

    /** ACTUALIZAR */
    public function update(Request $request, Dispositivo $dispositivo)
    {
        $data = $request->validate([
            'imei'         => 'required|string|max:30|unique:dispositivos,imei,'.$dispositivo->id,
            'numero_serie' => 'nullable|string|max:50',
            'tipo'         => 'required|string|max:30',
            'estado'       => 'required|in:activo,inactivo,mantenimiento',
            'asignado_at'  => 'nullable|date',
            'descripcion'  => 'nullable|string',
            'vehiculo_id'  => 'nullable|exists:vehiculos,id',
        ]);

        $dispositivo->update($data);

        return redirect()
            ->route('admin.dispositivos.index')
            ->with('success','Dispositivo actualizado correctamente.');
    }

    /** ELIMINAR */
    public function destroy(Dispositivo $dispositivo)
    {
        $dispositivo->delete();

        return redirect()
            ->route('admin.dispositivos.index')
            ->with('success','Dispositivo eliminado correctamente.');
    }

    /**
     * FEED JSON PARA EL MAPA
     * Devuelve la mejor lat/lng disponible por dispositivo (ult_*, luego last_*, luego lat/lng).
     * Solo dispositivos homologados y con coordenadas.
     */
   public function ubicaciones()
{
    // Normalizamos nombres: usamos las que sí existen en tu BD
    // (ultima_latitud/ultima_longitud/ultima_actualizacion, last_lat/last_lng, lat/lng)
    $rows = \DB::table('dispositivos')
        ->select(
            'id',
            'imei',
            'numero_movil',
            \DB::raw('COALESCE(ultima_latitud, last_lat, lat)          AS lat'),
            \DB::raw('COALESCE(ultima_longitud, last_lng, lng)        AS lng'),
            'last_seen',
            \DB::raw('COALESCE(ultima_actualizacion, last_fix_at)     AS last_fix_at')
        )
        // Sólo los que realmente tienen coordenadas en alguna de las columnas disponibles
        ->where(function ($q) {
            $q->whereNotNull('ultima_latitud')->whereNotNull('ultima_longitud')
              ->orWhere(function ($q2) {
                  $q2->whereNotNull('last_lat')->whereNotNull('last_lng');
              })
              ->orWhere(function ($q3) {
                  $q3->whereNotNull('lat')->whereNotNull('lng');
              });
        })
        ->orderByDesc(\DB::raw('COALESCE(ultima_actualizacion, last_fix_at, last_seen)'))
        ->get();

    // Forzamos tipos numéricos para el frontend
    $data = $rows->map(function ($r) {
        $r->lat = $r->lat !== null ? (float) $r->lat : null;
        $r->lng = $r->lng !== null ? (float) $r->lng : null;
        return $r;
    });

    return response()->json($data);
}


}
