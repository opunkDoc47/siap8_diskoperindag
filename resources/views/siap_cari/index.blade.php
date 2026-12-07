@extends('siap_layouts.admin')

@section('title', 'Hasil Pencarian')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="font-headline-xl text-headline-xl font-bold text-on-surface">Hasil Pencarian</h1>
        <p class="text-sm text-on-surface-variant mt-1">
            @if($q)
                Menampilkan <span class="font-semibold text-on-surface">{{ $total }}</span> hasil untuk "<span class="font-semibold text-primary">{{ $q }}</span>"
            @else
                Ketik kata kunci untuk mencari data di SIAP UMKM.
            @endif
        </p>
    </div>

    @if($q === '')
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 flex flex-col items-center text-center">
            <span class="material-symbols-outlined text-[56px] text-gray-300" style="font-variation-settings: 'FILL' 0;">search</span>
            <p class="mt-3 text-sm text-gray-500 max-w-md">Gunakan kolom pencarian di kanan atas untuk mencari UMKM, produk unggulan, katalog, event, pelatihan, mitra, atau transaksi.</p>
        </div>
    @elseif($total === 0)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 flex flex-col items-center text-center">
            <span class="material-symbols-outlined text-[56px] text-gray-300" style="font-variation-settings: 'FILL' 0;">search_off</span>
            <p class="mt-3 text-sm text-gray-500">Tidak ditemukan hasil untuk "<span class="font-semibold text-gray-800">{{ $q }}</span>".</p>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Data UMKM -->
            @if($results['umkms']->count())
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <div class="flex items-center gap-3 mb-3 border-b border-gray-100 pb-3">
                    <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 0;">database</span>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800 flex-1">Data UMKM</h3>
                    <span class="text-xs font-semibold text-gray-500 bg-gray-50 border border-gray-100 px-2 py-0.5 rounded-full">{{ $results['umkms']->count() }}</span>
                </div>
                <ul class="divide-y divide-gray-50">
                    @foreach($results['umkms'] as $umkm)
                    <li>
                        <a href="{{ route('umkm.show', $umkm->id) }}" class="flex items-center gap-4 py-3.5 group">
                            <img src="{{ \App\Helpers\FotoHelper::umkm($umkm->foto) }}" alt="{{ $umkm->nama_usaha }}" class="w-14 h-14 rounded-xl object-cover border border-gray-100 shrink-0">
                            <div class="flex-1 min-w-0">
                                <p class="text-base font-semibold text-gray-900 truncate group-hover:text-primary">{{ $umkm->nama_usaha }}</p>
                                <p class="text-sm text-gray-500 truncate">{{ $umkm->kecamatan ?? '-' }} · {{ $umkm->sektor_usaha ?? '-' }}</p>
                            </div>
                            <span class="material-symbols-outlined text-[26px] text-gray-300 group-hover:text-primary shrink-0" style="font-variation-settings: 'FILL' 0;">chevron_right</span>
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Produk -->
            @if($results['produks']->count())
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <div class="flex items-center gap-3 mb-3 border-b border-gray-100 pb-3">
                    <div class="w-9 h-9 rounded-lg bg-green-50 text-green-600 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 0;">award_star</span>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800 flex-1">Produk</h3>
                    <span class="text-xs font-semibold text-gray-500 bg-gray-50 border border-gray-100 px-2 py-0.5 rounded-full">{{ $results['produks']->count() }}</span>
                </div>
                <ul class="divide-y divide-gray-50">
                    @foreach($results['produks'] as $produk)
                    <li>
                        <a href="{{ route('produk.show', $produk->id) }}" class="flex items-center gap-4 py-3.5 group">
                            <img src="{{ \App\Helpers\FotoHelper::produk($produk->foto) }}" alt="{{ $produk->nama_produk }}" class="w-14 h-14 rounded-xl object-cover border border-gray-100 shrink-0">
                            <div class="flex-1 min-w-0">
                                <p class="text-base font-semibold text-gray-900 truncate group-hover:text-primary">{{ $produk->nama_produk }}</p>
                                <p class="text-sm text-gray-500 truncate">{{ $produk->kategori ?? '-' }} · Rp{{ number_format($produk->harga, 0, ',', '.') }}</p>
                            </div>
                            <span class="material-symbols-outlined text-[26px] text-gray-300 group-hover:text-primary shrink-0" style="font-variation-settings: 'FILL' 0;">chevron_right</span>
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Katalog -->
            @if($results['katalogs']->count())
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <div class="flex items-center gap-3 mb-3 border-b border-gray-100 pb-3">
                    <div class="w-9 h-9 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 0;">menu_book</span>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800 flex-1">Katalog Digital</h3>
                    <span class="text-xs font-semibold text-gray-500 bg-gray-50 border border-gray-100 px-2 py-0.5 rounded-full">{{ $results['katalogs']->count() }}</span>
                </div>
                <ul class="divide-y divide-gray-50">
                    @foreach($results['katalogs'] as $katalog)
                    <li>
                        <a href="{{ route('katalog.show', $katalog->id) }}" class="flex items-center gap-4 py-3.5 group">
                            @if($katalog->cover_image)
                            <img src="{{ \App\Helpers\FotoHelper::url($katalog->cover_image, 'produk') }}" alt="{{ $katalog->judul }}" class="w-14 h-14 rounded-xl object-cover border border-gray-100 shrink-0">
                            @else
                            <div class="w-14 h-14 rounded-xl bg-gray-100 text-gray-400 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-book text-sm"></i>
                            </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <p class="text-base font-semibold text-gray-900 truncate group-hover:text-primary">{{ $katalog->judul }}</p>
                                <p class="text-sm text-gray-500 truncate">{{ $katalog->umkm->nama_usaha ?? '-' }} · {{ $katalog->kategori ?? '-' }}</p>
                            </div>
                            <span class="material-symbols-outlined text-[26px] text-gray-300 group-hover:text-primary shrink-0" style="font-variation-settings: 'FILL' 0;">chevron_right</span>
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Event -->
            @if($results['events']->count())
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <div class="flex items-center gap-3 mb-3 border-b border-gray-100 pb-3">
                    <div class="w-9 h-9 rounded-lg bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 0;">event</span>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800 flex-1">Event & Bazar</h3>
                    <span class="text-xs font-semibold text-gray-500 bg-gray-50 border border-gray-100 px-2 py-0.5 rounded-full">{{ $results['events']->count() }}</span>
                </div>
                <ul class="divide-y divide-gray-50">
                    @foreach($results['events'] as $event)
                    <li>
                        <a href="{{ route('events.show', $event->id) }}" class="flex items-center gap-4 py-3.5 group">
                            <div class="w-14 h-14 rounded-xl bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                                <i class="fa-regular fa-calendar text-sm"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-base font-semibold text-gray-900 truncate group-hover:text-primary">{{ $event->name }}</p>
                                <p class="text-sm text-gray-500 truncate">{{ $event->location ?? '-' }} · {{ $event->date_range }}</p>
                            </div>
                            <span class="material-symbols-outlined text-[26px] text-gray-300 group-hover:text-primary shrink-0" style="font-variation-settings: 'FILL' 0;">chevron_right</span>
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Pelatihan -->
            @if($results['pelatihans']->count())
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <div class="flex items-center gap-3 mb-3 border-b border-gray-100 pb-3">
                    <div class="w-9 h-9 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 0;">school</span>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800 flex-1">Pelatihan</h3>
                    <span class="text-xs font-semibold text-gray-500 bg-gray-50 border border-gray-100 px-2 py-0.5 rounded-full">{{ $results['pelatihans']->count() }}</span>
                </div>
                <ul class="divide-y divide-gray-50">
                    @foreach($results['pelatihans'] as $pelatihan)
                    <li>
                        <a href="{{ route('pelatihan.show', $pelatihan->id) }}" class="flex items-center gap-4 py-3.5 group">
                            <div class="w-14 h-14 rounded-xl bg-orange-50 text-orange-500 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-graduation-cap text-sm"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-base font-semibold text-gray-900 truncate group-hover:text-primary">{{ $pelatihan->judul }}</p>
                                <p class="text-sm text-gray-500 truncate">{{ $pelatihan->lokasi ?? '-' }} · {{ $pelatihan->tanggal_pelaksanaan ? \Carbon\Carbon::parse($pelatihan->tanggal_pelaksanaan)->format('d M Y') : '-' }}</p>
                            </div>
                            <span class="material-symbols-outlined text-[26px] text-gray-300 group-hover:text-primary shrink-0" style="font-variation-settings: 'FILL' 0;">chevron_right</span>
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Mitra -->
            @if($results['mitras']->count())
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <div class="flex items-center gap-3 mb-3 border-b border-gray-100 pb-3">
                    <div class="w-9 h-9 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 0;">handshake</span>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800 flex-1">Mitra & Akses Pasar</h3>
                    <span class="text-xs font-semibold text-gray-500 bg-gray-50 border border-gray-100 px-2 py-0.5 rounded-full">{{ $results['mitras']->count() }}</span>
                </div>
                <ul class="divide-y divide-gray-50">
                    @foreach($results['mitras'] as $mitra)
                    <li>
                        <a href="{{ route('mitra.show', $mitra->id) }}" class="flex items-center gap-4 py-3.5 group">
                            @if($mitra->logo)
                            <img src="{{ asset('storage/' . $mitra->logo) }}" alt="{{ $mitra->nama_mitra }}" class="w-14 h-14 rounded-xl object-contain bg-white border border-gray-100 p-1 shrink-0">
                            @else
                            <div class="w-14 h-14 rounded-xl bg-gray-100 text-gray-400 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-building text-sm"></i>
                            </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <p class="text-base font-semibold text-gray-900 truncate group-hover:text-primary">{{ $mitra->nama_mitra }}</p>
                                <p class="text-sm text-gray-500 truncate">{{ $mitra->kategori ?? '-' }}</p>
                            </div>
                            <span class="material-symbols-outlined text-[26px] text-gray-300 group-hover:text-primary shrink-0" style="font-variation-settings: 'FILL' 0;">chevron_right</span>
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Transaksi -->
            @if($results['transaksis']->count())
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <div class="flex items-center gap-3 mb-3 border-b border-gray-100 pb-3">
                    <div class="w-9 h-9 rounded-lg bg-yellow-50 text-yellow-600 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 0;">payments</span>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800 flex-1">Transaksi</h3>
                    <span class="text-xs font-semibold text-gray-500 bg-gray-50 border border-gray-100 px-2 py-0.5 rounded-full">{{ $results['transaksis']->count() }}</span>
                </div>
                <ul class="divide-y divide-gray-50">
                    @foreach($results['transaksis'] as $transaksi)
                    <li>
                        <a href="{{ route('transaksi.show', $transaksi->id) }}" class="flex items-center gap-4 py-3.5 group">
                            <div class="w-14 h-14 rounded-xl bg-yellow-50 text-yellow-600 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-arrow-right-arrow-left text-sm"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-base font-semibold text-gray-900 truncate group-hover:text-primary">{{ $transaksi->keterangan ?? 'Transaksi' }}</p>
                                <p class="text-sm text-gray-500 truncate">{{ $transaksi->umkm->nama_usaha ?? '-' }} · Rp{{ number_format($transaksi->nominal, 0, ',', '.') }}</p>
                            </div>
                            <span class="material-symbols-outlined text-[26px] text-gray-300 group-hover:text-primary shrink-0" style="font-variation-settings: 'FILL' 0;">chevron_right</span>
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>
    @endif
</div>
@endsection
