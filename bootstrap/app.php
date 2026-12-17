<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Capturamos el error de Spatie cuando no tiene permisos
        $exceptions->render(function (\Spatie\Permission\Exceptions\UnauthorizedException $e, $request)
        {
            return redirect()->back(fallback: '/home') // fallback: Si no sabés de dónde venía, mandalo a "/admin"
            ->with('message', 'No tenés los permisos necesarios para acceder a esta sección.')
            ->with('type', 'error');
        });

    })->create();
