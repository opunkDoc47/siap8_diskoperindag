<?php

namespace App\Http\Controllers;

use App\Models\Siap_KategoriProduk;
use App\Models\Siap_Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Pengelolaan kategori produk kustom milik Off-taker.
 */
class Siap_OffTakerKategoriController extends Controller
{
    private function offtaker(): Siap_Umkm
    {
        return Siap_Umkm::findOrFail(session('umkm_id'));
    }

    public function index()
    {
        $umkm = $this->offtaker();
        $kategoris = $umkm->kategoriProduks()->latest()->get();

        // Hitung jumlah produk per kategori kustom
        $produkCounts = $umkm->produks()
            ->selectRaw('kategori, COUNT(*) as total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori');

        return view('siap_offtaker.kategori.index', compact('umkm', 'kategoris', 'produkCounts'));
    }

    public function store(Request $request)
    {
        $umkm = $this->offtaker();

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
        ]);

        $nama = trim($validated['nama_kategori']);
        $slug = Str::slug($nama);

        if (!$slug) {
            return back()->withErrors(['nama_kategori' => 'Nama kategori tidak valid.'])->withInput();
        }

        $exists = $umkm->kategoriProduks()->where('slug', $slug)->exists();
        if ($exists) {
            return back()->withErrors(['nama_kategori' => 'Kategori dengan nama tersebut sudah ada.'])->withInput();
        }

        Siap_KategoriProduk::create([
            'umkm_id' => $umkm->id,
            'nama_kategori' => $nama,
            'slug' => $slug,
        ]);

        return back()->with('success', 'Kategori produk "' . $nama . '" berhasil ditambahkan.');
    }

    public function update(Request $request, Siap_KategoriProduk $kategori)
    {
        $umkm = $this->offtaker();
        abort_unless($kategori->umkm_id === $umkm->id, 403);

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100',
        ]);

        $namaBaru = trim($validated['nama_kategori']);
        $slugBaru = Str::slug($namaBaru);

        if (!$slugBaru) {
            return back()->withErrors(['nama_kategori' => 'Nama kategori tidak valid.']);
        }

        $exists = $umkm->kategoriProduks()
            ->where('slug', $slugBaru)
            ->where('id', '!=', $kategori->id)
            ->exists();
        if ($exists) {
            return back()->withErrors(['nama_kategori' => 'Kategori dengan nama tersebut sudah ada.']);
        }

        $namaLama = $kategori->nama_kategori;
        $kategori->update([
            'nama_kategori' => $namaBaru,
            'slug' => $slugBaru,
        ]);

        // Sinkronkan nama kategori pada produk milik off-taker yang memakai kategori lama
        if ($namaLama !== $namaBaru) {
            $umkm->produks()->where('kategori', $namaLama)->update(['kategori' => $namaBaru]);
        }

        return back()->with('success', 'Kategori produk berhasil diperbarui.');
    }

    public function destroy(Siap_KategoriProduk $kategori)
    {
        $umkm = $this->offtaker();
        abort_unless($kategori->umkm_id === $umkm->id, 403);

        $kategori->delete();

        return back()->with('success', 'Kategori produk berhasil dihapus.');
    }
}
