@extends('siap_layouts.marketplace')

@section('title', (request('kategori') ? 'Produk ' . request('kategori') . ' - ' : (request('search') ? 'Cari "' . request('search') . '" - ' : '')) . 'SIAP UMKM KLU | Katalog Produk Unggulan Lombok Utara')
@section('canonical_url', request('kategori') ? route('marketplace.kategori', request('kategori')) : route('marketplace.index'))

@section('schema')
    {{-- WebSite & Organization Schema --}}
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "WebSite",
        "name": "SIAP UMKM Kabupaten Lombok Utara",
        "url": "{{ route('marketplace.index') }}",
        "potentialAction": {
            "@@type": "SearchAction",
            "target": "{{ route('marketplace.index') }}?search={search_term_string}",
            "query-input": "required name=search_term_string"
        }
    }
    </script>
@endsection

@section('content')
{{-- ===== Hero Banner ===== --}}
<section class="relative overflow-hidden rounded-2xl text-white mb-8 shadow-xl bg-emerald-950 border border-emerald-800/30 min-h-[290px] flex items-center">
    {{-- Background Image --}}
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/background.jpeg') }}" 
             alt="Pesona Alam dan Produk UMKM Kabupaten Lombok Utara" 
             class="w-full h-full object-cover object-[center_35%] sm:object-right filter brightness-[0.88] contrast-[1.05] transition-transform duration-700 hover:scale-105" />
    </div>

    {{-- Multi-layer Gradient Overlay for Optimal Readability & Aesthetics --}}
    <div class="absolute inset-0 z-[1] bg-gradient-to-r from-emerald-950/95 via-emerald-950/85 sm:via-emerald-950/70 to-emerald-950/30 sm:to-transparent"></div>
    <div class="absolute inset-0 z-[1] bg-gradient-to-t from-black/80 via-transparent to-black/40 sm:to-transparent"></div>
    
    {{-- Ambient Glow Orbs --}}
    <div class="absolute -left-10 -top-10 w-64 h-64 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none z-[2]"></div>
    <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-accent/20 rounded-full blur-3xl pointer-events-none z-[2]"></div>

    {{-- Content --}}
    <div class="relative z-10 px-6 sm:px-10 py-10 sm:py-12 max-w-2xl">
        <div class="inline-flex items-center gap-1.5 bg-black/40 backdrop-blur-md border border-white/20 px-3.5 py-1 rounded-full text-[11px] font-bold tracking-wider text-emerald-300 mb-4 shadow-sm">
            <span class="material-symbols-outlined text-[14px]">verified</span>
            SIAP UMKM LOMBOK UTARA
        </div>
        <h2 class="font-headline font-extrabold text-2xl sm:text-3xl lg:text-[2.15rem] leading-tight mb-3 text-white drop-shadow-[0_2px_4px_rgba(0,0,0,0.8)]">
            Belanja Produk Lokal,<br class="hidden sm:inline" /> Dukung UMKM Kabupaten Lombok Utara
        </h2>
        <p class="text-sm sm:text-[15px] text-emerald-100/90 mb-6 leading-relaxed font-normal max-w-xl drop-shadow-[0_1px_3px_rgba(0,0,0,0.8)]">
            Temukan <strong class="text-white font-semibold">{{ number_format($totalProduk, 0, ',', '.') }}</strong> produk unggulan dari <strong class="text-white font-semibold">{{ number_format($totalUmkm, 0, ',', '.') }}</strong> pelaku usaha yang terdaftar di <strong>SIAP UMKM</strong> Dinas Koperasi, UKM, Perindustrian & Perdagangan.
        </p>
        <div class="flex flex-wrap items-center gap-3">
            <span class="inline-flex items-center gap-1.5 bg-accent text-white text-xs sm:text-[13px] font-bold px-4 py-2 rounded-full shadow-lg shadow-accent/30 backdrop-blur-sm transition-all hover:scale-105 cursor-default">
                <span class="material-symbols-outlined text-[16px]">verified</span>
                Produk Terverifikasi
            </span>
            <span class="inline-flex items-center gap-1.5 bg-black/40 border border-white/25 text-white text-xs sm:text-[13px] font-semibold px-4 py-2 rounded-full backdrop-blur-md shadow-md transition-all cursor-default">
                <span class="material-symbols-outlined text-[16px] text-emerald-300">local_shipping</span>
                Pesan Langsung ke UMKM
            </span>
        </div>
    </div>
</section>

