<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
         $this->registerPolicies();

    Gate::define('admin', fn ($user) => $user->role === 'admin');
    Gate::define('operadora', fn ($user) => $user->role === 'operadora');
    Gate::define('conductor', fn ($user) => $user->role === 'conductor');
    }
}
