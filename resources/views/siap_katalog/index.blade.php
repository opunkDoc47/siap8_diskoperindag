@extends('siap_layouts.admin')

@section('title', 'Katalog Digital')

@section('content')

{{-- Header Halaman --}}
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
    <div>
        <h2 class="font-headline-lg text-headline-lg text-primary font-bold">Katalog Digital</h2>
        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Kelola katalog produk unggulan UMKM Kabupaten Lombok Utara</p>
    </div>
    <p class="font-body-sm text-body-sm text-on-surface-variant sm:text-right">
        Menampilkan <span class="font-semibold text-on-surface">{{ number_format($produks->count(), 0, ',', '.') }}</span> produk
    </p>
</div>

{{-- Flash Message --}}
@if (session('success'))
<div class="flex items-center gap-3 bg-secondary-container/40 border border-secondary/30 text-on-secondary-container rounded-xl px-5 py-3.5 font-body-md text-body-md shadow-sm">
    <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
    <span class="flex-1">{{ session('success') }}</span>
    <button type="button" onclick="this.parentElement.remove()" class="text-on-secondary-container/70 hover:text-on-secondary-container transition-colors">
        <span class="material-symbols-outlined text-[18px]">close</span>
    </button>
</div>
@endif

{{-- Summary Metrics --}}
<!-- <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-grid">
    <div class="bg-surface-container-lowest rounded-xl border border-surface-variant shadow-sm p-padding-card flex items-center justify-between gap-4">
        <div class="min-w-0">
            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Total Katalog</p>
            <p class="font-headline-xl text-headline-xl text-primary font-bold mt-2 leading-none">{{ number_format($stats['total'], 0, ',', '.') }}</p>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-2">Seluruh katalog terdaftar</p>
        </div>
        <span class="shrink-0 w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
            <span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">menu_book</span>
        </span>
    </div>

    <div class="bg-surface-container-lowest rounded-xl border border-surface-variant shadow-sm p-padding-card flex items-center justify-between gap-4">
        <div class="min-w-0">
            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Katalog Aktif</p>
            <p class="font-headline-xl text-headline-xl text-primary font-bold mt-2 leading-none">{{ number_format($stats['aktif'], 0, ',', '.') }}</p>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-2">{{ $stats['total'] > 0 ? round(($stats['aktif'] / $stats['total']) * 100) : 0 }}% Publikasi Rate</p>
        </div>
        <span class="shrink-0 w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
            <span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
        </span>
    </div>

    <div class="bg-surface-container-lowest rounded-xl border border-surface-variant shadow-sm p-padding-card flex items-center justify-between gap-4">
        <div class="min-w-0">
            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Katalog Terbaru</p>
            <p class="font-headline-xl text-headline-xl text-primary font-bold mt-2 leading-none">{{ $stats['terbaru'] }}</p>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-2">Ditambahkan minggu ini</p>
        </div>
        <span class="shrink-0 w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
            <span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">new_releases</span>
        </span>
    </div>

    <div class="bg-surface-container-lowest rounded-xl border border-surface-variant shadow-sm p-padding-card flex items-center justify-between gap-4">
        <div class="min-w-0">
            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Total View</p>
            <p class="font-headline-xl text-headline-xl text-primary font-bold mt-2 leading-none">{{ $stats['views'] >= 1000 ? round($stats['views'] / 1000, 1) . 'k' : $stats['views'] }}</p>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-2">Akumulasi seluruh katalog</p>
        </div>
        <span class="shrink-0 w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
            <span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">visibility</span>
        </span>
    </div>
</section> -->

