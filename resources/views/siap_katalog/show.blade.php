@extends('siap_layouts.admin')

@section('title', 'Detail Katalog - ' . $katalog->judul)

@section('content')
<div class="max-w-5xl mx-auto">
    {{-- Header Aksi --}}
    <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
        <a href="{{ route('katalog.index') }}"
           class="inline-flex items-center gap-2 font-label-md text-label-md text-on-surface-variant hover:text-on-surface bg-surface-container-low hover:bg-surface-container px-4 py-2.5 rounded-lg transition-colors border border-surface-variant">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            Kembali ke Katalog
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ route('katalog.edit', $katalog) }}"
               class="inline-flex items-center gap-2 font-label-md text-label-md text-secondary bg-secondary/10 hover:bg-secondary/20 px-4 py-2.5 rounded-lg transition-colors">
                <span class="material-symbols-outlined text-[18px]">edit</span>
                Edit
            </a>
            <form action="{{ route('katalog.destroy', $katalog) }}" method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus katalog \'{{ addslashes($katalog->judul) }}\'?');">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="inline-flex items-center gap-2 font-label-md text-label-md text-error bg-error/10 hover:bg-error/20 px-4 py-2.5 rounded-lg transition-colors">
                    <span class="material-symbols-outlined text-[18px]">delete</span>
                    Hapus
                </button>
            </form>
        </div>
    </div>

    {{-- Kartu Utama --}}
    <div class="bg-surface-container-lowest rounded-xl border border-surface-variant shadow-sm overflow-hidden">
        {{-- Cover Hero --}}
        <div class="relative h-56 md:h-72 bg-surface-container-high overflow-hidden">
            @if ($katalog->cover_image)
                <img src="{{ \App\Helpers\FotoHelper::url($katalog->cover_image, 'produk') }}" alt="{{ $katalog->judul }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary/10 to-secondary-container/20">
                    <span class="material-symbols-outlined text-[96px] text-on-surface-variant/30" style="font-variation-settings: 'FILL' 1;">menu_book</span>
                </div>
            @endif

            <div class="absolute top-4 left-4">
                @if ($katalog->status === 'publik')
                    <span class="inline-flex items-center gap-1.5 bg-secondary-container/95 text-on-secondary-container font-label-sm text-label-sm px-3 py-1.5 rounded-full shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> Publik
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 bg-surface-container-lowest/95 text-on-surface-variant font-label-sm text-label-sm px-3 py-1.5 rounded-full shadow-sm border border-surface-variant">
                        <span class="w-1.5 h-1.5 rounded-full bg-on-surface-variant"></span> Draft
                    </span>
                @endif
            </div>
            <span class="absolute top-4 right-4 bg-primary text-on-primary font-label-sm text-label-sm px-3 py-1.5 rounded-full shadow-sm">{{ $katalog->kategori }}</span>
        </div>

        <div class="p-padding-card">
            <h1 class="font-headline-xl text-headline-xl text-primary font-bold">{{ $katalog->judul }}</h1>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1 flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]">calendar_today</span>
                Dibuat {{ $katalog->created_at->format('d M Y') }}
            </p>

            {{-- Statistik --}}
            <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-gutter-grid">
                <div class="bg-surface-container-low rounded-xl border border-surface-variant p-5">
                    <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Jumlah Produk</p>
                    <p class="font-headline-lg text-headline-lg text-primary font-bold mt-1">{{ number_format($katalog->jumlah_produk, 0, ',', '.') }}</p>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Produk di dalam katalog</p>
                </div>
                <div class="bg-surface-container-low rounded-xl border border-surface-variant p-5">
                    <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Total Dilihat</p>
                    <p class="font-headline-lg text-headline-lg text-primary font-bold mt-1">{{ number_format($katalog->views, 0, ',', '.') }}</p>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Akumulasi kunjungan halaman</p>
                </div>
                <div class="bg-surface-container-low rounded-xl border border-surface-variant p-5">
                    <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Dipublikasikan</p>
                    <p class="font-headline-lg text-headline-lg text-primary font-bold mt-1">
                        {{ $katalog->published_at ? $katalog->published_at->format('d M Y') : 'Belum' }}
                    </p>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                        {{ $katalog->published_at ? $katalog->published_at->format('H:i') . ' WITA' : 'Set status menjadi Publik' }}
                    </p>
                </div>
            </div>

            {{-- UMKM Pemilik --}}
            <div class="mt-6 bg-surface-container-low rounded-xl border border-surface-variant p-5 flex flex-col sm:flex-row items-start gap-4">
                <img src="{{ \App\Helpers\FotoHelper::umkm($katalog->umkm->foto ?? null) }}" alt="{{ $katalog->umkm->nama_usaha ?? '' }}"
                     class="w-16 h-16 rounded-xl object-cover border border-surface-variant">
                @endif
                <div class="flex-1 min-w-0">
                    <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-1">UMKM Pemilik Katalog</p>
                    <h3 class="font-headline-md text-headline-md text-on-surface font-bold">{{ $katalog->umkm?->nama_usaha ?? 'UMKM tidak tersedia' }}</h3>
                    <div class="mt-2 flex flex-wrap gap-x-5 gap-y-1 font-body-sm text-body-sm text-on-surface-variant">
                        <span class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px]">person</span>
                            {{ $katalog->umkm?->nama_pemilik ?? '-' }}
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px]">location_on</span>
                            {{ $katalog->umkm?->kecamatan ?? '-' }}
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px]">category</span>
                            {{ $katalog->umkm?->sektor_usaha ?? '-' }}
                        </span>
                    </div>
                </div>
                @if ($katalog->umkm)
                    <a href="{{ route('umkm.show', $katalog->umkm) }}"
                       class="inline-flex items-center gap-2 font-label-md text-label-md text-primary hover:bg-primary/10 px-4 py-2.5 rounded-lg transition-colors whitespace-nowrap">
                        Lihat Profil UMKM
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
