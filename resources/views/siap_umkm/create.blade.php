@extends('siap_layouts.admin')

@php
    $isOffTakerMenu = $isOffTakerMenu ?? request()->routeIs('admin.offtaker.*');
    $routeBase = $isOffTakerMenu ? 'admin.offtaker.' : 'umkm.';
    $entityLabel = $isOffTakerMenu ? 'Off-taker' : 'UMKM';
@endphp

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 max-w-4xl mx-auto">
    <div class="mb-6 border-b border-gray-100 pb-4 flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Tambah {{ $entityLabel }} Baru</h2>
            <p class="text-sm text-gray-500">Masukkan informasi detail akun {{ $entityLabel }}</p>
        </div>
        <a href="{{ route($routeBase . 'index') }}" class="text-sm text-gray-500 hover:text-gray-700 font-medium">
            <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-6 bg-red-50 text-red-700 p-4 rounded-lg border border-red-200">
            <div class="font-bold mb-1"><i class="fa-solid fa-circle-exclamation mr-1"></i> Terjadi Kesalahan!</div>
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route($routeBase . 'store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Informasi Dasar -->
            <div class="space-y-4">
                <h3 class="text-sm font-bold text-green-800 uppercase tracking-wide border-b border-gray-100 pb-2">Informasi Dasar</h3>
                
                @if(!$isOffTakerMenu)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Usaha <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_usaha" value="{{ old('nama_usaha') }}" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" required>
                    </div>
                @endif
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ $isOffTakerMenu ? 'Nama Off-taker' : 'Nama Pemilik' }} <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_pemilik" value="{{ old('nama_pemilik') }}" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp <span class="text-red-500">*</span></label>
                    <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="08..." required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Website (Opsional)</label>
                    <input type="url" name="website" value="{{ old('website') }}" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="https://...">
                </div>
            </div>

            <!-- Lokasi & Kategori -->
            <div class="space-y-4">
                <h3 class="text-sm font-bold text-green-800 uppercase tracking-wide border-b border-gray-100 pb-2">Kategori & Lokasi</h3>
                
                <input type="hidden" name="role" value="{{ $isOffTakerMenu ? 'off-taker' : 'umkm' }}">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kecamatan <span class="text-red-500">*</span></label>
                    <select name="kecamatan" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" required>
                        <option value="">-- Pilih Kecamatan --</option>
                        @foreach(['Pemenang', 'Tanjung', 'Gangga', 'Kayangan', 'Bayan'] as $kec)
                            <option value="{{ $kec }}" {{ old('kecamatan') == $kec ? 'selected' : '' }}>{{ $kec }}</option>
                        @endforeach
                    </select>
                </div>
                
                @if($isOffTakerMenu)
                    <input type="hidden" name="sektor_usaha" value="Lainnya">
                @else
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sektor Usaha <span class="text-red-500">*</span></label>
                        <select name="sektor_usaha" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" required>
                            <option value="">-- Pilih Sektor --</option>
                            @foreach(['Kuliner', 'Kerajinan', 'Tenun', 'Perikanan', 'Pertanian', 'Peternakan', 'Mutiara', 'Pariwisata', 'Lainnya'] as $sektor)
                                <option value="{{ $sektor }}" {{ old('sektor_usaha') == $sektor ? 'selected' : '' }}>{{ $sektor }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap <span class="text-red-500">*</span></label>
                    <textarea name="alamat" rows="2" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" required>{{ old('alamat') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi Usaha / Google Maps (Opsional)</label>
                    <input type="text" name="lokasi_map" value="{{ old('lokasi_map') }}" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="https://maps.google.com/... atau koordinat">
                </div>
            </div>
        </div>

        <div class="space-y-4 pt-4 border-t border-gray-100">
            <h3 class="text-sm font-bold text-green-800 uppercase tracking-wide border-b border-gray-100 pb-2">Akun Login {{ $entityLabel }}</h3>
            <p class="text-xs text-gray-500">Akun ini akan digunakan oleh {{ $entityLabel }} untuk login ke portal {{ $entityLabel }}.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-on-surface mb-1.5">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                     class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="email@contoh.com">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Username <span class="text-red-500">*</span></label>
                    <input type="text" name="username" value="{{ old('username') }}" required
                     class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="Minimal 3 karakter">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="Minimal 8 karakter" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password_confirmation" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="Ulangi password" required>
                </div>
                       </div>
        </div>

        <div class="space-y-4 pt-4 border-t border-gray-100">
            <h3 class="text-sm font-bold text-green-800 uppercase tracking-wide border-b border-gray-100 pb-2">Media Promosi (Opsional)</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1"><i class="fa-brands fa-facebook text-blue-600 w-5"></i> Facebook</label>
                    <input type="text" name="medsos_facebook" value="{{ old('medsos_facebook') }}" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="Username / Link FB">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1"><i class="fa-brands fa-instagram text-pink-600 w-5"></i> Instagram</label>
                    <input type="text" name="medsos_instagram" value="{{ old('medsos_instagram') }}" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="Username IG">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1"><i class="fa-brands fa-x-twitter text-black w-5"></i> Twitter / X</label>
                    <input type="text" name="medsos_twitter" value="{{ old('medsos_twitter') }}" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="Username Twitter">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1"><i class="fa-brands fa-threads text-black w-5"></i> Threads</label>
                    <input type="text" name="medsos_threads" value="{{ old('medsos_threads') }}" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="Username Threads">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1"><i class="fa-solid fa-map-location-dot text-red-500 w-5"></i> Path</label>
                    <input type="text" name="medsos_path" value="{{ old('medsos_path') }}" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="Username Path">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1"><i class="fa-solid fa-link text-gray-500 w-5"></i> Lainnya</label>
                    <input type="text" name="medsos_lainnya" value="{{ old('medsos_lainnya') }}" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="Tiktok, Youtube, dll">
                </div>
            </div>
        </div>

        <div class="space-y-4 pt-4 border-t border-gray-100">
            <h3 class="text-sm font-bold text-green-800 uppercase tracking-wide border-b border-gray-100 pb-2">Berkas Pendukung</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ $isOffTakerMenu ? 'Logo Badan Usaha' : 'Foto Usaha / Produk Utama' }} <span class="text-red-500">*</span></label>
                    <p class="text-[10px] text-gray-500 mb-2">Format: JPG/PNG, Maksimal: 800 KB</p>
                    <input type="file" name="foto" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Foto-foto Usaha (Opsional)</label>
                    <p class="text-[10px] text-gray-500 mb-2">Bisa pilih lebih dari 1 foto (Maks 10 foto, 1 MB/foto)</p>
                    <input type="file" name="foto_usahas[]" accept="image/*" multiple class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Verifikasi</label>
                    <p class="text-[10px] text-gray-500 mb-2">Tandai jika data sudah valid dan disurvei</p>
                    <select name="status_verifikasi" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500">
                        <option value="belum diverifikasi" {{ old('status_verifikasi') == 'belum diverifikasi' ? 'selected' : '' }}>Belum Diverifikasi</option>
                        <option value="terverifikasi" {{ old('status_verifikasi') == 'terverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="pt-6 border-t border-gray-100 flex justify-end space-x-3">
            <button type="reset" class="px-6 py-2 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition">Reset</button>
            <button type="submit" class="px-6 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 shadow-sm transition">Simpan Data</button>
        </div>
    </form>
</div>
@endsection
