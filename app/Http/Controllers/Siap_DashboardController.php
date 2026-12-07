<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siap_Umkm;
use App\Models\Siap_Produk;
use App\Models\Siap_Transaksi;
use App\Models\Siap_Mitra;
use App\Models\Siap_Katalog;
use App\Models\Siap_Pengunjung;

class Siap_DashboardController extends Controller
{
    public function index()
    {
        $totalUmkm = Siap_Umkm::count();
        $totalProduk = Siap_Produk::count();
        $totalPengunjung = Siap_Pengunjung::count();
        $totalViewsProduk = Siap_Produk::sum('views');
        $totalMitra = Siap_Mitra::count();
        $totalTransaksi = Siap_Transaksi::sum('nominal');
        $umkmVerified = Siap_Umkm::where('status_verifikasi', 'terverifikasi')->count();
        $umkmUnverified = Siap_Umkm::where('status_verifikasi', 'belum diverifikasi')->count();
        $umkmDenganKatalog = Siap_Katalog::distinct('umkm_id')->count('umkm_id');
        $persentaseKatalog = $totalUmkm > 0 ? ($umkmDenganKatalog / $totalUmkm) * 100 : 0;
        $umkmWithWebsite = Siap_Umkm::whereNotNull('website')->count();
        $certifiedProducts = Siap_Produk::where(function ($query) {
            $query->whereNotNull('no_halal')
                ->orWhereNotNull('no_pirt')
                ->orWhereNotNull('no_bpom')
                ->orWhereNotNull('no_hki');
        })->count();

        $umkmWithMedsos = Siap_Umkm::where(function ($query) {
            $query->whereNotNull('medsos_facebook')
                ->orWhereNotNull('medsos_instagram')
                ->orWhereNotNull('medsos_path')
                ->orWhereNotNull('medsos_twitter')
                ->orWhereNotNull('medsos_threads')
                ->orWhereNotNull('medsos_lainnya');
        })->count();
        $persentaseMedsos = $totalUmkm > 0 ? ($umkmWithMedsos / $totalUmkm) * 100 : 0;

        $totalMediaPromosi = Siap_Umkm::whereNotNull('medsos_facebook')->count()
            + Siap_Umkm::whereNotNull('medsos_instagram')->count()
            + Siap_Umkm::whereNotNull('medsos_twitter')->count()
            + Siap_Umkm::whereNotNull('medsos_threads')->count()
            + Siap_Umkm::whereNotNull('medsos_path')->count()
            + Siap_Umkm::whereNotNull('medsos_lainnya')->count();

        $umkmIkutPelatihan = \Illuminate\Support\Facades\DB::table('pelatihan_umkm')->distinct('umkm_id')->count('umkm_id');
        $pelatihanTerbaru = \App\Models\Siap_Pelatihan::latest('tanggal_pelaksanaan')->first();
        $namaPelatihanTerbaru = $pelatihanTerbaru ? $pelatihanTerbaru->judul : 'Belum ada pelatihan';

        $upcomingEvents = \App\Models\Siap_Event::where('start_date', '>=', now())
            ->orderBy('start_date', 'asc')
            ->take(3)
            ->get();

        $produkUnggulan = Siap_Produk::with('umkm')
            ->where('is_unggulan', true)
            ->latest()
            ->take(4)
            ->get();

        $totalPelatihan = \App\Models\Siap_Pelatihan::count();

        return view('siap_dashboard', compact(
            'totalUmkm',
            'totalProduk',
            'totalPengunjung',
            'totalViewsProduk',
            'totalTransaksi',
            'umkmVerified',
            'umkmUnverified',
            'umkmDenganKatalog',
            'persentaseKatalog',
            'umkmWithWebsite',
            'certifiedProducts',
            'totalMitra',
            'umkmIkutPelatihan',
            'namaPelatihanTerbaru',
            'upcomingEvents',
            'totalPelatihan',
            'produkUnggulan',
            'umkmWithMedsos',
            'persentaseMedsos',
            'totalMediaPromosi'
        ));
    }
}
