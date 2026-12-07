<!DOCTYPE html>
<html lang="id" prefix="og: https://ogp.me/ns# product: https://ogp.me/ns/product#">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>@yield('title', 'SIAP UMKM Lombok Utara')</title>

    <meta name="robots" content="index, follow, max-image-preview:large" />
    <meta name="author" content="Dinas Koperasi, UKM, Perindustrian dan Perdagangan Kab. Lombok Utara" />
    
    @hasSection('meta')
        @yield('meta')
    @else
        <meta name="description" content="SIAP UMKM Dinas Koperasi, UKM, Perindustrian dan Perdagangan Kabupaten Lombok Utara. Temukan dan pesan aneka produk unggulan UMKM lokal." />
        <meta property="og:title" content="SIAP UMKM - Pelayanan & Produk Lokal Lombok Utara" />
        <meta property="og:description" content="Katalog produk dan pelayanan resmi binaan Diskoperindag Kab. Lombok Utara. Belanja langsung ke pengrajin & produsen lokal." />
        <meta property="og:type" content="website" />
        <meta property="og:url" content="{{ url()->current() }}" />
        <meta property="og:image" content="{{ asset('Logo.png') }}" />
        <meta name="twitter:card" content="summary_large_image" />
    @endif

    <link rel="canonical" href="@yield('canonical_url', url()->current())" />
    <link rel="icon" type="image/png" href="{{ asset('upload/image/klu-1699326413.png') }}" />

    <!-- Google Fonts Preconnect & CDN -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

    <!-- Tailwind CSS (CDN for Development) -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <!-- Material Symbols & Custom Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    @yield('schema')

    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "primary": "#0f5132",
                        "primary-dark": "#003820",
                        "primary-container": "#0f5132",
                        "on-primary": "#ffffff",
                        "accent": "#EE4D2D",
                        "accent-dark": "#d43f1f",
                        "on-surface": "#191c1d",
                        "on-surface-variant": "#404942",
                        "surface": "#f8f9fa",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#f3f4f5",
                        "surface-container": "#edeeef",
                        "surface-container-high": "#e7e8e9",
                        "surface-variant": "#e1e3e4",
                        "outline-variant": "#c0c9c0",
                        "outline": "#707971",
                        "secondary": "#006e25",
                        "secondary-container": "#80f98b",
                        "error": "#ba1a1a"
                    },
                    fontFamily: {
                        "sans": ["Inter"],
                        "headline": ["Plus Jakarta Sans"]
                    }
                }
            }
        }
    </script>
    <style>
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        @keyframes toast-masuk {
            from { opacity: 0; transform: translateX(120%); }
            to { opacity: 1; transform: translateX(0); }
        }
        .toast-masuk { animation: toast-masuk 0.45s cubic-bezier(0.21, 1.02, 0.73, 1) forwards; }
    </style>
</head>