{{-- ===== Section Bazar & Event ===== --}}
@if($events->count() > 0)
<section class="mb-10">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-5">
        <div>
            <h3 class="font-headline font-bold text-xl text-on-surface flex items-center gap-2">
                <span class="material-symbols-outlined text-[24px] text-accent">festival</span>
                Bazar & Event Mendatang
            </h3>
            <p class="text-sm text-on-surface-variant mt-1">Ikuti pameran dan bazar untuk memperluas pasar produk Anda</p>
        @if(!session('umkm_id'))
            <p class="text-xs text-accent font-medium mt-1 flex items-center gap-1">
                <span class="material-symbols-outlined text-[14px]">info</span>
                Anda harus login dengan akun UMKM untuk mendaftar event. <a href="{{ route('registrasi.create') }}" class="underline hover:text-accent-dark">Daftar sekarang</a>
            </p>
        @endif
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($events as $event)
            @php
                $badge = $event->status_badge;
                $percentage = $event->tenant_quota > 0 ? min(100, round(($event->tenant_registered / $event->tenant_quota) * 100)) : 0;
                $isFull = $event->tenant_quota > 0 && $event->tenant_registered >= $event->tenant_quota;
                $isLoggedIn = session('umkm_id');
            @endphp

            <div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm border border-outline-variant/30 hover:shadow-md transition-all flex flex-col">
                {{-- Header --}}
                <div class="p-4 pb-3">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold tracking-wide uppercase bg-surface-container text-primary border border-outline-variant/30">
                            {{ $event->category }}
                        </span>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $badge['classes'] }}">
                            @if($badge['dot'])
                                <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}"></span>
                            @endif
                            @if($badge['icon'])
                                <span class="material-symbols-outlined text-[12px]">{{ $badge['icon'] }}</span>
                            @endif
                            {{ $event->status }}
                        </span>
                    </div>
                    <h4 class="font-extrabold text-sm text-on-surface mb-2 leading-snug">{{ $event->name }}</h4>
                    <div class="space-y-1 text-[11px] text-on-surface-variant">
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[14px] text-primary shrink-0">calendar_today</span>
                            <span class="font-medium text-on-surface">{{ $event->date_range }}</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[14px] text-outline shrink-0">location_on</span>
                            <span class="truncate">{{ $event->location }}</span>
                        </div>
                    </div>
                </div>

                {{-- Quota & Action --}}
                <div class="p-4 pt-3 bg-surface-container-low/50 border-t border-outline-variant/20 mt-auto">
                    @if($event->tenant_quota > 0)
                    <div class="mb-3">
                        <div class="flex items-center justify-between text-[10px] mb-1">
                            <span class="text-on-surface-variant font-medium">Kuota Stand:</span>
                            <span class="font-bold text-on-surface">{{ $event->tenant_registered }} / {{ $event->tenant_quota }}</span>
                        </div>
                        <div class="w-full bg-surface-container-high h-1.5 rounded-full overflow-hidden">
                            <div class="h-full rounded-full {{ $percentage >= 100 ? 'bg-red-500' : 'bg-primary' }}" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                    @endif

                    @if($event->status === 'Pendaftaran Dibuka')
                        @if($isLoggedIn)
                            <a href="{{ route('umkm.events.index') }}" class="w-full py-2 px-3 bg-secondary hover:bg-secondary/90 text-on-secondary rounded-xl text-xs font-bold shadow-sm transition-all active:scale-95 flex items-center justify-center gap-1.5">
                                <span class="material-symbols-outlined text-[14px]">how_to_reg</span>
                                Daftar Sekarang
                            </a>
                        @else
                            <a href="{{ route('umkm.login') }}" class="w-full py-2 px-3 bg-primary hover:bg-primary-container text-white rounded-xl text-xs font-bold shadow-sm transition flex items-center justify-center gap-1.5">
                                <span class="material-symbols-outlined text-[14px]">login</span>
                                Masuk untuk Daftar
                            </a>
                        @endif
                    @elseif($event->status === 'Berjalan')
                        <div class="w-full py-2 px-3 bg-primary/10 text-primary rounded-xl text-xs font-bold text-center flex items-center justify-center gap-1.5">
                            <span class="material-symbols-outlined text-[14px]">celebration</span>
                            Event Sedang Berlangsung
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- ===== Section Tersendiri per Off-taker ===== --}}
@if(isset($offTakers) && $offTakers->count() > 0)
<section class="space-y-8 mb-12">
    @foreach($offTakers as $offTaker)
        <div class="bg-surface-container-lowest border border-surface-variant rounded-2xl p-4 sm:p-6 shadow-sm">
            {{-- Header Off-taker --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 mb-4 border-b border-surface-variant/70">
                <div class="flex items-center gap-3">
                    <a href="{{ route('marketplace.toko', [$offTaker->id, $offTaker->slug]) }}" class="w-12 h-12 rounded-xl bg-surface-container border border-surface-variant overflow-hidden shrink-0">
                        <img src="{{ \App\Helpers\FotoHelper::umkm($offTaker->foto) }}" alt="{{ $offTaker->nama_usaha }}" class="w-full h-full object-cover" />
                    </a>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('marketplace.toko', [$offTaker->id, $offTaker->slug]) }}" class="font-headline font-extrabold text-base sm:text-lg text-on-surface hover:text-primary transition-colors">
                                {{ $offTaker->nama_usaha }}
                            </a>
                            <span class="inline-flex items-center gap-1 bg-indigo-50 text-indigo-800 border border-indigo-200 px-2 py-0.5 rounded-full text-[10px] font-bold">
                                <span class="material-symbols-outlined text-[12px]">store</span>
                                Off-taker
                            </span>
                        </div>
                        <p class="text-xs text-on-surface-variant flex items-center gap-1.5 mt-0.5">
                            <span class="material-symbols-outlined text-[14px] text-primary">location_on</span>
                            Kec. {{ $offTaker->kecamatan }}
                            @if($offTaker->alamat)
                                &bull; <span class="truncate max-w-xs">{{ $offTaker->alamat }}</span>
                            @endif
                        </p>
                    </div>
                </div>

                <a href="{{ route('marketplace.toko', [$offTaker->id, $offTaker->slug]) }}"
                    class="inline-flex items-center gap-1 text-xs font-bold text-primary hover:text-accent transition-colors self-start sm:self-center shrink-0">
                    Lihat Semua ({{ $offTaker->produks->count() }} produk)
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>

            {{-- Grid Produk Off-taker --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 sm:gap-4">
                @foreach($offTaker->produks->take(5) as $produk)
                    <div class="group bg-surface border border-surface-variant rounded-xl overflow-hidden hover:shadow-md hover:-translate-y-0.5 transition-all relative flex flex-col h-full cursor-pointer">
                        <a href="{{ route('marketplace.show', [$produk->id, $produk->slug]) }}" class="absolute inset-0 z-10" aria-label="{{ $produk->nama_produk }}"></a>

                        <div class="relative w-full aspect-square bg-surface-container overflow-hidden flex items-center justify-center">
                            <img alt="{{ $produk->nama_produk }}" src="{{ \App\Helpers\FotoHelper::produk($produk->foto) }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                            <span class="absolute bottom-2 right-2 px-2 py-0.5 bg-black/55 text-white text-[10px] font-medium rounded backdrop-blur-sm">
                                {{ $produk->kategori }}
                            </span>
                        </div>

                        <div class="p-3 flex flex-col flex-1 gap-1">
                            <h4 class="text-sm text-on-surface font-medium line-clamp-2 leading-snug">{{ $produk->nama_produk }}</h4>
                            <div class="font-bold text-accent text-base mt-auto">
                                Rp{{ number_format($produk->harga, 0, ',', '.') }}<span class="text-[11px] font-normal text-on-surface-variant"> / {{ $produk->satuan ?? 'unit' }}</span>
                            </div>
                            <div class="text-[11px] font-semibold {{ $produk->stok > 0 ? 'text-emerald-700' : 'text-red-600' }}">
                                {{ $produk->stok > 0 ? 'Stok: ' . $produk->stok . ' ' . ($produk->satuan ?? 'unit') : 'Stok Habis' }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</section>
@endif

{{-- ===== Judul & Hasil ===== --}}
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-5">
    <div>
        <h3 class="font-headline font-bold text-xl text-on-surface">
            @if(request('kategori'))
                Produk {{ request('kategori') }}
            @else
                Semua Produk
            @endif
        </h3>
        <p class="text-sm text-on-surface-variant mt-1">
            @if(request('search'))
                Hasil pencarian "<span class="font-semibold text-primary">{{ request('search') }}</span>" &mdash;
            @endif
            {{ number_format($produks->total(), 0, ',', '.') }} produk ditemukan
        </p>
    </div>
    @if(request('kategori') || request('search'))
        <a href="{{ route('marketplace.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-primary hover:text-accent transition-colors self-start sm:self-auto">
            <span class="material-symbols-outlined text-[18px]">refresh</span>
            Tampilkan Semua
        </a>
    @endif
</div>

{{-- ===== Grid Produk ===== --}}
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 sm:gap-4">
    @forelse($produks as $produk)
    <div class="group bg-surface-container-lowest border border-surface-variant rounded-xl overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition-all relative flex flex-col h-full cursor-pointer">
        <a href="{{ route('marketplace.show', [$produk->id, $produk->slug]) }}" class="absolute inset-0 z-10" aria-label="{{ $produk->nama_produk }}"></a>

        {{-- Foto --}}
        <div class="relative w-full aspect-square bg-surface-container overflow-hidden flex items-center justify-center text-outline-variant">
            <img alt="{{ $produk->nama_produk }}" src="{{ \App\Helpers\FotoHelper::produk($produk->foto) }}"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />

            {{-- Badge --}}
            <div class="absolute top-2 left-2 flex flex-col gap-1">
                @if($produk->umkm && $produk->umkm->isOffTaker())
                    <span class="px-2 py-0.5 bg-indigo-600 text-white text-[10px] font-bold rounded shadow-sm inline-flex items-center gap-1">
                        <span class="material-symbols-outlined text-[11px]">store</span>
                        Off-taker
                    </span>
                @endif
                @if($produk->is_unggulan)
                    <span class="px-2 py-0.5 bg-accent text-white text-[10px] font-bold rounded shadow-sm">Unggulan</span>
                @endif
            </div>
            <span class="absolute bottom-2 right-2 px-2 py-0.5 bg-black/50 text-white text-[10px] font-medium rounded backdrop-blur-sm">
                {{ $produk->kategori }}
            </span>
        </div>

        {{-- Info --}}
        <div class="p-3 flex flex-col flex-1 gap-1">
            <h4 class="text-sm text-on-surface font-medium line-clamp-2 leading-snug">{{ $produk->nama_produk }}</h4>
            <div class="font-bold text-accent text-base mt-auto">
                Rp{{ number_format($produk->harga, 0, ',', '.') }}@if($produk->umkm && $produk->umkm->isOffTaker())<span class="text-[11px] font-normal text-on-surface-variant"> / {{ $produk->satuan ?? 'unit' }}</span>@endif
            </div>
            @if($produk->umkm && $produk->umkm->isOffTaker())
                <div class="text-[11px] font-semibold {{ $produk->stok > 0 ? 'text-emerald-700' : 'text-red-600' }}">
                    {{ $produk->stok > 0 ? 'Stok: ' . $produk->stok . ' ' . ($produk->satuan ?? 'unit') : 'Stok Habis' }}
                </div>
            @endif
            <div class="flex items-center gap-1.5 text-[11px] text-on-surface-variant truncate">
                <span class="material-symbols-outlined text-[14px] shrink-0 text-primary">storefront</span>
                @if($produk->umkm_id)
                    <a href="{{ route('marketplace.toko', [$produk->umkm_id, $produk->umkm->slug ?? 'toko']) }}" class="relative z-20 truncate hover:text-primary hover:underline font-medium">
                        {{ $produk->umkm->nama_usaha ?? 'UMKM' }}
                    </a>
                @else
                    <span class="truncate">{{ $produk->umkm->nama_usaha ?? 'UMKM' }}</span>
                @endif
            </div>
            <div class="flex items-center gap-1.5 text-[11px] text-on-surface-variant">
                <span class="material-symbols-outlined text-[14px]">location_on</span>
                <span>{{ $produk->umkm->kecamatan ?? 'Lombok Utara' }}</span>
            </div>
            @if($produk->umkm && $produk->umkm->no_hp)
            @php
                $waKartu = preg_replace('/[^0-9]/', '', $produk->umkm->no_hp);
                if (str_starts_with($waKartu, '0')) {
                    $waKartu = '62' . substr($waKartu, 1);
                }
            @endphp
            <div class="flex items-center gap-1.5 text-[11px] text-on-surface-variant min-w-0 mt-auto">
                <span class="material-symbols-outlined text-[14px] shrink-0">call</span>
                <a href="tel:{{ $produk->umkm->no_hp }}" class="relative z-20 flex-1 min-w-0 truncate hover:text-primary transition-colors">{{ $produk->umkm->no_hp }}</a>
                <a href="https://wa.me/{{ $waKartu }}" target="_blank" rel="noopener"
                    class="relative z-20 shrink-0 inline-flex items-center gap-1 text-[10px] font-bold text-white bg-emerald-600 hover:bg-emerald-700 px-2 py-1 rounded-md transition-colors shadow-sm"
                    title="Chat WhatsApp {{ $produk->umkm->nama_usaha }}">
                    <i class="fa-brands fa-whatsapp text-[13px]"></i>
                    WA
                </a>
            </div>
            @endif
        </div>
    </div>
    @empty
    <div class="col-span-full py-16 flex flex-col items-center justify-center text-center text-on-surface-variant bg-surface-container-lowest rounded-xl border border-dashed border-outline-variant">
        <span class="material-symbols-outlined text-[56px] text-outline-variant mb-3">search_off</span>
        <p class="font-semibold text-on-surface text-base mb-1">Produk tidak ditemukan</p>
        <p class="text-sm">Belum ada produk yang cocok dengan pencarian / kategori ini.</p>
    </div>
    @endforelse
</div>

{{-- ===== Pagination ===== --}}
@if($produks->hasPages())
<div class="mt-8">
    {{ $produks->links() }}
</div>
@endif
@endsection
