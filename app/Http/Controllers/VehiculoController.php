<?php

namespace App\Http\Controllers;

use App\Models\Vehiculo;
use App\Models\Conductor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class VehiculoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /** LISTADO + búsqueda + paginación */
    public function index(Request $request)
    {
        $q = $request->query('q');

        $vehiculos = Vehiculo::with('conductor')
            ->when($q, function ($w) use ($q) {
                $w->where(function ($s) use ($q) {
                    $s->where('placa', 'like', "%$q%")
                      ->orWhere('numero_movil', 'like', "%$q%")
                      ->orWhere('marca', 'like', "%$q%")
                      ->orWhere('modelo', 'like', "%$q%")
                      ->orWhere('tipo', 'like', "%$q%")
                      ->orWhere('color', 'like', "%$q%");
                });
            })
            ->latest('id')
            ->paginate(12)
            ->appends(['q' => $q]);

        return view('admin.vehiculos.index', compact('vehiculos', 'q'));
    }

    /** FORM CREAR */
    public function create()
    {
        $conductores = Conductor::orderBy('numero_movil')->get(['id','numero_movil','nombre','apellido']);
        return view('admin.vehiculos.create', compact('conductores'));
    }

    /** GUARDAR */
    public function store(Request $request)
    {
        $data = $request->validate([
            'numero_movil'  => ['required','string','max:20','unique:vehiculos,numero_movil'],
            'placa'         => ['required','string','max:20','unique:vehiculos,placa'],
            'marca'         => ['required','string','max:60'],
            'modelo'        => ['required','string','max:60'],
            'tipo'          => ['required','string','max:60'],
            'color'         => ['required','string','max:40'],
            'conductor_id'  => ['nullable','exists:conductors,id'],
            // ⬇️ ahora la foto es OBLIGATORIA al crear
            'foto'          => ['required','image','mimes:jpg,jpeg,png,webp','max:4096'],
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('vehiculos', 'public');
        }

        Vehiculo::create($data);

        return redirect()->route('admin.vehiculos.index')
            ->with('success', 'Vehículo registrado correctamente.');
    }

    /** DETALLE */
    public function show($id)
    {
        $vehiculo = Vehiculo::with('conductor')->findOrFail($id);
        return view('admin.vehiculos.show', compact('vehiculo'));
    }

    /** FORM EDITAR */
    public function edit($id)
    {
        $vehiculo = Vehiculo::findOrFail($id);
        $conductores = Conductor::orderBy('numero_movil')->get(['id','numero_movil','nombre','apellido']);
        return view('admin.vehiculos.edit', compact('vehiculo','conductores'));
    }

    /** ACTUALIZAR */
    public function update(Request $request, $id)
    {
        $vehiculo = Vehiculo::findOrFail($id);

        $data = $request->validate([
            'numero_movil'  => ['required','string','max:20', Rule::unique('vehiculos','numero_movil')->ignore($vehiculo->id)],
            'placa'         => ['required','string','max:20', Rule::unique('vehiculos','placa')->ignore($vehiculo->id)],
            'marca'         => ['required','string','max:60'],
            'modelo'        => ['required','string','max:60'],
            'tipo'          => ['required','string','max:60'],
            'color'         => ['required','string','max:40'],
            'conductor_id'  => ['nullable','exists:conductors,id'],
            // ⬇️ al editar es OPCIONAL (si subes, reemplaza)
            'foto'          => ['nullable','image','mimes:jpg,jpeg,png,webp','max:4096'],
        ]);

        if ($request->hasFile('foto')) {
            if ($vehiculo->foto && Storage::disk('public')->exists($vehiculo->foto)) {
                Storage::disk('public')->delete($vehiculo->foto);
            }
            $data['foto'] = $request->file('foto')->store('vehiculos', 'public');
        }

        $vehiculo->update($data);

        return redirect()->route('admin.vehiculos.index')
            ->with('success', 'Vehículo actualizado correctamente.');
    }

    /** ELIMINAR */
    public function destroy($id)
    {
        $vehiculo = Vehiculo::findOrFail($id);

        if ($vehiculo->foto && Storage::disk('public')->exists($vehiculo->foto)) {
            Storage::disk('public')->delete($vehiculo->foto);
        }

        $vehiculo->delete();

        return redirect()->route('admin.vehiculos.index')
            ->with('success', 'Vehículo eliminado correctamente.');
    }
}
