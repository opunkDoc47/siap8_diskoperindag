<?php

namespace App\Http\Controllers;

use App\Models\Siap_Event;
use App\Models\Siap_Pelatihan;
use App\Models\Siap_Produk;
use App\Models\Siap_Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class Siap_UmkmDashboardController extends Controller
{
    private function umkm(): Siap_Umkm
    {
        return Siap_Umkm::findOrFail(session('umkm_id'));
    }

    public function index()
    {
        $umkm = $this->umkm();

        // 1. Statistik Ringkasan
        $totalProduk = $umkm->produks()->count();
        $produkBaruBulanIni = $umkm->produks()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        $totalViews = (int) $umkm->produks()->sum('views');
        
        $upcomingEventsCount = Siap_Event::whereIn('status', ['Pendaftaran Dibuka', 'Berjalan'])
            ->where('end_date', '>=', now()->toDateString())
            ->count();

        $joinedPelatihanCount = $umkm->pelatihans()->count();

        // 2. Produk Terbaru (4 item)
        $recentProducts = $umkm->produks()->latest()->take(4)->get();

        // 3. Agenda Terdekat: Bazar & Event
        $upcomingEvents = Siap_Event::whereIn('status', ['Pendaftaran Dibuka', 'Berjalan'])
            ->where('end_date', '>=', now()->toDateString())
            ->orderBy('start_date', 'asc')
            ->take(2)
            ->get();

        // 4. Agenda Terdekat: Pelatihan
        $upcomingPelatihans = Siap_Pelatihan::whereIn('status', ['akan datang', 'berlangsung'])
            ->orderBy('tanggal_pelaksanaan', 'asc')
            ->take(2)
            ->get();

        // Status keikutsertaan
        $registeredEventIds = $umkm->events()->pluck('events.id')->toArray();
        $registeredPelatihanIds = $umkm->pelatihans()->pluck('pelatihans.id')->toArray();

        return view('siap_umkm.dashboard', compact(
            'umkm',
            'totalProduk',
            'produkBaruBulanIni',
            'totalViews',
            'upcomingEventsCount',
            'joinedPelatihanCount',
            'recentProducts',
            'upcomingEvents',
            'upcomingPelatihans',
            'registeredEventIds',
            'registeredPelatihanIds'
        ));
    }

    public function updateProfil(Request $request)
    {
        $umkm = $this->umkm();

        $validated = $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'nama_pemilik' => 'required|string|max:255',
            'no_hp' => 'required|string|max:25',
            'alamat' => 'required|string',
            'lokasi_map' => 'nullable|string|max:1000',
            'kecamatan' => 'required|string',
            'sektor_usaha' => 'required|string',
            'website' => 'nullable|url|max:255',
            'medsos_instagram' => 'nullable|string|max:255',
            'medsos_facebook' => 'nullable|string|max:255',
            'medsos_twitter' => 'nullable|string|max:255',
            'medsos_threads' => 'nullable|string|max:255',
            'medsos_lainnya' => 'nullable|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:1024',
            'foto_usahas' => 'nullable|array|max:10',
            'foto_usahas.*' => 'image|mimes:jpeg,png,jpg,webp|max:1024',
        ], [
            'nama_usaha.required' => 'Nama usaha wajib diisi.',
            'nama_pemilik.required' => 'Nama pemilik wajib diisi.',
            'no_hp.required' => 'Nomor HP/WhatsApp wajib diisi.',
            'foto.image' => 'File logo/foto harus berupa gambar.',
            'foto.max' => 'Ukuran file gambar maksimal 1MB.',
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

        $umkm->update($validated);

        return back()->with('success', 'Profil usaha Anda berhasil diperbarui.');
    }
}
