<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Daftar Pembeli / Pelaku Usaha - SIAP UMKM KLU</title>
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
                    <div class="text-[10px] text-emerald-200">Registrasi Pembeli / Pelaku Usaha</div>
                </div>
            </a>
            <a href="{{ route('marketplace.index') }}" class="text-xs font-semibold text-white/80 hover:text-white flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span> Katalog Produk
            </a>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center p-4 py-8">
        <div class="w-full max-w-xl bg-white rounded-2xl shadow-lg border border-slate-200 p-6 sm:p-8 space-y-5">
            <div>
                <span class="inline-block bg-emerald-100 text-emerald-800 text-[11px] font-bold px-2.5 py-0.5 rounded-full mb-2">Khusus Pembeli B2B / Pelaku Usaha</span>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Daftar Akun Pembeli Bahan Baku</h1>
                <p class="text-xs text-slate-500 mt-1">Memudahkan Hotel, Restoran, Villa, dan Kafe (termasuk area Gili Trawangan &amp; KLU) memesan bahan baku langsung dari Off-taker binaan Diskoperindag.</p>
            </div>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-3 text-xs">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pembeli.daftar.post') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Usaha / Hotel / Resto *</label>
                        <input type="text" name="nama_usaha" value="{{ old('nama_usaha') }}" required placeholder="Contoh: Resto Sunset Gili"
                            class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 focus:border-emerald-700 focus:ring-emerald-700" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Usaha *</label>
                        <select name="jenis_usaha" required class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 focus:border-emerald-700 focus:ring-emerald-700">
                            @foreach(['Restoran', 'Hotel', 'Villa / Resort', 'Kafe', 'Catering', 'Toko / Retail', 'Lainnya'] as $j)
                                <option value="{{ $j }}" {{ old('jenis_usaha') === $j ? 'selected' : '' }}>{{ $j }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Penanggung Jawab (PIC) *</label>
                        <input type="text" name="nama_pic" value="{{ old('nama_pic') }}" required placeholder="Nama lengkap pemesan"
                            class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 focus:border-emerald-700 focus:ring-emerald-700" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">No. WhatsApp Aktif *</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}" required placeholder="08123456789"
                            class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 focus:border-emerald-700 focus:ring-emerald-700" />
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Email (untuk Login) *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="purchasing@hotel.com"
                            class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 focus:border-emerald-700 focus:ring-emerald-700" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Wilayah / Kecamatan *</label>
                        <select name="kecamatan" required class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 focus:border-emerald-700 focus:ring-emerald-700">
                            <option value="Pemenang (Gili Trawangan / Meno / Air)" {{ old('kecamatan') == 'Pemenang (Gili Trawangan / Meno / Air)' ? 'selected' : '' }}>Pemenang (Gili Trawangan / Meno / Air)</option>
                            @foreach(['Pemenang', 'Tanjung', 'Gangga', 'Kayangan', 'Bayan', 'Lainnya'] as $kec)
                                <option value="{{ $kec }}" {{ old('kecamatan') === $kec ? 'selected' : '' }}>{{ $kec }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Lengkap Pengantaran *</label>
                    <textarea name="alamat" rows="2" required placeholder="Contoh: Jl. Pantai Gili Trawangan, Desa Gili Indah, Kec. Pemenang"
                        class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 focus:border-emerald-700 focus:ring-emerald-700">{{ old('alamat') }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Password (min. 6 karakter) *</label>
                        <input type="password" name="password" required class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 focus:border-emerald-700 focus:ring-emerald-700" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Konfirmasi Password *</label>
                        <input type="password" name="password_confirmation" required class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 focus:border-emerald-700 focus:ring-emerald-700" />
                    </div>
                </div>

                <button type="submit" class="w-full bg-[#0f5132] hover:bg-[#003820] text-white font-bold py-3 rounded-xl text-sm transition shadow-sm">
                    Daftar &amp; Langsung Belanja
                </button>
            </form>

            <div class="pt-3 border-t border-slate-100 text-center text-xs text-slate-600">
                Sudah punya akun pembeli?
                <a href="{{ route('pembeli.login') }}" class="font-bold text-emerald-700 hover:underline">Masuk di sini</a>
            </div>
        </div>
    </main>
</body>
</html>