<body class="bg-surface text-on-surface font-sans min-h-screen flex flex-col">

    <!-- ===== Header ===== -->
    <header class="bg-primary-dark text-white shadow-md sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <!-- Baris atas: logo + search + aksi -->
            <div class="flex items-center gap-4 py-4">
                <a href="{{ route('marketplace.index') }}" class="flex items-center gap-2.5 shrink-0 group">
                    <img alt="Lombok Utara District Emblem" class="w-10 h-10 object-contain group-hover:scale-105 transition-transform" src="{{ asset('Logo.png') }}" />
                    <div class="leading-tight">
                        <div class="flex items-center gap-1.5">
                            <h1 class="font-headline font-extrabold text-base sm:text-lg tracking-tight text-white">SIAP UMKM</h1>
                            <span class="px-1.5 py-0.2 bg-emerald-700/60 border border-emerald-400/30 text-[9px] font-bold text-emerald-200 rounded">KLU</span>
                        </div>
                        <p class="text-[10px] text-emerald-200/90 tracking-wide font-medium">Kabupaten Lombok Utara</p>
                    </div>
                </a>

                <!-- Search -->
                <form action="{{ route('marketplace.index') }}" method="GET" class="relative flex-1 max-w-xl hidden sm:block">
                    @if(request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-white/60 text-[20px] pointer-events-none">search</span>
                    <input name="search" value="{{ request('search') }}" type="search" placeholder="Cari produk di SIAP UMKM Lombok Utara..."
                        class="w-full pl-11 pr-24 py-2.5 bg-white/10 border border-white/20 rounded-full text-sm placeholder:text-white/50 focus:outline-none focus:bg-white focus:text-on-surface focus:ring-2 focus:ring-accent transition-all" />
                    <button type="submit" class="absolute right-1.5 top-1/2 -translate-y-1/2 bg-accent hover:bg-accent-dark text-white text-sm font-semibold px-5 py-1.5 rounded-full transition-colors">
                        Cari
                    </button>
                </form>

                @php
                    $cartCount = collect(session('siap_cart', []))->sum('jumlah');
                @endphp
                <div class="ml-auto sm:ml-0 flex items-center gap-2 shrink-0">
                    <a href="{{ route('cart.index') }}" title="Keranjang Belanja"
                        class="relative inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white transition-colors">
                        <span class="material-symbols-outlined text-[20px]">shopping_cart</span>
                        @if($cartCount > 0)
                            <span class="absolute -top-1 -right-1 bg-accent text-white text-[10px] font-extrabold min-w-[18px] h-[18px] px-1 rounded-full flex items-center justify-center shadow">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    @if(session('pembeli_id'))
                        <a href="{{ route('pembeli.dashboard') }}"
                            class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-white bg-emerald-700 hover:bg-emerald-600 px-3.5 sm:px-4 py-2 rounded-full transition-colors shadow-sm">
                            <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                            <span class="hidden md:inline">Pesanan Saya</span>
                        </a>
                    @elseif(session('umkm_id'))
                        <a href="{{ session('umkm_role') === 'off-taker' ? route('offtaker.dashboard') : route('umkm.dashboard') }}"
                            class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-white bg-emerald-700 hover:bg-emerald-600 px-3.5 sm:px-4 py-2 rounded-full transition-colors shadow-sm">
                            <span class="material-symbols-outlined text-[18px]">dashboard</span>
                            <span class="hidden md:inline">Portal Usaha</span>
                        </a>
                    @else
                        <a href="{{ route('pembeli.login') }}"
                            class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-white border border-white/30 hover:bg-white/10 px-3.5 py-2 rounded-full transition-colors">
                            <span class="material-symbols-outlined text-[18px]">login</span>
                            <span class="hidden md:inline">Masuk Pembeli</span>
                            <span class="md:hidden">Masuk</span>
                        </a>
                        <a href="{{ route('pembeli.daftar') }}"
                            class="hidden sm:inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-white bg-accent hover:bg-accent-dark px-3.5 py-2 rounded-full transition-colors shadow-sm">
                            <span class="material-symbols-outlined text-[18px]">person_add</span>
                            <span>Daftar Pembeli</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Search mobile -->
            <form action="{{ route('marketplace.index') }}" method="GET" class="relative pb-4 sm:hidden">
                @if(request('kategori'))
                    <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                @endif
                <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-white/60 text-[20px] pointer-events-none">search</span>
                <input name="search" value="{{ request('search') }}" type="search" placeholder="Cari produk di SIAP UMKM..."
                    class="w-full pl-11 pr-4 py-2.5 bg-white/10 border border-white/20 rounded-full text-sm placeholder:text-white/50 focus:outline-none focus:bg-white focus:text-on-surface focus:ring-2 focus:ring-accent transition-all" />
            </form>
        </div>

        <!-- Baris kategori -->
        <div class="bg-primary/90 border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 flex items-center gap-2 overflow-x-auto py-2.5 scrollbar-hide">
                <a href="{{ route('marketplace.index', request('search') ? ['search' => request('search')] : []) }}"
                    class="shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-colors {{ !request('kategori') ? 'bg-accent text-white' : 'bg-white/10 text-white/90 hover:bg-white/20' }}">
                    Semua Produk
                </a>
                @foreach(['Kuliner', 'Kerajinan', 'Tenun', 'Perikanan', 'Pertanian', 'Mutiara', 'Pariwisata', 'Lainnya'] as $kat)
                    <a href="{{ route('marketplace.kategori', array_merge(['kategori' => $kat], request('search') ? ['search' => request('search')] : [])) }}"
                        class="shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-colors {{ request('kategori') === $kat ? 'bg-accent text-white' : 'bg-white/10 text-white/90 hover:bg-white/20' }}">
                        {{ $kat }}
                    </a>
                @endforeach
            </div>
        </div>
    </header>

    <!-- ===== Konten ===== -->
    <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8">
        @yield('content')
    </main>

    <!-- ===== Footer ===== -->
    <footer class="bg-primary-dark text-white mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="flex items-center gap-2.5 mb-3">
                    <img alt="Lombok Utara District Emblem" class="w-9 h-9 object-contain" src="{{ asset('Logo.png') }}" />
                    <div class="leading-tight">
                        <h3 class="font-headline font-bold text-sm">SIAP UMKM KLU</h3>
                        <p class="text-[10px] text-emerald-200/80">Kabupaten Lombok Utara</p>
                    </div>
                </div>
                <p class="text-xs text-white/70 leading-relaxed"><strong>SIAP UMKM</strong> &mdash; Platform resmi pelayanan, fasilitasi, dan promosi produk UMKM binaan Dinas Koperasi, UKM, Perindustrian dan Perdagangan Kabupaten Lombok Utara.</p>
            </div>
            <div>
                <h4 class="font-headline font-bold text-sm mb-3">Kategori Produk</h4>
                <div class="flex flex-wrap gap-2">
                    @foreach(['Kuliner', 'Kerajinan', 'Tenun', 'Perikanan', 'Pertanian', 'Mutiara', 'Pariwisata', 'Lainnya'] as $kat)
                        <a href="{{ route('marketplace.kategori', $kat) }}" class="text-xs text-white/70 hover:text-accent transition-colors">{{ $kat }}</a>
                    @endforeach
                </div>
            </div>
            <div>
                <h4 class="font-headline font-bold text-sm mb-3">Kontak Layanan</h4>
                <p class="text-xs text-white/70 leading-relaxed">Dinas Koperasi, UKM, Perindustrian & Perdagangan<br />Kabupaten Lombok Utara, Nusa Tenggara Barat</p>
            </div>
        </div>
        <div class="border-t border-white/10 py-4 text-center text-[11px] text-white/50 flex flex-col sm:flex-row items-center justify-center gap-2 sm:gap-4">
            <span>&copy; {{ date('Y') }} DISKOPERINDAG Kabupaten Lombok Utara &mdash; SIAP UMKM</span>
            <a href="{{ route('panduan.manual') }}" class="inline-flex items-center gap-1 hover:text-white/80 transition-colors">
                <span class="material-symbols-outlined text-[13px]">menu_book</span>
                Buku Panduan (PDF)
            </a>
        </div>
    </footer>

    {{-- ===== Toast Notifikasi ===== --}}
    @if (session('success'))
    <div id="app-toast" class="toast-masuk fixed top-5 right-5 z-[100] flex items-start gap-3 bg-emerald-600 text-white pl-4 pr-3 py-3.5 rounded-xl shadow-2xl max-w-[calc(100vw-2.5rem)] sm:max-w-sm">
        <span class="material-symbols-outlined text-[22px] shrink-0 mt-0.5">check_circle</span>
        <div class="flex-1 text-sm font-medium leading-snug">{{ session('success') }}</div>
        <button type="button" onclick="tutupToast()" class="text-white/70 hover:text-white transition-colors shrink-0" aria-label="Tutup notifikasi">
            <span class="material-symbols-outlined text-[18px]">close</span>
        </button>
    </div>
    <script>
        (function () {
            var toast = document.getElementById('app-toast');
            if (!toast) return;
            function tutup() {
                toast.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(120%)';
                setTimeout(function () { toast.remove(); }, 350);
            }
            window.tutupToast = tutup;
            setTimeout(tutup, 4500);
        })();
    </script>
    @endif

    @stack('scripts')
</body>
</html>
