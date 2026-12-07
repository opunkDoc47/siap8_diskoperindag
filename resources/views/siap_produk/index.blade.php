@extends('siap_layouts.admin')

@section('title', 'Produk Unggulan')

@section('content')
{{-- Flash Message --}}
@if (session('success'))
<div class="flex items-center gap-3 bg-secondary-container/40 border border-secondary/30 text-on-secondary-container rounded-xl px-5 py-3.5 font-body-md text-body-md shadow-sm mb-6">
    <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
    <span class="flex-1">{{ session('success') }}</span>
    <button type="button" onclick="this.parentElement.remove()" class="text-on-secondary-container/70 hover:text-on-secondary-container transition-colors">
        <span class="material-symbols-outlined text-[18px]">close</span>
    </button>
</div>
@endif

<!-- Page Header -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
    <div>
        <h1 class="font-headline-xl-mobile md:font-headline-xl text-headline-xl-mobile md:text-headline-xl font-bold text-primary mb-1">
            Pengelolaan Produk Unggulan</h1>
        <p class="font-body-md text-body-md text-on-surface-variant">Kelola dan kurasi produk UMKM terbaik di Kabupaten Lombok Utara.</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <!-- Export Excel Produk Belum Verifikasi -->
        <a href="{{ route('produk.export', ['status' => 'menunggu', 'format' => 'excel']) }}"
            class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 px-3.5 rounded-lg flex items-center gap-1.5 text-xs shadow-sm transition"
            title="Ekspor daftar produk belum terverifikasi ke Excel (Grouped per UMKM)">
            <i class="fa-solid fa-file-excel text-sm"></i>
            <span>Export Excel (Belum Verifikasi)</span>
        </a>

        <!-- Cetak PDF Produk Belum Verifikasi -->
        <a href="{{ route('produk.export', ['status' => 'menunggu', 'format' => 'print']) }}" target="_blank"
            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-3.5 rounded-lg flex items-center gap-1.5 text-xs shadow-sm transition"
            title="Cetak Laporan Produk Belum Terverifikasi (Grouped per UMKM)">
            <i class="fa-solid fa-print text-sm"></i>
            <span>Cetak PDF</span>
        </a>

        <a href="{{ route('produk.create') }}"
            class="bg-primary hover:bg-primary-dark text-white font-semibold py-2 px-3.5 rounded-lg flex items-center gap-1.5 text-xs shadow-sm transition">
            <i class="fa-solid fa-plus text-sm"></i>
            <span>Tambah Produk</span>
        </a>
    </div>
</div>

<!-- Metrics Bento Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <!-- Metric 1 -->
    <div class="bg-surface-container-lowest p-padding-card rounded-xl border border-surface-variant shadow-[0_2px_8px_rgba(0,0,0,0.05)] flex flex-col relative overflow-hidden">
        <div class="flex justify-between items-start mb-4 relative z-10">
            <div class="p-3 bg-secondary-container/30 text-secondary-container rounded-lg">
                <span class="material-symbols-outlined text-secondary font-bold text-[24px]">inventory_2</span>
            </div>
        </div>
        <div class="relative z-10">
            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-1">Total Produk Unggulan</p>
            <h3 class="font-headline-lg text-headline-lg font-bold text-on-surface">{{ $produks->total() ?? 0 }}</h3>
        </div>
        <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-primary-fixed-dim/10 rounded-full blur-xl"></div>
    </div>
    
    <!-- Metric 2: Menunggu Verifikasi -->
    <div class="bg-surface-container-lowest p-padding-card rounded-xl border border-surface-variant shadow-[0_2px_8px_rgba(0,0,0,0.05)] flex flex-col relative overflow-hidden">
        <div class="flex justify-between items-start mb-4 relative z-10">
            <div class="p-3 bg-amber-100 text-amber-800 rounded-lg">
                <span class="material-symbols-outlined text-amber-700 font-bold text-[24px]">pending_actions</span>
            </div>
            @if(($totalMenunggu ?? 0) > 0)
                <span class="bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">Perlu Verifikasi</span>
            @endif
        </div>
        <div class="relative z-10">
            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-1">Menunggu Verifikasi</p>
            <h3 class="font-headline-lg text-headline-lg font-bold text-amber-600">{{ $totalMenunggu ?? 0 }}</h3>
        </div>
    </div>

    <!-- Metric 3 -->
    <div class="bg-surface-container-lowest p-padding-card rounded-xl border border-surface-variant shadow-[0_2px_8px_rgba(0,0,0,0.05)] flex flex-col relative overflow-hidden">
        <div class="flex justify-between items-start mb-4 relative z-10">
            <div class="p-3 bg-tertiary-fixed/50 text-tertiary rounded-lg">
                <span class="material-symbols-outlined text-tertiary font-bold text-[24px]">category</span>
            </div>
        </div>
        <div class="relative z-10">
            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-1">Kategori Populer</p>
            <h3 class="font-headline-lg text-headline-lg font-bold text-on-surface truncate">{{ $kategoriPopuler }}</h3>
        </div>
    </div>

    <!-- Metric 4 -->
    <div class="bg-surface-container-lowest p-padding-card rounded-xl border border-surface-variant shadow-[0_2px_8px_rgba(0,0,0,0.05)] flex flex-col relative overflow-hidden">
        <div class="flex justify-between items-start mb-4 relative z-10">
            <div class="p-3 bg-primary-fixed/50 text-primary rounded-lg">
                <span class="material-symbols-outlined text-primary font-bold text-[24px]">trending_up</span>
            </div>
        </div>
        <div class="relative z-10">
            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-1">Total UMKM Aktif</p>
            <h3 class="font-headline-md text-headline-md font-bold text-on-surface truncate">{{ \App\Models\Siap_Umkm::count() }}</h3>
        </div>
    </div>
