<?php

namespace App\Http\Controllers;

use App\Models\Siap_Produk;
use App\Models\Siap_Umkm;
use Illuminate\Http\Response;

class Siap_SitemapController extends Controller
{
    public function index(): Response
    {
        $produks = Siap_Produk::with('umkm')->whereHas('umkm')->latest('updated_at')->get();
        $umkms = Siap_Umkm::where('status_verifikasi', 'terverifikasi')->latest('updated_at')->get();
        $kategoriList = ['Kuliner', 'Kerajinan', 'Tenun', 'Perikanan', 'Pertanian', 'Peternakan', 'Mutiara', 'Pariwisata', 'Lainnya'];

        $content = view('siap_sitemap', compact('produks', 'umkms', 'kategoriList'))->render();

        return response($content, 200)
            ->header('Content-Type', 'text/xml');
    }
}
