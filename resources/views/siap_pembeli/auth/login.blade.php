<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Masuk Pembeli / Pelaku Usaha - SIAP UMKM KLU</title>
    <link rel="icon" type="image/png" href="{{ asset('upload/image/klu-1699326413.png') }}" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet" />
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col">
    <header class="bg-[#003820] text-white shadow-md">
        <div class="max-w-4xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('marketplace.index') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('Logo.png') }}" alt="Logo KLU" class="w-9 h-9 object-contain" />
                <div>
                    <div class="font-bold text-sm">SIAP UMKM KLU</div>
                    <div class="text-[10px] text-emerald-200">Portal Pembeli &amp; Pelaku Usaha</div>
                </div>
            </a>
            <a href="{{ route('marketplace.index') }}" class="text-xs font-semibold text-white/80 hover:text-white flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span> Katalog Produk
            </a>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center p-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-lg border border-slate-200 p-6 sm:p-8 space-y-5">
            <div class="text-center space-y-1">
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-800 mx-auto flex items-center justify-center mb-2">
                    <span class="material-symbols-outlined text-[26px]">shopping_bag</span>
                </div>
                <h1 class="text-xl font-extrabold text-slate-900">Masuk Pembeli / Mitra Usaha</h1>
                <p class="text-xs text-slate-500">Untuk Restoran, Hotel, Villa, Kafe, dan Pembeli bahan baku di Gili Trawangan &amp; Lombok Utara.</p>
            </div>

            @if(session('info'))
                <div class="bg-blue-50 border border-blue-200 text-blue-800 rounded-xl p-3 text-xs">{{ session('info') }}</div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-3 text-xs">
                    @foreach($errors->all() as $err)
                        <div>{{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <a href="{{ route('pembeli.google') }}"
                class="w-full bg-white hover:bg-slate-50 text-slate-800 font-bold py-2.5 px-4 rounded-xl text-sm border border-slate-300 shadow-sm flex items-center justify-center gap-2.5 transition">
                <svg class="w-5 h-5" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/>
                    <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
                    <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
                </svg>
                <span>Masuk dengan Google (1 Klik)</span>
            </a>

            <div class="relative flex items-center py-1">
                <div class="flex-grow border-t border-slate-200"></div>
                <span class="shrink mx-3 text-[11px] font-semibold text-slate-400 uppercase">atau masuk manual</span>
                <div class="flex-grow border-t border-slate-200"></div>
            </div>

            <form action="{{ route('pembeli.login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email atau No. WhatsApp</label>
                    <input type="text" name="login" value="{{ old('login') }}" required autofocus placeholder="email@usaha.com atau 08..."
                        class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:border-emerald-700 focus:ring-emerald-700" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Password</label>
                    <input type="password" name="password" required placeholder="••••••••"
                        class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:border-emerald-700 focus:ring-emerald-700" />
                </div>
                <button type="submit" class="w-full bg-[#0f5132] hover:bg-[#003820] text-white font-bold py-2.5 rounded-xl text-sm transition shadow-sm">
                    Masuk &amp; Mulai Pesan
                </button>
            </form>

            <div class="pt-4 border-t border-slate-100 text-center space-y-2 text-xs">
                <p class="text-slate-600">
                    Belum punya akun pembeli?
                    <a href="{{ route('pembeli.daftar') }}" class="font-bold text-emerald-700 hover:underline">Daftar Gratis Sekarang</a>
                </p>
                <p class="text-slate-400">
                    <a href="{{ route('umkm.login') }}" class="font-semibold text-slate-600 hover:underline">Portal UMKM</a>
                    &bull;
                    <a href="{{ route('offtaker.login') }}" class="font-semibold text-slate-600 hover:underline">Portal Off-taker</a>
                </p>
            </div>
        </div>
    </main>
</body>
</html>
