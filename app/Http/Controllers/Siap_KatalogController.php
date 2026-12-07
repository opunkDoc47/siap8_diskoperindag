<?php

namespace App\Http\Controllers;

use App\Models\Siap_Katalog;
use App\Models\Siap_Produk;
use App\Models\Siap_Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Http\Requests\StoreKatalogRequest;
use App\Http\Requests\UpdateKatalogRequest;

class Siap_KatalogController extends Controller
{
    public function index(Request $request)
    {
        // 1. Menghitung data statistik untuk tampilan Summary Metrics
        $stats = [
            'total'   => Siap_Katalog::count(),
            'aktif'   => Siap_Katalog::where('status', 'publik')->count(),
            'terbaru' => Siap_Katalog::where('created_at', '>=', Carbon::now()->startOfWeek())->count(),
            'views'   => Siap_Katalog::sum('views') ?? 0,
        ];

        // 2. Query produk per UMKM berdasarkan filter
        $query = Siap_Produk::with('umkm')->whereHas('umkm');

        // Filter Kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Search Keyword
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', '%' . $search . '%')
                  ->orWhereHas('umkm', fn ($qUmkm) => $qUmkm->where('nama_usaha', 'like', '%' . $search . '%'));
            });
        }

        // Sorting / Pengurutan
        $sort = $request->get('sort', 'terbaru');
        if ($sort === 'terlama') {
            $query->oldest();
        } else {
            $query->latest();
        }

        // 3. Kelompokkan produk per UMKM agar tampil berurutan per UMKM
        $produks = $query->get();
        $grouped = $produks->groupBy('umkm_id');

        // 4. Kirim $grouped, $produks DAN $stats ke view
        return view('siap_katalog.index', compact('grouped', 'produks', 'stats'));
    }

    public function create(Request $request)
    {
        $umkms = Siap_Umkm::all();
        $preselectedUmkmId = $request->query('umkm_id');
        return view('siap_katalog.create', compact('umkms', 'preselectedUmkmId'));
    }

    public function store(StoreKatalogRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('katalog', 'public');
        }

        // Jika status publik langsung dianggap terbit
        if (($data['status'] ?? '') === 'publik') {
            $data['published_at'] = now();
        }

        Siap_Katalog::create($data);

        return redirect()->route('katalog.index')->with('success', 'Katalog berhasil dibuat.');
    }

    public function show(Siap_Katalog $katalog)
    {
        $katalog->increment('views');
        $katalog->load('umkm');
        return view('siap_katalog.show', compact('katalog'));
    }

    public function edit(Siap_Katalog $katalog)
    {
        $umkms = Siap_Umkm::all();
        return view('siap_katalog.edit', compact('katalog', 'umkms'));
    }

    public function update(UpdateKatalogRequest $request, Siap_Katalog $katalog)
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            if ($katalog->cover_image) {
                Storage::disk('public')->delete($katalog->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('katalog', 'public');
        }

        // Jika dipublikasikan dan belum pernah punya tanggal terbit
        if (($data['status'] ?? '') === 'publik' && ! $katalog->published_at) {
            $data['published_at'] = now();
        }

        $katalog->update($data);

        return redirect()->route('katalog.index')->with('success', 'Katalog berhasil diperbarui.');
    }

    public function destroy(Siap_Katalog $katalog)
    {
        if ($katalog->cover_image) {
            Storage::disk('public')->delete($katalog->cover_image);
        }
        $katalog->delete();

        return redirect()->route('katalog.index')->with('success', 'Katalog berhasil dihapus.');
    }
}
