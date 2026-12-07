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
            <h2 class="text-xl font-bold text-gray-800">Edit {{ $entityLabel }}</h2>
            <p class="text-sm text-gray-500">Perbarui informasi akun {{ $entityLabel }}</p>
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

    <form action="{{ route($routeBase . 'update', $umkm->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Informasi Dasar -->
            <div class="space-y-4">
                <h3 class="text-sm font-bold text-green-800 uppercase tracking-wide border-b border-gray-100 pb-2">Informasi Dasar</h3>
                
                @if(!($isOffTakerMenu || $umkm->isOffTaker()))
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Usaha <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_usaha" value="{{ old('nama_usaha', $umkm->nama_usaha) }}" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" required>
                    </div>
                @endif
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ ($isOffTakerMenu || $umkm->isOffTaker()) ? 'Nama Off-taker' : 'Nama Pemilik' }} <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_pemilik" value="{{ old('nama_pemilik', $umkm->nama_pemilik) }}" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp <span class="text-red-500">*</span></label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $umkm->no_hp) }}" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Website (Opsional)</label>
                    <input type="url" name="website" value="{{ old('website', $umkm->website) }}" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="https://...">
                </div>
            </div>

            <!-- Lokasi & Kategori -->
            <div class="space-y-4">
                <h3 class="text-sm font-bold text-green-800 uppercase tracking-wide border-b border-gray-100 pb-2">Kategori & Lokasi</h3>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Role Akun <span class="text-red-500">*</span></label>
                    <select name="role" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" required>
                        <option value="umkm" {{ old('role', $umkm->role ?? 'umkm') === 'umkm' ? 'selected' : '' }}>UMKM (Pelaku Usaha)</option>
                        <option value="off-taker" {{ old('role', $umkm->role ?? 'umkm') === 'off-taker' ? 'selected' : '' }}>Off-taker (Mitra Pembeli / Penampung)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kecamatan <span class="text-red-500">*</span></label>
                    <select name="kecamatan" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" required>
                        @foreach(['Pemenang', 'Tanjung', 'Gangga', 'Kayangan', 'Bayan'] as $kec)
                            <option value="{{ $kec }}" {{ old('kecamatan', $umkm->kecamatan) == $kec ? 'selected' : '' }}>{{ $kec }}</option>
                        @endforeach
                    </select>
                </div>
                
                @if($isOffTakerMenu || $umkm->isOffTaker())
                    <input type="hidden" name="sektor_usaha" value="{{ $umkm->sektor_usaha ?: 'Lainnya' }}">
                @else
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sektor Usaha <span class="text-red-500">*</span></label>
                        <select name="sektor_usaha" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" required>
                            @foreach(['Kuliner', 'Kerajinan', 'Tenun', 'Perikanan', 'Pertanian', 'Peternakan', 'Mutiara', 'Pariwisata', 'Lainnya'] as $sektor)
                                <option value="{{ $sektor }}" {{ old('sektor_usaha', $umkm->sektor_usaha) == $sektor ? 'selected' : '' }}>{{ $sektor }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap <span class="text-red-500">*</span></label>
                    <textarea name="alamat" rows="2" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" required>{{ old('alamat', $umkm->alamat) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi Usaha / Google Maps (Opsional)</label>
                    <input type="text" name="lokasi_map" value="{{ old('lokasi_map', $umkm->lokasi_map) }}" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="https://maps.google.com/... atau koordinat">
                </div>
            </div>
        </div>

        <div class="space-y-4 pt-4 border-t border-gray-100">
            <h3 class="text-sm font-bold text-green-800 uppercase tracking-wide border-b border-gray-100 pb-2">Media Promosi (Opsional)</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1"><i class="fa-brands fa-facebook text-blue-600 w-5"></i> Facebook</label>
                    <input type="text" name="medsos_facebook" value="{{ old('medsos_facebook', $umkm->medsos_facebook) }}" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="Username / Link FB">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1"><i class="fa-brands fa-instagram text-pink-600 w-5"></i> Instagram</label>
                    <input type="text" name="medsos_instagram" value="{{ old('medsos_instagram', $umkm->medsos_instagram) }}" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="Username IG">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1"><i class="fa-brands fa-x-twitter text-black w-5"></i> Twitter / X</label>
                    <input type="text" name="medsos_twitter" value="{{ old('medsos_twitter', $umkm->medsos_twitter) }}" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="Username Twitter">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1"><i class="fa-brands fa-threads text-black w-5"></i> Threads</label>
                    <input type="text" name="medsos_threads" value="{{ old('medsos_threads', $umkm->medsos_threads) }}" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="Username Threads">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1"><i class="fa-solid fa-map-location-dot text-red-500 w-5"></i> Path</label>
                    <input type="text" name="medsos_path" value="{{ old('medsos_path', $umkm->medsos_path) }}" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="Username Path">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1"><i class="fa-solid fa-link text-gray-500 w-5"></i> Lainnya</label>
                    <input type="text" name="medsos_lainnya" value="{{ old('medsos_lainnya', $umkm->medsos_lainnya) }}" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="Tiktok, Youtube, dll">
                </div>
            </div>
        </div>

        <div class="space-y-4 pt-4 border-t border-gray-100">
            <h3 class="text-sm font-bold text-green-800 uppercase tracking-wide border-b border-gray-100 pb-2">Akun Login {{ $entityLabel }}</h3>
            @if(!$umkm->akun)
                <div class="flex items-center gap-2 bg-amber-50 text-amber-800 text-xs font-medium px-4 py-2.5 rounded-lg border border-amber-200 mb-2">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>{{ $entityLabel }} ini belum memiliki akun login. Silakan isi email, username, dan password untuk membuat akun baru.</span>
                </div>
            @else
                <p class="text-xs text-gray-500">Kosongkan kolom password jika tidak ingin mengubahnya.</p>
            @endif
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $umkm->akun?->email ?? '') }}" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="email@contoh.com">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                    <input type="text" name="username" value="{{ old('username', $umkm->akun?->username ?? '') }}" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="Minimal 3 karakter">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                    <input type="password" name="password" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="Kosongkan jika tidak diubah">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="Ulangi password baru">
                </div>
            </div>
        </div>

        <div class="space-y-4 pt-4 border-t border-gray-100">
            <h3 class="text-sm font-bold text-green-800 uppercase tracking-wide border-b border-gray-100 pb-2">Berkas Pendukung</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ ($isOffTakerMenu || $umkm->isOffTaker()) ? 'Logo Badan Usaha' : 'Foto Usaha / Produk Utama' }}</label>
                    <p class="text-[10px] text-gray-500 mb-2">Format: JPG/PNG, Maksimal: 800 KB (Kosongkan jika tidak diubah)</p>
                    
                    @if($umkm->foto)
                    <div class="mb-3">
                        <img src="{{ \App\Helpers\FotoHelper::umkm($umkm->foto) }}" alt="Foto UMKM" class="w-32 h-32 rounded-lg object-cover border border-gray-200">
                    </div>
                    @endif
                    
                    <input type="file" name="foto" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Foto-foto Usaha (Opsional)</label>
                    <p class="text-[10px] text-gray-500 mb-2">Tambah foto baru (bisa pilih lebih dari 1 foto, maks 1 MB/foto)</p>
                    @if(!empty($umkm->foto_usahas))
                        <div class="grid grid-cols-3 gap-2 mb-3">
                            @foreach($umkm->foto_usahas as $fotoPath)
                                <label class="relative group cursor-pointer block border border-gray-200 rounded-lg overflow-hidden">
                                    <img src="{{ asset('storage/' . ltrim($fotoPath, '/')) }}" alt="Foto Usaha" class="w-full h-20 object-cover">
                                    <span class="flex items-center gap-1 bg-white/90 text-[10px] text-red-600 font-semibold px-1.5 py-0.5">
                                        <input type="checkbox" name="hapus_foto_usahas[]" value="{{ $fotoPath }}" class="rounded text-red-600">
                                        Hapus
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    @endif
                    <input type="file" name="foto_usahas[]" accept="image/*" multiple class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Verifikasi</label>
                    <p class="text-[10px] text-gray-500 mb-2">Tandai jika data sudah valid dan disurvei</p>
                    <select name="status_verifikasi" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-green-500 focus:border-green-500">
                        <option value="belum diverifikasi" {{ old('status_verifikasi', $umkm->status_verifikasi) == 'belum diverifikasi' ? 'selected' : '' }}>Belum Diverifikasi</option>
                        <option value="terverifikasi" {{ old('status_verifikasi', $umkm->status_verifikasi) == 'terverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="pt-6 border-t border-gray-100 flex justify-end space-x-3">
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 shadow-sm transition">Perbarui Data</button>
        </div>
    </form>
</div>
@endsection
