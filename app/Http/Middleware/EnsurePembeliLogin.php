<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Memastikan pengguna yang mengakses portal pembeli sudah login sebagai Pembeli / Pelaku Usaha.
 */
class EnsurePembeliLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('pembeli_id')) {
            return redirect()->route('pembeli.login')
                ->with('info', 'Silakan masuk terlebih dahulu untuk mengakses dashboard pembeli.');
        }

        return $next($request);
    }
}
