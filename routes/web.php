<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes (gabung_siap)
|--------------------------------------------------------------------------
|
| Entry point utama yang me-load rute kedua proyek:
| 1. Web Diskoperindag (routes/web_diskoperindag.php)
| 2. SIAP UMKM (routes/siap_umkm.php)
|
*/

// 1. Rute SIAP UMKM (prefix: siap-umkm dan sitemap.xml)
require __DIR__ . '/siap_umkm.php';

// 2. Rute Web Diskoperindag (root / dan backend/*)
require __DIR__ . '/web_diskoperindag.php';
