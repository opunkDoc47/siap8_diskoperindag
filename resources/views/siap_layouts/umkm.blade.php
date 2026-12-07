@php
    $adminWa = \App\Models\User::where('role', 'admin')->value('no_hp') ?: config('app.admin_whatsapp');
    $isOffTaker = isset($umkm) && $umkm->isOffTaker();
    $portalPrefix = $isOffTaker ? 'offtaker.' : 'umkm.';
    $pesananMenungguBadge = $isOffTaker ? $umkm->pesanans()->where('status', 'menunggu')->count() : 0;
@endphp
<!DOCTYPE html>
<html class="light" lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>@yield('title', 'SIAP UMKM - Portal Pelayanan UMKM') - Diskoperindag Kab. Lombok Utara</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" href="{{ asset('upload/image/klu-1699326413.png') }}" />

    <!-- Google Fonts & Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            vertical-align: middle;
            line-height: 1;
        }

        .material-symbols-outlined.filled,
        .icon-fill {
            font-variation-settings: 'FILL' 1;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Custom Scrollbars */
        ::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(0,0,0,0.05);
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(0,0,0,0.2);
            border-radius: 3px;
        }
    </style>

    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#003527",
                        "primary-container": "#064e3b",
                        "primary-fixed": "#b0f0d6",
                        "primary-fixed-dim": "#95d3ba",
                        "on-primary": "#ffffff",
                        "on-primary-fixed-variant": "#0b513d",
                        "secondary": "#416656",
                        "secondary-container": "#c3ecd7",
                        "secondary-fixed": "#c3ecd7",
                        "secondary-fixed-dim": "#a8cfbc",
                        "on-secondary": "#ffffff",
                        "on-secondary-container": "#1b4d3e",
                        "tertiary": "#511f00",
                        "tertiary-container": "#743000",
                        "tertiary-fixed": "#ffdbca",
                        "tertiary-fixed-dim": "#ffb690",
                        "on-tertiary": "#ffffff",
                        "on-tertiary-container": "#ff975e",
                        "on-tertiary-fixed": "#341100",
                        "surface": "#f8f9ff",
                        "surface-bright": "#f8f9ff",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#eff4ff",
                        "surface-container": "#e5eeff",
                        "surface-container-high": "#dce9ff",
                        "surface-container-highest": "#d3e4fe",
                        "surface-variant": "#d3e4fe",
                        "on-surface": "#0b1c30",
                        "on-surface-variant": "#404944",
                        "outline": "#707974",
                        "outline-variant": "#bfc9c3",
                        "background": "#f8f9ff",
                        "on-background": "#0b1c30",
                        "error": "#ba1a1a",
                        "error-container": "#ffdad6",
                        "on-error": "#ffffff",
                        "on-error-container": "#93000a"
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "2xl": "1rem",
                        "full": "9999px"
                    },
                    spacing: {
                        "xs": "8px",
                        "sm": "16px",
                        "md": "24px",
                        "lg": "32px",
                        "xl": "48px",
                        "gutter": "24px",
                        "margin-mobile": "16px",
                        "container-max": "1280px"
                    },
                    fontFamily: {
                        sans: ["Plus Jakarta Sans", "sans-serif"]
                    }
                }
            }
        }
    </script>
    @stack('styles')
</head>

