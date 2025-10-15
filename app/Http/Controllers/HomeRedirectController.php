<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeRedirectController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        return match ($user->role) {
            'admin'     => redirect()->route('admin.moviles'),
            'operadora' => redirect()->route('operadora.dashboard'),
            'conductor' => redirect()->route('conductor.dashboard'),
            default     => function () {
                auth()->logout();
                return redirect()->route('login')
                    ->withErrors(['email' => 'Tu cuenta no tiene un rol válido.']);
            }
        };
    }
}