{{-- Toolbar --}}
<section class="bg-surface-container-lowest rounded-xl border border-surface-variant shadow-sm p-padding-card">
    <form action="{{ route('katalog.index') }}" method="GET" class="flex flex-col gap-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3 w-full">
                <div class="relative flex-1 sm:w-72">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px] pointer-events-none">search</span>
                    <input type="search" name="q" value="{{ request('q') }}"
                           placeholder="Cari nama produk / nama UMKM..."
                           class="w-full pl-10 pr-4 py-2.5 bg-surface-container-low border border-outline-variant rounded-lg font-body-sm text-body-sm text-on-surface placeholder:text-on-surface-variant/60 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                </div>
                <select name="sort" onchange="this.form.submit()"
                        class="shrink-0 bg-surface-container-low border border-outline-variant rounded-lg px-3 py-2.5 font-label-sm text-label-sm text-on-surface-variant focus:outline-none focus:ring-2 focus:ring-primary transition-all">
                    <option value="terbaru" @selected(request('sort', 'terbaru') === 'terbaru')>Terbaru</option>
                    <option value="terlama" @selected(request('sort') === 'terlama')>Terlama</option>
                </select>
            </div>
        </div>

        {{-- Filter Kategori Sektor Usaha --}}
        <div class="flex items-center gap-2 overflow-x-auto scrollbar-hide border-t border-surface-variant pt-4">
            <button type="submit" name="kategori" value=""
                    class="shrink-0 px-4 py-1.5 rounded-full font-label-sm text-label-sm whitespace-nowrap border transition-colors
                           {{ request('kategori', '') === '' ? 'bg-primary-container text-white border-primary-container' : 'bg-surface text-on-surface-variant border-outline-variant hover:bg-surface-container-highest' }}">
                Semua Kategori
            </button>
            @php
                $kategoriList = ['Kuliner', 'Kerajinan', 'Tenun', 'Perikanan', 'Pertanian', 'Mutiara', 'Pariwisata', 'Lainnya'];
            @endphp
            @foreach ($kategoriList as $kat)
                <button type="submit" name="kategori" value="{{ $kat }}"
                        class="shrink-0 px-4 py-1.5 rounded-full font-label-sm text-label-sm whitespace-nowrap border transition-colors
                               {{ request('kategori') === $kat ? 'bg-primary-container text-white border-primary-container' : 'bg-surface text-on-surface-variant border-outline-variant hover:bg-surface-container-highest' }}">
                    {{ $kat }}
                </button>
            @endforeach
        </div>
    </form>
</section>

