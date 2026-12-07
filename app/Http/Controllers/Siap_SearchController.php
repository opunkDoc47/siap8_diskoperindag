<?php

namespace App\Http\Controllers;

use App\Models\Siap_Event;
use App\Models\Siap_Katalog;
use App\Models\Siap_Mitra;
use App\Models\Siap_Pelatihan;
use App\Models\Siap_Produk;
use App\Models\Siap_Transaksi;
use App\Models\Siap_Umkm;
use Illuminate\Http\Request;

class Siap_SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim($request->query('q', ''));

        if ($q === '') {
            return view('siap_cari.index', [
                'q' => '',
                'results' => [],
                'total' => 0,
            ]);
        }

        $term = "%{$q}%";

        $umkms = Siap_Umkm::where('nama_usaha', 'like', $term)
            ->orWhere('nama_pemilik', 'like', $term)
            ->orWhere('kecamatan', 'like', $term)
            ->orWhere('sektor_usaha', 'like', $term)
            ->get();

        $produks = Siap_Produk::with('umkm')
            ->where('nama_produk', 'like', $term)
            ->orWhere('kategori', 'like', $term)
            ->get();

        $katalogs = Siap_Katalog::with('umkm')
            ->where('judul', 'like', $term)
            ->orWhere('kategori', 'like', $term)
            ->get();

        $events = Siap_Event::where('name', 'like', $term)
            ->orWhere('location', 'like', $term)
            ->get();

        $pelatihans = Siap_Pelatihan::where('judul', 'like', $term)
            ->orWhere('lokasi', 'like', $term)
            ->get();

        $mitras = Siap_Mitra::where('nama_mitra', 'like', $term)
            ->orWhere('kategori', 'like', $term)
            ->get();

        $transaksis = Siap_Transaksi::with('umkm')
            ->where('keterangan', 'like', $term)
            ->get();

        $results = [
            'umkms' => $umkms,
            'produks' => $produks,
            'katalogs' => $katalogs,
            'events' => $events,
            'pelatihans' => $pelatihans,
            'mitras' => $mitras,
            'transaksis' => $transaksis,
        ];

        $total = $umkms->count() + $produks->count() + $katalogs->count()
            + $events->count() + $pelatihans->count() + $mitras->count() + $transaksis->count();

        return view('siap_cari.index', compact('q', 'results', 'total'));
    }
}
