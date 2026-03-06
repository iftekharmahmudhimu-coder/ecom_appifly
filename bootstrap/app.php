<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'password_change_verify' => \App\Http\Middleware\PasswordChangeVerify::class,
            'check_permission' => \App\Http\Middleware\CheckPermission::class,
            'check_menu_permission' => \App\Http\Middleware\CheckMenuPermission::class,
            'check_controller_permission' => \App\Http\Middleware\CheckControllerPermission::class,
            'check_purchase_installation' => \App\Http\Middleware\CheckPurchaseInstallation::class,
        ]);

        $middleware->appendToGroup('web', [
            \App\Http\Middleware\CheckPurchaseInstallation::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
