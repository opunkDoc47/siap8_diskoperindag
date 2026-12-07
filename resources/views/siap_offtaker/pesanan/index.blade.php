@extends('siap_layouts.umkm')

@section('title', 'Pesanan Masuk - Portal Off-taker')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight">
                Daftar Pesanan Masuk
            </h2>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-1">
                Kelola pesanan dari pembeli. Pilih <strong>ACC / Sanggupi</strong> untuk menerima pesanan (stok produk otomatis berkurang) atau <strong>Tolak</strong> jika tidak tersedia.
            </p>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="bg-surface-container-lowest rounded-2xl p-4 shadow-sm border border-outline-variant/30 space-y-3">
        <div class="flex items-center gap-2 overflow-x-auto pb-1">
            <a href="{{ route('offtaker.pesanan.index', request()->except(['status', 'page'])) }}"
                class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ !request('status') || request('status') === 'all' ? 'bg-primary text-white shadow-sm' : 'bg-surface text-on-surface-variant hover:bg-surface-container' }}">
                Semua ({{ $totalSemua }})
            </a>
            <a href="{{ route('offtaker.pesanan.index', array_merge(request()->except(['status', 'page']), ['status' => 'menunggu'])) }}"
                class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ request('status') === 'menunggu' ? 'bg-amber-500 text-white shadow-sm' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                Menunggu ({{ $totalMenunggu }})
            </a>
            <a href="{{ route('offtaker.pesanan.index', array_merge(request()->except(['status', 'page']), ['status' => 'disetujui'])) }}"
                class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ request('status') === 'disetujui' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                Disanggupi ({{ $totalDisetujui }})
            </a>
            <a href="{{ route('offtaker.pesanan.index', array_merge(request()->except(['status', 'page']), ['status' => 'ditolak'])) }}"
                class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ request('status') === 'ditolak' ? 'bg-red-600 text-white shadow-sm' : 'bg-red-50 text-red-700 border border-red-200' }}">
                Ditolak ({{ $totalDitolak }})
            </a>
        </div>

        <form action="{{ route('offtaker.pesanan.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2 pt-2 border-t border-outline-variant/20">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <div class="relative flex-1 sm:max-w-sm">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">search</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode pesanan, pemesan, atau produk..."
                    class="w-full pl-9 pr-3 py-2 bg-surface text-xs rounded-xl border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none" />
            </div>
            <button type="submit" class="px-4 py-2 bg-primary text-white text-xs font-bold rounded-xl hover:bg-primary-container transition-colors">
                Cari
            </button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('offtaker.pesanan.index') }}" class="px-3 py-2 text-xs font-semibold text-error hover:underline flex items-center">Reset</a>
            @endif
        </form>
    </div>

    <!-- Orders List -->
    <div class="space-y-4 pb-8">
        @forelse($pesanans as $pesanan)
            <div class="bg-surface-container-lowest rounded-2xl p-5 shadow-sm border border-outline-variant/30 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="space-y-2 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs font-extrabold text-primary bg-primary/10 px-2.5 py-1 rounded-lg">{{ $pesanan->kode_pesanan }}</span>
                        @if($pesanan->status === 'menunggu')
                            <span class="bg-amber-100 text-amber-800 text-[11px] font-bold px-2.5 py-0.5 rounded-full">Menunggu Konfirmasi</span>
                        @elseif($pesanan->status === 'disetujui')
                            <span class="bg-emerald-100 text-emerald-800 text-[11px] font-bold px-2.5 py-0.5 rounded-full">Disanggupi / ACC</span>
                        @else
                            <span class="bg-red-100 text-red-800 text-[11px] font-bold px-2.5 py-0.5 rounded-full">Ditolak</span>
                        @endif
                        <span class="text-[11px] text-on-surface-variant">{{ $pesanan->created_at->format('d M Y, H:i') }}</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                        <div>
                            <p class="text-[11px] text-on-surface-variant font-medium mb-1">Produk Dipesan ({{ $pesanan->items_list->count() }} item)</p>
                            <div class="space-y-1.5">
                                @foreach($pesanan->items_list as $item)
                                    <div class="text-xs bg-surface rounded-lg px-2.5 py-1.5 border border-outline-variant/20">
                                        <div class="font-bold text-on-surface">{{ $item->nama_produk }}</div>
                                        <div class="text-primary font-semibold">
                                            {{ $item->jumlah }} {{ $item->satuan ?? 'unit' }} &times; Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                                            = Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                        </div>
                                        @if(!empty($item->catatan))
                                            <div class="text-[11px] text-amber-800 bg-amber-50/80 px-2 py-0.5 rounded mt-1">Ket: {{ $item->catatan }}</div>
                                        @endif
                                        @if($item->produk)
                                            <div class="text-[10px] text-on-surface-variant mt-0.5">Stok saat ini: <strong>{{ $item->produk->stok }} {{ $item->produk->satuan ?? 'unit' }}</strong></div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <p class="text-xs font-extrabold text-primary mt-2">
                                Total Pesanan: Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-[11px] text-on-surface-variant font-medium">Informasi Pemesan</p>
                            <p class="font-bold text-sm text-on-surface">
                                {{ $pesanan->nama_usaha_pemesan ? $pesanan->nama_usaha_pemesan . ' (' . $pesanan->nama_pemesan . ')' : $pesanan->nama_pemesan }}
                            </p>
                            <p class="text-xs text-on-surface-variant">
                                HP/WA: <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $pesanan->no_hp_pemesan) }}" target="_blank" class="text-emerald-700 font-semibold hover:underline">{{ $pesanan->no_hp_pemesan }}</a>
                            </p>
                            @if($pesanan->alamat_pemesan)
                                <p class="text-[11px] text-on-surface-variant mt-0.5">Alamat: {{ $pesanan->alamat_pemesan }}</p>
                            @endif
                        </div>
                    </div>

                    @if($pesanan->catatan_pemesan)
                        <div class="text-xs bg-surface-container-low rounded-xl px-3 py-2 text-on-surface">
                            <span class="font-bold">Catatan Pemesan:</span> {{ $pesanan->catatan_pemesan }}
                        </div>
                    @endif

                    @if($pesanan->catatan_penjual)
                        <div class="text-xs bg-surface rounded-xl px-3 py-2 border border-outline-variant/30 text-on-surface">
                            <span class="font-bold">Catatan Anda:</span> {{ $pesanan->catatan_penjual }}
                        </div>
                    @endif
                </div>

                @if($pesanan->status === 'menunggu')
                    <div class="flex flex-col sm:flex-row lg:flex-col gap-2 shrink-0 lg:w-52">
                        <button type="button" onclick="openResponModal('approve', '{{ route('offtaker.pesanan.approve', $pesanan->id) }}', '{{ $pesanan->kode_pesanan }}')"
                            class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-4 rounded-xl text-xs flex items-center justify-center gap-1.5 shadow-sm transition-colors">
                            <span class="material-symbols-outlined text-[17px]">check_circle</span>
                            ACC / Sanggupi
                        </button>
                        <button type="button" onclick="openResponModal('reject', '{{ route('offtaker.pesanan.reject', $pesanan->id) }}', '{{ $pesanan->kode_pesanan }}')"
                            class="w-full bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 font-bold py-2.5 px-4 rounded-xl text-xs flex items-center justify-center gap-1.5 transition-colors">
                            <span class="material-symbols-outlined text-[17px]">cancel</span>
                            Tolak Pesanan
                        </button>
                    </div>
                @elseif($pesanan->status === 'disetujui')
                    @php
                        $waPembeli = preg_replace('/[^0-9]/', '', $pesanan->no_hp_pemesan);
                        if (str_starts_with($waPembeli, '0')) {
                            $waPembeli = '62' . substr($waPembeli, 1);
                        }
                        $waItemsText = $pesanan->items_list->map(fn($it) => "- {$it->nama_produk} ({$it->jumlah} {$it->satuan})")->implode("\n");
                        $waKonfirmasi = "Halo {$pesanan->nama_pemesan}, kami dari *{$umkm->nama_usaha}*. Pesanan *{$pesanan->kode_pesanan}*:\n{$waItemsText}\nTotal: Rp " . number_format($pesanan->total_harga, 0, ',', '.') . "\nsudah kami ACC/sanggupi. Mari kita koordinasikan pengiriman & pembayarannya.";
                    @endphp
                    <div class="shrink-0 lg:w-52">
                        <a href="https://wa.me/{{ $waPembeli }}?text={{ urlencode($waKonfirmasi) }}" target="_blank" rel="noopener"
                            class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-4 rounded-xl text-xs flex items-center justify-center gap-1.5 shadow-sm transition-colors">
                            <i class="fa-brands fa-whatsapp text-[16px]"></i>
                            Hubungi Pembeli (WA)
                        </a>
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-surface-container-lowest rounded-2xl p-12 text-center border-2 border-dashed border-outline-variant/40">
                <span class="material-symbols-outlined text-[48px] text-outline mb-2">shopping_bag</span>
                <h3 class="font-bold text-base text-on-surface mb-1">Belum Ada Pesanan</h3>
                <p class="text-xs text-on-surface-variant">Pesanan yang masuk dari marketplace publik akan tampil di sini.</p>
            </div>
        @endforelse

        <div>
            {{ $pesanans->links() }}
        </div>
    </div>

    <!-- Modal Konfirmasi ACC / Tolak -->
    <div id="responModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm hidden">
        <div class="bg-surface-container-lowest rounded-2xl w-full max-w-md shadow-2xl border border-outline-variant/30 overflow-hidden">
            <div id="responHeader" class="px-5 py-4 bg-primary text-white flex items-center justify-between">
                <h3 id="responTitle" class="font-bold text-sm">Konfirmasi Pesanan</h3>
                <button type="button" onclick="closeResponModal()" class="text-white/80 hover:text-white">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>
            <form id="responForm" method="POST" action="" class="p-5 space-y-4">
                @csrf
                <p id="responDesc" class="text-xs text-on-surface-variant"></p>
                <div>
                    <label class="block text-xs font-bold text-on-surface mb-1">Catatan (Opsional)</label>
                    <textarea name="catatan_penjual" rows="3" placeholder="Tulis catatan konfirmasi atau alasan penolakan..."
                        class="w-full px-3.5 py-2 text-xs bg-surface rounded-xl border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeResponModal()" class="px-4 py-2 text-xs font-semibold text-on-surface-variant hover:bg-surface-container rounded-xl">Batal</button>
                    <button id="responSubmitBtn" type="submit" class="px-4 py-2 text-xs font-bold text-white rounded-xl shadow-sm">Konfirmasi</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openResponModal(type, actionUrl, kode) {
        const form = document.getElementById('responForm');
        const title = document.getElementById('responTitle');
        const desc = document.getElementById('responDesc');
        const btn = document.getElementById('responSubmitBtn');

        form.action = actionUrl;

        if (type === 'approve') {
            title.innerText = 'ACC / Sanggupi Pesanan ' + kode;
            desc.innerText = 'Pesanan akan disetujui dan stok produk akan otomatis berkurang sesuai jumlah pesanan.';
            btn.innerText = 'Ya, ACC Pesanan';
            btn.className = 'px-4 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-sm';
        } else {
            title.innerText = 'Tolak Pesanan ' + kode;
            desc.innerText = 'Pesanan akan ditandai sebagai ditolak dan stok produk tidak berubah.';
            btn.innerText = 'Ya, Tolak Pesanan';
            btn.className = 'px-4 py-2 text-xs font-bold text-white bg-red-600 hover:bg-red-700 rounded-xl shadow-sm';
        }

        document.getElementById('responModal').classList.remove('hidden');
    }

    function closeResponModal() {
        document.getElementById('responModal').classList.add('hidden');
    }
</script>
@endpush
