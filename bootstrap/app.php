<?php

// 1. Crear la instancia de la aplicación
$app = new Illuminate\Foundation\Application(
    $_ENV['APP_BASE_PATH'] ?? dirname(__DIR__)
);

// 2. Vincular las interfaces importantes (Kernels)
// Estas clases son las que procesan tus rutas de 'admon' y 'api'
$app->singleton(
    Illuminate\Contracts\Http\Kernel::class,
    App\Http\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Console\Kernel::class,
    App\Console\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Debug\ExceptionHandler::class,
    App\Exceptions\Handler::class
);

// 3. Devolver la aplicación lista para usarse
return $app;