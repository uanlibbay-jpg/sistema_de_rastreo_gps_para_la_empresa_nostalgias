<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle($request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $role = Auth::user()->role;
                return match ($role) {
                    'admin'     => redirect()->route('admin.index'),
                    'operadora' => redirect()->route('operadora.dashboard'),
                    'conductor' => redirect()->route('conductor.dashboard'),
                    default     => redirect()->route('login'),
                };
            }
        }

        return $next($request);
    }
}