{{-- Daftar Katalog per UMKM --}}
<div class="flex flex-col gap-4">
@forelse ($grouped as $umkmId => $umkmProduks)
    @php $umkm = $umkmProduks->first()->umkm; @endphp
    <section class="bg-surface-container-lowest rounded-xl border border-surface-variant shadow-sm overflow-hidden">
        {{-- Header UMKM --}}
        <div class="px-4 py-3 border-b border-surface-variant bg-surface-container-low flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-lg bg-primary/10 text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">storefront</span>
                </div>
                <div class="min-w-0">
                    <h3 class="font-label-md text-label-md text-on-surface font-bold truncate">{{ $umkm->nama_usaha }}</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant truncate">
                        @if ($umkm->nama_pemilik){{ $umkm->nama_pemilik }} &middot; @endif{{ $umkm->kecamatan }}
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <span class="inline-flex items-center gap-1.5 font-label-sm text-label-sm text-on-surface-variant">
                    <span class="material-symbols-outlined text-[16px]">inventory_2</span>
                    {{ $umkmProduks->count() }} produk
                </span>
                <!-- <a href="{{ route('produk.create', ['umkm_id' => $umkm->id]) }}"
                   class="inline-flex items-center gap-2 bg-secondary text-on-secondary font-label-sm text-label-sm px-3 py-2 rounded-lg hover:bg-primary-container transition-colors shadow-sm whitespace-nowrap">
                    <span class="material-symbols-outlined text-[16px]">add</span>
                    Tambah Produk
                </a> -->
            </div>
        </div>

        {{-- Grid Produk --}}
        <div class="px-8 py-6 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 bg-surface-container-lowest">
            @forelse ($umkmProduks as $index => $produk)
                <div class="bg-surface-container-lowest border border-surface-variant rounded-lg overflow-hidden group hover:shadow-md hover:border-primary/50 transition-all relative flex flex-col h-full cursor-pointer {{ $index >= 8 ? 'produk-lain-' . $umkm->id . ' hidden' : '' }}">
                    <a href="{{ route('produk.show', $produk->id) }}" class="absolute inset-0 z-10"></a>
                    <div class="relative w-full aspect-square bg-surface-container overflow-hidden flex items-center justify-center text-outline-variant">
                        <img alt="{{ $produk->nama_produk }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="{{ \App\Helpers\FotoHelper::produk($produk->foto) }}">

                        <div class="absolute top-2 right-2">
                            <span class="flex items-center gap-1 px-2 py-0.5 bg-green-100/90 text-green-700 text-[10px] font-medium rounded">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                Aktif
                            </span>
                        </div>

                    </div>
                    <div class="p-2.5 flex flex-col flex-1">
                        <h3 class="font-body-sm text-body-sm text-on-surface line-clamp-2 leading-tight mb-2">{{ $produk->nama_produk }}</h3>
                        <div class="mt-auto">
                            <div class="font-semibold text-primary text-[15px] mb-1">Rp{{ number_format($produk->harga, 0, ',', '.') }}</div>
                            <div class="flex items-center justify-between text-[11px] text-on-surface-variant">
                                <div class="flex items-center gap-1 min-w-0">
                                    <span class="material-symbols-outlined text-[14px]">category</span>
                                    <span class="truncate">{{ $produk->kategori ?? 'Umum' }}</span>
                                </div>
                                <form action="{{ route('produk.toggle-unggulan', $produk->id) }}" method="POST" class="inline relative z-20">
                                    @csrf
                                    <button type="submit" class="p-1 focus:outline-none group/star" title="{{ $produk->is_unggulan ? 'Hapus dari Unggulan' : 'Jadikan Unggulan' }}">
                                        <span class="material-symbols-outlined text-[20px] transition-colors {{ $produk->is_unggulan ? 'text-yellow-400' : 'text-gray-300 group-hover/star:text-yellow-400' }}" style="font-variation-settings: 'FILL' {{ $produk->is_unggulan ? '1' : '0' }};">star</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                        {{-- Hover Actions Overlay --}}
                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center gap-3 opacity-0 group-hover:opacity-100 transition-opacity z-20">
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 flex flex-col items-center justify-center text-on-surface-variant">
                    <span class="material-symbols-outlined text-[48px] text-outline-variant mb-4">inventory_2</span>
                    <p class="font-body-md text-body-md">Belum ada produk untuk UMKM ini.</p>
                </div>
            @endforelse
        </div>
        @if ($umkmProduks->count() > 8)
            <div class="px-8 pb-4 bg-surface-container-lowest flex justify-center">
                <button type="button"
                        onclick="document.querySelectorAll('.produk-lain-{{ $umkm->id }}').forEach(el => el.classList.remove('hidden')); this.remove();"
                        class="inline-flex items-center gap-1.5 font-label-sm text-label-sm text-primary hover:bg-primary/10 px-4 py-2 rounded-lg transition-colors">
                    Lihat Semua ({{ $umkmProduks->count() }})
                    <span class="material-symbols-outlined text-[16px]">expand_more</span>
                </button>
            </div>
        @endif
    </section>
@empty
    <div class="bg-surface-container-lowest border border-dashed border-outline-variant rounded-xl py-14 px-6 text-center">
        <span class="material-symbols-outlined text-[56px] text-on-surface-variant/30 inline-block mb-3" style="font-variation-settings: 'FILL' 1;">inventory_2</span>
        <h3 class="font-headline-md text-headline-md text-on-surface font-bold">Belum ada produk</h3>
        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1 mb-5">Belum ada produk yang cocok dengan filter ini.</p>
    </div>
@endforelse
</div>

@endsection
