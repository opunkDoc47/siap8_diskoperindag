<?php

namespace App\Http\Controllers;

use App\Models\Siap_Notifikasi;
use App\Models\Siap_Produk;
use App\Models\Siap_Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class Siap_UmkmProdukController extends Controller
{
    /**
     * Ambil data UMKM / Off-taker yang sedang login berdasarkan session.
     */
    private function umkm(): Siap_Umkm
    {
        return Siap_Umkm::findOrFail(session('umkm_id'));
    }

    private function routePrefix(Siap_Umkm $umkm): string
    {
        return $umkm->isOffTaker() ? 'offtaker.' : 'umkm.';
    }

    private function getKategoriList(Siap_Umkm $umkm): array
    {
        $defaults = [
            'Kuliner', 'Kerajinan', 'Tenun', 'Perikanan', 'Pertanian', 'Mutiara', 'Pariwisata', 'Lainnya',
        ];

        if (!$umkm->isOffTaker()) {
            return $defaults;
        }

        $custom = $umkm->kategoriProduks()->pluck('nama_kategori')->toArray();

        return array_values(array_unique(array_merge($custom, $defaults)));
    }

    /**
     * Tampilan daftar produk / Pengelolaan Produk UMKM.
     */
    public function index(Request $request)
    {
        $umkm = $this->umkm();

        $query = $umkm->produks();

        // Filter Pencarian
        if ($request->filled('search')) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }

        // Filter Kategori
        if ($request->filled('kategori') && $request->kategori !== 'all') {
            $query->where('kategori', $request->kategori);
        }

        // Filter Status
        if ($request->filled('status') && $request->status !== 'all') {
            if ($request->status === 'unggulan') {
                $query->where('is_unggulan', true);
            } elseif ($request->status === 'terverifikasi') {
                $query->where('status_verifikasi', 'terverifikasi');
            } elseif ($request->status === 'menunggu' || $request->status === 'belum_diverifikasi') {
                $query->where('status_verifikasi', '!=', 'terverifikasi');
            }
        }

        // Pengurutan
        $sort = $request->get('sort', 'terbaru');
        switch ($sort) {
            case 'termurah':
                $query->orderBy('harga', 'asc');
                break;
            case 'termahal':
                $query->orderBy('harga', 'desc');
                break;
            case 'terpopuler':
                $query->orderBy('views', 'desc');
                break;
            case 'terbaru':
            default:
                $query->latest();
                break;
        }

        $produks = $query->get();

        $totalSemua = $umkm->produks()->count();
        $totalTerverifikasi = $umkm->produks()->where('status_verifikasi', 'terverifikasi')->count();
        $totalMenunggu = $umkm->produks()->where('status_verifikasi', '!=', 'terverifikasi')->count();

        $kategoriList = $this->getKategoriList($umkm);

        return view('siap_umkm.produk.index', compact('umkm', 'produks', 'kategoriList', 'sort', 'totalSemua', 'totalTerverifikasi', 'totalMenunggu'));
    }

    /**
     * Dashboard alias.
     */
    public function dashboard()
    {
        $umkm = $this->umkm();
        return redirect()->route($this->routePrefix($umkm) . 'dashboard');
    }

    /**
     * Form tambah produk baru.
     */
    public function create()
    {
        $umkm = $this->umkm();

        if ($umkm->status_verifikasi !== 'terverifikasi') {
            return redirect()->route($this->routePrefix($umkm) . 'produk.index')
                ->with('error', 'Akun Anda belum diverifikasi oleh Admin DISKOPERINDAG. Anda baru dapat menambahkan produk setelah akun disetujui.');
        }

        $kategoriList = $this->getKategoriList($umkm);

        return view('siap_umkm.produk.create', compact('umkm', 'kategoriList'));
    }

    /**
     * Simpan pengajuan produk baru.
     */
    public function store(Request $request)
    {
        $umkm = $this->umkm();
        $prefix = $this->routePrefix($umkm);

        if ($umkm->status_verifikasi !== 'terverifikasi') {
            return redirect()->route($prefix . 'produk.index')
                ->with('error', 'Akun Anda belum diverifikasi oleh Admin DISKOPERINDAG. Anda baru dapat menambahkan produk setelah akun disetujui.');
        }

        $kategoriList = $this->getKategoriList($umkm);

        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'satuan' => $umkm->isOffTaker() ? 'required|string|max:50' : 'nullable|string|max:50',
            'stok' => $umkm->isOffTaker() ? 'required|integer|min:0' : 'nullable|integer|min:0',
            'foto' => 'required|image|mimes:jpeg,png,jpg,webp|max:1024',
            'kategori' => ['required', 'string', 'max:255', Rule::in($kategoriList)],
            'no_halal' => 'nullable|string|max:255',
            'no_pirt' => 'nullable|string|max:255',
            'no_bpom' => 'nullable|string|max:255',
            'no_hki' => 'nullable|string|max:255',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'harga.required' => 'Harga produk wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'stok.required' => 'Jumlah stok barang wajib diisi.',
            'stok.integer' => 'Stok harus berupa angka bulat.',
            'stok.min' => 'Stok minimal 0.',
            'foto.required' => 'Foto produk wajib diunggah.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 1MB.',
            'kategori.required' => 'Kategori produk wajib dipilih.',
        ]);

        $validated['umkm_id'] = $umkm->id;
        $validated['satuan'] = $validated['satuan'] ?? 'unit';
        $validated['stok'] = $validated['stok'] ?? 0;
        $validated['status_verifikasi'] = 'belum diverifikasi';

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('produk', 'public');
        }

        Siap_Produk::create($validated);

        $labelRole = $umkm->isOffTaker() ? 'Off-taker' : 'UMKM';

        // Notifikasi ke admin: ada produk baru
        Siap_Notifikasi::create([
            'umkm_id' => $umkm->id,
            'tipe' => 'produk_baru',
            'judul' => 'Produk Baru Diajukan',
            'pesan' => $labelRole . ' "' . $umkm->nama_usaha . '" mengajukan produk baru "' . $validated['nama_produk'] . '" untuk diverifikasi.',
            'link' => route('produk.index'),
        ]);

        // Notifikasi ke pemilik: konfirmasi produk berhasil diajukan
        Siap_Notifikasi::create([
            'umkm_id' => $umkm->id,
            'tipe' => 'produk_baru',
            'judul' => 'Produk Berhasil Diajukan',
            'pesan' => 'Produk "' . $validated['nama_produk'] . '" berhasil diajukan dan menunggu verifikasi admin DISKOPERINDAG.',
            'link' => route($prefix . 'produk.index'),
        ]);

        $msg = 'Pengajuan produk berhasil disimpan! Produk akan tampil di katalog publik setelah diverifikasi oleh admin DISKOPERINDAG.';

        if ($request->input('redirect_to') === 'produk') {
            return redirect()->route($prefix . 'produk.index')
                ->with('success', $msg);
        }

        return redirect()->route($prefix . 'dashboard')
            ->with('success', $msg);
    }

    /**
     * Form edit produk.
     */
    public function edit(Siap_Produk $produk)
    {
        $umkm = $this->umkm();

        abort_unless($produk->umkm_id === $umkm->id, 403);

        $kategoriList = $this->getKategoriList($umkm);

        return view('siap_umkm.produk.edit', compact('umkm', 'produk', 'kategoriList'));
    }

    /**
     * Perbarui produk.
     */
    public function update(Request $request, Siap_Produk $produk)
    {
        $umkm = $this->umkm();

        abort_unless($produk->umkm_id === $umkm->id, 403);

        $kategoriList = $this->getKategoriList($umkm);

        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'satuan' => $umkm->isOffTaker() ? 'required|string|max:50' : 'nullable|string|max:50',
            'stok' => $umkm->isOffTaker() ? 'required|integer|min:0' : 'nullable|integer|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:1024',
            'kategori' => ['required', 'string', 'max:255', Rule::in($kategoriList)],
            'no_halal' => 'nullable|string|max:255',
            'no_pirt' => 'nullable|string|max:255',
            'no_bpom' => 'nullable|string|max:255',
            'no_hki' => 'nullable|string|max:255',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'harga.required' => 'Harga produk wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'stok.required' => 'Jumlah stok barang wajib diisi.',
            'stok.integer' => 'Stok harus berupa angka bulat.',
            'stok.min' => 'Stok minimal 0.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 1MB.',
            'kategori.required' => 'Kategori produk wajib dipilih.',
        ]);

        if (!$request->has('stok')) {
            unset($validated['stok']);
        }

        if ($request->hasFile('foto')) {
            if ($produk->foto) {
                Storage::disk('public')->delete($produk->foto);
            }
            $validated['foto'] = $request->file('foto')->store('produk', 'public');
        }

        $produk->update($validated);

        return redirect()->route($this->routePrefix($umkm) . 'produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Quick update stok barang untuk Off-taker.
     */
    public function updateStok(Request $request, Siap_Produk $produk)
    {
        $umkm = $this->umkm();
        abort_unless($produk->umkm_id === $umkm->id && $umkm->isOffTaker(), 403);

        $validated = $request->validate([
            'stok' => 'required|integer|min:0',
        ]);

        $produk->update(['stok' => $validated['stok']]);

        return back()->with('success', 'Stok produk "' . $produk->nama_produk . '" berhasil diperbarui menjadi ' . $validated['stok'] . '.');
    }

    /**
     * Hapus produk milik UMKM.
     */
    public function destroy(Siap_Produk $produk)
    {
        $umkm = $this->umkm();

        // Hanya boleh menghapus produk milik UMKM sendiri
        abort_unless($produk->umkm_id === $umkm->id, 403);

        if ($produk->foto) {
            Storage::disk('public')->delete($produk->foto);
        }
        $produk->delete();

        return back()->with('success', 'Produk berhasil dihapus.');
    }
}
