@php
    $pembeliNav = $pembeli ?? \App\Models\Siap_Pembeli::find(session('pembeli_id'));
    $pesananDisetujuiBadge = $pembeliNav ? $pembeliNav->pesanans()->where('status', 'disetujui')->count() : 0;
    $cartCount = collect(session('siap_cart', []))->sum('jumlah');
@endphp
<!DOCTYPE html>
<html class="light" lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>@yield('title', 'Portal Pembeli - SIAP UMKM KLU')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('upload/image/klu-1699326413.png') }}" />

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
        .material-symbols-outlined.filled { font-variation-settings: 'FILL' 1; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "primary": "#003527",
                        "primary-container": "#064e3b",
                        "primary-fixed": "#b0f0d6",
                        "primary-fixed-dim": "#95d3ba",
                        "on-primary": "#ffffff",
                        "secondary": "#416656",
                        "secondary-container": "#c3ecd7",
                        "on-secondary-container": "#1b4d3e",
                        "surface": "#f8f9ff",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#eff4ff",
                        "surface-container": "#e5eeff",
                        "on-surface": "#0b1c30",
                        "on-surface-variant": "#404944",
                        "outline": "#707974",
                        "outline-variant": "#bfc9c3",
                        "background": "#f8f9ff",
                        "on-background": "#0b1c30",
                        "error": "#ba1a1a"
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-background text-on-background min-h-screen flex antialiased overflow-x-hidden">
    <div id="mobileDrawerBackdrop" onclick="toggleMobileSidebar()" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden"></div>

    <!-- Sidebar -->
    <aside id="sidebarNav"
        class="fixed left-0 top-0 h-full w-[270px] bg-primary text-on-primary flex flex-col p-5 gap-4 shadow-xl z-50 transition-transform duration-300 -translate-x-full md:translate-x-0">
        <div class="flex items-center gap-3 pb-3 border-b border-white/15">
            <div class="w-11 h-11 rounded-xl bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0 font-extrabold text-lg">
                <span class="material-symbols-outlined text-[24px]">storefront</span>
            </div>
            <div class="min-w-0 flex-1">
                <h1 class="font-bold text-sm text-white truncate">{{ $pembeliNav->nama_usaha ?? 'Portal Pembeli' }}</h1>
                <p class="text-[11px] text-primary-fixed-dim truncate">{{ $pembeliNav->jenis_usaha ?? 'Pelaku Usaha' }} &bull; {{ $pembeliNav->nama_pic ?? '' }}</p>
            </div>
            <button onclick="toggleMobileSidebar()" class="md:hidden text-white/70 hover:text-white p-1">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <nav class="flex-1 flex flex-col gap-1.5">
            <a href="{{ route('pembeli.dashboard') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('pembeli.dashboard') ? 'bg-secondary-container text-on-secondary-container font-bold' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
                <span class="material-symbols-outlined text-[20px]">dashboard</span>
                <span>Overview</span>
            </a>

            <a href="{{ route('pembeli.pesanan.index') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('pembeli.pesanan.*') ? 'bg-secondary-container text-on-secondary-container font-bold' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
                <span class="material-symbols-outlined text-[20px]">receipt_long</span>
                <span class="flex-1 flex items-center justify-between">
                    <span>Pesanan Saya</span>
                    @if($pesananDisetujuiBadge > 0)
                        <span class="text-[10px] font-extrabold px-2 py-0.5 rounded-full bg-emerald-400 text-emerald-950">{{ $pesananDisetujuiBadge }} ACC</span>
                    @endif
                </span>
            </a>

            <a href="{{ route('cart.index') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('cart.*') ? 'bg-secondary-container text-on-secondary-container font-bold' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
                <span class="material-symbols-outlined text-[20px]">shopping_cart</span>
                <span class="flex-1 flex items-center justify-between">
                    <span>Keranjang Belanja</span>
                    @if($cartCount > 0)
                        <span class="text-[10px] font-extrabold px-2 py-0.5 rounded-full bg-amber-400 text-amber-950">{{ $cartCount }}</span>
                    @endif
                </span>
            </a>

            <a href="{{ route('marketplace.index') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-white/80 hover:text-white hover:bg-white/10 transition">
                <span class="material-symbols-outlined text-[20px]">store</span>
                <span>Belanja di Katalog</span>
            </a>
        </nav>

        <div class="pt-3 border-t border-white/15 space-y-1">
            <button type="button" onclick="openProfilPembeliModal()"
                class="w-full flex items-center gap-3 px-3.5 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-xl text-sm text-left transition">
                <span class="material-symbols-outlined text-[19px]">manage_accounts</span>
                <span>Profil Usaha Saya</span>
            </button>
            <form action="{{ route('pembeli.logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-3 px-3.5 py-2 text-red-300 hover:text-red-200 hover:bg-red-500/20 rounded-xl text-sm text-left transition">
                    <span class="material-symbols-outlined text-[19px]">logout</span>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Area -->
    <div class="flex-1 md:ml-[270px] min-h-screen flex flex-col w-full">
        <header class="bg-surface/90 backdrop-blur-md border-b border-outline-variant/40 px-4 md:px-8 py-3 sticky top-0 z-30">
            <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <button onclick="toggleMobileSidebar()" class="md:hidden p-1.5 rounded-lg hover:bg-surface-container-low">
                        <span class="material-symbols-outlined text-[24px]">menu</span>
                    </button>
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('Logo.png') }}" alt="Logo KLU" class="w-7 h-7 object-contain" />
                        <span class="font-extrabold text-base text-primary">SIAP UMKM</span>
                        <span class="hidden sm:inline text-xs text-on-surface-variant font-medium">| Portal Pembeli / Pelaku Usaha</span>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('marketplace.index') }}" class="inline-flex items-center gap-1.5 bg-primary hover:bg-primary-container text-white text-xs font-bold px-3.5 py-2 rounded-xl transition">
                        <span class="material-symbols-outlined text-[16px]">add_shopping_cart</span>
                        Belanja Bahan Baku
                    </a>
                </div>
            </div>
        </header>

        <div class="max-w-7xl mx-auto w-full px-4 md:px-8 pt-4">
            @if (session('success'))
                <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl px-4 py-3 text-sm shadow-sm">
                    <span class="material-symbols-outlined text-[20px] text-emerald-600">check_circle</span>
                    <span class="flex-1 font-medium">{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 rounded-xl px-4 py-3 text-sm shadow-sm">
                    <span class="material-symbols-outlined text-[20px] text-red-600">error</span>
                    <span class="flex-1 font-medium">{{ session('error') }}</span>
                </div>
            @endif
        </div>

        <main class="flex-1 max-w-7xl mx-auto w-full px-4 md:px-8 py-6 space-y-6">
            @yield('content')
        </main>
    </div>

    <!-- Modal Edit Profil Pembeli -->
    @if($pembeliNav)
    <div id="profilPembeliModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm hidden">
        <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden">
            <div class="px-5 py-4 bg-primary text-white flex items-center justify-between">
                <h3 class="font-bold text-sm">Edit Profil Usaha Pembeli</h3>
                <button type="button" onclick="closeProfilPembeliModal()" class="text-white/80 hover:text-white">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>
            <form action="{{ route('pembeli.profil.update') }}" method="POST" class="p-5 space-y-3">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold mb-1">Nama Usaha / Hotel / Resto *</label>
                        <input type="text" name="nama_usaha" value="{{ $pembeliNav->nama_usaha }}" required class="w-full px-3 py-2 text-xs rounded-xl border border-outline-variant" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Jenis Usaha *</label>
                        <select name="jenis_usaha" required class="w-full px-3 py-2 text-xs rounded-xl border border-outline-variant">
                            @foreach(['Restoran', 'Hotel', 'Villa / Resort', 'Kafe', 'Catering', 'Toko / Retail', 'Lainnya'] as $j)
                                <option value="{{ $j }}" {{ $pembeliNav->jenis_usaha === $j ? 'selected' : '' }}>{{ $j }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold mb-1">Nama PIC / Pemesan *</label>
                        <input type="text" name="nama_pic" value="{{ $pembeliNav->nama_pic }}" required class="w-full px-3 py-2 text-xs rounded-xl border border-outline-variant" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">No. HP / WhatsApp *</label>
                        <input type="text" name="no_hp" value="{{ $pembeliNav->no_hp }}" required class="w-full px-3 py-2 text-xs rounded-xl border border-outline-variant" />
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Kecamatan / Wilayah *</label>
                    <input type="text" name="kecamatan" value="{{ $pembeliNav->kecamatan }}" required class="w-full px-3 py-2 text-xs rounded-xl border border-outline-variant" />
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Alamat Lengkap Pengantaran *</label>
                    <textarea name="alamat" rows="2" required class="w-full px-3 py-2 text-xs rounded-xl border border-outline-variant">{{ $pembeliNav->alamat }}</textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeProfilPembeliModal()" class="px-4 py-2 text-xs font-semibold rounded-xl hover:bg-gray-100">Batal</button>
                    <button type="submit" class="px-4 py-2 text-xs font-bold bg-primary text-white rounded-xl">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <script>
        function toggleMobileSidebar() {
            const sb = document.getElementById('sidebarNav');
            const bd = document.getElementById('mobileDrawerBackdrop');
            sb.classList.toggle('-translate-x-full');
            bd.classList.toggle('hidden');
        }
        function openProfilPembeliModal() {
            document.getElementById('profilPembeliModal')?.classList.remove('hidden');
        }
        function closeProfilPembeliModal() {
            document.getElementById('profilPembeliModal')?.classList.add('hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>
