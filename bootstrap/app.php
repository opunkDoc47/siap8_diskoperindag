<?php

use Illuminate\Contracts\Console\Kernel as ConsoleKernelContract;
use Illuminate\Contracts\Debug\ExceptionHandler as ExceptionHandlerContract;
use Illuminate\Contracts\Http\Kernel as HttpKernelContract;
use Illuminate\Foundation\Application;

/*
|--------------------------------------------------------------------------
| Bootstrap Aplikasi (Laravel 9 / PHP 8.0)
|--------------------------------------------------------------------------
|
| Pada Laravel 11+ bootstrap ini memakai Application::configure(). Karena
| proyek harus berjalan di PHP 8.0, used Laravel 9 yang memakai gaya
| klasik: instance Application lalu binding kernel.
|
*/

$app = new Application(
    $_ENV['APP_BASE_PATH'] ?? dirname(__DIR__)
);

$app->singleton(HttpKernelContract::class, App\Http\Kernel::class);
$app->singleton(ConsoleKernelContract::class, App\Console\Kernel::class);
$app->singleton(ExceptionHandlerContract::class, App\Exceptions\Handler::class);

return $app;
