<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <script>
        // Inisialisasi tema dark mode sebelum halaman dirender (mencegah flash)
        (function () {
            try {
                var stored = localStorage.getItem('theme');
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (stored === 'dark' || (!stored && prefersDark)) {
                    document.documentElement.classList.add('dark');
                }
                if (localStorage.getItem('sidebar') === 'collapsed') {
                    document.documentElement.classList.add('sidebar-collapsed');
                }
            } catch (e) {}
        })();
    </script>
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>@yield('title', 'Dashboard') - SIAP UMKM KLU</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('upload/image/klu-1699326413.png') }}" />
    
    <!-- Font Awesome (Tetap dipertahankan untuk ikon-ikon lama) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    
    <!-- Tailwind CSS (CDN for Development) -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    
    <!-- Material Symbols & Custom Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet" />
    
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "primary-container": "#0f5132",
                        "on-background": "#191c1d",
                        "tertiary": "#21342e",
                        "on-primary-fixed": "#002111",
                        "surface": "#f8f9fa",
                        "surface-tint": "#2d6a48",
                        "on-primary-container": "#84c39b",
                        "on-surface-variant": "#404942",
                        "surface-bright": "#f8f9fa",
                        "secondary-fixed-dim": "#66df75",
                        "on-secondary": "#ffffff",
                        "surface-dim": "#d9dadb",
                        "on-error": "#ffffff",
                        "inverse-on-surface": "#f0f1f2",
                        "inverse-primary": "#95d4ac",
                        "secondary": "#006e25",
                        "on-surface": "#191c1d",
                        "background": "#f8f9fa",
                        "tertiary-fixed-dim": "#b6cbc2",
                        "surface-container-lowest": "#ffffff",
                        "secondary-container": "#80f98b",
                        "on-tertiary-container": "#a5bab1",
                        "tertiary-fixed": "#d1e7dd",
                        "surface-container-low": "#f3f4f5",
                        "surface-container": "#edeeef",
                        "primary-fixed-dim": "#95d4ac",
                        "outline-variant": "#c0c9c0",
                        "on-tertiary-fixed-variant": "#374b44",
                        "surface-container-high": "#e7e8e9",
                        "on-tertiary-fixed": "#0c1f19",
                        "on-tertiary": "#ffffff",
                        "on-secondary-fixed-variant": "#00531a",
                        "on-secondary-fixed": "#002106",
                        "on-primary-fixed-variant": "#0f5132",
                        "surface-variant": "#e1e3e4",
                        "inverse-surface": "#2e3132",
                        "outline": "#707971",
                        "secondary-fixed": "#83fc8e",
                        "primary": "#003820",
                        "error": "#ba1a1a",
                        "on-error-container": "#93000a",
                        "on-primary": "#ffffff",
                        "surface-container-highest": "#e1e3e4",
                        "primary-fixed": "#b0f1c7",
                        "tertiary-container": "#374b44",
                        "error-container": "#ffdad6",
                        "on-secondary-container": "#007327"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "margin-page": "24px",
                        "padding-card": "20px",
                        "stack-lg": "24px",
                        "stack-sm": "8px",
                        "stack-md": "16px",
                        "gutter-grid": "20px"
                    },
                    "fontFamily": {
                        "label-md": ["Inter"],
                        "body-md": ["Inter"],
                        "label-sm": ["Inter"],
                        "headline-xl": ["Plus Jakarta Sans"],
                        "headline-xl-mobile": ["Plus Jakarta Sans"],
                        "headline-lg": ["Plus Jakarta Sans"],
                        "body-lg": ["Inter"],
                        "body-sm": ["Inter"],
                        "headline-md": ["Plus Jakarta Sans"]
                    },
                    "fontSize": {
                        "label-md": ["13px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "600" }],
                        "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }],
                        "label-sm": ["11px", { "lineHeight": "14px", "letterSpacing": "0.03em", "fontWeight": "500" }],
                        "headline-xl": ["28px", { "lineHeight": "36px", "fontWeight": "700" }],
                        "headline-xl-mobile": ["22px", { "lineHeight": "28px", "fontWeight": "700" }],
                        "headline-lg": ["22px", { "lineHeight": "28px", "fontWeight": "700" }],
                        "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "body-sm": ["12px", { "lineHeight": "18px", "fontWeight": "400" }],
                        "headline-md": ["18px", { "lineHeight": "24px", "fontWeight": "600" }]
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-surface text-on-surface font-body-md min-h-screen">
    <!-- SideNavBar -->
    <aside class="fixed left-0 top-0 h-full w-[260px] bg-primary text-on-primary shadow-md flex flex-col overflow-y-auto scrollbar-hide z-50 md:flex hidden">
        <div class="p-6 border-b border-primary-container relative sidebar-brand">
            <div class="flex items-center gap-3 pr-8 sidebar-brand-content">
                <img alt="Lombok Utara District Emblem" class="w-10 h-10 object-contain shrink-0"
                    src="{{ asset('Logo.png') }}" />
                <div class="sidebar-brand-text">
                    <h1 class="font-headline-md text-headline-md font-bold text-on-primary leading-tight">DISKOPERINDAG</h1>
                    <p class="font-label-sm text-label-sm text-on-primary-container mt-1">KABUPATEN LOMBOK UTARA</p>
                </div>
            </div>
            <button onclick="toggleSidebar()" class="absolute top-1/2 -translate-y-1/2 right-0 w-8 h-8 flex items-center justify-center rounded-full text-on-primary/80 hover:text-on-primary hover:bg-primary-container/20 transition-all sidebar-toggle" title="Tutup / buka sidebar">
                <span class="material-symbols-outlined text-[18px] sidebar-toggle-open" style="font-variation-settings: 'FILL' 0;">chevron_left</span>
                <span class="material-symbols-outlined text-[18px] sidebar-toggle-closed" style="font-variation-settings: 'FILL' 0;">chevron_right</span>
            </button>
        </div>
        <nav class="flex-1 py-4 px-3 flex flex-col gap-1">
            <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('dashboard') ? 'bg-surface-container-lowest text-primary rounded-lg font-bold border-l-4 border-secondary-fixed-dim scale-[0.98] transition-transform duration-200' : 'text-on-primary/80 hover:text-on-primary hover:bg-primary-container/20 transition-all rounded-lg' }}"
                href="{{ route('dashboard') }}">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' {{ request()->routeIs('dashboard') ? '1' : '0' }};">home</span>
                <span class="font-label-md text-label-md">Beranda</span>
            </a>
            
            <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('umkm.*') || request()->routeIs('admin.umkm.produk.*') ? 'bg-surface-container-lowest text-primary rounded-lg font-bold border-l-4 border-secondary-fixed-dim scale-[0.98] transition-transform duration-200' : 'text-on-primary/80 hover:text-on-primary hover:bg-primary-container/20 transition-all rounded-lg' }}"
                href="{{ route('umkm.index') }}">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' {{ request()->routeIs('umkm.*') || request()->routeIs('admin.umkm.produk.*') ? '1' : '0' }};">database</span>
                <span class="font-label-md text-label-md flex-1 flex items-center justify-between">
                    Data UMKM
                    @if(($pendingUmkmCount ?? 0) > 0)
                        <span class="bg-red-500 text-white text-[10px] font-bold min-w-[18px] h-[18px] px-1 flex items-center justify-center rounded-full" title="{{ $pendingUmkmCount }} UMKM menunggu verifikasi">{{ $pendingUmkmCount }}</span>
                    @endif
                </span>
            </a>

            <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.offtaker.*') ? 'bg-surface-container-lowest text-primary rounded-lg font-bold border-l-4 border-secondary-fixed-dim scale-[0.98] transition-transform duration-200' : 'text-on-primary/80 hover:text-on-primary hover:bg-primary-container/20 transition-all rounded-lg' }}"
                href="{{ route('admin.offtaker.index') }}">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' {{ request()->routeIs('admin.offtaker.*') ? '1' : '0' }};">storefront</span>
                <span class="font-label-md text-label-md">Data Off-taker</span>
            </a>
            
            <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('produk.*') && !request()->routeIs('produk.kategori') && !request()->routeIs('admin.umkm.produk.*') ? 'bg-surface-container-lowest text-primary rounded-lg font-bold border-l-4 border-secondary-fixed-dim scale-[0.98] transition-transform duration-200' : 'text-on-primary/80 hover:text-on-primary hover:bg-primary-container/20 transition-all rounded-lg' }}"
                href="{{ route('produk.index') }}">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' {{ request()->routeIs('produk.*') && !request()->routeIs('produk.kategori') && !request()->routeIs('admin.umkm.produk.*') ? '1' : '0' }};">award_star</span>
                <span class="font-label-md text-label-md">Produk Unggulan</span>
            </a>
            
            <!-- <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('katalog.*') ? 'bg-surface-container-lowest text-primary rounded-lg font-bold border-l-4 border-secondary-fixed-dim scale-[0.98] transition-transform duration-200' : 'text-on-primary/80 hover:text-on-primary hover:bg-primary-container/20 transition-all rounded-lg' }}"
                href="{{ route('katalog.index') }}">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' {{ request()->routeIs('katalog.*') ? '1' : '0' }};">menu_book</span>
                <span class="font-label-md text-label-md">Katalog Digital</span>
            </a> -->
            
            <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('events.*') ? 'bg-surface-container-lowest text-primary rounded-lg font-bold border-l-4 border-secondary-fixed-dim scale-[0.98] transition-transform duration-200' : 'text-on-primary/80 hover:text-on-primary hover:bg-primary-container/20 transition-all rounded-lg' }}"
                href="{{ route('events.index') }}">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' {{ request()->routeIs('events.*') ? '1' : '0' }};">event</span>
                <span class="font-label-md text-label-md">Event & Bazar</span>
            </a>

            <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('pelatihan.*') ? 'bg-surface-container-lowest text-primary rounded-lg font-bold border-l-4 border-secondary-fixed-dim scale-[0.98] transition-transform duration-200' : 'text-on-primary/80 hover:text-on-primary hover:bg-primary-container/20 transition-all rounded-lg' }}"
                href="{{ route('pelatihan.index') }}">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' {{ request()->routeIs('pelatihan.*') ? '1' : '0' }};">school</span>
                <span class="font-label-md text-label-md">Pelatihan</span>
            </a>
            
            <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('mitra.*') ? 'bg-surface-container-lowest text-primary rounded-lg font-bold border-l-4 border-secondary-fixed-dim scale-[0.98] transition-transform duration-200' : 'text-on-primary/80 hover:text-on-primary hover:bg-primary-container/20 transition-all rounded-lg' }}"
                href="{{ route('mitra.index') }}">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' {{ request()->routeIs('mitra.*') ? '1' : '0' }};">handshake</span>
                <span class="font-label-md text-label-md">Mitra & Akses Pasar</span>
            </a>

            <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('media-promosi.*') ? 'bg-surface-container-lowest text-primary rounded-lg font-bold border-l-4 border-secondary-fixed-dim scale-[0.98] transition-transform duration-200' : 'text-on-primary/80 hover:text-on-primary hover:bg-primary-container/20 transition-all rounded-lg' }}"
                href="{{ route('media-promosi.index') }}">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' {{ request()->routeIs('media-promosi.*') ? '1' : '0' }};">campaign</span>
                <span class="font-label-md text-label-md">Media Promosi</span>
            </a>

            <a class="flex items-center gap-3 px-4 py-3 text-on-primary/80 hover:text-on-primary hover:bg-primary-container/20 transition-all rounded-lg"
                href="{{ route('panduan.manual') }}" target="_blank">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 0;">menu_book</span>
                <span class="font-label-md text-label-md flex items-center justify-between flex-1">
                    Buku Panduan
                    <span class="text-[10px] bg-secondary-fixed/40 text-on-primary px-1.5 py-0.5 rounded font-bold">PDF</span>
                </span>
            </a>
        </nav>
        <!-- <div class="p-6 mt-auto flex flex-col gap-2 sidebar-footer">
            <button class="w-full bg-secondary text-on-secondary font-label-md text-label-md py-3 rounded-lg hover:bg-primary-container transition-colors shadow-sm sidebar-footer-support">
                Dukung Produk Lokal KLU
            </button>
            <form action="{{ route('logout') }}" method="POST" class="w-full sidebar-logout">
                @csrf
                <button type="submit" class="w-full bg-red-600/20 text-red-100 font-label-md text-label-md py-3 rounded-lg hover:bg-red-600 hover:text-white transition-colors flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 0;">logout</span>
                    <span class="sidebar-logout-text">Logout</span>
                </button>
            </form>
        </div> -->
    </aside>

    <!-- Main Content Wrapper -->
    <div class="md:ml-[260px] flex flex-col min-h-screen sidebar-main">
        <!-- TopNavBar -->
        <header class="bg-surface docked full-width top-0 sticky z-40 border-b border-outline-variant/30 h-20 px-margin-page flex justify-between items-center hidden md:flex">
            <div class="flex items-center gap-4 flex-1">
                <h2 class="font-headline-xl text-headline-xl font-bold text-primary">SIAP UMKM KLU</h2>
                <form action="{{ route('cari') }}" method="GET" class="relative ml-8 w-96 focus-within:ring-2 focus-within:ring-primary rounded-full transition-all">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none" style="font-variation-settings: 'FILL' 0;">search</span>
                    <input name="q" value="{{ request('q') }}" class="w-full pl-10 pr-4 py-2 bg-white border border-gray-200 rounded-full shadow-sm font-body-md text-body-md focus:outline-none focus:ring-0 placeholder:text-on-surface-variant" placeholder="Cari di SIAP UMKM..." type="search" />
                </form>
            </div>
            <div class="flex items-center gap-2">
                <button onclick="toggleDarkMode()" class="p-2 text-on-surface-variant hover:bg-surface-container-low rounded-full transition-all" title="Ganti mode gelap / terang">
                    <span class="material-symbols-outlined dark:hidden" style="font-variation-settings: 'FILL' 0;">dark_mode</span>
                    <span class="material-symbols-outlined hidden dark:block" style="font-variation-settings: 'FILL' 0;">light_mode</span>
                </button>
                
                <!-- Bell Notifikasi -->
                <div class="relative notif-dropdown">
                    <button onclick="toggleNotifMenu(event)" class="relative p-2 text-on-surface-variant hover:bg-surface-container-low rounded-full transition-all" title="Notifikasi">
                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 0;">notifications</span>
                        @if(($notifikasiUnreadCount ?? 0) > 0)
                            <span class="absolute -top-0.5 -right-0.5 bg-red-500 text-white text-[9px] font-bold min-w-[16px] h-[16px] px-0.5 flex items-center justify-center rounded-full border-2 border-white">{{ $notifikasiUnreadCount > 99 ? '99+' : $notifikasiUnreadCount }}</span>
                        @endif
                    </button>
                    <div id="notif-menu" class="hidden absolute right-0 top-full mt-2 w-[380px] bg-surface-container-lowest rounded-xl border border-surface-variant shadow-lg overflow-hidden z-50">
                        <div class="px-4 py-3 border-b border-surface-variant flex items-center justify-between">
                            <p class="font-label-md text-label-md font-bold text-on-surface">Notifikasi</p>
                            @if(($notifikasiUnreadCount ?? 0) > 0)
                                <button onclick="markAllRead()" class="text-xs text-primary hover:underline font-semibold">Tandai semua dibaca</button>
                            @endif
                        </div>
                        <div class="max-h-[350px] overflow-y-auto">
                            @forelse(($notifikasiList ?? collect()) as $notif)
                                <a href="{{ $notif->link ?? '#' }}" onclick="markRead({{ $notif->id }})" class="flex items-start gap-3 px-4 py-3 hover:bg-surface-container-low transition-colors border-b border-surface-variant/50 {{ $notif->dibaca ? 'opacity-60' : '' }}">
                                    <span class="material-symbols-outlined text-[20px] mt-0.5 {{ match($notif->tipe) { 'produk_baru' => 'text-blue-600', 'event_daftar' => 'text-purple-600', 'pelatihan_daftar' => 'text-orange-500', default => 'text-primary' } }}" style="font-variation-settings: 'FILL' 0;">{{ match($notif->tipe) { 'produk_baru' => 'inventory_2', 'event_daftar' => 'event', 'pelatihan_daftar' => 'school', default => 'notifications' } }}</span>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-label-md text-label-md text-on-surface {{ $notif->dibaca ? '' : 'font-bold' }}">{{ $notif->judul }}</p>
                                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5 line-clamp-2">{{ $notif->pesan }}</p>
                                        <p class="font-label-sm text-label-sm text-outline mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                                    </div>
                                    @if(!$notif->dibaca)
                                        <span class="w-2 h-2 rounded-full bg-primary shrink-0 mt-2"></span>
                                    @endif
                                </a>
                            @empty
                                <div class="px-4 py-8 text-center">
                                    <span class="material-symbols-outlined text-[40px] text-outline-variant">notifications_off</span>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-2">Belum ada notifikasi</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
                
                <div class="relative profile-dropdown">
                    <button onclick="toggleProfileMenu(event)" class="flex items-center gap-2.5 cursor-pointer p-1.5 pl-1.5 pr-3 hover:bg-surface-container-low rounded-full transition-all">
                        <img alt="Foto profil"
                            class="w-8 h-8 rounded-full object-cover border border-outline-variant/30"
                            src="{{ auth()->user()->profile_photo ?? false ? Storage::url(auth()->user()->profile_photo) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name ?? 'Admin') . '&background=0f5132&color=fff' }}" />
                        <span class="font-label-md text-label-md text-primary font-bold">{{ auth()->user()->name ?? 'Admin Diskoperindag' }}</span>
                        <span class="material-symbols-outlined text-on-surface-variant text-[18px]" style="font-variation-settings: 'FILL' 0;">arrow_drop_down</span>
                    </button>
                    <div id="profile-menu" class="hidden absolute right-0 top-full mt-2 w-60 bg-surface-container-lowest rounded-xl border border-surface-variant shadow-lg overflow-hidden z-50">
                        <div class="px-4 py-3 border-b border-surface-variant">
                            <p class="font-label-md text-label-md font-bold text-on-surface">{{ auth()->user()->name ?? 'Admin' }}</p>
                            <p class="font-label-sm text-label-sm text-on-surface-variant truncate">{{ auth()->user()->username ?? 'admin' }}</p>
                        </div>
                        <a href="{{ route('profil.index') }}" class="w-full flex items-center gap-3 px-4 py-3 text-on-surface hover:bg-surface-container-low transition-colors">
                            <span class="material-symbols-outlined text-[20px] text-primary" style="font-variation-settings: 'FILL' 0;">account_circle</span>
                            <span class="font-label-md text-label-md">Profil Saya</span>
                        </a>
                        <div class="border-t border-surface-variant"></div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-error hover:bg-red-50 transition-colors">
                                <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 0;">logout</span>
                                <span class="font-label-md text-label-md">Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 p-margin-page overflow-x-hidden">
            @yield('content')
        </main>
    </div>

    <!-- Toast Notifikasi Profil -->
    @if (session('profile_success'))
    <div id="toast-profile" class="hidden fixed bottom-6 right-6 z-[80] flex items-center gap-3 bg-secondary text-on-secondary font-label-md text-label-md px-5 py-3.5 rounded-xl shadow-lg">
        <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
        <span>{{ session('profile_success') }}</span>
        <button type="button" onclick="this.parentElement.classList.add('hidden')" class="text-on-secondary/70 hover:text-on-secondary transition-colors">
            <span class="material-symbols-outlined text-[18px]">close</span>
        </button>
    </div>
    @endif

    <style>
        /* Custom scrollbar hiding for chips */
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* ===== Sidebar dapat ditutup / dibuka ===== */
        .sidebar-main {
            transition: margin-left 0.3s ease;
        }
        aside {
            transition: width 0.3s ease;
            overflow-x: hidden;
        }

        /* Mode tertutup: rail sempit — hanya logo & ikon menu */
        html.sidebar-collapsed aside {
            width: 64px;
        }
        html.sidebar-collapsed .sidebar-main {
            margin-left: 64px;
        }
        html.sidebar-collapsed .sidebar-brand {
            padding: 16px 8px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }
        html.sidebar-collapsed .sidebar-brand-content {
            padding-right: 0;
        }
        html.sidebar-collapsed .sidebar-brand-text {
            display: none;
        }
        html.sidebar-collapsed .sidebar-toggle {
            position: static;
            transform: none;
        }
        .sidebar-toggle-closed {
            display: none;
        }
        html.sidebar-collapsed .sidebar-toggle-open {
            display: none;
        }
        html.sidebar-collapsed .sidebar-toggle-closed {
            display: inline;
        }
        html.sidebar-collapsed nav {
            padding-left: 4px;
            padding-right: 4px;
        }
        html.sidebar-collapsed nav a {
            justify-content: center;
            padding-left: 8px;
            padding-right: 8px;
            border-left-width: 0;
        }
        html.sidebar-collapsed nav a span:last-child {
            display: none;
        }
        html.sidebar-collapsed .sidebar-footer {
            padding: 16px 8px;
        }
        html.sidebar-collapsed .sidebar-footer-support {
            display: none;
        }
        html.sidebar-collapsed .sidebar-logout-text {
            display: none;
        }
        @media (max-width: 767px) {
            html.sidebar-collapsed .sidebar-main {
                margin-left: 0;
            }
        }

        /* ===== Dark Mode (aktif saat <html class="dark">) ===== */
        html.dark body {
            background-color: #0f1312;
            color: #e5e8e5;
        }

        /* Permukaan kartu / panel */
        html.dark .bg-white,
        html.dark .bg-surface-container-lowest {
            background-color: #161b19;
        }
        html.dark .bg-surface {
            background-color: #0f1312;
        }
        html.dark .bg-surface-container-low {
            background-color: #1a201d;
        }
        html.dark .bg-surface-container,
        html.dark .bg-gray-50 {
            background-color: #1d2320;
        }
        html.dark .bg-surface-container-high,
        html.dark .bg-surface-container-highest,
        html.dark .bg-gray-100 {
            background-color: #232a26;
        }

        /* Garis pembatas */
        html.dark .border-gray-100,
        html.dark .border-gray-200,
        html.dark .border-surface-variant {
            border-color: #2a312e;
        }
        html.dark .border-outline-variant\/30 {
            border-color: rgba(63, 73, 66, 0.4);
        }

        /* Warna teks */
        html.dark .text-gray-900,
        html.dark .text-gray-800,
        html.dark .text-gray-700,
        html.dark .text-on-surface {
            color: #e5e8e5;
        }
        html.dark .text-gray-600,
        html.dark .text-on-surface-variant {
            color: #a5ada7;
        }
        html.dark .text-gray-500 {
            color: #98a19b;
        }
        html.dark .text-gray-400 {
            color: #7c857f;
        }
        html.dark .text-primary {
            color: #95d4ac;
        }

        /* Warna aksen lembut yang sering dipakai di dashboard */
        html.dark .bg-red-50 {
            background-color: #33201f;
        }
        html.dark .bg-green-50 {
            background-color: #1c2b20;
        }
        html.dark .bg-blue-50 {
            background-color: #1b2733;
        }
        html.dark .text-green-600 {
            color: #6ee7b7;
        }
        html.dark .text-blue-600 {
            color: #93c5fd;
        }
        html.dark .text-purple-600 {
            color: #d8b4fe;
        }
        html.dark .text-orange-500 {
            color: #fdba74;
        }
        html.dark .text-teal-600 {
            color: #5eead4;
        }

        /* ===== Formulir & input (dark mode) ===== */
        html.dark input,
        html.dark select,
        html.dark textarea {
            background-color: #1a201d;
            color: #e5e8e5;
            border-color: #3a423d;
        }
        html.dark input::placeholder,
        html.dark textarea::placeholder {
            color: #7c857f;
        }
        html.dark input::file-selector-button {
            background-color: #1c2b20;
            color: #6ee7b7;
        }
        html.dark .border-gray-300 {
            border-color: #3a423d;
        }
        html.dark .border-red-200 {
            border-color: #5a2a2a;
        }
        html.dark .bg-gray-200 {
            background-color: #232a26;
        }
        html.dark .hover\:bg-gray-50:hover {
            background-color: #232a26;
        }

        /* Judul section & teks aksen (hijau/merah/hitam) */
        html.dark .text-green-800 {
            color: #6ee7b7;
        }
        html.dark .text-red-700 {
            color: #f87171;
        }
        html.dark .text-black {
            color: #e5e8e5;
        }

        /* Badge hijau */
        html.dark .bg-green-100 {
            background-color: #1c2b20;
        }
        html.dark .border-green-200 {
            border-color: #2f4a38;
        }
    </style>

    <script>
        function toggleDarkMode() {
            var html = document.documentElement;
            html.classList.toggle('dark');
            try {
                localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
            } catch (e) {}
        }

        function toggleSidebar() {
            var html = document.documentElement;
            html.classList.toggle('sidebar-collapsed');
            try {
                localStorage.setItem('sidebar', html.classList.contains('sidebar-collapsed') ? 'collapsed' : 'open');
            } catch (e) {}
        }

        // Dropdown & modal profil
        function toggleProfileMenu(event) {
            event.stopPropagation();
            document.getElementById('profile-menu').classList.toggle('hidden');
        }

        document.addEventListener('click', function (e) {
            var menu = document.getElementById('profile-menu');
            if (menu && !menu.classList.contains('hidden') && !e.target.closest('.profile-dropdown')) {
                menu.classList.add('hidden');
            }
            // Close notif menu
            var notifMenu = document.getElementById('notif-menu');
            if (notifMenu && !notifMenu.classList.contains('hidden') && !e.target.closest('.notif-dropdown')) {
                notifMenu.classList.add('hidden');
            }
        });

        function toggleNotifMenu(event) {
            event.stopPropagation();
            var notifMenu = document.getElementById('notif-menu');
            if (notifMenu) notifMenu.classList.toggle('hidden');
        }

        function markRead(id) {
            fetch('/siap-umkm/admin/notifikasi/' + id + '/baca', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            });
        }

        function markAllRead() {
            fetch('/siap-umkm/admin/notifikasi/baca-semua', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            }).then(function() {
                location.reload();
            });
        }

        // Tampilkan toast sukses profil
        @if (session('profile_success'))
        document.addEventListener('DOMContentLoaded', function () {
            var toast = document.getElementById('toast-profile');
            if (toast) {
                toast.classList.remove('hidden');
                setTimeout(function () {
                    toast.classList.add('hidden');
                }, 3500);
            }
        });
        @endif
    </script>
    
    @stack('scripts')
</body>
</html>
