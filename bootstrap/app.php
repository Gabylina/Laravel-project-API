<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',      // 👈 Asegúrate de tener esta línea
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Puedes dejarlo vacío o agregar tus middlewares globales
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Puedes dejarlo vacío o configurar manejo de excepciones
    })->create();
