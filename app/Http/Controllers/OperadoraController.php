<?php

namespace App\Http\Controllers;

use App\Models\Operadora;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class OperadoraController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // Si además proteges por rol admin, descomenta:
        // $this->middleware('role:admin');
    }

    public function index(Request $request)
    {
        $q = $request->query('q');
        $operadoras = Operadora::with('user')
            ->when($q, fn($w)=>$w->where(function($s) use($q){
                $s->where('nombre','like',"%$q%")
                  ->orWhere('apellido','like',"%$q%")
                  ->orWhere('ci','like',"%$q%");
            }))
            ->latest('id')->paginate(12)->appends(['q'=>$q]);

        return view('admin.operadoras.index', compact('operadoras','q'));
    }

    public function create()
    {
        return view('admin.operadoras.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            // Operadora
            'nombre'        => 'required|string|max:120',
            'apellido'      => 'nullable|string|max:120',
            'ci'            => 'required|string|max:30|unique:operadoras,ci',
            'celular'       => 'nullable|string|max:30',
            'fecha_ingreso' => 'required|date',
            'horario'       => ['required', Rule::in(['mañana','tarde','noche'])],
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            // Credenciales de la cuenta
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|string|min:6|confirmed', // pide password_confirmation
        ]);

        DB::transaction(function() use ($request, $data) {

            // 1) Subir foto si hay
            if ($request->hasFile('foto')) {
                $data['foto'] = $request->file('foto')->store('operadoras','public');
            }

            // 2) Crear usuario con rol operadora
            $user = User::create([
                'name'     => $data['nombre'].' '.($data['apellido'] ?? ''),
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
                'role'     => 'operadora',
                'is_active'=> true,
            ]);

            // 3) Crear operadora enlazada al user
            Operadora::create([
                'nombre'        => $data['nombre'],
                'apellido'      => $data['apellido'] ?? null,
                'ci'            => $data['ci'],
                'celular'       => $data['celular'] ?? null,
                'fecha_ingreso' => $data['fecha_ingreso'],
                'horario'       => $data['horario'],
                'foto'          => $data['foto'] ?? null,
                'user_id'       => $user->id,
            ]);
        });

        return redirect()->route('admin.operadoras.index')->with('success','Operadora creada y cuenta generada.');
    }

    public function edit($id)
    {
        $operadora = Operadora::with('user')->findOrFail($id);
        return view('admin.operadoras.edit', compact('operadora'));
    }

    public function update(Request $request, $id)
    {
        $operadora = Operadora::with('user')->findOrFail($id);

        $data = $request->validate([
            // Operadora
            'nombre'        => 'required|string|max:120',
            'apellido'      => 'nullable|string|max:120',
            'ci'            => ['required','string','max:30', Rule::unique('operadoras','ci')->ignore($operadora->id)],
            'celular'       => 'nullable|string|max:30',
            'fecha_ingreso' => 'required|date',
            'horario'       => ['required', Rule::in(['mañana','tarde','noche'])],
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            // Credenciales (email único; password opcional)
            'email'         => ['required','email', Rule::unique('users','email')->ignore($operadora->user_id)],
            'password'      => 'nullable|string|min:6|confirmed',
        ]);

        DB::transaction(function() use ($request, $operadora, $data) {

            // foto
            if ($request->hasFile('foto')) {
                if ($operadora->foto && Storage::disk('public')->exists($operadora->foto)) {
                    Storage::disk('public')->delete($operadora->foto);
                }
                $data['foto'] = $request->file('foto')->store('operadoras','public');
            }

            // actualizar user
            $operadora->user->update([
                'name'  => $data['nombre'].' '.($data['apellido'] ?? ''),
                'email' => $data['email'],
                // si envían password, la cambiamos
                ...( !empty($data['password']) ? ['password'=>Hash::make($data['password'])] : [] ),
            ]);

            // actualizar operadora
            $operadora->update([
                'nombre'        => $data['nombre'],
                'apellido'      => $data['apellido'] ?? null,
                'ci'            => $data['ci'],
                'celular'       => $data['celular'] ?? null,
                'fecha_ingreso' => $data['fecha_ingreso'],
                'horario'       => $data['horario'],
                'foto'          => $data['foto'] ?? $operadora->foto,
            ]);
        });

        return redirect()->route('admin.operadoras.index')->with('success','Operadora actualizada.');
    }

    public function show($id)
    {
        $operadora = Operadora::with('user')->findOrFail($id);
        return view('admin.operadoras.show', compact('operadora'));
    }

    public function destroy($id)
    {
        $operadora = Operadora::with('user')->findOrFail($id);

        DB::transaction(function() use ($operadora) {
            if ($operadora->foto && Storage::disk('public')->exists($operadora->foto)) {
                Storage::disk('public')->delete($operadora->foto);
            }
            // Ojo: si NO quieres borrar el user, quítalo. Yo lo elimino para no dejar cuentas huérfanas:
            if ($operadora->user) {
                $operadora->user->delete();
            }
            $operadora->delete();
        });

        return redirect()->route('admin.operadoras.index')->with('success','Operadora eliminada.');
    }
}
