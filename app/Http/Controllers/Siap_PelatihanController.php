<?php

namespace App\Http\Controllers;

use App\Models\Siap_Pelatihan;
use App\Models\Siap_Umkm;
use App\Mail\Siap_PelatihanPesertaTerverifikasiMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class Siap_PelatihanController extends Controller
{
    public function index()
    {
        $pelatihans = Siap_Pelatihan::latest()->paginate(10);
        return view('siap_pelatihan.index', compact('pelatihans'));
    }

    public function create()
    {
        return view('siap_pelatihan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal_pelaksanaan' => 'required|date',
            'lokasi' => 'required|string|max:255',
            'kuota' => 'nullable|integer|min:1',
            'status' => 'required|in:akan datang,berlangsung,selesai',
        ]);

        Siap_Pelatihan::create($request->all());

        return redirect()->route('pelatihan.index')->with('success', 'Pelatihan berhasil ditambahkan.');
    }

    public function show(Siap_Pelatihan $pelatihan)
    {
        return view('siap_pelatihan.show', compact('pelatihan'));
    }

    public function edit(Siap_Pelatihan $pelatihan)
    {
        return view('siap_pelatihan.edit', compact('pelatihan'));
    }

    public function update(Request $request, Siap_Pelatihan $pelatihan)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal_pelaksanaan' => 'required|date',
            'lokasi' => 'required|string|max:255',
            'kuota' => 'nullable|integer|min:1',
            'status' => 'required|in:akan datang,berlangsung,selesai',
        ]);

        $pelatihan->update($request->all());

        return redirect()->route('pelatihan.index')->with('success', 'Pelatihan berhasil diperbarui.');
    }

    public function destroy(Siap_Pelatihan $pelatihan)
    {
        $pelatihan->delete();
        return redirect()->route('pelatihan.index')->with('success', 'Data Pelatihan berhasil dihapus');
    }

    public function managePeserta(Siap_Pelatihan $pelatihan)
    {
        $pesertas = $pelatihan->umkms()
            ->with('akun')
            ->withPivot('id', 'status', 'catatan', 'created_at')
            ->orderByPivot('created_at', 'desc')
            ->get();

        $totalMenunggu = $pesertas->where('pivot.status', '!=', 'calon_peserta')->count();
        $totalCalonPeserta = $pesertas->where('pivot.status', 'calon_peserta')->count();

        $allUmkms = Siap_Umkm::all();
        $assignedUmkmIds = $pesertas->pluck('id')->toArray();

        return view('siap_pelatihan.peserta', compact('pelatihan', 'pesertas', 'totalMenunggu', 'totalCalonPeserta', 'allUmkms', 'assignedUmkmIds'));
    }

    public function verifikasiPeserta(Request $request, Siap_Pelatihan $pelatihan, Siap_Umkm $umkm)
    {
        $pivot = $pelatihan->umkms()->where('umkms.id', $umkm->id)->first()?->pivot;

        if (!$pivot) {
            return back()->with('error', 'UMKM tidak ditemukan pada pelatihan ini.');
        }

        $newStatus = ($pivot->status === 'calon_peserta') ? 'menunggu_verifikasi' : 'calon_peserta';

        $pelatihan->umkms()->updateExistingPivot($umkm->id, [
            'status' => $newStatus,
        ]);

        $calonPesertaCount = $pelatihan->umkms()->wherePivot('status', 'calon_peserta')->count();
        $pelatihan->update(['jumlah_peserta' => $calonPesertaCount]);

        if ($newStatus === 'calon_peserta') {
            $email = $umkm->akun?->email;
            if (!$email && filter_var($umkm->akun?->username, FILTER_VALIDATE_EMAIL)) {
                $email = $umkm->akun->username;
            }

            if ($email) {
                try {
                    Mail::to($email)->send(new Siap_PelatihanPesertaTerverifikasiMail($pelatihan, $umkm));
                } catch (\Throwable $e) {
                    Log::warning('Gagal mengirim email verifikasi peserta pelatihan: ' . $e->getMessage());
                }
            }
        }

        $label = ($newStatus === 'calon_peserta')
            ? 'disetujui sebagai Calon Peserta Pelatihan dan email notifikasi telah dikirimkan.'
            : 'dikembalikan ke status Menunggu Verifikasi.';

        return back()->with('success', 'Pendaftaran usaha "' . $umkm->nama_usaha . '" ' . $label);
    }

    public function hapusPeserta(Siap_Pelatihan $pelatihan, Siap_Umkm $umkm)
    {
        $pelatihan->umkms()->detach($umkm->id);

        $calonPesertaCount = $pelatihan->umkms()->wherePivot('status', 'calon_peserta')->count();
        $pelatihan->update(['jumlah_peserta' => $calonPesertaCount]);

        return back()->with('success', 'Pendaftaran pelatihan UMKM "' . $umkm->nama_usaha . '" berhasil dihapus.');
    }

    public function formulirDaftarUlang(Siap_Pelatihan $pelatihan, Siap_Umkm $umkm)
    {
        $pivot = $pelatihan->umkms()->where('umkms.id', $umkm->id)->first()?->pivot;

        return view('siap_pelatihan.formulir_daftar_ulang', compact('pelatihan', 'umkm', 'pivot'));
    }

    public function syncPeserta(Request $request, Siap_Pelatihan $pelatihan)
    {
        $request->validate([
            'jumlah_peserta' => 'nullable|integer|min:0',
            'daftar_hadir' => 'nullable|file|mimes:pdf|max:2048',
            'umkm_ids' => 'nullable|array',
            'umkm_ids.*' => 'exists:umkms,id',
        ]);

        $pelatihan->jumlah_peserta = $request->jumlah_peserta;

        if ($request->hasFile('daftar_hadir')) {
            if ($pelatihan->daftar_hadir) {
                Storage::disk('public')->delete($pelatihan->daftar_hadir);
            }
            $path = $request->file('daftar_hadir')->store('pelatihan_hadir', 'public');
            $pelatihan->daftar_hadir = $path;
        }

        $pelatihan->save();

        if ($request->has('umkm_ids')) {
            $existingSyncData = [];
            foreach ($request->umkm_ids as $id) {
                $existingSyncData[$id] = ['status' => 'calon_peserta'];
            }
            $pelatihan->umkms()->sync($existingSyncData);
        } else {
            $pelatihan->umkms()->detach();
        }

        return redirect()->route('pelatihan.index')->with('success', 'Data peserta pelatihan berhasil diperbarui!');
    }
}
