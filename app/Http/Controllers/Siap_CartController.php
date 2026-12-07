<?php

namespace App\Http\Controllers;

use App\Models\Siap_Notifikasi;
use App\Models\Siap_Pembeli;
use App\Models\Siap_Pesanan;
use App\Models\Siap_PesananItem;
use App\Models\Siap_Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Keranjang belanja & checkout multi-produk untuk Pembeli di Marketplace SIAP UMKM.
 */
class Siap_CartController extends Controller
{
    public function index()
    {
        $rawCart = session('siap_cart', []);
        $productIds = array_keys($rawCart);

        $produks = Siap_Produk::with('umkm')
            ->whereIn('id', $productIds)
            ->terverifikasi()
            ->get()
            ->keyBy('id');

        $groupedItems = [];
        $grandTotal = 0;

        foreach ($rawCart as $id => $entry) {
            if (!isset($produks[$id])) {
                continue;
            }
            $produk = $produks[$id];
            $qty = max(1, min((int) ($entry['jumlah'] ?? 1), max(1, (int) $produk->stok)));
            $subtotal = (float) $produk->harga * $qty;
            $grandTotal += $subtotal;

            $umkmId = $produk->umkm_id;
            if (!isset($groupedItems[$umkmId])) {
                $groupedItems[$umkmId] = [
                    'umkm' => $produk->umkm,
                    'items' => [],
                    'subtotal' => 0,
                ];
            }

            $groupedItems[$umkmId]['items'][] = [
                'produk' => $produk,
                'jumlah' => $qty,
                'subtotal' => $subtotal,
                'catatan' => $entry['catatan'] ?? '',
            ];
            $groupedItems[$umkmId]['subtotal'] += $subtotal;
        }

        $pembeli = session('pembeli_id') ? Siap_Pembeli::find(session('pembeli_id')) : null;

        return view('siap_marketplace.keranjang', compact('groupedItems', 'grandTotal', 'pembeli'));
    }

    public function add(Request $request, Siap_Produk $produk)
    {
        $produk->load('umkm');

        if (!$produk->umkm || !$produk->umkm->isOffTaker() || $produk->status_verifikasi !== 'terverifikasi') {
            return back()->with('error', 'Produk ini tidak tersedia untuk keranjang pesanan.');
        }

        if ($produk->stok < 1) {
            return back()->with('error', 'Stok produk "' . $produk->nama_produk . '" sedang habis.');
        }

        $qty = max(1, (int) $request->input('jumlah', 1));
        $cart = session('siap_cart', []);

        $currentQty = (int) ($cart[$produk->id]['jumlah'] ?? 0);
        $newQty = min($currentQty + $qty, (int) $produk->stok);

        $cart[$produk->id] = ['jumlah' => $newQty];
        session()->put('siap_cart', $cart);

        return back()->with('pesanan_success', '"' . $produk->nama_produk . '" ditambahkan ke keranjang (' . $newQty . ' unit).');
    }

    public function update(Request $request, int $produkId)
    {
        $cart = session('siap_cart', []);
        if (!isset($cart[$produkId])) {
            return back();
        }

        $produk = Siap_Produk::find($produkId);
        if (!$produk || $produk->stok < 1) {
            unset($cart[$produkId]);
            session()->put('siap_cart', $cart);
            return back()->with('error', 'Produk tidak lagi tersedia.');
        }

        $qty = max(1, min((int) $request->input('jumlah', 1), (int) $produk->stok));
        $cart[$produkId]['jumlah'] = $qty;
        $cart[$produkId]['catatan'] = trim((string) $request->input('catatan', ''));
        session()->put('siap_cart', $cart);

        return back()->with('success', 'Jumlah dan keterangan item diperbarui.');
    }

