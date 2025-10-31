<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        Gate::define('admin-only', function (User $user) {
            return $user->isAdmin;
        });

        Gate::define('gerente-only', function (User $user) {
            return $user->isGerente;
        });

        Gate::define('admin-or-gerente', function (User $user) {
            return $user->isAdmin || $user->isGerente;
        });

        // Agrega más según tus necesidades
    }
}