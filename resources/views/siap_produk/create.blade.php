@extends('siap_layouts.admin')

@section('title', 'Tambah Produk')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Tambah Produk</h2>
            <p class="text-sm text-gray-500">Form penambahan data produk unggulan baru</p>
        </div>
        <a href="{{ $umkm_id ? route('admin.umkm.produk.index', $umkm_id) : route('produk.index') }}" class="text-gray-500 hover:text-gray-700 bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg font-medium text-sm transition-colors">
            Kembali
        </a>
    </div>

    <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        
        @if($umkm_id)
            <input type="hidden" name="umkm_id" value="{{ $umkm_id }}">
            <input type="hidden" name="redirect_umkm_id" value="{{ $umkm_id }}">
            <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700">UMKM</label>
                <div class="w-full bg-gray-100 text-gray-600 border border-gray-200 px-4 py-2 rounded-lg font-medium">
                    {{ $umkms->firstWhere('id', $umkm_id)->nama_usaha ?? 'Unknown UMKM' }}
                </div>
            </div>
        @else
            <div class="space-y-1">
                <label for="umkm_id" class="block text-sm font-medium text-gray-700">Pilih UMKM <span class="text-red-500">*</span></label>
                <select id="umkm_id" name="umkm_id" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 px-4 py-2 border">
                    <option value="">-- Pilih UMKM --</option>
                    @foreach($umkms as $u)
                        <option value="{{ $u->id }}">{{ $u->nama_usaha }}</option>
                    @endforeach
                </select>
                @error('umkm_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        @endif

        <div class="space-y-1">
            <label for="nama_produk" class="block text-sm font-medium text-gray-700">Nama Produk <span class="text-red-500">*</span></label>
            <input type="text" id="nama_produk" name="nama_produk" value="{{ old('nama_produk') }}" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 px-4 py-2 border" placeholder="Contoh: Kopi Bubuk Asli">
            @error('nama_produk') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-1">
            <label for="kategori" class="block text-sm font-medium text-gray-700">Kategori <span class="text-red-500">*</span></label>
            <select id="kategori" name="kategori" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 px-4 py-2 border">
                <option value="">-- Pilih Kategori --</option>
                @foreach(['Kuliner', 'Kerajinan', 'Tenun', 'Perikanan', 'Pertanian', 'Mutiara', 'Pariwisata', 'Lainnya'] as $cat)
                    <option value="{{ $cat }}" {{ (old('kategori') ?? request('kategori')) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
            @error('kategori') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-1">
            <label for="harga" class="block text-sm font-medium text-gray-700">Harga (Rp) <span class="text-red-500">*</span></label>
            <input type="number" id="harga" name="harga" value="{{ old('harga') }}" required min="0" step="100" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 px-4 py-2 border" placeholder="Contoh: 50000">
            @error('harga') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-1">
            <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 px-4 py-2 border" placeholder="Jelaskan detail produk...">{{ old('deskripsi') }}</textarea>
            @error('deskripsi') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-2 pt-2 border-t border-gray-100">
            <h3 class="text-sm font-bold text-gray-800">Sertifikasi & Perizinan (Opsional)</h3>
            <p class="text-xs text-gray-500">Masukkan nomor sertifikat jika produk memiliki izin berikut.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                <div class="space-y-1">
                    <label for="no_halal" class="block text-sm font-medium text-gray-700">Nomor Halal</label>
                    <input type="text" id="no_halal" name="no_halal" value="{{ old('no_halal') }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 px-4 py-2 border" placeholder="Contoh: ID1234567...">
                </div>
                
                <div class="space-y-1">
                    <label for="no_pirt" class="block text-sm font-medium text-gray-700">Nomor PIRT</label>
                    <input type="text" id="no_pirt" name="no_pirt" value="{{ old('no_pirt') }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 px-4 py-2 border" placeholder="Contoh: 2013145...">
                </div>
                
                <div class="space-y-1">
                    <label for="no_bpom" class="block text-sm font-medium text-gray-700">Nomor BPOM</label>
                    <input type="text" id="no_bpom" name="no_bpom" value="{{ old('no_bpom') }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 px-4 py-2 border" placeholder="Contoh: MD1234...">
                </div>
                
                <div class="space-y-1">
                    <label for="no_hki" class="block text-sm font-medium text-gray-700">Nomor HKI (Merek/Paten)</label>
                    <input type="text" id="no_hki" name="no_hki" value="{{ old('no_hki') }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 px-4 py-2 border" placeholder="Contoh: JID202...">
                </div>
            </div>
        </div>

        <div class="space-y-1">
            <label for="foto" class="block text-sm font-medium text-gray-700">Foto Produk <span class="text-red-500">*</span></label>
            <input type="file" id="foto" name="foto" required accept="image/*" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 px-4 py-2 border file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
            <p class="text-xs text-gray-500 mt-1">Format yang didukung: JPG, PNG, JPEG. Max 2MB.</p>
            @error('foto') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-1">
            <label for="is_unggulan" class="flex items-center gap-3 bg-yellow-50 border border-yellow-200 rounded-lg px-4 py-3 cursor-pointer hover:bg-yellow-100 transition-colors">
                <input type="checkbox" id="is_unggulan" name="is_unggulan" value="1" {{ old('is_unggulan') ? 'checked' : '' }} class="w-4 h-4 text-yellow-600 border-gray-300 rounded focus:ring-yellow-500">
                <span class="material-symbols-outlined text-yellow-500 text-[20px]" style="font-variation-settings: 'FILL' 1;">star</span>
                <span class="text-sm font-medium text-gray-700 flex-1">Jadikan sebagai Produk Unggulan</span>
            </label>
            <p class="text-xs text-gray-500">Produk unggulan akan tampil di halaman Pengelolaan Produk Unggulan dan lebih menonjol di katalog publik.</p>
        </div>

        <div class="pt-4 border-t border-gray-100 flex justify-end">
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-6 rounded-lg shadow-sm transition-colors flex items-center gap-2">
                <i class="fa-solid fa-save"></i> Simpan Data
            </button>
        </div>
    </form>
</div>
@endsection