<body class="bg-background text-on-background min-h-screen flex antialiased selection:bg-secondary-container selection:text-on-secondary-container overflow-x-hidden">

    <!-- Mobile Navigation Drawer Backdrop -->
    <div id="mobileDrawerBackdrop" onclick="toggleMobileSidebar()" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden transition-opacity opacity-0"></div>

    <!-- SideNavBar (Desktop & Mobile Drawer) -->
    <aside id="sidebarNav"
        class="fixed left-0 top-0 h-full w-[280px] bg-primary text-on-primary flex flex-col p-md gap-sm shadow-xl z-50 transition-transform duration-300 -translate-x-full md:translate-x-0">
        
        <!-- Header UMKM Profile Card -->
        <div class="flex items-center gap-3 mb-md px-1">
            <div class="w-12 h-12 rounded-xl bg-surface-container-lowest flex items-center justify-center overflow-hidden shrink-0 border border-primary-fixed/40 shadow-sm">
                <img src="{{ \App\Helpers\FotoHelper::umkm($umkm->foto ?? null) }}" alt="{{ $umkm->nama_usaha ?? 'Portal UMKM' }}" class="w-full h-full object-cover" />
            </div>
            <div class="min-w-0 flex-1">
                <h1 class="font-bold text-[15px] text-on-primary truncate leading-tight" title="{{ $umkm->nama_usaha ?? 'Portal UMKM' }}">
                    {{ $umkm->nama_usaha ?? 'Portal UMKM' }}
                </h1>
                <p class="text-xs text-primary-fixed-dim font-medium mt-0.5 truncate">
                    {{ $umkm->nama_pemilik ?? 'Pemilik Usaha' }}
                </p>
            </div>
            <!-- Close button for mobile drawer -->
            <button onclick="toggleMobileSidebar()" class="md:hidden text-white/70 hover:text-white p-1 rounded-lg">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <!-- Main Navigation Links -->
        <div class="flex-1 flex flex-col gap-1.5 overflow-y-auto pr-1 custom-scrollbar">
            <!-- Overview -->
            <a href="{{ route($portalPrefix . 'dashboard') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-semibold text-[14px] transition-all duration-200 {{ request()->routeIs($portalPrefix . 'dashboard') ? 'bg-secondary-container text-on-secondary-container font-bold shadow-sm' : 'text-on-primary/75 hover:text-on-primary hover:bg-white/10' }}">
                <span class="material-symbols-outlined text-[20px] {{ request()->routeIs($portalPrefix . 'dashboard') ? 'filled' : '' }}">dashboard</span>
                <span>Overview</span>
            </a>

            <!-- Produk Saya -->
            <a href="{{ route($portalPrefix . 'produk.index') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-semibold text-[14px] transition-all duration-200 {{ request()->routeIs($portalPrefix . 'produk.*') ? 'bg-secondary-container text-on-secondary-container font-bold shadow-sm' : 'text-on-primary/75 hover:text-on-primary hover:bg-white/10' }}">
                <span class="material-symbols-outlined text-[20px] {{ request()->routeIs($portalPrefix . 'produk.*') ? 'filled' : '' }}">inventory_2</span>
                <span>{{ $isOffTaker ? 'Produk & Stok' : 'Produk Saya' }}</span>
            </a>

            @if($isOffTaker)
                <!-- Kategori Produk (Off-taker) -->
                <a href="{{ route('offtaker.kategori.index') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-semibold text-[14px] transition-all duration-200 {{ request()->routeIs('offtaker.kategori.*') ? 'bg-secondary-container text-on-secondary-container font-bold shadow-sm' : 'text-on-primary/75 hover:text-on-primary hover:bg-white/10' }}">
                    <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('offtaker.kategori.*') ? 'filled' : '' }}">category</span>
                    <span>Kategori Produk</span>
                </a>

                <!-- Pesanan Masuk (Off-taker) -->
                <a href="{{ route('offtaker.pesanan.index') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-semibold text-[14px] transition-all duration-200 {{ request()->routeIs('offtaker.pesanan.*') ? 'bg-secondary-container text-on-secondary-container font-bold shadow-sm' : 'text-on-primary/75 hover:text-on-primary hover:bg-white/10' }}">
                    <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('offtaker.pesanan.*') ? 'filled' : '' }}">shopping_bag</span>
                    <span class="flex-1 flex items-center justify-between">
                        <span>Pesanan Masuk</span>
                        @if($pesananMenungguBadge > 0)
                            <span class="text-[11px] font-extrabold px-2 py-0.5 rounded-full {{ request()->routeIs('offtaker.pesanan.*') ? 'bg-primary text-white' : 'bg-amber-400 text-amber-950' }}">
                                {{ $pesananMenungguBadge }}
                            </span>
                        @endif
                    </span>
                </a>
            @endif

            @if(!$isOffTaker)
                <!-- Bazar & Event -->
                <a href="{{ route($portalPrefix . 'events.index') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-semibold text-[14px] transition-all duration-200 {{ request()->routeIs($portalPrefix . 'events.*') ? 'bg-secondary-container text-on-secondary-container font-bold shadow-sm' : 'text-on-primary/75 hover:text-on-primary hover:bg-white/10' }}">
                    <span class="material-symbols-outlined text-[20px] {{ request()->routeIs($portalPrefix . 'events.*') ? 'filled' : '' }}">event</span>
                    <span>Bazar &amp; Event</span>
                </a>

                <!-- Pelatihan -->
                <a href="{{ route($portalPrefix . 'pelatihan.index') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-semibold text-[14px] transition-all duration-200 {{ request()->routeIs($portalPrefix . 'pelatihan.*') ? 'bg-secondary-container text-on-secondary-container font-bold shadow-sm' : 'text-on-primary/75 hover:text-on-primary hover:bg-white/10' }}">
                    <span class="material-symbols-outlined text-[20px] {{ request()->routeIs($portalPrefix . 'pelatihan.*') ? 'filled' : '' }}">school</span>
                    <span>Pelatihan UMKM</span>
                </a>
            @endif
        </div>

        <!-- CTA: Tambah Produk -->
        <div class="my-2">
            <a href="{{ route($portalPrefix . 'produk.create') }}"
                class="w-full bg-secondary-container hover:bg-secondary-fixed-dim text-on-secondary-container font-bold py-2.5 px-4 rounded-xl text-sm flex items-center justify-center gap-2 transition-all shadow-sm active:scale-[0.98]">
                <span class="material-symbols-outlined text-[19px]">add</span>
                <span>Tambah Produk</span>
            </a>
        </div>

        <!-- Footer Navigation -->
        <div class="flex flex-col gap-1 pt-3 border-t border-white/15">
            <a href="{{ route('panduan.manual') }}" target="_blank"
                class="w-full flex items-center gap-3 px-3.5 py-2 text-on-primary/75 hover:text-on-primary hover:bg-white/10 rounded-lg text-sm text-left transition-colors">
                <span class="material-symbols-outlined text-[19px]">menu_book</span>
                <span class="flex-1 flex items-center justify-between">
                    Buku Panduan
                    <span class="text-[10px] bg-white/20 text-white px-1.5 py-0.5 rounded font-bold">PDF</span>
                </span>
            </a>
            <button type="button" onclick="openBantuanModal()"
                class="w-full flex items-center gap-3 px-3.5 py-2 text-on-primary/75 hover:text-on-primary hover:bg-white/10 rounded-lg text-sm text-left transition-colors">
                <span class="material-symbols-outlined text-[19px]">help</span>
                <span>Bantuan &amp; Konsultasi</span>
            </button>
            <form action="{{ route($portalPrefix . 'logout') }}" method="POST" class="w-full">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-3 px-3.5 py-2 text-red-300 hover:text-red-200 hover:bg-red-500/20 rounded-lg text-sm text-left transition-colors">
                    <span class="material-symbols-outlined text-[19px]">logout</span>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Canvas -->
    <div class="flex-1 md:ml-[280px] h-screen flex flex-col relative w-full overflow-hidden">
        
        <!-- Top App Bar (fixed) -->
        <header class="bg-surface/90 backdrop-blur-md border-b border-outline-variant/40 shrink-0 z-30 px-margin-mobile md:px-gutter py-3">
            <div class="max-w-container-max mx-auto flex items-center justify-between gap-4">
                
                <!-- Left: Mobile menu toggle & Title -->
                <div class="flex items-center gap-3">
                    <button onclick="toggleMobileSidebar()" class="md:hidden text-on-surface hover:bg-surface-container-low p-1.5 rounded-lg transition-colors">
                        <span class="material-symbols-outlined text-[24px]">menu</span>
                    </button>
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('Logo.png') }}" alt="Logo KLU" class="w-7 h-7 object-contain hidden sm:block" />
                        <span class="font-extrabold text-base sm:text-lg text-primary tracking-tight">SIAP UMKM</span>
                        <span class="hidden sm:inline-block text-xs text-on-surface-variant font-medium">| {{ $isOffTaker ? 'Portal Off-taker' : 'Portal Pelayanan' }}</span>
                    </div>
                </div>

                <!-- Center: Quick Search Bar (Desktop) -->
                <div class="hidden md:flex flex-1 max-w-md mx-4">
                    <form action="{{ route($portalPrefix . 'produk.index') }}" method="GET" class="relative w-full">
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-[19px]">search</span>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari produk Anda..."
                            class="w-full pl-10 pr-4 py-2 bg-surface-container-low border border-outline-variant/60 rounded-full text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-outline" />
                    </form>
                </div>

                <!-- Right: Actions -->
                <div class="flex items-center gap-2.5">
                    <!-- Profile Quick Button / Trigger Modal -->
                    <button type="button" onclick="openProfilModal()" title="Edit Profil Usaha"
                        class="flex items-center gap-2 p-1 pl-2.5 rounded-full hover:bg-surface-container-low transition-colors border border-outline-variant/40">
                        <span class="text-xs font-bold text-on-surface hidden lg:inline max-w-[120px] truncate">
                            {{ $umkm->nama_usaha ?? 'Profil' }}
                        </span>
                        <div class="w-8 h-8 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center overflow-hidden border border-primary-fixed">
                            <img src="{{ \App\Helpers\FotoHelper::umkm($umkm->foto ?? null) }}" alt="{{ $umkm->nama_usaha ?? '' }}" class="w-full h-full object-cover" />
                        </div>
                    </button>
                </div>
            </div>
        </header>

        <!-- Flash Messages -->
        <div class="max-w-container-max mx-auto w-full px-margin-mobile md:px-gutter pt-4">
            @if (session('success'))
                <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl px-4 py-3 text-sm shadow-sm">
                    <span class="material-symbols-outlined text-[20px] text-emerald-600 shrink-0">check_circle</span>
                    <span class="flex-1 font-medium">{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 transition-colors">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 rounded-xl px-4 py-3 text-sm shadow-sm">
                    <span class="material-symbols-outlined text-[20px] text-red-600 shrink-0">error</span>
                    <span class="flex-1 font-medium">{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-900 transition-colors">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>
            @endif

            @if (session('info'))
                <div class="flex items-center gap-3 bg-blue-50 border border-blue-200 text-blue-800 rounded-xl px-4 py-3 text-sm shadow-sm">
                    <span class="material-symbols-outlined text-[20px] text-blue-600 shrink-0">info</span>
                    <span class="flex-1 font-medium">{{ session('info') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-blue-600 hover:text-blue-900 transition-colors">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>
            @endif
        </div>

        <!-- Unverified Account Persistent Warning Banner -->
        @if(isset($umkm) && $umkm->status_verifikasi !== 'terverifikasi')
            <div class="max-w-container-max mx-auto w-full px-margin-mobile md:px-gutter pt-3">
                <div class="bg-gradient-to-r from-amber-500/15 via-yellow-500/10 to-amber-500/15 border border-amber-300/80 text-amber-950 rounded-2xl p-4 sm:p-5 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3.5">
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-sm mt-0.5 sm:mt-0">
                            <span class="material-symbols-outlined text-[24px]">pending_actions</span>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h4 class="font-bold text-sm sm:text-base text-amber-900">Akun UMKM Belum Terverifikasi</h4>
                                <span class="bg-amber-100 text-amber-800 text-[10px] font-extrabold px-2 py-0.5 rounded-md border border-amber-300">Akses Terbatas</span>
                            </div>
                            <p class="text-xs text-amber-800/90 mt-1 leading-relaxed">
                                Pendaftaran akun Anda sedang dalam proses verifikasi oleh Admin DISKOPERINDAG Lombok Utara. Selama belum terverifikasi, <strong>display toko publik</strong> dan <strong>produk di marketplace</strong> belum dapat diakses oleh publik. Anda tetap dapat melengkapi data profil dan menyiapkan produk usaha Anda.
                            </p>
                        </div>
                    </div>
                    <div class="shrink-0 self-end sm:self-center">
                        <button type="button" onclick="openProfilModal()" class="bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold px-3.5 py-2 rounded-xl transition shadow-sm flex items-center gap-1.5 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[16px]">edit_document</span>
                            Cek Data Usaha
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <!-- Fixed Toolbar (optional per-page, does not scroll) -->
        @hasSection('toolbar')
        <div class="shrink-0 px-margin-mobile md:px-gutter max-w-container-max mx-auto w-full pt-4 md:pt-6 pb-2">
            @yield('toolbar')
        </div>
        @endif

        <!-- Scrollable Content Area -->
        <div class="flex-1 overflow-y-auto overflow-x-hidden">
            <!-- Dynamic Main Content Area -->
            <main class="px-margin-mobile md:px-gutter py-4 md:py-6 max-w-container-max mx-auto w-full flex flex-col gap-gutter">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="border-t border-outline-variant/30 py-4 px-margin-mobile md:px-gutter text-center text-xs text-on-surface-variant/70">
                &copy; {{ date('Y') }} Dinas Koperasi, Usaha Kecil Menengah, Perindustrian dan Perdagangan Kab. Lombok Utara.
            </footer>
        </div>
    </div>

    <!-- Modal Edit Profil UMKM -->
    @if(isset($umkm))
    <div id="profilModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm hidden overflow-y-auto">
        <div class="bg-surface-container-lowest rounded-2xl w-full max-w-2xl shadow-2xl border border-outline-variant/30 overflow-hidden my-8 animate-in fade-in zoom-in-95 duration-200">
            <div class="px-6 py-4 bg-primary text-on-primary flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-[22px] text-primary-fixed">edit_note</span>
                    <h3 class="font-bold text-base text-white">Edit Profil Usaha</h3>
                </div>
                <button type="button" onclick="closeProfilModal()" class="text-white/70 hover:text-white p-1 rounded-lg">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>
            
            <form action="{{ route($portalPrefix . 'profil.update') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 max-h-[75vh] overflow-y-auto custom-scrollbar">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 {{ $isOffTaker ? '' : 'sm:grid-cols-2' }} gap-4">
                    @if(!$isOffTaker)
                        <div>
                            <label class="block text-xs font-bold text-on-surface mb-1">Nama Usaha <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_usaha" value="{{ old('nama_usaha', $umkm->nama_usaha) }}" required
                                class="w-full px-3.5 py-2 text-sm bg-surface rounded-xl border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none" />
                        </div>
                    @endif
                    <div>
                        <label class="block text-xs font-bold text-on-surface mb-1">{{ $isOffTaker ? 'Nama Off-taker' : 'Nama Pemilik' }} <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_pemilik" value="{{ old('nama_pemilik', $umkm->nama_pemilik) }}" required
                            class="w-full px-3.5 py-2 text-sm bg-surface rounded-xl border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none" />
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-on-surface mb-1">Nomor HP / WhatsApp <span class="text-red-500">*</span></label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $umkm->no_hp) }}" required placeholder="Contoh: 08123456789"
                            class="w-full px-3.5 py-2 text-sm bg-surface rounded-xl border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-on-surface mb-1">Kecamatan <span class="text-red-500">*</span></label>
                        <select name="kecamatan" required
                            class="w-full px-3.5 py-2.5 text-sm bg-surface rounded-xl border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none cursor-pointer">
                            @foreach(['Tanjung', 'Gangga', 'Kayangan', 'Bayan', 'Pemenang'] as $kec)
                                <option value="{{ $kec }}" {{ old('kecamatan', $umkm->kecamatan) == $kec ? 'selected' : '' }}>{{ $kec }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 {{ $isOffTaker ? '' : 'sm:grid-cols-2' }} gap-4">
                    @if($isOffTaker)
                        <input type="hidden" name="sektor_usaha" value="{{ $umkm->sektor_usaha ?: 'Lainnya' }}">
                    @else
                        <div>
                            <label class="block text-xs font-bold text-on-surface mb-1">Sektor Usaha <span class="text-red-500">*</span></label>
                            <select name="sektor_usaha" required
                                class="w-full px-3.5 py-2.5 text-sm bg-surface rounded-xl border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none cursor-pointer">
                                @foreach(['Kuliner', 'Kerajinan', 'Tenun', 'Perikanan', 'Pertanian', 'Peternakan', 'Mutiara', 'Pariwisata', 'Lainnya'] as $sektor)
                                    <option value="{{ $sektor }}" {{ old('sektor_usaha', $umkm->sektor_usaha) == $sektor ? 'selected' : '' }}>{{ $sektor }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div>
                        <label class="block text-xs font-bold text-on-surface mb-1">Logo / Foto Profil Usaha</label>
                        <input type="file" name="foto" accept="image/*"
                            class="w-full text-xs text-on-surface-variant file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-secondary-container file:text-on-secondary-container hover:file:bg-secondary-fixed-dim cursor-pointer" />
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-on-surface mb-1">Alamat Lengkap Usaha <span class="text-red-500">*</span></label>
                    <textarea name="alamat" rows="2" required
                        class="w-full px-3.5 py-2 text-sm bg-surface rounded-xl border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none">{{ old('alamat', $umkm->alamat) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-on-surface mb-1">Link Lokasi / Google Maps (Opsional)</label>
                        <input type="text" name="lokasi_map" value="{{ old('lokasi_map', $umkm->lokasi_map) }}" placeholder="https://maps.google.com/..."
                            class="w-full px-3.5 py-2 text-sm bg-surface rounded-xl border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-on-surface mb-1">Tambah Foto-foto Usaha (Opsional)</label>
                        <input type="file" name="foto_usahas[]" accept="image/*" multiple
                            class="w-full text-xs text-on-surface-variant file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-secondary-container file:text-on-secondary-container hover:file:bg-secondary-fixed-dim cursor-pointer" />
                    </div>
                </div>

                <!-- Kontak Digital / Media Sosial -->
                <div class="pt-2 border-t border-outline-variant/30">
                    <p class="text-xs font-bold text-primary mb-3 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">share</span>
                        Media Sosial &amp; Website Usaha (Opsional)
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] text-on-surface-variant mb-1">Instagram (Username/URL)</label>
                            <input type="text" name="medsos_instagram" value="{{ old('medsos_instagram', $umkm->medsos_instagram) }}" placeholder="@nama_usaha"
                                class="w-full px-3 py-1.5 text-xs bg-surface rounded-lg border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none" />
                        </div>
                        <div>
                            <label class="block text-[11px] text-on-surface-variant mb-1">Facebook (Akun/Halaman)</label>
                            <input type="text" name="medsos_facebook" value="{{ old('medsos_facebook', $umkm->medsos_facebook) }}" placeholder="facebook.com/..."
                                class="w-full px-3 py-1.5 text-xs bg-surface rounded-lg border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none" />
                        </div>
                        <div>
                            <label class="block text-[11px] text-on-surface-variant mb-1">Website Resmi</label>
                            <input type="url" name="website" value="{{ old('website', $umkm->website) }}" placeholder="https://..."
                                class="w-full px-3 py-1.5 text-xs bg-surface rounded-lg border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none" />
                        </div>
                        <div>
                            <label class="block text-[11px] text-on-surface-variant mb-1">Media Sosial Lainnya</label>
                            <input type="text" name="medsos_lainnya" value="{{ old('medsos_lainnya', $umkm->medsos_lainnya) }}" placeholder="TikTok / Linktree / dll"
                                class="w-full px-3 py-1.5 text-xs bg-surface rounded-lg border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none" />
                        </div>
                    </div>
                </div>

                <div class="pt-4 flex items-center justify-end gap-3 border-t border-outline-variant/30">
                    <button type="button" onclick="closeProfilModal()" class="px-4 py-2 text-sm font-semibold text-on-surface-variant hover:bg-surface-container rounded-xl transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 text-sm font-bold text-white bg-primary hover:bg-primary-container rounded-xl shadow transition-colors">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Modal Bantuan & Konsultasi -->
    <div id="bantuanModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm hidden animate-in fade-in duration-200">
        <div class="bg-surface-container-lowest rounded-2xl w-full max-w-md shadow-2xl border border-outline-variant/30 overflow-hidden">
            <div class="p-6 bg-tertiary-container text-on-tertiary-container relative overflow-hidden">
                <span class="material-symbols-outlined absolute -bottom-4 -right-4 text-[110px] opacity-10">support_agent</span>
                <h3 class="font-bold text-lg text-white mb-1">Pusat Layanan UMKM KLU</h3>
                <p class="text-xs text-white/80">Dinas Koperasi, UKM, Perindustrian &amp; Perdagangan Kab. Lombok Utara</p>
            </div>
            <div class="p-6 space-y-4">
                <div class="flex items-start gap-3 p-3 bg-surface-container-low rounded-xl border border-outline-variant/30">
                    <span class="material-symbols-outlined text-primary text-[22px] mt-0.5">location_on</span>
                    <div class="text-xs">
                        <strong class="text-on-surface block mb-0.5">Alamat Kantor:</strong>
                        <p class="text-on-surface-variant">Kompleks Perkantoran Pemerintah Kab. Lombok Utara, Jl. Raya Tanjung - Bayan</p>
                    </div>
                </div>
                <div class="flex items-start gap-3 p-3 bg-surface-container-low rounded-xl border border-outline-variant/30">
                    <span class="material-symbols-outlined text-emerald-700 text-[22px] mt-0.5">chat</span>
                    <div class="text-xs flex-1">
                        <strong class="text-on-surface block mb-0.5">Konsultasi Pendamping UMKM:</strong>
                        <p class="text-on-surface-variant mb-2">Hubungi pendamping UMKM untuk fasilitasi sertifikasi halal, NIB, dan promosi.</p>
                        <a href="https://wa.me/{{ $adminWa }}?text=Halo%20Diskoperindag%20KLU,%20saya%20pemilik%20UMKM%20{{ urlencode($umkm->nama_usaha ?? '') }}%20ingin%20konsultasi%20pengembangan%20usaha." target="_blank"
                            class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-3 py-1.5 rounded-lg text-xs transition-colors shadow-sm">
                            <span class="material-symbols-outlined text-[16px]">send</span>
                            Chat WhatsApp Pendamping
                        </a>
                    </div>
                </div>
                <div class="pt-2 flex justify-end">
                    <button type="button" onclick="closeBantuanModal()" class="px-4 py-2 text-xs font-bold text-on-surface-variant hover:bg-surface-container rounded-xl transition-colors">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('sidebarNav');
            const backdrop = document.getElementById('mobileDrawerBackdrop');
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
                setTimeout(() => backdrop.classList.remove('opacity-0'), 10);
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('opacity-0');
                setTimeout(() => backdrop.classList.add('hidden'), 300);
            }
        }

        function openProfilModal() {
            const modal = document.getElementById('profilModal');
            if (modal) modal.classList.remove('hidden');
        }

        function closeProfilModal() {
            const modal = document.getElementById('profilModal');
            if (modal) modal.classList.add('hidden');
        }

        function openBantuanModal() {
            document.getElementById('bantuanModal').classList.remove('hidden');
        }

        function closeBantuanModal() {
            document.getElementById('bantuanModal').classList.add('hidden');
        }

        // Notifikasi Bell
        function toggleNotifMenu(event) {
            event.stopPropagation();
            var notifMenu = document.getElementById('notif-menu');
            if (notifMenu) notifMenu.classList.toggle('hidden');
        }

        document.addEventListener('click', function (e) {
            var notifMenu = document.getElementById('notif-menu');
            if (notifMenu && !notifMenu.classList.contains('hidden') && !e.target.closest('.notif-dropdown')) {
                notifMenu.classList.add('hidden');
            }
        });

        function markRead(id) {
            fetch('/siap-umkm/umkm/notifikasi/' + id + '/baca', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            });
        }

        function markAllRead() {
            fetch('/siap-umkm/umkm/notifikasi/baca-semua', {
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
    </script>
    @stack('scripts')
</body>

</html>
