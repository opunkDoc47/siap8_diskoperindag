<?php

namespace App\Http\Controllers;

use App\Models\Siap_Notifikasi;
use App\Models\Siap_Pelatihan;
use App\Models\Siap_Umkm;
use Illuminate\Http\Request;

class Siap_UmkmPelatihanController extends Controller
{
    private function umkm(): Siap_Umkm
    {
        return Siap_Umkm::findOrFail(session('umkm_id'));
    }

    public function index(Request $request)
    {
        $umkm = $this->umkm();

        $query = Siap_Pelatihan::with('umkms');

        // Filter Status
        $statusTab = $request->get('status', 'all');
        if ($statusTab === 'dibuka') {
            $query->where('status', 'akan datang');
        } elseif ($statusTab === 'berlangsung') {
            $query->where('status', 'berlangsung');
        } elseif ($statusTab === 'selesai') {
            $query->where('status', 'selesai');
        }

        // Filter Pencarian
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('lokasi', 'like', '%' . $request->search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
            });
        }

        $pelatihans = $query->orderBy('tanggal_pelaksanaan', 'desc')->get();

        $registeredPelatihans = $umkm->pelatihans()->get()->keyBy('id');
        $registeredPelatihanIds = $registeredPelatihans->keys()->toArray();
        $totalPelatihanCount = Siap_Pelatihan::count();
        $joinedCount = count($registeredPelatihanIds);
        $completedCount = $umkm->pelatihans()->where('pelatihans.status', 'selesai')->count();

        $stats = [
            'total' => $totalPelatihanCount,
            'joined' => $joinedCount,
            'completed' => $completedCount,
        ];

        return view('siap_umkm.pelatihan.index', compact('umkm', 'pelatihans', 'registeredPelatihans', 'registeredPelatihanIds', 'stats', 'statusTab'));
    }

    public function daftar(Siap_Pelatihan $pelatihan)
    {
        $umkm = $this->umkm();

        if ($umkm->status_verifikasi !== 'terverifikasi') {
            return back()->with('error', 'Pendaftaran pelatihan hanya dapat dilakukan oleh UMKM yang telah terverifikasi oleh Admin DISKOPERINDAG.');
        }

        if ($pelatihan->status === 'selesai') {
            return back()->with('error', 'Pelatihan ini sudah selesai diselenggarakan.');
        }

        $currentPesertaCount = $pelatihan->umkms()->wherePivot('status', 'calon_peserta')->count();
        if ($pelatihan->kuota && $currentPesertaCount >= $pelatihan->kuota) {
            return back()->with('error', 'Mohon maaf, kuota peserta pelatihan ini sudah penuh.');
        }

        if ($umkm->pelatihans()->where('pelatihans.id', $pelatihan->id)->exists()) {
            return back()->with('info', 'Anda sudah mengajukan pendaftaran dalam pelatihan ini.');
        }

        // Attach UMKM dengan status menunggu_verifikasi
        $umkm->pelatihans()->attach($pelatihan->id, [
            'status' => 'menunggu_verifikasi',
        ]);

        // Notifikasi ke admin: ada pendaftaran pelatihan baru
        Siap_Notifikasi::create([
            'umkm_id' => $umkm->id,
            'tipe' => 'pelatihan_daftar',
            'judul' => 'Pendaftaran Pelatihan Baru',
            'pesan' => 'UMKM "' . $umkm->nama_usaha . '" mendaftar pelatihan "' . $pelatihan->judul . '" dan menunggu verifikasi.',
            'link' => route('pelatihan.peserta.index', $pelatihan->id),
        ]);

        // Notifikasi ke UMKM: konfirmasi pendaftaran pelatihan
        Siap_Notifikasi::create([
            'umkm_id' => $umkm->id,
            'tipe' => 'pelatihan_daftar',
            'judul' => 'Pendaftaran Pelatihan Terkirim',
            'pesan' => 'Pengajuan pendaftaran pelatihan "' . $pelatihan->judul . '" berhasil dikirim. Menunggu verifikasi admin.',
            'link' => route('umkm.pelatihan.index'),
        ]);

        return back()->with('success', 'Pengajuan pendaftaran pelatihan "' . $pelatihan->judul . '" berhasil dikirim! Silakan menunggu konfirmasi verifikasi admin DISKOPERINDAG.');
    }

    public function batal(Siap_Pelatihan $pelatihan)
    {
        $umkm = $this->umkm();

        $existing = $umkm->pelatihans()->where('pelatihans.id', $pelatihan->id)->first();
        if (! $existing) {
            return back()->with('error', 'Anda belum terdaftar dalam pelatihan ini.');
        }

        $wasCalonPeserta = ($existing->pivot->status === 'calon_peserta');

        $umkm->pelatihans()->detach($pelatihan->id);

        if ($wasCalonPeserta && $pelatihan->jumlah_peserta > 0) {
            $pelatihan->decrement('jumlah_peserta');
        }

        return back()->with('info', 'Pendaftaran pelatihan "' . $pelatihan->judul . '" telah dibatalkan.');
    }

    public function formulirDaftarUlang(Siap_Pelatihan $pelatihan)
    {
        $umkm = $this->umkm();
        $pivot = $umkm->pelatihans()->where('pelatihans.id', $pelatihan->id)->first()?->pivot;

        if (!$pivot || $pivot->status !== 'calon_peserta') {
            return redirect()->route('umkm.pelatihan.index')
                ->with('error', 'Formulir registrasi ulang hanya dapat dicetak setelah pendaftaran disetujui sebagai Calon Peserta oleh Admin DISKOPERINDAG.');
        }

        return view('siap_pelatihan.formulir_daftar_ulang', compact('pelatihan', 'umkm', 'pivot'));
    }
}
