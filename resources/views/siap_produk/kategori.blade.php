@extends('siap_layouts.admin')

@section('title', 'Kategori ' . $kategori)

@section('content')
<!-- Page Header -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
    <div>
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 font-label-md text-label-md text-primary hover:text-primary-container transition-colors mb-3">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            Kembali ke Dashboard
        </a>
        <h1 class="font-headline-xl-mobile md:font-headline-xl text-headline-xl-mobile md:text-headline-xl font-bold text-primary mb-1">
            Kategori {{ $kategori }}</h1>
        <p class="font-body-md text-body-md text-on-surface-variant">
            Menampilkan <span class="font-semibold text-on-surface">{{ number_format($total, 0, ',', '.') }}</span> produk pada kategori {{ $kategori }}.
        </p>
    </div>
    <a href="{{ route('produk.create', ['kategori' => $kategori]) }}"
        class="bg-primary hover:bg-primary-dark text-white font-semibold py-2 px-3.5 rounded-lg flex items-center gap-1.5 text-xs shadow-sm transition">
        <i class="fa-solid fa-plus text-sm"></i>
        <span>Tambah Produk</span>
    </a>
</div>

<!-- Content Section: Filters & Grid -->
<div class="bg-surface-container-lowest rounded-xl border border-surface-variant shadow-[0_2px_8px_rgba(0,0,0,0.05)] overflow-hidden">
    <!-- Category Chips -->
    <div class="p-padding-card border-b border-surface-variant">
        <div class="flex items-center gap-2 overflow-x-auto w-full pb-2 scrollbar-hide">
            <a href="{{ route('produk.index') }}" class="px-4 py-1.5 rounded-full bg-surface-container-high text-on-surface-variant hover:bg-surface-container-highest font-label-md text-label-md whitespace-nowrap transition-colors">Semua</a>
            
            @foreach(['Kuliner', 'Kerajinan', 'Tenun', 'Perikanan', 'Pertanian', 'Mutiara', 'Pariwisata', 'Lainnya'] as $kat)
                <a href="{{ route('produk.kategori', $kat) }}" class="px-4 py-1.5 rounded-full {{ $kategori == $kat ? 'bg-primary text-on-primary' : 'bg-surface-container-high text-on-surface-variant hover:bg-surface-container-highest' }} font-label-md text-label-md whitespace-nowrap transition-colors">{{ $kat }}</a>
            @endforeach
        </div>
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
                    @if($produk->is_unggulan)
                    <span class="px-2 py-0.5 bg-[#EE4D2D] text-white text-[10px] font-semibold rounded-sm">Unggulan</span>
                    @endif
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
            <p class="font-body-md text-body-md">Belum ada produk pada kategori {{ $kategori }}.</p>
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
