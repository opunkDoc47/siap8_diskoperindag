<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class SwitchDatabaseConnection
{
    /**
     * Website utama (Web Diskoperindag, di root "/") memakai database
     * disk_oprindag, sedangkan aplikasi SIAP UMKM (prefix "siap-umkm")
     * dan sitemap.xml memakai database db_siap. Dengan cara ini seluruh
     * kode kedua proyek yang memakai DB::table() / Eloquent tanpa koneksi
     * eksplisit tetap membaca database aslinya tanpa perubahan apa pun.
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->is('siap-umkm') || $request->is('siap-umkm/*') || $request->is('sitemap.xml')) {
            Config::set('database.default', 'mysql');
        } else {
            Config::set('database.default', 'mysql_disko');
        }

        return $next($request);
    }
}
