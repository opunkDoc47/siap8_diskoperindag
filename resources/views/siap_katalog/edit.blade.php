@extends('siap_layouts.admin')

@section('title', 'Edit Katalog - ' . $katalog->judul)

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="font-headline-lg text-headline-lg text-primary font-bold">Edit Katalog</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Perbarui informasi katalog digital UMKM</p>
        </div>
        <a href="{{ route('katalog.index') }}"
           class="inline-flex items-center gap-2 font-label-md text-label-md text-on-surface-variant hover:text-on-surface bg-surface-container-low hover:bg-surface-container px-4 py-2.5 rounded-lg transition-colors border border-surface-variant">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            Kembali
        </a>
    </div>

    <form action="{{ route('katalog.update', $katalog) }}" method="POST" enctype="multipart/form-data"
          class="bg-surface-container-lowest rounded-xl border border-surface-variant shadow-sm p-padding-card space-y-6">
        @csrf
        @method('PUT')

        {{-- UMKM --}}
        <div class="space-y-1.5">
            <label for="umkm_id" class="block font-label-md text-label-md text-on-surface font-semibold">Pilih UMKM <span class="text-error">*</span></label>
            <select id="umkm_id" name="umkm_id" required
                    class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-2.5 font-body-md text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                <option value="">-- Pilih UMKM --</option>
                @foreach ($umkms as $u)
                    <option value="{{ $u->id }}" @selected((old('umkm_id') ?? $katalog->umkm_id) == $u->id)>{{ $u->nama_usaha }} · {{ $u->kecamatan }} · {{ $u->sektor_usaha }}</option>
                @endforeach
            </select>
            @error('umkm_id')
                <p class="font-body-sm text-body-sm text-error mt-1">{{ $message }}</p>
            @enderror
            @if ($umkms->isEmpty())
                <p class="font-body-sm text-body-sm text-error mt-1 flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">warning</span>
                    Belum ada data UMKM. Tambahkan data UMKM terlebih dahulu di menu Data UMKM.
                </p>
            @endif
        </div>

        {{-- Judul --}}
        <div class="space-y-1.5">
            <label for="judul" class="block font-label-md text-label-md text-on-surface font-semibold">Judul Katalog <span class="text-error">*</span></label>
            <input type="text" id="judul" name="judul" value="{{ old('judul') ?? $katalog->judul }}" required maxlength="255"
                   class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-2.5 font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant/60 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
            @error('judul')
                <p class="font-body-sm text-body-sm text-error mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Kategori & Status --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="space-y-1.5">
                <label for="kategori" class="block font-label-md text-label-md text-on-surface font-semibold">Kategori <span class="text-error">*</span></label>
                <select id="kategori" name="kategori" required
                        class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-2.5 font-body-md text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach (['Kuliner', 'Kerajinan', 'Tenun', 'Perikanan', 'Pertanian', 'Mutiara', 'Pariwisata', 'Lainnya'] as $kat)
                        <option value="{{ $kat }}" @selected((old('kategori') ?? $katalog->kategori) == $kat)>{{ $kat }}</option>
                    @endforeach
                </select>
                @error('kategori')
                    <p class="font-body-sm text-body-sm text-error mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-1.5">
                <label for="status" class="block font-label-md text-label-md text-on-surface font-semibold">Status <span class="text-error">*</span></label>
                <select id="status" name="status" required
                        class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-2.5 font-body-md text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                    <option value="draft" @selected((old('status') ?? $katalog->status) == 'draft')>Draft (Tersimpan, belum tampil)</option>
                    <option value="publik" @selected((old('status') ?? $katalog->status) == 'publik')>Publik (Langsung tampil)</option>
                </select>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    Dipublikasikan sejak {{ $katalog->published_at ? $katalog->published_at->format('d M Y H:i') : '—' }}
                </p>
                @error('status')
                    <p class="font-body-sm text-body-sm text-error mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Cover Image --}}
        <div class="space-y-1.5">
            <label for="cover_image" class="block font-label-md text-label-md text-on-surface font-semibold">Foto Sampul (Cover)</label>
            @if ($katalog->cover_image)
                <div class="mb-3">
                    <img src="{{ \App\Helpers\FotoHelper::url($katalog->cover_image, 'produk') }}" alt="Sampul saat ini"
                         class="h-40 rounded-lg border border-surface-variant shadow-sm object-cover">
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-1.5">Sampul saat ini. Unggah file baru untuk menggantinya.</p>
                </div>
            @endif
            <input type="file" id="cover_image" name="cover_image" accept="image/*"
                   class="w-full bg-surface-container-low border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:bg-primary file:text-on-primary file:font-label-md file:text-label-md hover:file:bg-primary-container transition-all cursor-pointer">
            <div id="cover_preview" class="hidden mt-3"></div>
            @error('cover_image')
                <p class="font-body-sm text-body-sm text-error mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Actions --}}
        <div class="pt-5 border-t border-surface-variant flex items-center justify-end gap-3">
            <a href="{{ route('katalog.index') }}"
               class="font-label-md text-label-md text-on-surface-variant hover:text-on-surface px-5 py-2.5 rounded-lg transition-colors">Batal</a>
            <button type="submit"
                    class="inline-flex items-center gap-2 bg-[#28A745] hover:bg-[#218838] text-white font-label-md text-label-md px-6 py-2.5 rounded-lg transition-colors shadow-sm">
                <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">save</span>
                Perbarui Katalog
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('cover_image')?.addEventListener('change', function (e) {
        const preview = document.getElementById('cover_preview');
        const file = e.target.files[0];
        if (!file) {
            preview.classList.add('hidden');
            preview.innerHTML = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = function (ev) {
            preview.innerHTML = '<img src="' + ev.target.result + '" alt="Pratinjau sampul" class="h-40 rounded-lg border border-surface-variant shadow-sm object-cover">';
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush
