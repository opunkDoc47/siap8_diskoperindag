<?php

namespace App\Http\Controllers;

use App\Models\Siap_Event;
use App\Models\Siap_Notifikasi;
use App\Models\Siap_Umkm;
use Illuminate\Http\Request;

class Siap_UmkmEventController extends Controller
{
    private function umkm(): Siap_Umkm
    {
        return Siap_Umkm::findOrFail(session('umkm_id'));
    }

    public function index(Request $request)
    {
        $umkm = $this->umkm();

        $query = Siap_Event::query();

        // Filter Kategori
        if ($request->filled('category') && $request->category !== 'Semua Kategori' && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        // Filter Status Tab
        $statusTab = $request->get('status', 'all');
        if ($statusTab === 'dibuka') {
            $query->where('status', 'Pendaftaran Dibuka');
        } elseif ($statusTab === 'berjalan') {
            $query->where('status', 'Berjalan');
        } elseif ($statusTab === 'selesai') {
            $query->where('status', 'Selesai');
        }

        // Filter Pencarian
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('location', 'like', '%' . $request->search . '%');
            });
        }

        $events = $query->orderBy('start_date', 'desc')->get();

        // Statistik
        $registeredEvents = $umkm->events()->get()->keyBy('id');
        $registeredEventIds = $registeredEvents->keys()->toArray();
        $totalEventsCount = Siap_Event::count();
        $registeredEventsCount = count($registeredEventIds);
        $openEventsCount = Siap_Event::where('status', 'Pendaftaran Dibuka')->count();
        $totalVisitors = Siap_Event::sum('visitor_count');

        $stats = [
            'total' => $totalEventsCount,
            'registered' => $registeredEventsCount,
            'open' => $openEventsCount,
            'visitors' => $totalVisitors,
        ];

        return view('siap_umkm.events.index', compact('umkm', 'events', 'registeredEvents', 'registeredEventIds', 'stats', 'statusTab'));
    }

    public function daftar(Request $request, Siap_Event $event)
    {
        $umkm = $this->umkm();

        if ($umkm->status_verifikasi !== 'terverifikasi') {
            return back()->with('error', 'Pendaftaran event hanya dapat dilakukan oleh UMKM yang telah terverifikasi oleh Admin DISKOPERINDAG.');
        }

        if ($event->status !== 'Pendaftaran Dibuka') {
            return back()->with('error', 'Pendaftaran untuk event ini belum dibuka atau sudah ditutup.');
        }

        if ($event->tenant_quota > 0 && $event->tenant_registered >= $event->tenant_quota) {
            return back()->with('error', 'Mohon maaf, kuota stand untuk event ini sudah penuh.');
        }

        if ($umkm->events()->where('events.id', $event->id)->exists()) {
            return back()->with('info', 'Anda sudah mengajukan pendaftaran pada event ini.');
        }

        // Attach UMKM dengan status menunggu_verifikasi
        $umkm->events()->attach($event->id, [
            'status' => 'menunggu_verifikasi',
            'catatan' => $request->input('catatan'),
        ]);

        // Notifikasi ke admin: ada pendaftaran event baru
        Siap_Notifikasi::create([
            'umkm_id' => $umkm->id,
            'tipe' => 'event_daftar',
            'judul' => 'Pendaftaran Event Baru',
            'pesan' => 'UMKM "' . $umkm->nama_usaha . '" mendaftar event "' . $event->name . '" dan menunggu verifikasi.',
            'link' => route('events.peserta.index', $event->id),
        ]);

        // Notifikasi ke UMKM: konfirmasi pendaftaran event
        Siap_Notifikasi::create([
            'umkm_id' => $umkm->id,
            'tipe' => 'event_daftar',
            'judul' => 'Pendaftaran Event Terkirim',
            'pesan' => 'Pengajuan pendaftaran stand event "' . $event->name . '" berhasil dikirim. Menunggu verifikasi admin.',
            'link' => route('umkm.events.index'),
        ]);

        return back()->with('success', 'Pengajuan pendaftaran stand event "' . $event->name . '" berhasil dikirim! Silakan menunggu konfirmasi verifikasi admin DISKOPERINDAG.');
    }

    public function batal(Siap_Event $event)
    {
        $umkm = $this->umkm();

        $existing = $umkm->events()->where('events.id', $event->id)->first();
        if (! $existing) {
            return back()->with('error', 'Anda belum terdaftar pada event ini.');
        }

        $wasCalonPeserta = ($existing->pivot->status === 'calon_peserta');

        $umkm->events()->detach($event->id);

        if ($wasCalonPeserta && $event->tenant_registered > 0) {
            $event->decrement('tenant_registered');
        }

        return back()->with('info', 'Pendaftaran event "' . $event->name . '" telah dibatalkan.');
    }

    public function formulirDaftarUlang(Siap_Event $event)
    {
        $umkm = $this->umkm();
        $pivot = $umkm->events()->where('events.id', $event->id)->first()?->pivot;

        if (!$pivot || $pivot->status !== 'calon_peserta') {
            return redirect()->route('umkm.events.index')
                ->with('error', 'Formulir daftar ulang hanya dapat dicetak setelah pendaftaran stand disetujui sebagai Calon Peserta oleh Admin DISKOPERINDAG.');
        }

        return view('siap_events.formulir_daftar_ulang', compact('event', 'umkm', 'pivot'));
    }
}
