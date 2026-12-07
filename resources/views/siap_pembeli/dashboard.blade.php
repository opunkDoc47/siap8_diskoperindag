@extends('siap_layouts.pembeli')

@section('title', 'Dashboard Pembeli - SIAP UMKM KLU')

@section('content')
    <!-- Welcome Banner -->
    <section class="bg-primary text-white rounded-2xl p-6 sm:p-8 shadow-lg relative overflow-hidden">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="space-y-2">
                <p class="text-xs font-bold text-primary-fixed-dim uppercase tracking-wider">
                    {{ $pembeli->jenis_usaha }} &bull; {{ $pembeli->kecamatan }}
                </p>
                <h2 class="text-2xl sm:text-3xl font-extrabold">{{ $pembeli->nama_usaha }}</h2>
                <p class="text-xs sm:text-sm text-white/80 max-w-xl">
                    Pesan bahan baku dan produk lokal Lombok Utara langsung dari Off-taker resmi binaan Diskoperindag. Setelah pesanan disanggupi, lanjutkan koordinasi pengiriman langsung via WhatsApp.
                </p>
            </div>
            <div class="flex flex-wrap gap-2.5 shrink-0">
                <a href="{{ route('marketplace.index') }}"
                    class="inline-flex items-center gap-2 bg-secondary-container text-on-secondary-container hover:bg-primary-fixed font-bold px-4 py-2.5 rounded-xl text-xs shadow-sm transition">
                    <span class="material-symbols-outlined text-[18px]">storefront</span>
                    Cari Bahan Baku
                </a>
                <a href="{{ route('pembeli.pesanan.index') }}"
                    class="inline-flex items-center gap-2 bg-white/15 hover:bg-white/25 text-white font-bold px-4 py-2.5 rounded-xl text-xs border border-white/20 transition">
                    <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                    Semua Pesanan
                </a>
            </div>
        </div>
    </section>

    <!-- 3-Step Flow Guide -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-4 border border-outline-variant/30 flex items-start gap-3">
            <div class="w-8 h-8 rounded-full bg-primary/10 text-primary font-extrabold text-sm flex items-center justify-center shrink-0">1</div>
            <div>
                <h4 class="font-bold text-xs text-on-surface">Pilih &amp; Ajukan Pesanan</h4>
                <p class="text-[11px] text-on-surface-variant mt-0.5">Pilih produk di Katalog atau Keranjang, lalu kirim pesanan ke Off-taker.</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-outline-variant/30 flex items-start gap-3">
            <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-800 font-extrabold text-sm flex items-center justify-center shrink-0">2</div>
            <div>
                <h4 class="font-bold text-xs text-on-surface">Konfirmasi Off-taker</h4>
                <p class="text-[11px] text-on-surface-variant mt-0.5">Off-taker memeriksa ketersediaan stok dan menyanggupi (ACC) pesanan Anda.</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-outline-variant/30 flex items-start gap-3">
            <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-sm flex items-center justify-center shrink-0">3</div>
            <div>
                <h4 class="font-bold text-xs text-on-surface">Lanjut via WhatsApp</h4>
                <p class="text-[11px] text-on-surface-variant mt-0.5">Setelah di-ACC, klik tombol WhatsApp untuk koordinasi kirim &amp; pembayaran langsung.</p>
            </div>
        </div>
    </section>

    <!-- KPI Cards -->
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-outline-variant/30 shadow-sm">
            <p class="text-xs text-on-surface-variant font-medium">Total Pesanan</p>
            <h3 class="text-2xl font-extrabold text-on-surface mt-1">{{ $totalPesanan }}</h3>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-outline-variant/30 shadow-sm">
            <p class="text-xs text-amber-700 font-medium">Menunggu ACC</p>
            <h3 class="text-2xl font-extrabold text-amber-600 mt-1">{{ $pesananMenunggu }}</h3>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-outline-variant/30 shadow-sm">
            <p class="text-xs text-emerald-700 font-medium">Disanggupi (ACC)</p>
            <h3 class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $pesananDisetujui }}</h3>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-outline-variant/30 shadow-sm">
            <p class="text-xs text-on-surface-variant font-medium">Total Nilai Disanggupi</p>
            <h3 class="text-xl sm:text-2xl font-extrabold text-primary mt-1">Rp {{ number_format($totalNilaiDisetujui, 0, ',', '.') }}</h3>
        </div>
    </section>

    <!-- Recent Orders -->
    <section class="bg-white rounded-2xl p-5 sm:p-6 border border-outline-variant/30 shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="font-extrabold text-base text-on-surface">Pesanan Terbaru Anda</h3>
                <p class="text-xs text-on-surface-variant">Pantau status konfirmasi dari Off-taker.</p>
            </div>
            <a href="{{ route('pembeli.pesanan.index') }}" class="text-xs font-bold text-primary hover:underline">Lihat Semua &rarr;</a>
        </div>

        <div class="space-y-3">
            @forelse($recentPesanans as $p)
                @php
                    $waPenjual = preg_replace('/[^0-9]/', '', $p->umkm->no_hp ?? '');
                    if (str_starts_with($waPenjual, '0')) {
                        $waPenjual = '62' . substr($waPenjual, 1);
                    }
                    $waItemsText = $p->items_list->map(fn($it) => "- {$it->nama_produk} ({$it->jumlah} {$it->satuan})")->implode("\n");
                    $waMsg = "Halo {$p->umkm->nama_usaha}, saya dari *{$pembeli->nama_usaha}* ({$pembeli->nama_pic}). Pesanan saya *{$p->kode_pesanan}*:\n{$waItemsText}\nTotal: Rp " . number_format($p->total_harga, 0, ',', '.') . "\nsudah di-ACC. Mohon info kelanjutan pengiriman & pembayarannya.";
                @endphp
                <div class="p-4 rounded-xl bg-surface border border-outline-variant/30 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs font-extrabold text-primary bg-primary/10 px-2 py-0.5 rounded">{{ $p->kode_pesanan }}</span>
                            @if($p->status === 'menunggu')
                                <span class="bg-amber-100 text-amber-800 text-[11px] font-bold px-2.5 py-0.5 rounded-full">Menunggu Konfirmasi</span>
                            @elseif($p->status === 'disetujui')
                                <span class="bg-emerald-100 text-emerald-800 text-[11px] font-bold px-2.5 py-0.5 rounded-full">Disanggupi (ACC)</span>
                            @else
                                <span class="bg-red-100 text-red-800 text-[11px] font-bold px-2.5 py-0.5 rounded-full">Ditolak</span>
                            @endif
                        </div>
                        <div class="font-bold text-sm text-on-surface">
                            @if($p->items_list->count() > 1)
                                {{ $p->items_list->first()->nama_produk }} <span class="text-xs font-semibold text-primary">(+{{ $p->items_list->count() - 1 }} item lainnya)</span>
                            @else
                                {{ $p->items_list->first()->nama_produk ?? '-' }} <span class="text-xs font-normal text-on-surface-variant">({{ $p->jumlah }} {{ $p->items_list->first()->satuan ?? 'unit' }})</span>
                            @endif
                        </div>
                        <div class="text-xs text-on-surface-variant">Penjual: <strong>{{ $p->umkm->nama_usaha ?? '-' }}</strong> &bull; Total: <strong class="text-primary">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</strong></div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        @if($p->status === 'disetujui' && $waPenjual)
                            <a href="https://wa.me/{{ $waPenjual }}?text={{ urlencode($waMsg) }}" target="_blank" rel="noopener"
                                class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2 rounded-xl shadow-sm transition">
                                <i class="fa-brands fa-whatsapp text-[16px]"></i>
                                Lanjutkan via WhatsApp
                            </a>
                        @elseif($p->produk)
                            <a href="{{ route('marketplace.show', [$p->produk->id, $p->produk->slug]) }}"
                                class="inline-flex items-center gap-1 text-xs font-bold text-primary hover:underline px-3 py-2">
                                Lihat Produk
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-xs text-on-surface-variant border-2 border-dashed border-outline-variant/40 rounded-xl">
                    Anda belum memiliki pesanan. <a href="{{ route('marketplace.index') }}" class="font-bold text-primary hover:underline">Mulai belanja bahan baku sekarang</a>.
                </div>
            @endforelse
        </div>
    </section>
@endsection
