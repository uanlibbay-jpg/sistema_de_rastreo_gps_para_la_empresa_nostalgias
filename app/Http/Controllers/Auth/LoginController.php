<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        // Vista simple de login (abajo te la dejo)
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validación básica
        $request->validate([
            'account'  => ['required','string'],
            'password' => ['required','string'],
        ], [
            'account.required'  => 'Ingresa tu cuenta (usuario o email).',
            'password.required' => 'Ingresa tu contraseña.',
        ]);

        $account  = trim($request->input('account'));
        $password = $request->input('password');

        // Si contiene "@", tratamos como email; si no, como username
        $field = filter_var($account, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        // Intento de autenticación
        $ok = Auth::attempt([$field => $account, 'password' => $password]);
        if (!$ok) {
            // Si falló por username pero quizá el usuario no tiene username, intentamos por email de todos modos
            if ($field === 'username') {
                $ok = Auth::attempt(['email' => $account, 'password' => $password]);
            }
        }

        if ($ok) {
            $request->session()->regenerate();
            // Redirige a lo que pidió o a /home (que a su vez manda por rol)
            return redirect()->intended(route('home'));
        }

        return back()
            ->withErrors(['account' => 'Credenciales inválidas.'])
            ->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
