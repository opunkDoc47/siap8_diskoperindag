@extends('siap_layouts.umkm')

@section('title', 'Overview Off-taker - SIAP UMKM KLU')

@section('content')
    <!-- 1. Welcome Hero Banner -->
    <section class="bg-primary text-on-primary rounded-2xl p-6 sm:p-8 relative overflow-hidden shadow-lg border border-primary-container">
        <div class="absolute right-0 top-0 w-1/2 h-full opacity-10 pointer-events-none"
            style="background-image: radial-gradient(circle at 100% 50%, white 0%, transparent 50%);"></div>
        <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="space-y-3">
                <p class="text-xs font-bold text-primary-fixed-dim uppercase tracking-wider">
                    Portal Off-taker • Selamat Datang, {{ $umkm->nama_pemilik }}
                </p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight leading-tight">
                    {{ $umkm->nama_usaha }}
                </h2>
                <div class="flex flex-wrap items-center gap-2 pt-1">
                    <span class="inline-flex items-center gap-1.5 bg-indigo-500/30 text-indigo-100 border border-indigo-300/40 px-3 py-1 rounded-full text-xs font-bold">
                        <span class="material-symbols-outlined text-[15px]">store</span>
                        Off-taker
                    </span>

                    @if($umkm->status_verifikasi === 'terverifikasi')
                        <span class="inline-flex items-center gap-1.5 bg-secondary-container text-on-secondary-container px-3 py-1 rounded-full text-xs font-bold shadow-sm">
                            <span class="material-symbols-outlined text-[16px] text-emerald-800">verified</span>
                            Terverifikasi
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 bg-amber-400/20 text-amber-200 border border-amber-400/30 px-3 py-1 rounded-full text-xs font-bold">
                            <span class="material-symbols-outlined text-[16px]">schedule</span>
                            Menunggu Verifikasi
                        </span>
                    @endif

                    <span class="inline-flex items-center gap-1.5 bg-white/15 backdrop-blur-sm text-white px-3 py-1 rounded-full text-xs font-medium">
                        <span class="material-symbols-outlined text-[15px]">location_on</span>
                        Kec. {{ $umkm->kecamatan }}
                    </span>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <button type="button" onclick="openProfilModal()"
                    class="inline-flex items-center gap-2 bg-on-primary text-primary hover:bg-primary-fixed transition-all px-4 py-2.5 rounded-xl text-xs font-bold shadow-md active:scale-95">
                    <span class="material-symbols-outlined text-[18px]">edit</span>
                    Edit Profil Usaha
                </button>
                <a href="{{ route('offtaker.pesanan.index') }}"
                    class="inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-300 text-amber-950 transition-all px-4 py-2.5 rounded-xl text-xs font-bold shadow-md">
                    <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
                    Pesanan ({{ $pesananMenungguCount }})
                </a>
                <a href="{{ route('marketplace.toko', [$umkm->id, $umkm->slug]) }}" target="_blank"
                    class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 text-white transition-all px-4 py-2.5 rounded-xl text-xs font-bold border border-white/20">
                    <span class="material-symbols-outlined text-[18px]">storefront</span>
                    Katalog Publik
                </a>
            </div>
        </div>
    </section>

    <!-- 2. Summary Cards Grid -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-surface-container-lowest rounded-2xl p-5 shadow-sm border border-outline-variant/30 flex flex-col justify-between hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2.5 bg-surface-container text-primary rounded-xl">
                    <span class="material-symbols-outlined text-[24px]">inventory_2</span>
                </div>
                <span class="text-xs font-semibold text-on-surface-variant bg-surface-container-low px-2 py-0.5 rounded-md">
                    +{{ $produkBaruBulanIni }} bln ini
                </span>
            </div>
            <div>
                <p class="text-xs font-medium text-on-surface-variant mb-1">Total Produk &amp; Stok</p>
                <h3 class="text-2xl font-bold text-on-surface">{{ $totalProduk }} <span class="text-sm font-normal text-on-surface-variant">produk</span></h3>
                <p class="text-xs text-emerald-700 font-semibold mt-1">Total Stok: {{ number_format($totalStok) }} unit</p>
            </div>
        </div>

        <div class="bg-surface-container-lowest rounded-2xl p-5 shadow-sm border border-outline-variant/30 flex flex-col justify-between hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2.5 bg-amber-50 text-amber-700 rounded-xl">
                    <span class="material-symbols-outlined text-[24px]">shopping_bag</span>
                </div>
                <span class="text-xs font-semibold text-amber-800 bg-amber-100 px-2 py-0.5 rounded-md">
                    {{ $pesananDisetujuiCount }} disanggupi
                </span>
            </div>
            <div>
                <p class="text-xs font-medium text-on-surface-variant mb-1">Pesanan Menunggu Konfirmasi</p>
                <h3 class="text-2xl font-bold text-on-surface">{{ $pesananMenungguCount }} <span class="text-sm font-normal text-on-surface-variant">pesanan</span></h3>
            </div>
        </div>

        <div class="bg-surface-container-lowest rounded-2xl p-5 shadow-sm border border-outline-variant/30 flex flex-col justify-between hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2.5 bg-indigo-50 text-indigo-700 rounded-xl">
                    <span class="material-symbols-outlined text-[24px]">category</span>
                </div>
                <a href="{{ route('offtaker.kategori.index') }}" class="text-xs font-bold text-primary hover:underline">Kelola &rarr;</a>
            </div>
            <div>
                <p class="text-xs font-medium text-on-surface-variant mb-1">Kategori Kustom Saya</p>
                <h3 class="text-2xl font-bold text-on-surface">{{ $totalKategoriKustom }} <span class="text-sm font-normal text-on-surface-variant">kategori</span></h3>
            </div>
        </div>

        <div class="bg-surface-container-lowest rounded-2xl p-5 shadow-sm border border-outline-variant/30 flex flex-col justify-between hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2.5 bg-surface-container text-primary rounded-xl">
                    <span class="material-symbols-outlined text-[24px]">visibility</span>
                </div>
                <span class="text-xs font-semibold text-on-surface-variant bg-surface-container-low px-2 py-0.5 rounded-md">
                    Katalog Publik
                </span>
            </div>
            <div>
                <p class="text-xs font-medium text-on-surface-variant mb-1">Total Dilihat di Katalog</p>
                <h3 class="text-2xl font-bold text-on-surface">{{ number_format($totalViews) }} <span class="text-sm font-normal text-on-surface-variant">kali</span></h3>
            </div>
        </div>
    </section>

    <!-- 3. Pesanan Masuk Terbaru -->
    <section class="bg-surface-container-lowest rounded-2xl p-5 sm:p-6 shadow-sm border border-outline-variant/30 space-y-4">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h3 class="text-base sm:text-lg font-extrabold text-on-surface">Pesanan Masuk Terbaru</h3>
                <p class="text-xs text-on-surface-variant">Tinjau pesanan dari pembeli untuk disanggupi (ACC) atau ditolak.</p>
            </div>
            <a href="{{ route('offtaker.pesanan.index') }}" class="text-xs font-bold text-primary hover:underline inline-flex items-center gap-1">
                Lihat Semua <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs sm:text-sm text-left">
                <thead class="text-[11px] uppercase text-on-surface-variant bg-surface-container-low">
                    <tr>
                        <th class="px-4 py-2.5 rounded-l-lg">Kode</th>
                        <th class="px-4 py-2.5">Pemesan</th>
                        <th class="px-4 py-2.5">Produk</th>
                        <th class="px-4 py-2.5">Jumlah</th>
                        <th class="px-4 py-2.5">Total</th>
                        <th class="px-4 py-2.5">Status</th>
                        <th class="px-4 py-2.5 rounded-r-lg text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @forelse($recentPesanans as $pesanan)
                        <tr class="hover:bg-surface/60">
                            <td class="px-4 py-3 font-bold text-primary">{{ $pesanan->kode_pesanan }}</td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-on-surface">{{ $pesanan->nama_pemesan }}</div>
                                <div class="text-[11px] text-on-surface-variant">{{ $pesanan->no_hp_pemesan }}</div>
                            </td>
                            <td class="px-4 py-3 font-medium text-on-surface">
                                @if($pesanan->items_list->count() > 1)
                                    {{ $pesanan->items_list->first()->nama_produk }} <span class="text-[11px] text-primary font-bold">(+{{ $pesanan->items_list->count() - 1 }} item)</span>
                                @else
                                    {{ $pesanan->items_list->first()->nama_produk ?? '-' }}
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $pesanan->items_list->count() }} item ({{ $pesanan->jumlah }} qty)</td>
                            <td class="px-4 py-3 font-bold text-primary">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                @if($pesanan->status === 'menunggu')
                                    <span class="bg-amber-100 text-amber-800 text-[11px] font-bold px-2.5 py-0.5 rounded-full">Menunggu</span>
                                @elseif($pesanan->status === 'disetujui')
                                    <span class="bg-emerald-100 text-emerald-800 text-[11px] font-bold px-2.5 py-0.5 rounded-full">Disanggupi</span>
                                @else
                                    <span class="bg-red-100 text-red-800 text-[11px] font-bold px-2.5 py-0.5 rounded-full">Ditolak</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('offtaker.pesanan.index') }}" class="text-xs font-bold text-primary hover:underline">Kelola</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-xs text-on-surface-variant">
                                Belum ada pesanan masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- 4. Produk Terbaru -->
    <section class="space-y-3">
        <div class="flex items-center justify-between">
            <h3 class="text-base sm:text-lg font-extrabold text-on-surface">Produk &amp; Stok Terbaru</h3>
            <a href="{{ route('offtaker.produk.index') }}" class="text-xs font-bold text-primary hover:underline inline-flex items-center gap-1">
                Kelola Produk <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @forelse($recentProducts as $item)
                <div class="bg-surface-container-lowest rounded-2xl p-4 shadow-sm border border-outline-variant/30 flex flex-col gap-2">
                    <div class="aspect-video rounded-xl overflow-hidden bg-surface-container-low">
                        <img src="{{ \App\Helpers\FotoHelper::produk($item->foto) }}" alt="{{ $item->nama_produk }}" class="w-full h-full object-cover" />
                    </div>
                    <div class="flex items-center justify-between gap-2 text-[11px]">
                        <span class="font-bold text-primary bg-primary/10 px-2 py-0.5 rounded-md">{{ $item->kategori }}</span>
                        <span class="font-bold {{ $item->stok > 0 ? 'text-emerald-700' : 'text-red-600' }}">Stok: {{ $item->stok }}</span>
                    </div>
                    <h4 class="font-bold text-sm text-on-surface line-clamp-1">{{ $item->nama_produk }}</h4>
                    <div class="text-sm font-extrabold text-primary">Rp {{ number_format($item->harga, 0, ',', '.') }} <span class="text-[11px] font-normal text-on-surface-variant">/ {{ $item->satuan ?? 'unit' }}</span></div>
                </div>
            @empty
                <div class="col-span-full bg-surface-container-lowest rounded-2xl p-8 text-center border border-dashed border-outline-variant/40 text-xs text-on-surface-variant">
                    Belum ada produk. <a href="{{ route('offtaker.produk.create') }}" class="font-bold text-primary hover:underline">Tambah produk pertama Anda</a>.
                </div>
            @endforelse
        </div>
    </section>
@endsection
