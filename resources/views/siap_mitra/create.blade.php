@extends('siap_layouts.admin')

@section('title', 'Tambah Mitra & Akses Pasar')

@section('content')
<div class="mb-6">
    <a href="{{ route('mitra.index') }}" class="text-primary hover:underline flex items-center gap-1 mb-2 text-sm">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span> Kembali
    </a>
    <h1 class="text-2xl font-bold text-primary">Tambah Mitra Baru</h1>
</div>

<div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 overflow-hidden p-6 max-w-2xl">
    <form action="{{ route('mitra.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="mb-4">
            <label for="nama_mitra" class="block font-medium text-on-surface mb-2">Nama Mitra <span class="text-red-500">*</span></label>
            <input type="text" id="nama_mitra" name="nama_mitra" value="{{ old('nama_mitra') }}" required
                class="w-full rounded-md border-outline-variant/50 focus:border-primary focus:ring focus:ring-primary/20">
            @error('nama_mitra')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="kategori" class="block font-medium text-on-surface mb-2">Kategori <span class="text-red-500">*</span></label>
            <select id="kategori" name="kategori" required
                class="w-full rounded-md border-outline-variant/50 focus:border-primary focus:ring focus:ring-primary/20">
                <option value="" disabled {{ old('kategori') ? '' : 'selected' }}>Pilih Kategori Mitra</option>
                <option value="Hotel" {{ old('kategori') == 'Hotel' ? 'selected' : '' }}>Hotel</option>
                <option value="Restoran" {{ old('kategori') == 'Restoran' ? 'selected' : '' }}>Restoran</option>
                <option value="Retail Modern" {{ old('kategori') == 'Retail Modern' ? 'selected' : '' }}>Retail Modern</option>
                <option value="Marketplace" {{ old('kategori') == 'Marketplace' ? 'selected' : '' }}>Marketplace</option>
                <option value="Perbankan" {{ old('kategori') == 'Perbankan' ? 'selected' : '' }}>Perbankan</option>
                <option value="BUMN/BUMD" {{ old('kategori') == 'BUMN/BUMD' ? 'selected' : '' }}>BUMN/BUMD</option>
                <option value="Komunitas" {{ old('kategori') == 'Komunitas' ? 'selected' : '' }}>Komunitas</option>
                <option value="Perguruan Tinggi" {{ old('kategori') == 'Perguruan Tinggi' ? 'selected' : '' }}>Perguruan Tinggi</option>
            </select>
            @error('kategori')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-4">
            <label for="kontak" class="block font-medium text-on-surface mb-2">Kontak / Email</label>
            <input type="text" id="kontak" name="kontak" value="{{ old('kontak') }}" placeholder="Contoh: 0812xxxx atau email@mitra.com"
                class="w-full rounded-md border-outline-variant/50 focus:border-primary focus:ring focus:ring-primary/20">
            @error('kontak')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="deskripsi" class="block font-medium text-on-surface mb-2">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4"
                class="w-full rounded-md border-outline-variant/50 focus:border-primary focus:ring focus:ring-primary/20">{{ old('deskripsi') }}</textarea>
            @error('deskripsi')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div>
                <label for="logo" class="block font-medium text-on-surface mb-2">Logo Mitra</label>
                <input type="file" id="logo" name="logo" accept="image/*"
                    class="w-full text-sm text-on-surface-variant file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 cursor-pointer">
                @error('logo')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="status" class="block font-medium text-on-surface mb-2">Status <span class="text-red-500">*</span></label>
                <select id="status" name="status" required
                    class="w-full rounded-md border-outline-variant/50 focus:border-primary focus:ring focus:ring-primary/20">
                    <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
                @error('status')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('mitra.index') }}" class="px-4 py-2 bg-surface-container-high text-on-surface hover:bg-surface-variant rounded-md transition-colors font-medium">Batal</a>
            <button type="submit" class="px-4 py-2 bg-primary text-on-primary hover:bg-primary-container rounded-md transition-colors font-medium">Simpan Mitra</button>
        </div>
    </form>
</div>
@endsection
