<?php

namespace App\Http\Controllers;

use App\Models\Siap_Pesanan;
use App\Models\Siap_Produk;
use App\Models\Siap_Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Pengelolaan daftar pesanan masuk dan konfirmasi (ACC / Tolak) oleh Off-taker.
 */
class Siap_OffTakerPesananController extends Controller
{
    private function offtaker(): Siap_Umkm
    {
        return Siap_Umkm::findOrFail(session('umkm_id'));
    }

    public function index(Request $request)
    {
        $umkm = $this->offtaker();

        $query = $umkm->pesanans()->with(['produk', 'items.produk']);

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_pesanan', 'like', "%{$search}%")
                  ->orWhere('nama_pemesan', 'like', "%{$search}%")
                  ->orWhere('nama_usaha_pemesan', 'like', "%{$search}%")
                  ->orWhere('no_hp_pemesan', 'like', "%{$search}%")
                  ->orWhereHas('produk', fn ($qp) => $qp->where('nama_produk', 'like', "%{$search}%"))
                  ->orWhereHas('items', fn ($qi) => $qi->where('nama_produk', 'like', "%{$search}%"));
            });
        }

        $pesanans = $query->latest()->paginate(10)->withQueryString();

        $totalSemua = $umkm->pesanans()->count();
        $totalMenunggu = $umkm->pesanans()->where('status', 'menunggu')->count();
        $totalDisetujui = $umkm->pesanans()->where('status', 'disetujui')->count();
        $totalDitolak = $umkm->pesanans()->where('status', 'ditolak')->count();

        return view('siap_offtaker.pesanan.index', compact(
            'umkm',
            'pesanans',
            'totalSemua',
            'totalMenunggu',
            'totalDisetujui',
            'totalDitolak'
        ));
    }

    public function approve(Request $request, Siap_Pesanan $pesanan)
    {
        $umkm = $this->offtaker();
        abort_unless($pesanan->umkm_id === $umkm->id, 403);

        if ($pesanan->status !== 'menunggu') {
            return back()->with('error', 'Pesanan ini sudah diproses sebelumnya.');
        }

        $request->validate([
            'catatan_penjual' => 'nullable|string|max:500',
        ]);

        try {
            DB::transaction(function () use ($request, $pesanan) {
                $pesanan->load('items');
                $items = $pesanan->items_list;

                foreach ($items as $item) {
                    $produk = Siap_Produk::where('id', $item->produk_id)->lockForUpdate()->firstOrFail();

                    if ($produk->stok < $item->jumlah) {
                        throw new \RuntimeException('Stok produk "' . $produk->nama_produk . '" tidak mencukupi (tersedia: ' . $produk->stok . ', diminta: ' . $item->jumlah . ').');
                    }

                    $produk->decrement('stok', $item->jumlah);
                }

                $pesanan->update([
                    'status' => 'disetujui',
                    'catatan_penjual' => $request->catatan_penjual,
                    'direspon_at' => now(),
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pesanan ' . $pesanan->kode_pesanan . ' berhasil di-ACC / disanggupi. Stok produk otomatis berkurang.');
    }

    public function reject(Request $request, Siap_Pesanan $pesanan)
    {
        $umkm = $this->offtaker();
        abort_unless($pesanan->umkm_id === $umkm->id, 403);

        if ($pesanan->status !== 'menunggu') {
            return back()->with('error', 'Pesanan ini sudah diproses sebelumnya.');
        }

        $request->validate([
            'catatan_penjual' => 'nullable|string|max:500',
        ]);

        $pesanan->update([
            'status' => 'ditolak',
            'catatan_penjual' => $request->catatan_penjual,
            'direspon_at' => now(),
        ]);

        return back()->with('success', 'Pesanan ' . $pesanan->kode_pesanan . ' telah ditolak.');
    }
}
