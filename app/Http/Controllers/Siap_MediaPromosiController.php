<?php

namespace App\Http\Controllers;

use App\Models\Siap_Umkm;
use Illuminate\Http\Request;

class Siap_MediaPromosiController extends Controller
{
    public function index(Request $request)
    {
        // Hitung statistik
        $stats = [
            'facebook' => Siap_Umkm::whereNotNull('medsos_facebook')->count(),
            'instagram' => Siap_Umkm::whereNotNull('medsos_instagram')->count(),
            'twitter' => Siap_Umkm::whereNotNull('medsos_twitter')->count(),
            'threads' => Siap_Umkm::whereNotNull('medsos_threads')->count(),
            'path' => Siap_Umkm::whereNotNull('medsos_path')->count(),
            'lainnya' => Siap_Umkm::whereNotNull('medsos_lainnya')->count(),
        ];

        // Hitung total UMKM yang memiliki setidaknya 1 media promosi
        $stats['total_aktif'] = Siap_Umkm::where(function($query) {
            $query->whereNotNull('medsos_facebook')
                  ->orWhereNotNull('medsos_instagram')
                  ->orWhereNotNull('medsos_twitter')
                  ->orWhereNotNull('medsos_threads')
                  ->orWhereNotNull('medsos_path')
                  ->orWhereNotNull('medsos_lainnya');
        })->count();

        // Ambil data untuk tabel
        $query = Siap_Umkm::where(function($query) {
            $query->whereNotNull('medsos_facebook')
                  ->orWhereNotNull('medsos_instagram')
                  ->orWhereNotNull('medsos_twitter')
                  ->orWhereNotNull('medsos_threads')
                  ->orWhereNotNull('medsos_path')
                  ->orWhereNotNull('medsos_lainnya');
        });

        if ($request->filled('search')) {
            $query->where('nama_usaha', 'like', '%' . $request->search . '%');
        }

        $umkms = $query->paginate(10);

        return view('siap_media_promosi.index', compact('stats', 'umkms'));
    }
}
