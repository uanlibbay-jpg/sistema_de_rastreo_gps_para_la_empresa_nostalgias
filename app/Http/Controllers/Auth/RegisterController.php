<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function show()
    {
        return view('auth.register'); // resources/views/auth/register.blade.php
    }

    public function store(Request $request)
    {
        // Si existe un código en config/auth.php (via .env), se exige.
        $expectedCode = config('auth.admin_register_code');    // string|null
        $mustCheckCode = !is_null($expectedCode) && $expectedCode !== '';

        // Validación
        $rules = [
            'name'      => ['required','string','max:120'],
            'username'  => ['required','string','max:60','unique:users,username'],
            'email'     => ['nullable','email','max:120','unique:users,email'],
            'password'  => ['required','string','min:8','max:120','confirmed'],
        ];

        if ($mustCheckCode) {
            $rules['admin_code'] = ['required','string'];
        }

        $validated = $request->validate($rules);

        // Validar el código de administrador (si está activo)
        if ($mustCheckCode) {
            // OJO: usar input() para obtener string real; trim para limpiar; hash_equals para comparar seguro
            $inputCode = trim((string) $request->input('admin_code', ''));

            if (!hash_equals((string) $expectedCode, $inputCode)) {
                return back()
                    ->withErrors(['admin_code' => 'Código de administrador inválido.'])
                    ->withInput();
            }
        }

        // Email vacío → null (evita guardar cadena vacía)
        $email = $request->filled('email') ? $validated['email'] : null;

        // Crear SIEMPRE como administrador
        $user = User::create([
            'name'     => $validated['name'],
            'username' => $validated['username'],
            'email'    => $email,
            'password' => Hash::make($validated['password']),
            'role'     => 'admin',   // fuerza rol admin
            'is_admin' => true,      // si tu tabla lo tiene
        ]);

        // Iniciar sesión tras registro (opcional; si no quieres, comenta esta línea)
        auth()->login($user);

        return redirect()->route('home')->with('ok', 'Administrador creado correctamente.');
    }
}
