<?php

namespace App\Http\Controllers;

use App\Models\Siap_Pembeli;
use Illuminate\Http\Request;

/**
 * Dashboard, Riwayat Pesanan, dan Profil untuk Pembeli / Pelaku Usaha.
 */
class Siap_PembeliDashboardController extends Controller
{
    private function pembeli(): Siap_Pembeli
    {
        return Siap_Pembeli::findOrFail(session('pembeli_id'));
    }

    public function index()
    {
        $pembeli = $this->pembeli();

        $totalPesanan = $pembeli->pesanans()->count();
        $pesananMenunggu = $pembeli->pesanans()->where('status', 'menunggu')->count();
        $pesananDisetujui = $pembeli->pesanans()->where('status', 'disetujui')->count();
        $pesananDitolak = $pembeli->pesanans()->where('status', 'ditolak')->count();
        $totalNilaiDisetujui = (float) $pembeli->pesanans()->where('status', 'disetujui')->sum('total_harga');

        $recentPesanans = $pembeli->pesanans()
            ->with(['produk', 'items', 'umkm'])
            ->latest()
            ->take(5)
            ->get();

        return view('siap_pembeli.dashboard', compact(
            'pembeli',
            'totalPesanan',
            'pesananMenunggu',
            'pesananDisetujui',
            'pesananDitolak',
            'totalNilaiDisetujui',
            'recentPesanans'
        ));
    }

    public function pesananIndex(Request $request)
    {
        $pembeli = $this->pembeli();

        $query = $pembeli->pesanans()->with(['produk', 'items', 'umkm']);

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_pesanan', 'like', "%{$search}%")
                  ->orWhereHas('produk', fn ($qp) => $qp->where('nama_produk', 'like', "%{$search}%"))
                  ->orWhereHas('umkm', fn ($qu) => $qu->where('nama_usaha', 'like', "%{$search}%"));
            });
        }

        $pesanans = $query->latest()->paginate(10)->withQueryString();

        $totalSemua = $pembeli->pesanans()->count();
        $totalMenunggu = $pembeli->pesanans()->where('status', 'menunggu')->count();
        $totalDisetujui = $pembeli->pesanans()->where('status', 'disetujui')->count();
        $totalDitolak = $pembeli->pesanans()->where('status', 'ditolak')->count();

        return view('siap_pembeli.pesanan.index', compact(
            'pembeli',
            'pesanans',
            'totalSemua',
            'totalMenunggu',
            'totalDisetujui',
            'totalDitolak'
        ));
    }

    public function updateProfil(Request $request)
    {
        $pembeli = $this->pembeli();

        $validated = $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'jenis_usaha' => 'required|in:Restoran,Hotel,Villa / Resort,Kafe,Catering,Toko / Retail,Lainnya',
            'nama_pic' => 'required|string|max:255',
            'no_hp' => 'required|string|max:25',
            'kecamatan' => 'required|string|max:100',
            'alamat' => 'required|string|max:1000',
        ]);

        $pembeli->update($validated);

        return back()->with('success', 'Profil usaha pembeli berhasil diperbarui.');
    }
}