    public function remove(int $produkId)
    {
        $cart = session('siap_cart', []);
        unset($cart[$produkId]);
        session()->put('siap_cart', $cart);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function checkout(Request $request)
    {
        if (!session()->has('pembeli_id')) {
            session()->put('pembeli_intended_url', route('cart.index'));
            return redirect()->route('pembeli.login')
                ->with('info', 'Silakan masuk (1 klik dengan Google atau akun pembeli) terlebih dahulu sebelum mengajukan pesanan.');
        }

        $cart = session('siap_cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Keranjang belanja masih kosong.');
        }

        $pembeli = Siap_Pembeli::findOrFail(session('pembeli_id'));

        $validated = $request->validate([
            'nama_usaha_pemesan' => 'required|string|max:255',
            'jenis_usaha' => 'nullable|in:Restoran,Hotel,Villa / Resort,Kafe,Catering,Toko / Retail,Lainnya',
            'nama_pemesan' => 'required|string|max:255',
            'no_hp_pemesan' => 'required|string|max:25',
            'alamat_pemesan' => 'required|string|max:1000',
            'catatan_pemesan' => 'nullable|string|max:1000',
        ], [
            'nama_usaha_pemesan.required' => 'Nama usaha / hotel / restoran wajib diisi.',
            'nama_pemesan.required' => 'Nama pemesan wajib diisi.',
            'no_hp_pemesan.required' => 'Nomor WhatsApp wajib diisi.',
            'alamat_pemesan.required' => 'Alamat pengantaran wajib diisi.',
        ]);

        // Otomatis lengkapi/simpan profil pembeli jika sebelumnya login via Google
        if (!$pembeli->isProfileComplete()) {
            $pembeli->update([
                'nama_usaha' => $validated['nama_usaha_pemesan'],
                'jenis_usaha' => $validated['jenis_usaha'] ?? $pembeli->jenis_usaha ?? 'Restoran',
                'nama_pic' => $validated['nama_pemesan'],
                'no_hp' => $validated['no_hp_pemesan'],
                'alamat' => $validated['alamat_pemesan'],
            ]);
        }

        $produks = Siap_Produk::with('umkm')
            ->whereIn('id', array_keys($cart))
            ->terverifikasi()
            ->get()
            ->keyBy('id');

        // Kelompokkan item keranjang berdasarkan Off-taker (umkm_id) agar jadi 1 pesanan per Off-taker
        $groupedByUmkm = [];
        foreach ($cart as $produkId => $entry) {
            $produk = $produks[$produkId] ?? null;
            if (!$produk || !$produk->umkm || !$produk->umkm->isOffTaker()) {
                continue;
            }

            $qty = max(1, (int) ($entry['jumlah'] ?? 1));
            if ($produk->stok < $qty) {
                return back()->with('error', 'Stok "' . $produk->nama_produk . '" tidak mencukupi (tersedia ' . $produk->stok . ' ' . ($produk->satuan ?? 'unit') . ').');
            }

            $groupedByUmkm[$produk->umkm_id][] = [
                'produk' => $produk,
                'jumlah' => $qty,
                'harga_satuan' => (float) $produk->harga,
                'subtotal' => (float) $produk->harga * $qty,
                'catatan' => $entry['catatan'] ?? null,
            ];
        }

        if (empty($groupedByUmkm)) {
            return back()->with('error', 'Tidak ada produk valid untuk dipesan.');
        }

        $createdCodes = [];

        DB::transaction(function () use ($groupedByUmkm, $validated, $pembeli, &$createdCodes) {
            foreach ($groupedByUmkm as $umkmId => $items) {
                $firstItem = $items[0];
                $totalQty = array_sum(array_column($items, 'jumlah'));
                $totalHarga = array_sum(array_column($items, 'subtotal'));
                $kode = 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

                $pesanan = Siap_Pesanan::create([
                    'pembeli_id' => $pembeli?->id,
                    'kode_pesanan' => $kode,
                    'umkm_id' => $umkmId,
                    'produk_id' => $firstItem['produk']->id,
                    'nama_pemesan' => $validated['nama_pemesan'],
                    'nama_usaha_pemesan' => $validated['nama_usaha_pemesan'] ?? $pembeli?->nama_usaha,
                    'no_hp_pemesan' => $validated['no_hp_pemesan'],
                    'email_pemesan' => $validated['email_pemesan'] ?? $pembeli?->email,
                    'alamat_pemesan' => $validated['alamat_pemesan'],
                    'jumlah' => $totalQty,
                    'harga_satuan' => $firstItem['harga_satuan'],
                    'total_harga' => $totalHarga,
                    'catatan_pemesan' => $validated['catatan_pemesan'] ?? null,
                    'status' => 'menunggu',
                ]);

                foreach ($items as $item) {
                    Siap_PesananItem::create([
                        'pesanan_id' => $pesanan->id,
                        'produk_id' => $item['produk']->id,
                        'nama_produk' => $item['produk']->nama_produk,
                        'satuan' => $item['produk']->satuan ?? 'unit',
                        'jumlah' => $item['jumlah'],
                        'harga_satuan' => $item['harga_satuan'],
                        'subtotal' => $item['subtotal'],
                        'catatan' => !empty($item['catatan']) ? $item['catatan'] : null,
                    ]);
                }

                $namaPemesanLabel = $pesanan->nama_usaha_pemesan
                    ? $pesanan->nama_usaha_pemesan . ' (' . $pesanan->nama_pemesan . ')'
                    : $pesanan->nama_pemesan;

                Siap_Notifikasi::create([
                    'umkm_id' => $umkmId,
                    'tipe' => 'pesanan_baru',
                    'judul' => 'Pesanan Baru: ' . $pesanan->kode_pesanan,
                    'pesan' => $namaPemesanLabel . ' memesan ' . count($items) . ' item produk (Total Rp ' . number_format($totalHarga, 0, ',', '.') . ').',
                    'link' => route('offtaker.pesanan.index'),
                ]);

                $createdCodes[] = $kode;
            }
        });

        session()->forget('siap_cart');

        if (empty($createdCodes)) {
            return back()->with('error', 'Tidak ada produk valid untuk dipesan.');
        }

        $msg = 'Pesanan (' . implode(', ', $createdCodes) . ') berhasil dikirim ke Off-taker! Silakan tunggu konfirmasi kesanggupan dari penjual.';

        if ($pembeli) {
            return redirect()->route('pembeli.pesanan.index')->with('success', $msg);
        }

        return redirect()->route('marketplace.index')->with('success', $msg);
    }
}
