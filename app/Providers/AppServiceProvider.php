<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Gate para el personal (Directivos)
        Gate::define('gestion-personal', function ($user) {
            return $user->hasAnyRole(['Directora', 'Secretaria']);
        });

        // Gate para alumnos (Directivos y Coordinadora)
        Gate::define('gestion-alumnos', function ($user) {
            return $user->hasAnyRole(['Directora', 'Secretaria', 'Coordinadora']);
        });

        // Gate para académica (Designaciones, Matrículas)
        Gate::define('gestion-academica', function ($user) {
            return $user->hasAnyRole(['Directora', 'Secretaria']);
        });

        // Gate para el panel del docente
        Gate::define('panel-docente', function ($user) {
            return $user->hasRole('Maestro');
        });
    }
}
