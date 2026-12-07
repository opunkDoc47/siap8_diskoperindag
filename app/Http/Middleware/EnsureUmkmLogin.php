<?php

namespace App\Http\Middleware;

use App\Models\Siap_Umkm;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUmkmLogin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('umkm_id')) {
            return redirect()->route('umkm.login');
        }

        $umkm = Siap_Umkm::find(session('umkm_id'));
        if ($umkm && $umkm->isOffTaker()) {
            return redirect()->route('offtaker.dashboard');
        }

        return $next($request);
    }
}
