<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Masuk Portal Off-taker - SIAP UMKM KLU</title>

    <link rel="icon" type="image/png" href="{{ asset('upload/image/klu-1699326413.png') }}" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet" />

    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "primary": "#0f5132",
                        "primary-dark": "#003820",
                        "on-surface": "#191c1d",
                        "on-surface-variant": "#404942",
                        "surface": "#f8f9fa",
                        "surface-container-lowest": "#ffffff",
                        "surface-variant": "#e1e3e4",
                        "outline-variant": "#c0c9c0"
                    },
                    fontFamily: {
                        "sans": ["Inter"],
                        "headline": ["Plus Jakarta Sans"]
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-surface text-on-surface font-sans min-h-screen flex flex-col">
    <header class="bg-primary-dark text-white shadow-md">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between gap-4">
            <a href="{{ route('marketplace.index') }}" class="flex items-center gap-2.5 shrink-0">
                <img alt="Lombok Utara District Emblem" class="w-10 h-10 object-contain" src="{{ asset('Logo.png') }}" />
                <div class="leading-tight">
                    <h1 class="font-headline font-bold text-[15px] sm:text-base">SIAP UMKM</h1>
                    <p class="text-[10px] text-emerald-200/80 tracking-wide">Portal Off-taker Kab. Lombok Utara</p>
                </div>
            </a>
            <a href="{{ route('marketplace.index') }}" class="inline-flex items-center gap-1.5 text-sm text-white/80 hover:text-white transition-colors shrink-0">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                Katalog Produk
            </a>
        </div>
    </header>

    <main class="flex-1 w-full max-w-4xl mx-auto px-4 sm:px-6 py-6 sm:py-10 flex justify-center">
        <div class="w-full max-w-md">
            @if (session('success'))
                <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl px-5 py-3.5 text-sm shadow-sm mb-6">
                    <span class="material-symbols-outlined text-[20px] text-emerald-600">check_circle</span>
                    <span class="flex-1">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-surface-container-lowest border border-surface-variant rounded-2xl shadow-sm overflow-hidden">
                <div class="bg-gradient-to-br from-slate-900 via-primary-dark to-emerald-800 text-white px-6 sm:px-8 py-7 relative overflow-hidden">
                    <div class="absolute -right-8 -top-8 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
                    <span class="inline-flex items-center gap-1.5 bg-white/15 backdrop-blur px-3 py-1 rounded-full text-[11px] font-semibold tracking-wide mb-3">
                        <span class="material-symbols-outlined text-[14px]">store</span>
                        PORTAL OFF-TAKER
                    </span>
                    <h2 class="font-headline font-bold text-2xl leading-tight">Masuk Akun Off-taker</h2>
                    <p class="text-sm text-white/80 mt-1">Kelola stok barang, kategori produk, dan konfirmasi pesanan masuk.</p>
                </div>

                <div class="p-6 sm:p-8">
                    @if ($errors->any())
                        <div class="mb-5 bg-red-50 text-red-700 p-4 rounded-xl border border-red-200">
                            <div class="font-bold mb-1 flex items-center gap-2">
                                <span class="material-symbols-outlined text-[18px]">error</span>
                                Terjadi Kesalahan!
                            </div>
                            <ul class="list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('offtaker.login.post') }}" method="POST" class="space-y-5">
                        @csrf

                        <div>
                            <label class="block text-sm font-medium text-on-surface mb-1.5">Email atau Username <span class="text-red-500">*</span></label>
                            <input type="text" name="email" value="{{ old('email') }}" required autofocus
                                class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all" placeholder="contoh: offtaker@gmail.com atau username">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-on-surface mb-1.5">Password <span class="text-red-500">*</span></label>
                            <input type="password" name="password" required
                                class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all" placeholder="Password akun Off-taker Anda">
                        </div>

                        <button type="submit" class="w-full px-8 py-2.5 bg-primary hover:bg-primary-dark text-white font-semibold rounded-lg shadow-sm transition text-sm flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">login</span>
                            Masuk ke Portal Off-taker
                        </button>
                    </form>

                    <div class="mt-5 pt-5 border-t border-surface-variant text-center text-xs text-on-surface-variant space-y-1.5">
                        <p>Akun Off-taker dibuat dan dikelola oleh Admin DISKOPERINDAG Lombok Utara.</p>
                        <p>
                            Pelaku UMKM? <a href="{{ route('umkm.login') }}" class="font-semibold text-primary hover:underline">Masuk Portal UMKM</a>
                            &bull;
                            Pembeli? <a href="{{ route('pembeli.login') }}" class="font-semibold text-primary hover:underline">Masuk Pembeli</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-primary-dark text-white mt-12">
        <div class="border-t border-white/10 py-4 text-center text-[11px] text-white/50">
            <span>&copy; {{ date('Y') }} DISKOPERINDAG Kabupaten Lombok Utara &mdash; SIAP UMKM KLU</span>
        </div>
    </footer>
</body>

</html>
