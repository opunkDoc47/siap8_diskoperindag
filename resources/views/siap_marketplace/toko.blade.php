@extends('siap_layouts.marketplace')

@section('title', $umkm->nama_usaha . ' - Profil Toko SIAP UMKM ' . $umkm->kecamatan . ' | Lombok Utara')
@section('canonical_url', route('marketplace.toko', [$umkm->id, $umkm->slug]))

@section('meta')
    <meta name="description" content="{{ $umkm->meta_description }}" />
    <meta name="keywords" content="{{ $umkm->nama_usaha }}, {{ $umkm->sektor_usaha }}, UMKM {{ $umkm->kecamatan }}, Toko SIAP UMKM Lombok Utara, Produk Lokal KLU" />
    
    {{-- Open Graph Meta Tags --}}
    <meta property="og:title" content="{{ $umkm->nama_usaha }} - SIAP UMKM {{ $umkm->kecamatan }} Lombok Utara" />
    <meta property="og:description" content="{{ $umkm->meta_description }}" />
    <meta property="og:type" content="profile" />
    <meta property="og:url" content="{{ route('marketplace.toko', [$umkm->id, $umkm->slug]) }}" />
    @if($umkm->foto)
        <meta property="og:image" content="{{ asset(\App\Helpers\FotoHelper::umkm($umkm->foto)) }}" />
        <meta property="og:image:alt" content="{{ $umkm->nama_usaha }}" />
    @endif

    {{-- Twitter Cards --}}
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $umkm->nama_usaha }} - SIAP UMKM {{ $umkm->kecamatan }} Lombok Utara" />
    <meta name="twitter:description" content="{{ $umkm->meta_description }}" />
    @if($umkm->foto)
        <meta name="twitter:image" content="{{ asset(\App\Helpers\FotoHelper::umkm($umkm->foto)) }}" />
    @endif
@endsection

@section('schema')
    {{-- Structured Data (Schema.org JSON-LD for LocalBusiness / Store) --}}
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "LocalBusiness",
        "name": "{{ $umkm->nama_usaha }}",
        "image": "{{ asset(\App\Helpers\FotoHelper::umkm($umkm->foto ?? null)) }}",
        "description": "{{ $umkm->meta_description }}",
        "telephone": "{{ $umkm->no_hp }}",
        "address": {
            "@@type": "PostalAddress",
            "streetAddress": "{{ $umkm->alamat }}",
            "addressLocality": "{{ $umkm->kecamatan }}",
            "addressRegion": "Nusa Tenggara Barat",
            "addressCountry": "ID"
        },
        "url": "{{ route('marketplace.toko', [$umkm->id, $umkm->slug]) }}"
    }
    </script>

    {{-- BreadcrumbList Schema --}}
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "BreadcrumbList",
        "itemListElement": [
            {
                "@@type": "ListItem",
                "position": 1,
                "name": "SIAP UMKM",
                "item": "{{ route('marketplace.index') }}"
            },
            {
                "@@type": "ListItem",
                "position": 2,
                "name": "{{ $umkm->nama_usaha }}",
                "item": "{{ route('marketplace.toko', [$umkm->id, $umkm->slug]) }}"
            }
        ]
    }
    </script>
@endsection

