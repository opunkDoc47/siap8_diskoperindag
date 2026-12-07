@extends('siap_layouts.admin')

@section('title', 'Edit Pelatihan')

@section('content')
<div class="mb-6">
    <a href="{{ route('pelatihan.index') }}" class="text-primary hover:underline flex items-center gap-1 mb-2 text-sm">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span> Kembali
    </a>
    <h1 class="text-2xl font-bold text-primary">Edit Pelatihan</h1>
</div>

<div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 overflow-hidden p-6 max-w-2xl">
    <form action="{{ route('pelatihan.update', $pelatihan->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label for="judul" class="block font-medium text-on-surface mb-2">Judul Pelatihan <span class="text-red-500">*</span></label>
            <input type="text" id="judul" name="judul" value="{{ old('judul', $pelatihan->judul) }}" required
                class="w-full rounded-md border-outline-variant/50 focus:border-primary focus:ring focus:ring-primary/20">
            @error('judul')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="deskripsi" class="block font-medium text-on-surface mb-2">Deskripsi <span class="text-red-500">*</span></label>
            <textarea id="deskripsi" name="deskripsi" rows="4" required
                class="w-full rounded-md border-outline-variant/50 focus:border-primary focus:ring focus:ring-primary/20">{{ old('deskripsi', $pelatihan->deskripsi) }}</textarea>
            @error('deskripsi')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="tanggal_pelaksanaan" class="block font-medium text-on-surface mb-2">Tanggal Pelaksanaan <span class="text-red-500">*</span></label>
                <input type="datetime-local" id="tanggal_pelaksanaan" name="tanggal_pelaksanaan" value="{{ old('tanggal_pelaksanaan', date('Y-m-d\TH:i', strtotime($pelatihan->tanggal_pelaksanaan))) }}" required
                    class="w-full rounded-md border-outline-variant/50 focus:border-primary focus:ring focus:ring-primary/20">
                @error('tanggal_pelaksanaan')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="lokasi" class="block font-medium text-on-surface mb-2">Lokasi <span class="text-red-500">*</span></label>
                <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', $pelatihan->lokasi) }}" required
                    class="w-full rounded-md border-outline-variant/50 focus:border-primary focus:ring focus:ring-primary/20">
                @error('lokasi')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div>
                <label for="kuota" class="block font-medium text-on-surface mb-2">Kuota (Opsional)</label>
                <input type="number" id="kuota" name="kuota" value="{{ old('kuota', $pelatihan->kuota) }}" min="1" placeholder="Kosongkan jika tidak terbatas"
                    class="w-full rounded-md border-outline-variant/50 focus:border-primary focus:ring focus:ring-primary/20">
                @error('kuota')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="status" class="block font-medium text-on-surface mb-2">Status <span class="text-red-500">*</span></label>
                <select id="status" name="status" required
                    class="w-full rounded-md border-outline-variant/50 focus:border-primary focus:ring focus:ring-primary/20">
                    <option value="akan datang" {{ old('status', $pelatihan->status) == 'akan datang' ? 'selected' : '' }}>Akan Datang</option>
                    <option value="berlangsung" {{ old('status', $pelatihan->status) == 'berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                    <option value="selesai" {{ old('status', $pelatihan->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
                @error('status')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('pelatihan.index') }}" class="px-4 py-2 bg-surface-container-high text-on-surface hover:bg-surface-variant rounded-md transition-colors font-medium">Batal</a>
            <button type="submit" class="px-4 py-2 bg-primary text-on-primary hover:bg-primary-container rounded-md transition-colors font-medium">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
