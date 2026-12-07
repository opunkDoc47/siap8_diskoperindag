<?php

namespace App\Http\Controllers;

use App\Models\Siap_Event;
use App\Models\Siap_Umkm;
use App\Mail\Siap_EventPesertaTerverifikasiMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class Siap_EventController extends Controller
{
    /**
     * Display the Event & Bazar management page.
     */
    public function index(Request $request)
    {
        $events = Siap_Event::query()
            ->search($request->query('search'))
            ->category($request->query('category'))
            ->orderByDesc('start_date')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total_events' => Siap_Event::whereYear('start_date', now()->year)->count(),
            'upcoming_events' => Siap_Event::where('start_date', '>', now())->count(),
            'registered_umkm' => Siap_Event::sum('tenant_registered'),
            'total_visitors' => Siap_Event::sum('visitor_count'),
        ];

        return view('siap_events.index', compact('events', 'stats'));
    }

    /**
     * Show the form for creating a new event.
     */
    public function create()
    {
        return view('siap_events.create');
    }

    /**
     * Persist a newly created event.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:Lokal,Nasional,Internasional',
            'location' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'tenant_quota' => 'required|integer|min:0',
            'status' => 'required|in:Pendaftaran Dibuka,Berjalan,Selesai,Dibatalkan',
        ]);

        Siap_Event::create($validated);

        return redirect()->route('events.index')->with('success', 'Event berhasil dibuat.');
    }

    /**
     * Display the specified event.
     */
    public function show(Siap_Event $event)
    {
        return view('siap_events.show', compact('event'));
    }

    /**
     * Show the form for editing the specified event.
     */
    public function edit(Siap_Event $event)
    {
        return view('siap_events.edit', compact('event'));
    }

    /**
     * Update the specified event.
     */
    public function update(Request $request, Siap_Event $event)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:Lokal,Nasional,Internasional',
            'location' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'tenant_quota' => 'required|integer|min:0',
            'status' => 'required|in:Pendaftaran Dibuka,Berjalan,Selesai,Dibatalkan',
        ]);

        $event->update($validated);

        return redirect()->route('events.index')->with('success', 'Event berhasil diperbarui.');
    }

    /**
     * Remove the specified event.
     */
    public function destroy(Siap_Event $event)
    {
        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event berhasil dihapus.');
    }

    /**
     * Kelola daftar UMKM pendaftar stand bazar/event.
     */
    public function managePeserta(Siap_Event $event)
    {
        $pesertas = $event->umkms()
            ->with('akun')
            ->withPivot('id', 'status', 'catatan', 'created_at')
            ->orderByPivot('created_at', 'desc')
            ->get();

        $totalMenunggu = $pesertas->where('pivot.status', '!=', 'calon_peserta')->count();
        $totalCalonPeserta = $pesertas->where('pivot.status', 'calon_peserta')->count();

        return view('siap_events.peserta', compact('event', 'pesertas', 'totalMenunggu', 'totalCalonPeserta'));
    }

    /**
     * Verifikasi & setujui pendaftaran UMKM menjadi calon peserta stand.
     */
    public function verifikasiPeserta(Request $request, Siap_Event $event, Siap_Umkm $umkm)
    {
        $pivot = $event->umkms()->where('umkms.id', $umkm->id)->first()?->pivot;

        if (!$pivot) {
            return back()->with('error', 'UMKM tidak ditemukan pada event ini.');
        }

        $newStatus = ($pivot->status === 'calon_peserta') ? 'menunggu_verifikasi' : 'calon_peserta';

        $event->umkms()->updateExistingPivot($umkm->id, [
            'status' => $newStatus,
        ]);

        // Update jumlah tenant terdaftar berdasarkan calon peserta yang disetujui
        $calonPesertaCount = $event->umkms()->wherePivot('status', 'calon_peserta')->count();
        $event->update(['tenant_registered' => $calonPesertaCount]);

        // Kirim email pemberitahuan jika status berubah menjadi calon peserta
        if ($newStatus === 'calon_peserta') {
            $email = $umkm->akun?->email;
            if (!$email && filter_var($umkm->akun?->username, FILTER_VALIDATE_EMAIL)) {
                $email = $umkm->akun->username;
            }

            if ($email) {
                try {
                    Mail::to($email)->send(new Siap_EventPesertaTerverifikasiMail($event, $umkm));
                } catch (\Throwable $e) {
                    Log::warning('Gagal mengirim email verifikasi peserta event: ' . $e->getMessage());
                }
            }
        }

        $label = ($newStatus === 'calon_peserta')
            ? 'disetujui sebagai Calon Peserta Stand dan email notifikasi telah dikirimkan.'
            : 'dikembalikan ke status Menunggu Verifikasi.';

        return back()->with('success', 'Pendaftaran usaha "' . $umkm->nama_usaha . '" ' . $label);
    }

    /**
     * Hapus pendaftaran stand UMKM dari event.
     */
    public function hapusPeserta(Siap_Event $event, Siap_Umkm $umkm)
    {
        $event->umkms()->detach($umkm->id);

        $calonPesertaCount = $event->umkms()->wherePivot('status', 'calon_peserta')->count();
        $event->update(['tenant_registered' => $calonPesertaCount]);

        return back()->with('success', 'Pendaftaran stand UMKM "' . $umkm->nama_usaha . '" berhasil dihapus.');
    }

    /**
     * Cetak formulir registrasi ulang dari sisi admin.
     */
    public function formulirDaftarUlang(Siap_Event $event, Siap_Umkm $umkm)
    {
        $pivot = $event->umkms()->where('umkms.id', $umkm->id)->first()?->pivot;

        return view('siap_events.formulir_daftar_ulang', compact('event', 'umkm', 'pivot'));
    }
}
