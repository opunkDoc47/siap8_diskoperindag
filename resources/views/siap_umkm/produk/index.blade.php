@extends('siap_layouts.umkm')

@php
    $isOffTaker = isset($umkm) && $umkm->isOffTaker();
    $portalPrefix = $isOffTaker ? 'offtaker.' : 'umkm.';
@endphp

@section('title', ($isOffTaker ? 'Produk & Stok - Dashboard Off-taker' : 'Pengelolaan Produk - Dashboard UMKM'))

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight">
                {{ $isOffTaker ? 'Pengelolaan Produk & Stok' : 'Pengelolaan Produk' }}
            </h2>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-1">
                Kelola katalog produk, harga, {{ $isOffTaker ? 'stok barang, ' : '' }}foto, dan informasi legalitas produk usaha Anda.
            </p>
        </div>
        @if($umkm->status_verifikasi === 'terverifikasi')
            <a href="{{ route($portalPrefix . 'produk.create') }}"
                class="inline-flex items-center justify-center gap-2 bg-secondary text-on-secondary hover:bg-secondary/90 font-bold py-2.5 px-5 rounded-xl text-xs sm:text-sm shadow-sm transition-all active:scale-95 shrink-0 self-start sm:self-auto">
                <span class="material-symbols-outlined text-[18px]">add</span>
                Tambah Produk Baru
            </a>
        @else
            <div class="inline-flex items-center gap-2 bg-amber-50 text-amber-900 border border-amber-300 font-semibold py-2.5 px-4 rounded-xl text-xs shadow-sm shrink-0 self-start sm:self-auto cursor-not-allowed"
                title="Penambahan produk hanya dapat dilakukan setelah akun UMKM Anda diverifikasi oleh DISKOPERINDAG">
                <span class="material-symbols-outlined text-[18px] text-amber-600">lock</span>
                <span>Tambah Produk (Menunggu Verifikasi Akun)</span>
            </div>
        @endif
    </div>

    <!-- Filters & Search Toolbar -->
    <div class="bg-surface-container-lowest rounded-2xl p-4 shadow-sm border border-outline-variant/30 space-y-3">
        <!-- Quick Status Tabs -->
        <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-hide">
            <a href="{{ route($portalPrefix . 'produk.index', request()->except(['status'])) }}"
                class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ !request('status') || request('status') === 'all' ? 'bg-primary text-white shadow-sm' : 'bg-surface text-on-surface-variant hover:bg-surface-container' }}">
                Semua ({{ $totalSemua }})
            </a>
            <a href="{{ route($portalPrefix . 'produk.index', array_merge(request()->except(['status']), ['status' => 'terverifikasi'])) }}"
                class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ request('status') === 'terverifikasi' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200' }}">
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1"></span> Terverifikasi / Tayang ({{ $totalTerverifikasi }})
            </a>
            <a href="{{ route($portalPrefix . 'produk.index', array_merge(request()->except(['status']), ['status' => 'menunggu'])) }}"
                class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ request('status') === 'menunggu' ? 'bg-amber-500 text-white shadow-sm' : 'bg-amber-50 text-amber-800 hover:bg-amber-100 border border-amber-200' }}">
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-amber-500 mr-1 animate-pulse"></span> Menunggu Verifikasi ({{ $totalMenunggu }})
            </a>
        </div>

        <form action="{{ route($portalPrefix . 'produk.index') }}" method="GET" class="flex flex-col md:flex-row gap-3 justify-between items-stretch md:items-center pt-2 border-t border-outline-variant/20">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            
            <!-- Left: Search & Filter Dropdowns -->
            <div class="flex flex-col sm:flex-row gap-3 flex-1">
                <!-- Search Input -->
                <div class="relative flex-1 sm:max-w-xs">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">search</span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..."
                        class="w-full pl-9 pr-3 py-2 bg-surface text-xs rounded-xl border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none" />
                </div>

                <!-- Category Filter -->
                <div class="relative min-w-[150px]">
                    <select name="kategori" onchange="this.form.submit()"
                        class="w-full pl-3 pr-8 py-2 bg-surface text-xs text-on-surface rounded-xl border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none cursor-pointer">
                        <option value="all">Semua Kategori</option>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Right: Sort Options & Reset -->
            <div class="flex items-center gap-2 justify-end pt-2 md:pt-0 border-t md:border-t-0 border-outline-variant/30">
                <div class="flex items-center gap-1.5 text-xs text-on-surface-variant">
                    <span class="material-symbols-outlined text-[16px] text-outline">sort</span>
                    <span>Urutkan:</span>
                </div>
                <select name="sort" onchange="this.form.submit()"
                    class="bg-surface text-xs text-on-surface font-semibold py-1.5 px-3 rounded-xl border border-outline-variant focus:border-primary outline-none cursor-pointer">
                    <option value="terbaru" {{ ($sort ?? '') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                    <option value="terpopuler" {{ ($sort ?? '') == 'terpopuler' ? 'selected' : '' }}>Paling Banyak Dilihat</option>
                    <option value="termurah" {{ ($sort ?? '') == 'termurah' ? 'selected' : '' }}>Harga Terendah</option>
                    <option value="termahal" {{ ($sort ?? '') == 'termahal' ? 'selected' : '' }}>Harga Tertinggi</option>
                </select>

                @if(request()->hasAny(['search', 'kategori', 'status', 'sort']))
                    <a href="{{ route($portalPrefix . 'produk.index') }}" class="p-2 text-on-surface-variant hover:text-error hover:bg-surface-container rounded-lg text-xs" title="Reset Filter">
                        <span class="material-symbols-outlined text-[18px]">filter_alt_off</span>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Product Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 pb-8">
        
        @forelse($produks as $item)
            <div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm border border-outline-variant/30 group hover:shadow-md transition-all flex flex-col justify-between h-full">
                <!-- Product Image & Overlay -->
                <div class="relative h-48 bg-surface-container-low w-full overflow-hidden">
                    @if($item->foto)
                        <img src="{{ \App\Helpers\FotoHelper::produk($item->foto) }}" alt="{{ $item->nama_produk }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-outline">
                            <span class="material-symbols-outlined text-[40px]">image</span>
                            <span class="text-xs mt-1">Tanpa Foto</span>
                        </div>
                    @endif

                    <!-- Category Badge & Verification Status -->
                    <div class="absolute top-3 left-3 flex flex-col gap-1">
                        <span class="bg-secondary-container text-on-secondary-container px-2.5 py-1 rounded-lg text-[11px] font-bold inline-flex items-center gap-1 shadow-sm border border-secondary-container">
                            <span class="material-symbols-outlined text-[13px]">category</span>
                            {{ $item->kategori }}
                        </span>
                        
                        @if($item->status_verifikasi === 'terverifikasi')
                            <span class="bg-emerald-600 text-white px-2 py-0.5 rounded-md text-[10px] font-bold inline-flex items-center gap-1 shadow-sm">
                                <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                Tayang di Publik
                            </span>
                        @else
                            <span class="bg-amber-500 text-white px-2 py-0.5 rounded-md text-[10px] font-bold inline-flex items-center gap-1 shadow-sm">
                                <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                Menunggu Verifikasi
                            </span>
                        @endif
                    </div>

                    <!-- Unggulan Badge if any -->
                    @if($item->is_unggulan)
                        <div class="absolute bottom-3 left-3">
                            <span class="bg-amber-500 text-white px-2 py-0.5 rounded-md text-[10px] font-bold inline-flex items-center gap-1 shadow">
                                <span class="material-symbols-outlined text-[12px]">star</span>
                                Unggulan
                            </span>
                        </div>
                    @endif

                    <!-- Quick Actions Overlay -->
                    <div class="absolute top-3 right-3 flex flex-col gap-1.5 opacity-90 sm:opacity-0 sm:group-hover:opacity-100 transition-all sm:translate-x-2 sm:group-hover:translate-x-0">
                        <a href="{{ route($portalPrefix . 'produk.edit', $item->id) }}"
                            class="w-8 h-8 rounded-full bg-surface-container-lowest text-primary shadow-md flex items-center justify-center hover:bg-secondary-container transition-colors"
                            title="Edit Produk">
                            <span class="material-symbols-outlined text-[18px]">edit</span>
                        </a>
                        <button type="button" onclick="confirmDeleteProduk('{{ $item->id }}', '{{ addslashes($item->nama_produk) }}')"
                            class="w-8 h-8 rounded-full bg-surface-container-lowest text-error shadow-md flex items-center justify-center hover:bg-error-container hover:text-on-error-container transition-colors"
                            title="Hapus Produk">
                            <span class="material-symbols-outlined text-[18px]">delete</span>
                        </button>
                    </div>
                </div>

                <!-- Product Info Body -->
                <div class="p-4 flex flex-col flex-1 justify-between">
                    <div>
                        <div class="text-[11px] font-medium text-outline mb-1 flex items-center gap-1">
                            <span>Sertifikasi:</span>
                            @if($item->no_halal) <span class="text-emerald-700 font-bold">Halal</span> @endif
                            @if($item->no_bpom) <span class="text-blue-700 font-bold">BPOM</span> @endif
                            @if($item->no_pirt) <span class="text-amber-700 font-bold">PIRT</span> @endif
                            @if(!$item->no_halal && !$item->no_bpom && !$item->no_pirt)
                                <span class="text-on-surface-variant">-</span>
                            @endif
                        </div>
                        <h3 class="font-bold text-sm text-on-surface mb-2 line-clamp-2" title="{{ $item->nama_produk }}">
                            {{ $item->nama_produk }}
                        </h3>
                    </div>

                    <div class="mt-auto pt-3 border-t border-outline-variant/30">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <div class="font-bold text-base text-primary">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}@if($isOffTaker)<span class="text-[11px] font-medium text-on-surface-variant"> / {{ $item->satuan ?? 'unit' }}</span>@endif
                            </div>
                            @if($isOffTaker)
                                <span class="text-[11px] font-bold px-2 py-0.5 rounded-md {{ $item->stok > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                                    Stok: {{ $item->stok }} {{ $item->satuan ?? 'unit' }}
                                </span>
                            @endif
                        </div>
                        @if($isOffTaker)
                            <form action="{{ route('offtaker.produk.stok', $item->id) }}" method="POST" class="flex items-center gap-1.5 mb-2">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="stok" value="{{ $item->stok }}" min="0"
                                    class="w-full px-2.5 py-1 text-xs bg-surface rounded-lg border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none"
                                    aria-label="Update stok {{ $item->nama_produk }}" />
                                <button type="submit" class="px-2.5 py-1 bg-primary text-white text-[11px] font-bold rounded-lg hover:bg-primary-container transition-colors shrink-0">
                                    Update
                                </button>
                            </form>
                        @endif
                        <div class="flex items-center justify-between text-xs text-on-surface-variant">
                            <span class="flex items-center gap-1">
                                <span class="material-symbols-outlined text-[15px] text-primary">visibility</span>
                                {{ $item->views }} dilihat
                            </span>
                            <a href="{{ route('marketplace.show', $item->id) }}" target="_blank"
                                class="text-xs text-primary font-bold hover:underline inline-flex items-center gap-0.5">
                                Preview <span class="material-symbols-outlined text-[13px]">open_in_new</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-surface-container-lowest rounded-2xl p-12 text-center border-2 border-dashed border-outline-variant/40">
                <span class="material-symbols-outlined text-[48px] text-outline mb-2">search_off</span>
                <h3 class="font-bold text-base text-on-surface mb-1">Tidak Ada Produk Ditemukan</h3>
                <p class="text-xs text-on-surface-variant max-w-md mx-auto mb-4">
                    Tidak ada produk yang cocok dengan pencarian atau filter yang Anda pilih.
                </p>
                <a href="{{ route($portalPrefix . 'produk.create') }}"
                    class="inline-flex items-center gap-1.5 bg-secondary text-white font-bold px-4 py-2 rounded-xl text-xs shadow-sm hover:bg-secondary/90 transition-colors">
                    <span class="material-symbols-outlined text-[16px]">add</span>
                    Tambah Produk Baru
                </a>
            </div>
        @endforelse

        <!-- Dashed Add Card Slot in Grid -->
        <a href="{{ route($portalPrefix . 'produk.create') }}"
            class="bg-surface-container-low border-2 border-dashed border-primary-fixed-dim hover:border-secondary rounded-2xl shadow-sm flex flex-col items-center justify-center p-6 min-h-[280px] hover:bg-secondary-container/20 transition-all group text-center cursor-pointer">
            <div class="w-14 h-14 rounded-full bg-surface-container-lowest flex items-center justify-center mb-3 group-hover:scale-110 transition-transform shadow-sm border border-outline-variant/40 text-secondary">
                <span class="material-symbols-outlined text-[28px]">add</span>
            </div>
            <div class="font-bold text-sm text-on-surface mb-1">Tambah Produk Baru</div>
            <div class="text-xs text-on-surface-variant max-w-[200px]">
                Promosikan produk UMKM Anda ke pasar digital Kabupaten Lombok Utara.
            </div>
        </a>
    </div>

    <!-- Modal Konfirmasi Hapus Produk -->
    <div id="deleteModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm hidden">
        <div class="bg-surface-container-lowest rounded-2xl w-full max-w-sm shadow-2xl border border-outline-variant/30 overflow-hidden animate-in fade-in zoom-in-95 duration-200">
            <div class="p-6 text-center">
                <div class="w-14 h-14 rounded-full bg-red-100 text-red-600 mx-auto flex items-center justify-center mb-3">
                    <span class="material-symbols-outlined text-[28px]">delete_forever</span>
                </div>
                <h3 class="font-bold text-base text-on-surface mb-1">Hapus Produk?</h3>
                <p class="text-xs text-on-surface-variant mb-4">
                    Apakah Anda yakin ingin menghapus produk <strong id="deleteProdukName" class="text-on-surface"></strong>? Tindakan ini tidak dapat dibatalkan.
                </p>
                
                <form id="deleteProdukForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="flex items-center justify-center gap-3">
                        <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 text-xs font-semibold text-on-surface-variant hover:bg-surface-container rounded-xl transition-colors">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-red-600 hover:bg-red-700 rounded-xl shadow transition-colors">
                            Ya, Hapus
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function confirmDeleteProduk(id, name) {
        document.getElementById('deleteProdukName').innerText = name;
        document.getElementById('deleteProdukForm').action = "{{ url('siap-umkm/' . ($isOffTaker ? 'off-taker' : 'umkm') . '/produk') }}/" + id;
        document.getElementById('deleteModal').classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }
</script>
@endpush