@section('content')
    {{-- ===== Breadcrumb ===== --}}
    <nav class="flex items-center gap-1.5 text-xs text-on-surface-variant mb-6 overflow-x-auto whitespace-nowrap scrollbar-hide">
        <a href="{{ route('marketplace.index') }}" class="hover:text-primary transition-colors flex items-center gap-1">
            <span class="material-symbols-outlined text-[16px]">storefront</span>
            SIAP UMKM
        </a>
        <span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_right</span>
        <span class="text-on-surface font-semibold">{{ $umkm->nama_usaha }}</span>
    </nav>

    {{-- ===== Store Profile Card (Hero) ===== --}}
    <section class="bg-surface-container-lowest rounded-2xl p-6 sm:p-8 border border-surface-variant shadow-sm mb-8 relative overflow-hidden">
        <div class="absolute -right-10 -top-10 w-48 h-48 bg-primary/5 rounded-full blur-3xl pointer-events-none"></div>

        <div class="flex flex-col md:flex-row items-start md:items-center gap-6 relative z-10">
            <!-- Store Avatar -->
            <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl overflow-hidden border-2 border-primary-fixed shadow-md bg-surface-container flex items-center justify-center shrink-0">
                <img src="{{ \App\Helpers\FotoHelper::umkm($umkm->foto) }}" alt="{{ $umkm->nama_usaha }}" class="w-full h-full object-cover" />
            </div>

            <!-- Store Info Details -->
            <div class="flex-1 min-w-0 space-y-2">
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h1 class="font-headline font-extrabold text-2xl sm:text-3xl text-on-surface leading-tight">
                        {{ $umkm->nama_usaha }}
                    </h1>
                    
                    @if($umkm->status_verifikasi === 'terverifikasi')
                        <span class="inline-flex items-center gap-1 bg-secondary-container text-on-secondary-container px-2.5 py-0.5 rounded-full text-xs font-bold shadow-sm">
                            <span class="material-symbols-outlined text-[15px] text-emerald-800" style="font-variation-settings: 'FILL' 1;">verified</span>
                            Terverifikasi
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 bg-amber-100 text-amber-800 px-2.5 py-0.5 rounded-full text-xs font-semibold">
                            <span class="material-symbols-outlined text-[15px]">schedule</span>
                            Terdaftar
                        </span>
                    @endif

                    @if($umkm->isOffTaker())
                        <span class="inline-flex items-center gap-1 bg-indigo-50 px-2.5 py-0.5 rounded-full text-indigo-800 text-xs font-bold border border-indigo-200">
                            <span class="material-symbols-outlined text-[15px]">store</span>
                            Off-taker
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 bg-surface-container-high px-2.5 py-0.5 rounded-full text-on-surface-variant text-xs font-medium border border-outline-variant/40">
                            <span class="material-symbols-outlined text-[15px]">category</span>
                            {{ $umkm->sektor_usaha }}
                        </span>
                    @endif
                </div>

                <p class="text-xs sm:text-sm text-on-surface-variant flex items-center gap-1.5 font-medium">
                    <span class="material-symbols-outlined text-[18px] text-primary shrink-0">location_on</span>
                    <span>Kecamatan {{ $umkm->kecamatan }}, Kab. Lombok Utara</span>
                    @if(!$umkm->isOffTaker() && $umkm->nama_pemilik)
                        <span class="text-outline-variant">&bull;</span>
                        <span>Pemilik: <strong>{{ $umkm->nama_pemilik }}</strong></span>
                    @endif
                </p>

                @if($umkm->alamat)
                    <p class="text-xs text-on-surface-variant/90 leading-relaxed max-w-3xl">
                        {{ $umkm->alamat }}
                    </p>
                @endif

                <!-- Kontak Digital & Media Sosial Links -->
                <div class="flex flex-wrap items-center gap-2.5 pt-2">
                    @if($umkm->no_hp)
                        @php
                            $waNumber = preg_replace('/[^0-9]/', '', $umkm->no_hp);
                            if (str_starts_with($waNumber, '0')) {
                                $waNumber = '62' . substr($waNumber, 1);
                            }
                        @endphp
                        <span class="inline-flex items-center gap-1 text-xs text-emerald-800 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-200">
                            <i class="fa-brands fa-whatsapp text-[14px] text-emerald-600"></i>
                            {{ $umkm->no_hp }}
                        </span>
                    @endif

                    @if($umkm->medsos_instagram)
                        <a href="https://instagram.com/{{ ltrim($umkm->medsos_instagram, '@') }}" target="_blank" rel="noopener"
                            class="inline-flex items-center gap-1 text-xs text-pink-700 bg-pink-50 hover:bg-pink-100 px-2.5 py-1 rounded-lg border border-pink-200 transition-colors">
                            <i class="fa-brands fa-instagram text-[14px] text-[#E4405F]"></i>
                            {{ $umkm->medsos_instagram }}
                        </a>
                    @endif

                    @if($umkm->medsos_facebook)
                        <a href="{{ str_starts_with($umkm->medsos_facebook, 'http') ? $umkm->medsos_facebook : 'https://facebook.com/' . $umkm->medsos_facebook }}" target="_blank" rel="noopener"
                            class="inline-flex items-center gap-1 text-xs text-blue-700 bg-blue-50 hover:bg-blue-100 px-2.5 py-1 rounded-lg border border-blue-200 transition-colors">
                            <i class="fa-brands fa-facebook text-[14px] text-[#1877F2]"></i>
                            Facebook
                        </a>
                    @endif

                    @if($umkm->website)
                        <a href="{{ $umkm->website }}" target="_blank" rel="noopener"
                            class="inline-flex items-center gap-1 text-xs text-primary bg-surface-container hover:bg-surface-container-high px-2.5 py-1 rounded-lg border border-outline-variant/50 transition-colors">
                            <span class="material-symbols-outlined text-[15px]">language</span>
                            Website
                        </a>
                    @endif

                    @if($umkm->lokasi_map)
                        @php
                            $mapHref = str_starts_with($umkm->lokasi_map, 'http')
                                ? $umkm->lokasi_map
                                : 'https://www.google.com/maps/search/?api=1&query=' . urlencode($umkm->lokasi_map);
                        @endphp
                        <a href="{{ $mapHref }}" target="_blank" rel="noopener"
                            class="inline-flex items-center gap-1 text-xs text-red-700 bg-red-50 hover:bg-red-100 px-2.5 py-1 rounded-lg border border-red-200 transition-colors">
                            <span class="material-symbols-outlined text-[15px]">map</span>
                            Lihat Lokasi (Maps)
                        </a>
                    @endif
                </div>
            </div>

            <!-- Store Main Action Button -->
            <div class="shrink-0 w-full md:w-auto mt-2 md:mt-0">
                @if($umkm->no_hp)
                    <a href="https://wa.me/{{ $waNumber }}?text=Halo%20{{ urlencode($umkm->nama_usaha) }},%20saya%20tertarik%20dengan%20produk%20Anda%20di%20SIAP%20UMKM%20Lombok%20Utara."
                        target="_blank" rel="noopener"
                        class="w-full md:w-auto px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-bold flex items-center justify-center gap-2 shadow-md transition-all active:scale-95">
                        <i class="fa-brands fa-whatsapp text-[18px]"></i>
                        Hubungi Penjual
                    </a>
                @endif
            </div>
        </div>
    </section>

    <!-- ===== Products Section ===== -->
    @if(!empty($umkm->foto_usahas))
    <section class="mb-6 bg-surface-container-lowest border border-surface-variant rounded-2xl p-4 sm:p-5">
        <h3 class="font-headline font-bold text-sm text-on-surface mb-3 flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[18px] text-primary">photo_library</span>
            Foto-foto Usaha
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 gap-3">
            @foreach($umkm->foto_usahas as $fotoPath)
                <a href="{{ asset('storage/' . ltrim($fotoPath, '/')) }}" target="_blank" rel="noopener"
                    class="block aspect-video rounded-xl overflow-hidden border border-surface-variant bg-surface-container hover:opacity-90 transition">
                    <img src="{{ asset('storage/' . ltrim($fotoPath, '/')) }}" alt="Foto {{ $umkm->nama_usaha }}" class="w-full h-full object-cover" />
                </a>
            @endforeach
        </div>
    </section>
    @endif

    <section class="space-y-5">
        <!-- Products Section Header & Search inside store -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between border-b border-surface-variant pb-4 gap-4">
            <div>
                <h2 class="font-headline font-bold text-xl text-on-surface">Katalog Produk Toko</h2>
                <p class="text-xs sm:text-sm text-on-surface-variant mt-0.5">
                    Menampilkan <strong>{{ $produks->total() }}</strong> produk dari {{ $umkm->nama_usaha }}
                </p>
            </div>

            <!-- Search Inside Store -->
            <form action="{{ route('marketplace.toko', [$umkm->id, $umkm->slug]) }}" method="GET" class="relative w-full sm:w-72">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline-variant text-[18px]">search</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari di toko ini..."
                    class="w-full pl-9 pr-3 py-2 bg-surface-container-lowest text-xs rounded-full border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none" />
            </form>
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            @forelse($produks as $item)
                <div class="group bg-surface-container-lowest border border-surface-variant rounded-2xl overflow-hidden hover:shadow-lg hover:-translate-y-1 transition-all relative flex flex-col justify-between h-full">
                    <a href="{{ route('marketplace.show', [$item->id, $item->slug]) }}" class="absolute inset-0 z-10" aria-label="{{ $item->nama_produk }}"></a>

                    <!-- Photo & Badges -->
                    <div class="relative w-full aspect-square bg-surface-container overflow-hidden flex items-center justify-center text-outline-variant">
                        @if($item->foto)
                            <img src="{{ \App\Helpers\FotoHelper::produk($item->foto) }}" alt="Foto {{ $item->nama_produk }} dari {{ $umkm->nama_usaha }} Lombok Utara"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy" />
                        @else
                            <span class="material-symbols-outlined text-[48px]">image</span>
                        @endif

                        <div class="absolute top-2.5 left-2.5 flex flex-col gap-1">
                            @if($item->is_unggulan)
                                <span class="px-2 py-0.5 bg-accent text-white text-[10px] font-bold rounded-md shadow-sm">
                                    Unggulan
                                </span>
                            @endif
                        </div>

                        <span class="absolute bottom-2.5 right-2.5 px-2.5 py-0.5 bg-black/60 backdrop-blur-sm text-white text-[10px] font-semibold rounded-md">
                            {{ $item->kategori }}
                        </span>
                    </div>

                    <!-- Info -->
                    <div class="p-4 flex flex-col flex-1 justify-between gap-2">
                        <div>
                            <h3 class="font-bold text-sm text-on-surface line-clamp-2 leading-tight group-hover:text-primary transition-colors" title="{{ $item->nama_produk }}">
                                {{ $item->nama_produk }}
                            </h3>
                            <p class="text-xs text-on-surface-variant line-clamp-2 mt-1">
                                {{ $item->deskripsi ?: 'Produk khas dari ' . $umkm->nama_usaha }}
                            </p>
                        </div>

                        <div class="pt-2 border-t border-surface-variant/50 mt-auto flex flex-col gap-2">
                            <div class="font-headline font-bold text-base text-accent">
                                Rp{{ number_format($item->harga, 0, ',', '.') }}
                            </div>

                            <a href="{{ route('marketplace.show', [$item->id, $item->slug]) }}"
                                class="w-full py-2 bg-primary/10 hover:bg-primary text-primary hover:text-white rounded-xl text-xs font-bold text-center transition-colors relative z-20">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-surface-container-lowest rounded-2xl p-12 text-center border-2 border-dashed border-outline-variant/40">
                    <span class="material-symbols-outlined text-[48px] text-outline-variant mb-2">storefront</span>
                    <h3 class="font-bold text-base text-on-surface mb-1">Belum Ada Produk yang Sesuai</h3>
                    <p class="text-xs text-on-surface-variant max-w-sm mx-auto mb-4">
                        @if(request('search'))
                            Tidak ada produk dengan kata kunci "<span class="font-bold text-primary">{{ request('search') }}</span>" di toko ini.
                        @else
                            Toko ini belum mempublikasikan produk.
                        @endif
                    </p>
                    @if(request('search'))
                        <a href="{{ route('marketplace.toko', [$umkm->id, $umkm->slug]) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-surface-container text-primary rounded-xl text-xs font-bold hover:bg-surface-container-high transition-colors">
                            <span class="material-symbols-outlined text-[16px]">refresh</span>
                            Tampilkan Semua Produk Toko
                        </a>
                    @endif
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="pt-4">
            {{ $produks->links() }}
        </div>
    </section>
@endsection
