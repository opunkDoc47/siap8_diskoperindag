<?php

namespace App\Providers;

use App\Models\Siap_Notifikasi;
use App\Models\Siap_Umkm;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Notifikasi untuk admin: daftar UMKM yang mendaftar & menunggu verifikasi.
        // Tersedia di semua halaman admin lewat layout 'layouts.admin'.
        View::composer('siap_layouts.admin', function ($view) {
            $pendingUmkms = Siap_Umkm::where('status_verifikasi', 'belum diverifikasi')
                ->orderByDesc('created_at')
                ->take(10)
                ->get();

            // Notifikasi admin (semua notifikasi, karena admin yang lihat)
            $notifikasiAdmin = Siap_Notifikasi::orderByDesc('created_at')->take(20)->get();
            $notifikasiAdminUnread = Siap_Notifikasi::belumDibaca()->count();

            $view->with('pendingUmkmCount', $pendingUmkms->count());
            $view->with('pendingUmkms', $pendingUmkms);
            $view->with('notifikasiList', $notifikasiAdmin);
            $view->with('notifikasiUnreadCount', $notifikasiAdminUnread);
        });
    }
}
