<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class HealthCheckController extends Controller
{
    /**
     * Endpoint health check /up (pengganti withRouting(health: '/up')
     * pada Laravel 11+). Memakai controller, bukan closure, agar
     * `php artisan route:cache` tetap bisa dijalankan.
     */
    public function __invoke(): Response
    {
        return response('OK', 200);
    }
}