</div>

<!-- Content Section: Filters & Grid -->
<div class="bg-surface-container-lowest rounded-xl border border-surface-variant shadow-[0_2px_8px_rgba(0,0,0,0.05)] overflow-hidden">
    <!-- Filters Bar -->
    <div class="p-padding-card border-b border-surface-variant flex flex-col md:flex-row justify-between items-center gap-4">
        <!-- Category Chips -->
        <div class="flex items-center gap-2 overflow-x-auto w-full md:w-auto pb-2 md:pb-0 scrollbar-hide">
            <a href="{{ route('produk.index', ['search' => request('search')]) }}" class="px-4 py-1.5 rounded-full {{ !request('kategori') ? 'bg-primary text-on-primary' : 'bg-surface-container-high text-on-surface-variant hover:bg-surface-container-highest' }} font-label-md text-label-md whitespace-nowrap transition-colors">Semua</a>
            
            @foreach(['Kuliner', 'Kerajinan', 'Tenun', 'Perikanan', 'Pertanian', 'Mutiara', 'Pariwisata', 'Lainnya'] as $kat)
                <a href="{{ route('produk.kategori', $kat) }}" class="px-4 py-1.5 rounded-full bg-surface-container-high text-on-surface-variant hover:bg-surface-container-highest font-label-md text-label-md whitespace-nowrap transition-colors">{{ $kat }}</a>
            @endforeach
        </div>
        <!-- Search -->
        <form action="{{ route('produk.index') }}" method="GET" class="relative z-20 w-full md:w-64 focus-within:ring-2 focus-within:ring-primary rounded-lg transition-all">
            @if(request('kategori'))
                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            @endif
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]" style="font-variation-settings: 'FILL' 0;">search</span>
            <input name="search" value="{{ request('search') }}" class="w-full pl-10 pr-4 py-2 bg-surface-container-low border border-outline-variant/50 rounded-lg font-body-sm text-body-sm focus:outline-none focus:border-primary placeholder:text-on-surface-variant" placeholder="Cari produk..." type="text" />
        </form>
    </div>
    
    <!-- Product Grid -->
    <div class="p-padding-card grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 bg-surface-container-lowest">
        @forelse($produks as $produk)
        <div class="bg-surface-container-lowest border border-surface-variant rounded-lg overflow-hidden group hover:shadow-md hover:border-primary/50 transition-all relative flex flex-col h-full cursor-pointer">
            <a href="{{ route('produk.show', $produk->id) }}" class="absolute inset-0 z-10"></a>
            <div class="relative w-full aspect-square bg-surface-container overflow-hidden flex items-center justify-center text-outline-variant">
                <img alt="{{ $produk->nama_produk }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="{{ \App\Helpers\FotoHelper::produk($produk->foto) }}" />
                
                <!-- Badges Container -->
                <div class="absolute top-2 left-2 flex flex-col gap-1">
                    <span class="px-2 py-0.5 bg-[#EE4D2D] text-white text-[10px] font-semibold rounded-sm">Unggulan</span>
                </div>
                <div class="absolute top-2 right-2">
                    <span class="flex items-center gap-1 px-2 py-0.5 bg-green-100/90 text-green-700 text-[10px] font-medium rounded">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                        Aktif
                    </span>
                </div>

            </div>
            <div class="p-3 flex flex-col flex-1">
                <h3 class="font-body-sm text-body-sm text-on-surface line-clamp-2 leading-tight mb-2">{{ $produk->nama_produk }}</h3>
                <div class="mt-auto">
                    <div class="font-semibold text-primary text-[15px] mb-1">Rp{{ number_format($produk->harga, 0, ',', '.') }}</div>
                    <div class="flex justify-end text-[11px] text-on-surface-variant">
                        <div class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">location_on</span>
                            <span>{{ $produk->umkm->kecamatan ?? 'KLU' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-12 flex flex-col items-center justify-center text-on-surface-variant">
            <span class="material-symbols-outlined text-[48px] text-outline-variant mb-4">inventory_2</span>
            <p class="font-body-md text-body-md">Belum ada produk unggulan yang ditambahkan.</p>
        </div>
        @endforelse
    </div>
    
    <!-- Pagination -->
    @if($produks->hasPages())
    <div class="p-4 border-t border-surface-variant">
        {{ $produks->links() }}
    </div>
    @endif
</div>
@endsection
