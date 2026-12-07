@extends('siap_layouts.pembeli')

@section('title', 'Pesanan Saya - Portal Pembeli')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-on-surface">Daftar Pesanan Saya</h2>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-1">
                Pesanan yang sudah <strong>Disanggupi (ACC)</strong> oleh Off-taker dapat langsung dilanjutkan lewat tombol WhatsApp.
            </p>
        </div>
        <a href="{{ route('marketplace.index') }}" class="inline-flex items-center gap-1.5 bg-primary hover:bg-primary-container text-white text-xs font-bold px-4 py-2.5 rounded-xl transition self-start">
            <span class="material-symbols-outlined text-[17px]">add_shopping_cart</span>
            Pesan Bahan Baku Lagi
        </a>
    </div>

    <!-- Filter & Search -->
    <div class="bg-white rounded-2xl p-4 border border-outline-variant/30 shadow-sm space-y-3">
        <div class="flex items-center gap-2 overflow-x-auto pb-1">
            <a href="{{ route('pembeli.pesanan.index', request()->except(['status', 'page'])) }}"
                class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap {{ !request('status') || request('status') === 'all' ? 'bg-primary text-white' : 'bg-surface text-on-surface-variant' }}">
                Semua ({{ $totalSemua }})
            </a>
            <a href="{{ route('pembeli.pesanan.index', array_merge(request()->except(['status', 'page']), ['status' => 'menunggu'])) }}"
                class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap {{ request('status') === 'menunggu' ? 'bg-amber-500 text-white' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                Menunggu ({{ $totalMenunggu }})
            </a>
            <a href="{{ route('pembeli.pesanan.index', array_merge(request()->except(['status', 'page']), ['status' => 'disetujui'])) }}"
                class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap {{ request('status') === 'disetujui' ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                Disanggupi / ACC ({{ $totalDisetujui }})
            </a>
            <a href="{{ route('pembeli.pesanan.index', array_merge(request()->except(['status', 'page']), ['status' => 'ditolak'])) }}"
                class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap {{ request('status') === 'ditolak' ? 'bg-red-600 text-white' : 'bg-red-50 text-red-700 border border-red-200' }}">
                Ditolak ({{ $totalDitolak }})
            </a>
        </div>

        <form action="{{ route('pembeli.pesanan.index') }}" method="GET" class="flex gap-2 pt-2 border-t border-outline-variant/20">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode pesanan, produk, atau nama toko..."
                class="flex-1 sm:max-w-sm px-3.5 py-2 text-xs bg-surface rounded-xl border border-outline-variant" />
            <button type="submit" class="px-4 py-2 bg-primary text-white text-xs font-bold rounded-xl">Cari</button>
        </form>
    </div>

    <!-- Orders -->
    <div class="space-y-4">
        @forelse($pesanans as $p)
            @php
                $waPenjual = preg_replace('/[^0-9]/', '', $p->umkm->no_hp ?? '');
                if (str_starts_with($waPenjual, '0')) {
                    $waPenjual = '62' . substr($waPenjual, 1);
                }
                $waItemsText = $p->items_list->map(fn($it) => "- {$it->nama_produk} ({$it->jumlah} {$it->satuan})")->implode("\n");
                $waMsg = "Halo {$p->umkm->nama_usaha}, saya dari *{$pembeli->nama_usaha}* ({$pembeli->nama_pic}). Pesanan saya *{$p->kode_pesanan}*:\n{$waItemsText}\nTotal: Rp " . number_format($p->total_harga, 0, ',', '.') . "\nsudah disanggupi (ACC). Mohon info kelanjutan pengiriman ke {$p->alamat_pemesan}.";
            @endphp
            <div class="bg-white rounded-2xl p-5 border border-outline-variant/30 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex items-start gap-4 flex-1">
                    @if($p->produk)
                        <img src="{{ \App\Helpers\FotoHelper::produk($p->produk->foto) }}" alt="{{ $p->produk->nama_produk }}" class="w-16 h-16 rounded-xl object-cover shrink-0 border border-outline-variant/30" />
                    @endif
                    <div class="space-y-1 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs font-extrabold text-primary bg-primary/10 px-2.5 py-0.5 rounded-lg">{{ $p->kode_pesanan }}</span>
                            @if($p->status === 'menunggu')
                                <span class="bg-amber-100 text-amber-800 text-[11px] font-bold px-2.5 py-0.5 rounded-full">Menunggu Konfirmasi Off-taker</span>
                            @elseif($p->status === 'disetujui')
                                <span class="bg-emerald-100 text-emerald-800 text-[11px] font-bold px-2.5 py-0.5 rounded-full">Disanggupi (ACC)</span>
                            @else
                                <span class="bg-red-100 text-red-800 text-[11px] font-bold px-2.5 py-0.5 rounded-full">Ditolak</span>
                            @endif
                            <span class="text-[11px] text-on-surface-variant">{{ $p->created_at->format('d M Y, H:i') }}</span>
                        </div>

                        <div class="space-y-1 mt-1">
                            @foreach($p->items_list as $it)
                                <div class="text-xs sm:text-sm font-bold text-on-surface">
                                    {{ $it->nama_produk }}
                                    <span class="font-normal text-xs text-on-surface-variant">({{ $it->jumlah }} {{ $it->satuan }} &times; Rp {{ number_format($it->harga_satuan, 0, ',', '.') }})</span>
                                    @if(!empty($it->catatan))
                                        <div class="text-[11px] font-normal text-amber-800 mt-0.5">Ket: {{ $it->catatan }}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <p class="text-xs text-on-surface-variant pt-1">
                            Penjual: <strong class="text-on-surface">{{ $p->umkm->nama_usaha ?? '-' }}</strong>
                            &bull; Total: <strong class="text-primary text-sm">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</strong>
                        </p>

                        @if($p->catatan_penjual)
                            <div class="mt-2 text-xs bg-surface-container-low rounded-xl px-3 py-2 text-on-surface">
                                <strong>Pesan dari Off-taker:</strong> {{ $p->catatan_penjual }}
                            </div>
                        @endif
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row lg:flex-col gap-2 shrink-0 lg:w-56">
                    @if($p->status === 'disetujui' && $waPenjual)
                        <a href="https://wa.me/{{ $waPenjual }}?text={{ urlencode($waMsg) }}" target="_blank" rel="noopener"
                            class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-4 rounded-xl text-xs flex items-center justify-center gap-2 shadow-sm transition">
                            <i class="fa-brands fa-whatsapp text-[17px]"></i>
                            Lanjutkan via WhatsApp
                        </a>
                    @endif
                    @if($p->produk)
                        <a href="{{ route('marketplace.show', [$p->produk->id, $p->produk->slug]) }}"
                            class="w-full bg-surface hover:bg-surface-container text-primary font-bold py-2 px-4 rounded-xl text-xs flex items-center justify-center gap-1.5 border border-outline-variant/40 transition">
                            <span class="material-symbols-outlined text-[16px]">replay</span>
                            Pesan Lagi
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl p-12 text-center border-2 border-dashed border-outline-variant/40">
                <span class="material-symbols-outlined text-[48px] text-outline mb-2">receipt_long</span>
                <h3 class="font-bold text-base text-on-surface">Belum Ada Pesanan</h3>
                <p class="text-xs text-on-surface-variant mt-1 mb-4">Yuk mulai pesan bahan baku atau produk lokal dari Off-taker Lombok Utara.</p>
                <a href="{{ route('marketplace.index') }}" class="inline-flex items-center gap-1.5 bg-primary text-white font-bold px-4 py-2 rounded-xl text-xs">
                    Buka Katalog Produk
                </a>
            </div>
        @endforelse

        <div>{{ $pesanans->links() }}</div>
    </div>
@endsection
