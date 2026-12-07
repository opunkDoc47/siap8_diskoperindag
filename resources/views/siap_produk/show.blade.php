@extends('siap_layouts.admin')

@section('title', 'Detail Produk - ' . $produk->nama_produk)

@section('content')
<!-- Back button -->
<div class="mb-6">
    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('produk.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-on-surface-variant hover:text-primary transition-colors bg-surface-container-low px-4 py-2 rounded-lg border border-outline-variant/30">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
        Kembali
    </a>
</div>

<div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant/30 overflow-hidden mb-8">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-0 md:gap-8">
        
        <!-- Product Image Section -->
        <div class="relative bg-surface-container-low aspect-square md:aspect-auto flex items-center justify-center overflow-hidden min-h-[400px]">
            <img src="{{ \App\Helpers\FotoHelper::produk($produk->foto) }}" alt="{{ $produk->nama_produk }}" class="w-full h-full object-cover">
            
            @if($produk->is_unggulan)
            <div class="absolute top-4 left-4">
                <span class="flex items-center gap-1.5 px-3 py-1.5 bg-[#EE4D2D] text-white text-xs font-bold uppercase tracking-wider rounded-md shadow-sm">
                    <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">workspace_premium</span>
                    Produk Unggulan
                </span>
            </div>
            @endif
        </div>

        <!-- Product Details Section -->
        <div class="p-8 flex flex-col h-full">
            <div class="flex items-center gap-2 mb-3">
                <span class="px-2.5 py-1 bg-primary-container/30 text-primary-600 text-xs font-bold rounded-md uppercase tracking-wider">{{ $produk->kategori ?? 'Umum' }}</span>
                <span class="px-2.5 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-md uppercase tracking-wider">Aktif</span>
            </div>
            
            <h1 class="text-3xl font-bold text-on-surface mb-2">{{ $produk->nama_produk }}</h1>
            
            <div class="text-3xl font-bold text-primary mb-6">
                Rp{{ number_format($produk->harga, 0, ',', '.') }}
            </div>
            
            <div class="mb-8">
                <h3 class="text-sm font-bold text-on-surface uppercase tracking-wider mb-3">Deskripsi Produk</h3>
                <div class="prose prose-sm text-on-surface-variant max-w-none leading-relaxed">
                    {!! nl2br(e($produk->deskripsi ?? 'Belum ada deskripsi untuk produk ini.')) !!}
                </div>
            </div>
            
            <!-- UMKM Info Box -->
            <div class="mt-auto bg-surface-container-low border border-outline-variant/30 rounded-xl p-5">
                <h3 class="text-sm font-bold text-on-surface mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px] text-primary">storefront</span>
                    Informasi UMKM
                </h3>
                <div class="flex items-start gap-4">
                    <img src="{{ \App\Helpers\FotoHelper::umkm($produk->umkm->foto ?? null) }}" alt="{{ $produk->umkm->nama_usaha ?? '' }}" class="w-14 h-14 rounded-lg object-cover bg-surface-container">
                    
                    <div class="flex-1 min-w-0">
                        <a href="{{ $produk->umkm ? route('umkm.show', $produk->umkm->id) : '#' }}" class="block font-bold text-base text-primary hover:underline truncate">
                            {{ $produk->umkm->nama_usaha ?? 'Nama UMKM Tidak Diketahui' }}
                        </a>
                        <p class="text-sm text-on-surface-variant truncate mt-1">
                            {{ $produk->umkm->nama_pemilik ?? '-' }} &bull; {{ $produk->umkm->kecamatan ?? '-' }}
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex gap-3 mt-6 pt-6 border-t border-outline-variant/20">
                <a href="{{ route('produk.edit', $produk->id) }}" class="flex-1 bg-secondary text-on-secondary px-4 py-2.5 rounded-lg font-medium text-sm hover:bg-primary-container transition-colors flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">edit</span> Edit
                </a>
                <form action="{{ route('produk.destroy', $produk->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-error-container text-on-error-container px-4 py-2.5 rounded-lg font-medium text-sm hover:bg-red-200 transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">delete</span> Hapus
                    </button>
                </form>
            </div>
            
        </div>
    </div>
</div>
@endsection
