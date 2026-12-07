<?php

namespace App\Http\Controllers;

use App\Models\Siap_Notifikasi;
use Illuminate\Http\Request;

class Siap_NotifikasiController extends Controller
{
    /**
     * Tandai satu notifikasi sebagai sudah dibaca.
     */
    public function markRead(Request $request, Siap_Notifikasi $notifikasi)
    {
        $notifikasi->update(['dibaca' => true]);

        return response()->json(['success' => true]);
    }

    /**
     * Tandai semua notifikasi sebagai sudah dibaca.
     */
    public function markAllRead(Request $request)
    {
        $umkmId = session('umkm_id');

        $query = Siap_Notifikasi::where('dibaca', false);

        // Jika ini untuk UMKM, filter berdasarkan umkm_id
        if ($umkmId && !auth()->check()) {
            $query->where('umkm_id', $umkmId);
        }

        $query->update(['dibaca' => true]);

        return response()->json(['success' => true]);
    }
}
