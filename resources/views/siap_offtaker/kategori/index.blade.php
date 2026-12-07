@extends('siap_layouts.umkm')

@section('title', 'Kategori Produk Saya - Portal Off-taker')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight">
                Kategori Produk Saya
            </h2>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-1">
                Buat dan kelola kategori produk khusus untuk usaha Off-taker Anda. Kategori ini dapat langsung dipilih saat menambah atau mengedit produk.
            </p>
        </div>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 text-red-700 p-4 rounded-xl border border-red-200 text-xs">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <!-- Form Tambah Kategori -->
        <div class="bg-surface-container-lowest rounded-2xl p-5 sm:p-6 shadow-sm border border-outline-variant/30">
            <h3 class="font-bold text-base text-on-surface mb-1">Tambah Kategori Baru</h3>
            <p class="text-xs text-on-surface-variant mb-4">Contoh: Hasil Bumi, Komoditas Ekspor, Kopi Grade A, dll.</p>

            <form action="{{ route('offtaker.kategori.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-on-surface mb-1">Nama Kategori <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_kategori" value="{{ old('nama_kategori') }}" required
                        placeholder="Masukkan nama kategori..."
                        class="w-full px-3.5 py-2.5 bg-surface text-sm rounded-xl border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none" />
                </div>
                <button type="submit"
                    class="w-full bg-primary hover:bg-primary-container text-white font-bold py-2.5 px-4 rounded-xl text-xs sm:text-sm flex items-center justify-center gap-2 transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    Simpan Kategori
                </button>
            </form>
        </div>

        <!-- Daftar Kategori Kustom -->
        <div class="lg:col-span-2 bg-surface-container-lowest rounded-2xl p-5 sm:p-6 shadow-sm border border-outline-variant/30">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-base text-on-surface">Daftar Kategori Kustom ({{ $kategoris->count() }})</h3>
                <span class="text-[11px] text-on-surface-variant">Kategori default sistem tetap tersedia otomatis</span>
            </div>

            <div class="space-y-3">
                @forelse($kategoris as $kat)
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3.5 rounded-xl bg-surface border border-outline-variant/30">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-primary/10 text-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[18px]">label</span>
                            </div>
                            <div>
                                <div class="font-bold text-sm text-on-surface">{{ $kat->nama_kategori }}</div>
                                <div class="text-[11px] text-on-surface-variant">
                                    {{ $produkCounts[$kat->nama_kategori] ?? 0 }} produk menggunakan kategori ini
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <form action="{{ route('offtaker.kategori.update', $kat->id) }}" method="POST" class="flex items-center gap-1.5">
                                @csrf
                                @method('PUT')
                                <input type="text" name="nama_kategori" value="{{ $kat->nama_kategori }}" required
                                    class="px-2.5 py-1.5 text-xs bg-white rounded-lg border border-outline-variant focus:border-primary outline-none w-36 sm:w-44" />
                                <button type="submit" class="px-3 py-1.5 bg-secondary-container text-on-secondary-container hover:bg-secondary-fixed-dim text-xs font-bold rounded-lg transition-colors">
                                    Ubah
                                </button>
                            </form>

                            <form action="{{ route('offtaker.kategori.destroy', $kat->id) }}" method="POST"
                                onsubmit="return confirm('Hapus kategori {{ addslashes($kat->nama_kategori) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-error hover:bg-error-container rounded-lg transition-colors" title="Hapus Kategori">
                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10 text-xs text-on-surface-variant border-2 border-dashed border-outline-variant/40 rounded-xl">
                        Belum ada kategori kustom yang Anda buat. Silakan tambah kategori baru di samping.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
