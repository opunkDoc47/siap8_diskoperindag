<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Pendaftaran Usaha - SIAP UMKM KLU</title>

    <link rel="icon" type="image/png" href="{{ asset('upload/image/klu-1699326413.png') }}" />

    <!-- Tailwind CSS (CDN for Development) -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <!-- Material Symbols & Custom Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet" />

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
    </style>
</head>

<body class="bg-surface text-on-surface font-sans min-h-screen flex flex-col">

    {{-- Header sederhana (tanpa produk & pencarian) --}}
    <header class="bg-primary-dark text-white shadow-md">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between gap-4">
            <a href="{{ route('marketplace.index') }}" class="flex items-center gap-2.5 shrink-0">
                <img alt="Lombok Utara District Emblem" class="w-10 h-10 object-contain" src="{{ asset('Logo.png') }}" />
                <div class="leading-tight">
                    <h1 class="font-headline font-bold text-[15px] sm:text-base">SIAP UMKM</h1>
                    <p class="text-[10px] text-emerald-200/80 tracking-wide">Kabupaten Lombok Utara</p>
                </div>
            </a>
            <a href="{{ route('marketplace.index') }}" class="inline-flex items-center gap-1.5 text-sm text-white/80 hover:text-white transition-colors shrink-0">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                Katalog Produk
            </a>
        </div>
    </header>

    <main class="flex-1 w-full max-w-4xl mx-auto px-4 sm:px-6 py-6 sm:py-8">

        {{-- Header --}}
        <div class="bg-gradient-to-br from-primary-dark via-primary to-emerald-700 text-white rounded-2xl px-6 sm:px-10 py-8 sm:py-10 mb-8 relative overflow-hidden">
            <div class="absolute -right-10 -top-10 w-44 h-44 bg-white/10 rounded-full blur-2xl"></div>
            <span class="inline-flex items-center gap-1.5 bg-white/15 backdrop-blur px-3 py-1 rounded-full text-[11px] font-semibold tracking-wide mb-4">
                <span class="material-symbols-outlined text-[14px]">app_registration</span>
                PENDAFTARAN USAHA UMKM
            </span>
            <h2 class="font-headline font-bold text-2xl sm:text-3xl leading-tight mb-3">Daftarkan Usaha Anda di SIAP UMKM Lombok Utara</h2>
            <p class="text-sm text-white/80 max-w-xl leading-relaxed">
                Isi formulir berikut agar usaha dan produk Anda terdaftar resmi serta mendapatkan fasilitasi dan promosi dari Dinas Koperasi, UKM, Perindustrian &amp; Perdagangan Kabupaten Lombok Utara.
            </p>
        </div>

        {{-- Form --}}
        <div class="bg-surface-container-lowest border border-surface-variant rounded-2xl p-5 sm:p-8">
            @if ($errors->any())
                <div class="mb-6 bg-red-50 text-red-700 p-4 rounded-xl border border-red-200">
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

            <form action="{{ route('registrasi.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf

                {{-- Informasi Dasar --}}
                <div>
                    <h3 class="text-sm font-bold text-primary uppercase tracking-wide border-b border-surface-variant pb-2 mb-5 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">badge</span>
                        Informasi Dasar
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-on-surface mb-1.5">Nama Usaha <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_usaha" value="{{ old('nama_usaha') }}" required
                                class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all" placeholder="Contoh: Kopi Gaharu Lombok">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-on-surface mb-1.5">Nama Pemilik <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_pemilik" value="{{ old('nama_pemilik') }}" required
                                class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all" placeholder="Nama lengkap pemilik usaha">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-on-surface mb-1.5">Nomor WhatsApp <span class="text-red-500">*</span></label>
                            <input type="text" name="no_hp" value="{{ old('no_hp') }}" required
                                class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all" placeholder="08xxxxxxxxxx">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-on-surface mb-1.5">Website (Opsional)</label>
                            <input type="url" name="website" value="{{ old('website') }}"
                                class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all" placeholder="https://...">
                        </div>
                    </div>
                </div>

                {{-- Kategori & Lokasi --}}
                <div>
                    <h3 class="text-sm font-bold text-primary uppercase tracking-wide border-b border-surface-variant pb-2 mb-5 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">location_on</span>
                        Kategori & Lokasi
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-on-surface mb-1.5">Kecamatan <span class="text-red-500">*</span></label>
                            <select name="kecamatan" required class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                                <option value="">-- Pilih Kecamatan --</option>
                                @foreach(['Pemenang', 'Tanjung', 'Gangga', 'Kayangan', 'Bayan'] as $kec)
                                    <option value="{{ $kec }}" {{ old('kecamatan') == $kec ? 'selected' : '' }}>{{ $kec }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-on-surface mb-1.5">Sektor Usaha <span class="text-red-500">*</span></label>
                            <select name="sektor_usaha" required class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                                <option value="">-- Pilih Sektor --</option>
                                @foreach(['Kuliner', 'Kerajinan', 'Tenun', 'Perikanan', 'Pertanian', 'Peternakan', 'Mutiara', 'Pariwisata', 'Lainnya'] as $sektor)
                                    <option value="{{ $sektor }}" {{ old('sektor_usaha') == $sektor ? 'selected' : '' }}>{{ $sektor }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-on-surface mb-1.5">Alamat Lengkap <span class="text-red-500">*</span></label>
                            <textarea name="alamat" rows="2" required class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">{{ old('alamat') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Akun Login --}}
                <div>
                    <h3 class="text-sm font-bold text-primary uppercase tracking-wide border-b border-surface-variant pb-2 mb-5 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">lock</span>
                        Akun Login Pelaku UMKM
                    </h3>
                    <p class="text-xs text-on-surface-variant mb-5 -mt-2">Gunakan email aktif, username, dan password untuk masuk dan mengelola usaha Anda di SIAP UMKM.</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-on-surface mb-1.5">Alamat Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all" placeholder="contoh: namausaha@gmail.com">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-on-surface mb-1.5">Username <span class="text-red-500">*</span></label>
                            <input type="text" name="username" value="{{ old('username') }}" required
                                class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all" placeholder="Minimal 3 karakter">
                            <p class="text-[11px] text-gray-500 mt-1">Email atau username dapat digunakan untuk login.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-on-surface mb-1.5">Password <span class="text-red-500">*</span></label>
                            <input type="password" name="password" required
                                class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all" placeholder="Minimal 8 karakter">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-on-surface mb-1.5">Konfirmasi Password <span class="text-red-500">*</span></label>
                            <input type="password" name="password_confirmation" required
                                class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all" placeholder="Ulangi password">
                        </div>
                    </div>
                </div>

                {{-- Media Promosi --}}
                <div>
                    <h3 class="text-sm font-bold text-primary uppercase tracking-wide border-b border-surface-variant pb-2 mb-5 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">campaign</span>
                        Media Promosi (Opsional)
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-on-surface mb-1.5">Facebook</label>
                            <input type="text" name="medsos_facebook" value="{{ old('medsos_facebook') }}" class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all" placeholder="Username / Link FB">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-on-surface mb-1.5">Instagram</label>
                            <input type="text" name="medsos_instagram" value="{{ old('medsos_instagram') }}" class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all" placeholder="Username IG">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-on-surface mb-1.5">Twitter / X</label>
                            <input type="text" name="medsos_twitter" value="{{ old('medsos_twitter') }}" class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all" placeholder="Username Twitter">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-on-surface mb-1.5">Threads</label>
                            <input type="text" name="medsos_threads" value="{{ old('medsos_threads') }}" class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all" placeholder="Username Threads">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-on-surface mb-1.5">Path</label>
                            <input type="text" name="medsos_path" value="{{ old('medsos_path') }}" class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all" placeholder="Username Path">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-on-surface mb-1.5">Lainnya</label>
                            <input type="text" name="medsos_lainnya" value="{{ old('medsos_lainnya') }}" class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all" placeholder="Tiktok, Youtube, dll">
                        </div>
                    </div>
                </div>

                {{-- Berkas Pendukung --}}
                <div>
                    <h3 class="text-sm font-bold text-primary uppercase tracking-wide border-b border-surface-variant pb-2 mb-5 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">upload_file</span>
                        Berkas Pendukung
                    </h3>
                    <div>
                        <label class="block text-sm font-medium text-on-surface mb-1.5">Foto Usaha / Produk Utama <span class="text-red-500">*</span></label>
                        <p class="text-[11px] text-on-surface-variant mb-2">Format: JPG/PNG, Maksimal: 800 KB</p>
                        <input type="file" name="foto" accept="image/*" required
                            class="w-full text-sm text-on-surface-variant file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-on-primary hover:file:bg-primary-dark cursor-pointer">
                    </div>
                </div>

                {{-- Aksi --}}
                <div class="pt-6 border-t border-surface-variant flex flex-col sm:flex-row justify-end gap-3">
                    <button type="reset" class="px-6 py-2.5 border border-outline-variant text-on-surface-variant font-medium rounded-lg hover:bg-surface-container-low transition text-sm">Reset</button>
                    <button type="submit" class="px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-sm transition text-sm flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">send</span>
                        Daftarkan UMKM
                    </button>
                </div>
            </form>
        </div>
    </main>

    {{-- Footer sederhana --}}
    <footer class="bg-primary-dark text-white mt-12">
        <div class="border-t border-white/10 py-4 text-center text-[11px] text-white/50">
            <span>&copy; {{ date('Y') }} DISKOPERINDAG Kabupaten Lombok Utara &mdash; SIAP UMKM KLU</span>
        </div>
    </footer>
</body>
</html>
