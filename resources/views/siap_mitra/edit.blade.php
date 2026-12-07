@extends('siap_layouts.admin')

@section('title', 'Edit Mitra')

@section('content')
<div class="mb-6">
    <a href="{{ route('mitra.index') }}" class="text-primary hover:underline flex items-center gap-1 mb-2 text-sm">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span> Kembali
    </a>
    <h1 class="text-2xl font-bold text-primary">Edit Mitra</h1>
</div>

<div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 overflow-hidden p-6 max-w-2xl">
    <form action="{{ route('mitra.update', $mitra->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label for="nama_mitra" class="block font-medium text-on-surface mb-2">Nama Mitra <span class="text-red-500">*</span></label>
            <input type="text" id="nama_mitra" name="nama_mitra" value="{{ old('nama_mitra', $mitra->nama_mitra) }}" required
                class="w-full rounded-md border-outline-variant/50 focus:border-primary focus:ring focus:ring-primary/20">
            @error('nama_mitra')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="kategori" class="block font-medium text-on-surface mb-2">Kategori <span class="text-red-500">*</span></label>
            <select id="kategori" name="kategori" required
                class="w-full rounded-md border-outline-variant/50 focus:border-primary focus:ring focus:ring-primary/20">
                <option value="" disabled>Pilih Kategori Mitra</option>
                <option value="Hotel" {{ old('kategori', $mitra->kategori) == 'Hotel' ? 'selected' : '' }}>Hotel</option>
                <option value="Restoran" {{ old('kategori', $mitra->kategori) == 'Restoran' ? 'selected' : '' }}>Restoran</option>
                <option value="Retail Modern" {{ old('kategori', $mitra->kategori) == 'Retail Modern' ? 'selected' : '' }}>Retail Modern</option>
                <option value="Marketplace" {{ old('kategori', $mitra->kategori) == 'Marketplace' ? 'selected' : '' }}>Marketplace</option>
                <option value="Perbankan" {{ old('kategori', $mitra->kategori) == 'Perbankan' ? 'selected' : '' }}>Perbankan</option>
                <option value="BUMN/BUMD" {{ old('kategori', $mitra->kategori) == 'BUMN/BUMD' ? 'selected' : '' }}>BUMN/BUMD</option>
                <option value="Komunitas" {{ old('kategori', $mitra->kategori) == 'Komunitas' ? 'selected' : '' }}>Komunitas</option>
                <option value="Perguruan Tinggi" {{ old('kategori', $mitra->kategori) == 'Perguruan Tinggi' ? 'selected' : '' }}>Perguruan Tinggi</option>
            </select>
            @error('kategori')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-4">
            <label for="kontak" class="block font-medium text-on-surface mb-2">Kontak / Email</label>
            <input type="text" id="kontak" name="kontak" value="{{ old('kontak', $mitra->kontak) }}" placeholder="Contoh: 0812xxxx atau email@mitra.com"
                class="w-full rounded-md border-outline-variant/50 focus:border-primary focus:ring focus:ring-primary/20">
            @error('kontak')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="deskripsi" class="block font-medium text-on-surface mb-2">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4"
                class="w-full rounded-md border-outline-variant/50 focus:border-primary focus:ring focus:ring-primary/20">{{ old('deskripsi', $mitra->deskripsi) }}</textarea>
            @error('deskripsi')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div>
                <label for="logo" class="block font-medium text-on-surface mb-2">Logo Mitra</label>
                @if($mitra->logo)
                    <div class="mb-2 w-20 h-20 rounded border border-outline-variant/30 overflow-hidden bg-surface-variant flex items-center justify-center">
                        <img src="{{ asset('storage/' . $mitra->logo) }}" alt="Logo saat ini" class="w-full h-full object-cover">
                    </div>
                @endif
                <input type="file" id="logo" name="logo" accept="image/*"
                    class="w-full text-sm text-on-surface-variant file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 cursor-pointer">
                <p class="text-xs text-on-surface-variant mt-1">Biarkan kosong jika tidak ingin mengubah logo.</p>
                @error('logo')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="status" class="block font-medium text-on-surface mb-2">Status <span class="text-red-500">*</span></label>
                <select id="status" name="status" required
                    class="w-full rounded-md border-outline-variant/50 focus:border-primary focus:ring focus:ring-primary/20">
                    <option value="1" {{ old('status', $mitra->status) == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('status', $mitra->status) == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
                @error('status')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('mitra.index') }}" class="px-4 py-2 bg-surface-container-high text-on-surface hover:bg-surface-variant rounded-md transition-colors font-medium">Batal</a>
            <button type="submit" class="px-4 py-2 bg-primary text-on-primary hover:bg-primary-container rounded-md transition-colors font-medium">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
