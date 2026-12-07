<?php

namespace App\Http\Middleware;

use App\Models\Siap_Umkm;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Memastikan pengguna yang login adalah akun dengan role Off-taker.
 */
class EnsureOffTakerLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('umkm_id')) {
            return redirect()->route('offtaker.login');
        }

        $umkm = Siap_Umkm::find(session('umkm_id'));
        if (!$umkm || !$umkm->isOffTaker()) {
            return redirect()->route('umkm.dashboard');
        }

        return $next($request);
    }
}
