<?php

namespace App\Http\Controllers;

use App\Models\Siap_Event;
use App\Models\Siap_Pelatihan;
use App\Models\Siap_Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Dashboard & Profil untuk role Off-taker.
 */
class Siap_OffTakerDashboardController extends Controller
{
    private function offtaker(): Siap_Umkm
    {
        return Siap_Umkm::findOrFail(session('umkm_id'));
    }

    public function index()
    {
        $umkm = $this->offtaker();

        $totalProduk = $umkm->produks()->count();
        $totalStok = (int) $umkm->produks()->sum('stok');
        $produkBaruBulanIni = $umkm->produks()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        $totalViews = (int) $umkm->produks()->sum('views');

        $pesananMenungguCount = $umkm->pesanans()->where('status', 'menunggu')->count();
        $pesananDisetujuiCount = $umkm->pesanans()->where('status', 'disetujui')->count();
        $totalKategoriKustom = $umkm->kategoriProduks()->count();

        $upcomingEventsCount = Siap_Event::whereIn('status', ['Pendaftaran Dibuka', 'Berjalan'])
            ->where('end_date', '>=', now()->toDateString())
            ->count();
        $joinedPelatihanCount = $umkm->pelatihans()->count();

        $recentPesanans = $umkm->pesanans()
            ->with(['produk', 'items'])
            ->latest()
            ->take(5)
            ->get();

        $recentProducts = $umkm->produks()->latest()->take(4)->get();

        $upcomingEvents = Siap_Event::whereIn('status', ['Pendaftaran Dibuka', 'Berjalan'])
            ->where('end_date', '>=', now()->toDateString())
            ->orderBy('start_date', 'asc')
            ->take(2)
            ->get();

        $upcomingPelatihans = Siap_Pelatihan::whereIn('status', ['akan datang', 'berlangsung'])
            ->orderBy('tanggal_pelaksanaan', 'asc')
            ->take(2)
            ->get();

        $registeredEventIds = $umkm->events()->pluck('events.id')->toArray();
        $registeredPelatihanIds = $umkm->pelatihans()->pluck('pelatihans.id')->toArray();

        return view('siap_offtaker.dashboard', compact(
            'umkm',
            'totalProduk',
            'totalStok',
            'produkBaruBulanIni',
            'totalViews',
            'pesananMenungguCount',
            'pesananDisetujuiCount',
            'totalKategoriKustom',
            'upcomingEventsCount',
            'joinedPelatihanCount',
            'recentPesanans',
            'recentProducts',
            'upcomingEvents',
            'upcomingPelatihans',
            'registeredEventIds',
            'registeredPelatihanIds'
        ));
    }

    public function updateProfil(Request $request)
    {
        $umkm = $this->offtaker();

        $validated = $request->validate([
            'nama_usaha' => 'nullable|string|max:255',
            'nama_pemilik' => 'required|string|max:255',
            'no_hp' => 'required|string|max:25',
            'alamat' => 'required|string',
            'lokasi_map' => 'nullable|string|max:1000',
            'kecamatan' => 'required|string',
            'sektor_usaha' => 'nullable|string',
            'website' => 'nullable|url|max:255',
            'medsos_instagram' => 'nullable|string|max:255',
            'medsos_facebook' => 'nullable|string|max:255',
            'medsos_twitter' => 'nullable|string|max:255',
            'medsos_threads' => 'nullable|string|max:255',
            'medsos_lainnya' => 'nullable|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:1024',
            'foto_usahas' => 'nullable|array|max:10',
            'foto_usahas.*' => 'image|mimes:jpeg,png,jpg,webp|max:1024',
        ]);

        if ($request->hasFile('foto')) {
            if ($umkm->foto) {
                Storage::disk('public')->delete($umkm->foto);
            }
            $validated['foto'] = $request->file('foto')->store('umkm_logos', 'public');
        }

        if ($request->hasFile('foto_usahas')) {
            $galeri = $umkm->foto_usahas ?? [];
            foreach ($request->file('foto_usahas') as $file) {
                $galeri[] = $file->store('umkm_galeri', 'public');
            }
            $validated['foto_usahas'] = $galeri;
        }

        $validated['nama_usaha'] = $validated['nama_usaha'] ?? $validated['nama_pemilik'];
        $validated['sektor_usaha'] = $validated['sektor_usaha'] ?? ($umkm->sektor_usaha ?: 'Lainnya');
        $umkm->update($validated);

        return back()->with('success', 'Profil Off-taker Anda berhasil diperbarui.');
    }
}
