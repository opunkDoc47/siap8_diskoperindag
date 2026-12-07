<?php

namespace App\Http\Middleware;

use App\Models\Siap_Pengunjung;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CatatPengunjung
{
    /**
     * Catat pengunjung marketplace sekali per sesi browser, agar total
     * pengunjung = jumlah orang (sesi) yang pernah mengunjungi website.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $session = $request->session();

        if (! $session->has('pengunjung_tercatat')) {
            try {
                Siap_Pengunjung::create([
                    'session_id' => $session->getId(),
                    'ip_address' => $request->ip(),
                ]);
                $session->put('pengunjung_tercatat', true);
            } catch (\Throwable $e) {
                // Abaikan error (mis. duplikat session) agar tidak mengganggu pengunjung
            }
        }

        return $next($request);
    }
}
