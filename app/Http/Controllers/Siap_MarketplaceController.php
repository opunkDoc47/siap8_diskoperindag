<?php

namespace App\Http\Controllers;

use App\Models\Siap_Notifikasi;
use App\Models\Siap_Pembeli;
use App\Models\Siap_Pesanan;
use App\Models\Siap_PesananItem;
use App\Models\Siap_Produk;
use App\Models\Siap_Umkm;
use App\Models\Siap_Event;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class Siap_MarketplaceController extends Controller
{
    public function index(Request $request)
    {
        // 1. Section tersendiri untuk setiap Off-taker beserta produk-produk terverifikasinya
        $offTakersQuery = Siap_Umkm::where('role', 'off-taker')
            ->where('status_verifikasi', 'terverifikasi')
            ->whereHas('produks', function ($q) use ($request) {
                $q->where('status_verifikasi', 'terverifikasi');
                if ($request->filled('search')) {
                    $q->where('nama_produk', 'like', '%' . $request->search . '%');
                }
                if ($request->filled('kategori') && $request->kategori !== 'all') {
                    $q->where('kategori', $request->kategori);
                }
            })
            ->with(['produks' => function ($q) use ($request) {
                $q->where('status_verifikasi', 'terverifikasi');
                if ($request->filled('search')) {
                    $q->where('nama_produk', 'like', '%' . $request->search . '%');
                }
                if ($request->filled('kategori') && $request->kategori !== 'all') {
                    $q->where('kategori', $request->kategori);
                }
                $q->orderByDesc('is_unggulan')->latest();
            }]);

        $offTakers = $offTakersQuery->orderBy('nama_usaha')->get();

        // 2. Section Semua Produk (UMKM & Off-taker)
        $query = Siap_Produk::with('umkm')
            ->terverifikasi()
            ->whereHas('umkm');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                  ->orWhereHas('umkm', fn ($qUmkm) => $qUmkm->where('nama_usaha', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('kategori') && $request->kategori !== 'all') {
            $query->where('kategori', $request->kategori);
        }

        $produks = $query->orderByDesc('is_unggulan')->latest()->paginate(12)->withQueryString();

        $totalProduk = Siap_Produk::terverifikasi()->count();
        $totalUmkm = Siap_Umkm::count();

        // Ambil event yang sedang dibuka pendaftarannya atau akan datang
        $events = Siap_Event::whereIn('status', ['Pendaftaran Dibuka', 'Berjalan'])
            ->orderBy('start_date', 'desc')
            ->limit(6)
            ->get();

        return view('siap_marketplace.index', compact('offTakers', 'produks', 'totalProduk', 'totalUmkm', 'events'));
    }

    /**
     * Halaman kategori produk khusus untuk SEO indexing.
     */
    public function kategori(Request $request, string $kategori)
    {
        $request->merge(['kategori' => $kategori]);
        return $this->index($request);
    }

    /**
     * Detail produk dengan URL SEO-friendly & Canonical URL.
     */
    public function show(Request $request, Siap_Produk $produk, ?string $slug = null)
    {
        // 301 Redirect jika slug lama/salah dimasukkan
        if ($slug !== null && $slug !== $produk->slug) {
            return redirect()->route('marketplace.show', [$produk->id, $produk->slug], 301);
        }

        // Pastikan hanya produk terverifikasi yang dapat diakses publik
        // (Kecuali dibuka oleh admin atau UMKM pemilik produk tersebut)
        $isAdmin = auth()->check();
        $isOwner = session('umkm_id') && session('umkm_id') == $produk->umkm_id;

        if ($produk->status_verifikasi !== 'terverifikasi' && !$isAdmin && !$isOwner) {
            abort(404, 'Produk belum diverifikasi atau tidak tersedia.');
        }

        $produk->load('umkm');

        // Naikkan penghitung dilihat setiap halaman produk dibuka
        $produk->increment('views');
        $produk->refresh();

        $produkLainnya = Siap_Produk::with('umkm')
            ->terverifikasi()
            ->where('umkm_id', $produk->umkm_id)
            ->where('id', '!=', $produk->id)
            ->latest()
            ->limit(4)
            ->get();

        return view('siap_marketplace.show', compact('produk', 'produkLainnya'));
    }

    /**
     * Tampilan profil toko UMKM (Storefront) dengan URL SEO-friendly & Canonical URL.
     */
    public function toko(Request $request, Siap_Umkm $umkm, ?string $slug = null)
    {
        // 301 Redirect jika slug lama/salah dimasukkan
        if ($slug !== null && $slug !== $umkm->slug) {
            return redirect()->route('marketplace.toko', [$umkm->id, $umkm->slug], 301);
        }

        $query = $umkm->produks()->terverifikasi();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_produk', 'like', "%{$search}%");
        }

        if ($request->filled('kategori') && $request->kategori !== 'all') {
            $query->where('kategori', $request->kategori);
        }

        $produks = $query->orderByDesc('is_unggulan')->latest()->paginate(12)->withQueryString();
        $totalProdukToko = $umkm->produks()->terverifikasi()->count();

        return view('siap_marketplace.toko', compact('umkm', 'produks', 'totalProdukToko'));
    }

    /**
     * Simpan pengajuan pesanan dari marketplace publik untuk produk Off-taker.
     */
    public function storePesanan(Request $request, Siap_Produk $produk)
    {
        $produk->load('umkm');

        if (!$produk->umkm || !$produk->umkm->isOffTaker() || $produk->status_verifikasi !== 'terverifikasi') {
            abort(404);
        }

        if (!session()->has('pembeli_id')) {
            session()->put('pembeli_intended_url', route('marketplace.show', [$produk->id, $produk->slug]));
            return redirect()->route('pembeli.login')
                ->with('info', 'Silakan masuk (1 klik dengan Google atau akun pembeli) terlebih dahulu sebelum memesan.');
        }

        $pembeli = Siap_Pembeli::findOrFail(session('pembeli_id'));

        $validated = $request->validate([
            'nama_usaha_pemesan' => 'required|string|max:255',
            'jenis_usaha' => 'nullable|in:Restoran,Hotel,Villa / Resort,Kafe,Catering,Toko / Retail,Lainnya',
            'nama_pemesan' => 'required|string|max:255',
            'no_hp_pemesan' => 'required|string|max:25',
            'alamat_pemesan' => 'required|string|max:1000',
            'jumlah' => 'required|integer|min:1|max:' . max(1, (int) $produk->stok),
            'catatan_pemesan' => 'nullable|string|max:1000',
        ], [
            'nama_usaha_pemesan.required' => 'Nama usaha / hotel / restoran wajib diisi.',
            'nama_pemesan.required' => 'Nama pemesan / PIC wajib diisi.',
            'no_hp_pemesan.required' => 'Nomor HP/WhatsApp wajib diisi.',
            'alamat_pemesan.required' => 'Alamat pengantaran/tujuan wajib diisi.',
            'jumlah.required' => 'Jumlah pesanan wajib diisi.',
            'jumlah.min' => 'Jumlah pesanan minimal 1.',
            'jumlah.max' => 'Jumlah pesanan melebihi stok yang tersedia (' . $produk->stok . ' ' . ($produk->satuan ?? 'unit') . ').',
        ]);

        if ($produk->stok < $validated['jumlah']) {
            return back()->withErrors(['jumlah' => 'Stok produk tidak mencukupi.'])->withInput();
        }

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

        $kode = 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        $hargaSatuan = (float) $produk->harga;
        $totalHarga = $hargaSatuan * (int) $validated['jumlah'];

        $pesanan = Siap_Pesanan::create([
            'pembeli_id' => $pembeli->id,
            'kode_pesanan' => $kode,
            'umkm_id' => $produk->umkm_id,
            'produk_id' => $produk->id,
            'nama_pemesan' => $validated['nama_pemesan'],
            'nama_usaha_pemesan' => $validated['nama_usaha_pemesan'],
            'no_hp_pemesan' => $validated['no_hp_pemesan'],
            'email_pemesan' => $pembeli->email,
            'alamat_pemesan' => $validated['alamat_pemesan'],
            'jumlah' => $validated['jumlah'],
            'harga_satuan' => $hargaSatuan,
            'total_harga' => $totalHarga,
            'catatan_pemesan' => $validated['catatan_pemesan'] ?? null,
            'status' => 'menunggu',
        ]);

        Siap_PesananItem::create([
            'pesanan_id' => $pesanan->id,
            'produk_id' => $produk->id,
            'nama_produk' => $produk->nama_produk,
            'satuan' => $produk->satuan ?? 'unit',
            'jumlah' => $validated['jumlah'],
            'harga_satuan' => $hargaSatuan,
            'subtotal' => $totalHarga,
        ]);

        Siap_Notifikasi::create([
            'umkm_id' => $produk->umkm_id,
            'tipe' => 'pesanan_baru',
            'judul' => 'Pesanan Baru: ' . $pesanan->kode_pesanan,
            'pesan' => ($pesanan->nama_usaha_pemesan ? $pesanan->nama_usaha_pemesan . ' (' . $validated['nama_pemesan'] . ')' : $validated['nama_pemesan']) . ' memesan ' . $validated['jumlah'] . ' unit "' . $produk->nama_produk . '".',
            'link' => route('offtaker.pesanan.index'),
        ]);

        return back()->with('pesanan_success', 'Pesanan Anda (' . $pesanan->kode_pesanan . ') berhasil dikirim ke Off-taker! Silakan tunggu konfirmasi dari penjual.');
    }
}
