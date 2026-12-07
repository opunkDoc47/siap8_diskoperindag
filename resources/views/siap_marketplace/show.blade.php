@extends('siap_layouts.marketplace')

@section('title', $produk->nama_produk . ' - ' . ($produk->umkm->nama_usaha ?? 'UMKM') . ' | SIAP UMKM Lombok Utara')
@section('canonical_url', route('marketplace.show', [$produk->id, $produk->slug]))

@section('meta')
    <meta name="description" content="{{ $produk->meta_description }}" />
    <meta name="keywords" content="{{ $produk->nama_produk }}, {{ $produk->kategori }}, {{ $produk->umkm->nama_usaha ?? '' }}, SIAP UMKM, UMKM Lombok Utara, Produk Lokal KLU" />
    
    {{-- Open Graph Meta Tags --}}
    <meta property="og:title" content="{{ $produk->nama_produk }} - {{ $produk->umkm->nama_usaha ?? 'UMKM KLU' }} | SIAP UMKM" />
    <meta property="og:description" content="{{ $produk->meta_description }}" />
    <meta property="og:type" content="product" />
    <meta property="og:url" content="{{ route('marketplace.show', [$produk->id, $produk->slug]) }}" />
    @if($produk->foto)
        <meta property="og:image" content="{{ asset(\App\Helpers\FotoHelper::produk($produk->foto)) }}" />
        <meta property="og:image:alt" content="{{ $produk->nama_produk }}" />
    @endif
    <meta property="product:price:amount" content="{{ (int) $produk->harga }}" />
    <meta property="product:price:currency" content="IDR" />
    <meta property="product:availability" content="in stock" />

    {{-- Twitter Cards --}}
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $produk->nama_produk }} - {{ $produk->umkm->nama_usaha ?? 'UMKM KLU' }} | SIAP UMKM" />
    <meta name="twitter:description" content="{{ $produk->meta_description }}" />
    @if($produk->foto)
        <meta name="twitter:image" content="{{ asset(\App\Helpers\FotoHelper::produk($produk->foto)) }}" />
    @endif
@endsection

@section('schema')
    {{-- Structured Data (Schema.org JSON-LD) --}}
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "Product",
        "name": "{{ $produk->nama_produk }}",            "image": [
                "{{ asset(\App\Helpers\FotoHelper::produk($produk->foto ?? null)) }}"
            ],
        "description": "{{ $produk->meta_description }}",
        "category": "{{ $produk->kategori }}",
        "brand": {
            "@@type": "Brand",
            "name": "{{ $produk->umkm->nama_usaha ?? 'UMKM Lombok Utara' }}"
        },
        "offers": {
            "@@type": "Offer",
            "url": "{{ route('marketplace.show', [$produk->id, $produk->slug]) }}",
            "priceCurrency": "IDR",
            "price": {{ (int) $produk->harga }},
            "priceValidUntil": "{{ now()->addYear()->format('Y-m-d') }}",
            "availability": "https://schema.org/InStock",
            "itemCondition": "https://schema.org/NewCondition",
            "seller": {
                "@@type": "LocalBusiness",
                "name": "{{ $produk->umkm->nama_usaha ?? 'UMKM Lombok Utara' }}",
                "telephone": "{{ $produk->umkm->no_hp ?? '' }}",
                "address": {
                    "@@type": "PostalAddress",
                    "addressLocality": "{{ $produk->umkm->kecamatan ?? 'Lombok Utara' }}",
                    "addressRegion": "Nusa Tenggara Barat",
                    "addressCountry": "ID"
                }
            }
        }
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
                "name": "{{ $produk->kategori }}",
                "item": "{{ route('marketplace.kategori', $produk->kategori) }}"
            },
            {
                "@@type": "ListItem",
                "position": 3,
                "name": "{{ $produk->nama_produk }}",
                "item": "{{ route('marketplace.show', [$produk->id, $produk->slug]) }}"
            }
        ]
    }
    </script>
@endsection

@section('content')
{{-- ===== Breadcrumb ===== --}}
<nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant mb-5 overflow-x-auto whitespace-nowrap scrollbar-hide">
    <a href="{{ route('marketplace.index') }}" class="hover:text-primary transition-colors">SIAP UMKM</a>
    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
    <a href="{{ route('marketplace.kategori', $produk->kategori) }}" class="hover:text-primary transition-colors">{{ $produk->kategori }}</a>
    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
    <span class="text-on-surface font-medium" aria-current="page">{{ \Illuminate\Support\Str::limit($produk->nama_produk, 40) }}</span>
</nav>

{{-- ===== Kartu Utama ===== --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 mb-6">
    {{-- Foto --}}
    <div class="bg-surface-container-lowest border border-surface-variant rounded-xl overflow-hidden">
        <div class="relative aspect-[4/3] sm:aspect-[3/2] bg-surface-container flex items-center justify-center text-outline-variant">
            <img src="{{ \App\Helpers\FotoHelper::produk($produk->foto) }}" alt="Foto produk {{ $produk->nama_produk }} asli dari {{ $produk->umkm->nama_usaha ?? 'UMKM' }} Lombok Utara" class="w-full h-full object-cover" fetchpriority="high" />
            @if($produk->is_unggulan)
                <span class="absolute top-2 left-2 inline-flex items-center gap-1 bg-accent text-white text-[10px] font-bold px-2 py-1 rounded-md shadow-sm">
                    <span class="material-symbols-outlined text-[14px]">workspace_premium</span>
                    Unggulan
                </span>
            @endif
        </div>
    </div>

    {{-- Info Produk --}}
    <div class="flex flex-col">
        <div class="flex items-center gap-2 mb-1.5">
            <span class="px-2.5 py-1 bg-primary/10 text-primary text-[11px] font-bold rounded-md uppercase tracking-wider">{{ $produk->kategori }}</span>
            <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-green-100 text-green-700 text-[11px] font-semibold rounded-md">
                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                Tersedia
            </span>
        </div>

        <h1 class="font-headline font-bold text-xl sm:text-2xl text-on-surface leading-tight mb-1.5">{{ $produk->nama_produk }}</h1>

        <div class="text-2xl sm:text-[26px] font-bold text-accent mb-2">
            Rp{{ number_format($produk->harga, 0, ',', '.') }}@if($produk->umkm && $produk->umkm->isOffTaker())<span class="text-sm font-medium text-on-surface-variant"> / {{ $produk->satuan ?? 'unit' }}</span>@endif
        </div>

        {{-- Statistik: jumlah dilihat & nomor HP/WA --}}
        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-on-surface-variant mb-4">
            <span class="inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]">visibility</span>
                {{ number_format($produk->views) }} kali dilihat
            </span>
            <!-- @if($produk->umkm && $produk->umkm->no_hp)
            <span class="inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]">phone_in_talk</span>
                <a href="tel:{{ $produk->umkm->no_hp }}" class="hover:text-primary transition-colors">{{ $produk->umkm->no_hp }}</a>
            </span>
            @endif -->
        </div>

        {{-- Deskripsi --}}
        <div class="mb-4">
            <h3 class="text-xs font-bold text-on-surface uppercase tracking-wider mb-1.5">Deskripsi Produk</h3>
            <div class="text-xs text-on-surface-variant leading-relaxed">
                {!! nl2br(e($produk->deskripsi ?? 'Belum ada deskripsi untuk produk ini.')) !!}
            </div>
        </div>

        {{-- Sertifikasi --}}
        @if($produk->no_halal || $produk->no_pirt || $produk->no_bpom || $produk->no_hki)
        <div class="mb-4">
            <h3 class="text-xs font-bold text-on-surface uppercase tracking-wider mb-2">Sertifikasi</h3>
            <div class="grid grid-cols-2 gap-1.5">
                @if($produk->no_halal)
                    <div class="flex items-center gap-2 px-2.5 py-2 bg-emerald-50/80 rounded-lg border border-emerald-200/60">
                        <div class="shrink-0 w-7 h-7 rounded-md bg-emerald-100 flex items-center justify-center">
                            <span class="material-symbols-outlined text-emerald-600 text-[16px]">verified</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold text-emerald-800 uppercase tracking-wide">Halal</p>
                            <p class="text-[11px] text-emerald-600 font-medium truncate">{{ $produk->no_halal }}</p>
                        </div>
                    </div>
                @endif
                @if($produk->no_pirt)
                    <div class="flex items-center gap-2 px-2.5 py-2 bg-amber-50/80 rounded-lg border border-amber-200/60">
                        <div class="shrink-0 w-7 h-7 rounded-md bg-amber-100 flex items-center justify-center">
                            <span class="material-symbols-outlined text-amber-600 text-[16px]">fact_check</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold text-amber-800 uppercase tracking-wide">PIRT</p>
                            <p class="text-[11px] text-amber-600 font-medium truncate">{{ $produk->no_pirt }}</p>
                        </div>
                    </div>
                @endif
                @if($produk->no_bpom)
                    <div class="flex items-center gap-2 px-2.5 py-2 bg-sky-50/80 rounded-lg border border-sky-200/60">
                        <div class="shrink-0 w-7 h-7 rounded-md bg-sky-100 flex items-center justify-center">
                            <span class="material-symbols-outlined text-sky-600 text-[16px]">science</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold text-sky-800 uppercase tracking-wide">BPOM</p>
                            <p class="text-[11px] text-sky-600 font-medium truncate">{{ $produk->no_bpom }}</p>
                        </div>
                    </div>
                @endif
                @if($produk->no_hki)
                    <div class="flex items-center gap-2 px-2.5 py-2 bg-violet-50/80 rounded-lg border border-violet-200/60">
                        <div class="shrink-0 w-7 h-7 rounded-md bg-violet-100 flex items-center justify-center">
                            <span class="material-symbols-outlined text-violet-600 text-[16px]">gavel</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold text-violet-800 uppercase tracking-wide">HKI</p>
                            <p class="text-[11px] text-violet-600 font-medium truncate">{{ $produk->no_hki }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        @endif

        {{-- Info Stok Off-taker --}}
        @if($produk->umkm && $produk->umkm->isOffTaker())
            <div class="mb-3 flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold {{ $produk->stok > 0 ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                    <span class="material-symbols-outlined text-[15px]">inventory_2</span>
                    {{ $produk->stok > 0 ? 'Stok Tersedia: ' . $produk->stok . ' ' . ($produk->satuan ?? 'unit') : 'Stok Habis' }}
                </span>
            </div>
        @endif

        @if(session('pesanan_success'))
            <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-3 text-xs font-semibold flex flex-wrap items-center justify-between gap-2">
                <span>{{ session('pesanan_success') }}</span>
                @if(session('pembeli_id'))
                    <a href="{{ route('pembeli.pesanan.index') }}" class="underline font-bold">Lihat Pesanan Saya &rarr;</a>
                @endif
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 rounded-xl p-3 text-xs">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Tombol aksi --}}
        <div class="flex flex-wrap items-center gap-2">
            @if($produk->umkm && $produk->umkm->isOffTaker() && $produk->stok > 0)
                <button type="button" onclick="document.getElementById('formPesananBox').classList.toggle('hidden')"
                    class="inline-flex items-center justify-center gap-1.5 bg-primary hover:bg-primary-container text-white font-semibold text-xs px-4 py-2 rounded-lg transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-[16px]">shopping_bag</span>
                    Pesan Sekarang
                </button>
                <form action="{{ route('cart.add', $produk->id) }}" method="POST" class="inline">
                    @csrf
                    <input type="hidden" name="jumlah" value="1">
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-1.5 bg-amber-500 hover:bg-amber-600 text-white font-semibold text-xs px-4 py-2 rounded-lg transition-colors shadow-sm">
                        <span class="material-symbols-outlined text-[16px]">add_shopping_cart</span>
                        + Keranjang
                    </button>
                </form>
            @endif

            @if($produk->umkm && $produk->umkm->no_hp)
                @php
                    $wa = preg_replace('/[^0-9]/', '', $produk->umkm->no_hp);
                    if (str_starts_with($wa, '0')) {
                        $wa = '62' . substr($wa, 1);
                    }
                    $waText = 'Halo, saya tertarik dengan produk "' . $produk->nama_produk . '" di SIAP UMKM KLU. Apakah masih tersedia?';
                @endphp
                <a href="https://wa.me/{{ $wa }}?text={{ urlencode($waText) }}" target="_blank" rel="noopener"
                    class="inline-flex items-center justify-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs px-4 py-2 rounded-lg transition-colors shadow-sm">
                    <i class="fa-brands fa-whatsapp text-[18px]"></i>
                    Tanya via WhatsApp
                </a>
            @endif
        </div>

        {{-- Form Ajukan Pesanan (Khusus Produk Off-taker) --}}
        @if($produk->umkm && $produk->umkm->isOffTaker() && $produk->stok > 0)
            @php
                $pembeliLogin = session('pembeli_id') ? \App\Models\Siap_Pembeli::find(session('pembeli_id')) : null;
            @endphp
            <div id="formPesananBox" class="{{ ($errors->any() || $pembeliLogin) ? '' : 'hidden' }} mt-4 bg-surface-container-low border border-outline-variant/40 rounded-xl p-4">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <h4 class="font-bold text-xs text-on-surface flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px] text-primary">assignment</span>
                        Form Pesanan ke {{ $produk->umkm->nama_usaha }}
                    </h4>
                    @if($pembeliLogin)
                        <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                            {{ $pembeliLogin->nama_usaha ?: $pembeliLogin->nama_pic }}
                        </span>
                    @endif
                </div>

                @if(!$pembeliLogin)
                    <div class="bg-white rounded-xl border border-outline-variant/40 p-4 text-center space-y-3">
                        <p class="text-xs text-on-surface-variant">
                            Untuk keamanan &amp; kemudahan pelacakan pesanan, silakan masuk terlebih dahulu (1 klik dengan Google, tanpa perlu buat password).
                        </p>
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-2">
                            <a href="{{ route('pembeli.google', ['redirect' => url()->current()]) }}"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-50 text-slate-800 font-bold py-2 px-4 rounded-xl text-xs border border-slate-300 shadow-sm transition">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/>
                                    <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
                                    <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
                                </svg>
                                Masuk dengan Google (1 Klik)
                            </a>
                            <a href="{{ route('pembeli.login') }}" class="text-xs font-bold text-primary hover:underline px-3 py-2">
                                Masuk Manual &rarr;
                            </a>
                        </div>
                    </div>
                @else
                    @if(!$pembeliLogin->isProfileComplete())
                        <div class="mb-3 text-[11px] bg-amber-50 border border-amber-200 text-amber-800 rounded-lg px-3 py-2">
                            Lengkapi data usaha, No. WA, dan alamat pengantaran sekali saja &mdash; otomatis tersimpan untuk pesanan berikutnya.
                        </div>
                    @endif
                    <form action="{{ route('marketplace.pesan', $produk->id) }}" method="POST" class="space-y-3">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-on-surface mb-1">Nama Usaha / Hotel / Resto *</label>
                                <input type="text" name="nama_usaha_pemesan" value="{{ old('nama_usaha_pemesan', $pembeliLogin->nama_usaha ?? '') }}" required placeholder="Contoh: Resto Sunset Gili"
                                    class="w-full px-3 py-2 text-xs bg-white rounded-lg border border-outline-variant focus:border-primary outline-none" />
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-on-surface mb-1">Nama Pemesan / PIC *</label>
                                <input type="text" name="nama_pemesan" value="{{ old('nama_pemesan', $pembeliLogin->nama_pic ?? '') }}" required
                                    class="w-full px-3 py-2 text-xs bg-white rounded-lg border border-outline-variant focus:border-primary outline-none" />
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-on-surface mb-1">No. HP / WhatsApp *</label>
                                <input type="text" name="no_hp_pemesan" value="{{ old('no_hp_pemesan', $pembeliLogin->no_hp ?? '') }}" required placeholder="08..."
                                    class="w-full px-3 py-2 text-xs bg-white rounded-lg border border-outline-variant focus:border-primary outline-none" />
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-on-surface mb-1">Jumlah Pesanan (Maks {{ $produk->stok }}) *</label>
                                <div class="flex items-center gap-1.5">
                                    <button type="button" onclick="ubahQty(-1)" class="w-8 h-8 rounded-lg bg-white border border-outline-variant font-bold text-sm hover:bg-surface-container">-</button>
                                    <input id="qtyPesananInput" type="number" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" max="{{ $produk->stok }}" required oninput="hitungTotalPesanan()"
                                        class="w-full px-3 py-1.5 text-xs text-center bg-white rounded-lg border border-outline-variant focus:border-primary outline-none font-bold" />
                                    <button type="button" onclick="ubahQty(1)" class="w-8 h-8 rounded-lg bg-white border border-outline-variant font-bold text-sm hover:bg-surface-container">+</button>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-on-surface mb-1">Alamat Pengantaran / Tujuan *</label>
                            <textarea name="alamat_pemesan" rows="2" required
                                class="w-full px-3 py-2 text-xs bg-white rounded-lg border border-outline-variant focus:border-primary outline-none">{{ old('alamat_pemesan', $pembeliLogin->alamat ?? '') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-on-surface mb-1">Catatan (Opsional)</label>
                            <input type="text" name="catatan_pemesan" value="{{ old('catatan_pemesan') }}" placeholder="Contoh: Kirim pagi via kapal ke Gili Trawangan..."
                                class="w-full px-3 py-2 text-xs bg-white rounded-lg border border-outline-variant focus:border-primary outline-none" />
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-outline-variant/30">
                            <div class="text-xs">
                                <span class="text-on-surface-variant">Estimasi Total:</span>
                                <strong id="estimasiTotalText" class="text-sm text-primary ml-1">Rp {{ number_format($produk->harga, 0, ',', '.') }}</strong>
                            </div>
                            <button type="submit" class="px-5 py-2 bg-primary hover:bg-primary-container text-white text-xs font-bold rounded-lg transition-colors">
                                Kirim Pesanan
                            </button>
                        </div>
                    </form>
                @endif
            </div>
            <script>
                function ubahQty(delta) {
                    const input = document.getElementById('qtyPesananInput');
                    const max = parseInt(input.max || '1', 10);
                    let val = parseInt(input.value || '1', 10) + delta;
                    if (val < 1) val = 1;
                    if (val > max) val = max;
                    input.value = val;
                    hitungTotalPesanan();
                }
                function hitungTotalPesanan() {
                    const input = document.getElementById('qtyPesananInput');
                    const qty = Math.max(1, parseInt(input.value || '1', 10));
                    const harga = {{ (int) $produk->harga }};
                    const total = qty * harga;
                    document.getElementById('estimasiTotalText').innerText = 'Rp ' + total.toLocaleString('id-ID');
                }
            </script>
        @endif
    </div>
</div>

{{-- ===== Kartu Toko UMKM ===== --}}
@if($produk->umkm)
<div class="bg-surface-container-lowest border border-surface-variant rounded-xl p-2 sm:p-3 mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center gap-2">
        {{-- Logo UMKM --}}
        <div class="shrink-0 w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center overflow-hidden text-outline-variant">
            @if($produk->umkm->foto)
                <img src="{{ \App\Helpers\FotoHelper::umkm($produk->umkm->foto) }}" alt="{{ $produk->umkm->nama_usaha }}" class="w-full h-full object-cover" />
            @else
                <span class="material-symbols-outlined text-[16px]">storefront</span>
            @endif
        </div>

        <div class="flex-1 min-w-0">
            <p class="text-[9px] font-semibold text-on-surface-variant uppercase tracking-wider mb-0.5">Dijual oleh</p>
            <a href="{{ route('marketplace.toko', $produk->umkm_id) }}" class="font-headline font-bold text-xs text-on-surface hover:text-primary transition-colors truncate block">
                {{ $produk->umkm->nama_usaha }}
            </a>
            <p class="text-[11px] text-on-surface-variant truncate">{{ $produk->umkm->nama_pemilik ?? '-' }} &bull; {{ $produk->umkm->kecamatan ?? '-' }}</p>
            @if($produk->umkm->alamat)
            <p class="flex items-center gap-1 text-[11px] text-on-surface-variant mt-0.5 min-w-0">
                <span class="material-symbols-outlined text-[14px] shrink-0">location_on</span>
                <span class="truncate">{{ $produk->umkm->alamat }}</span>
            </p>
            @endif
        </div>

        {{-- Tombol kontak utama --}}
        <div class="flex flex-wrap gap-1 shrink-0">
            <a href="{{ route('marketplace.toko', $produk->umkm_id) }}"
                class="inline-flex items-center gap-1 text-[11px] font-semibold text-primary bg-primary/10 hover:bg-primary hover:text-white px-2.5 py-1 rounded-lg transition-colors border border-primary/20">
                <span class="material-symbols-outlined text-[14px]">storefront</span>
                Toko
            </a>
            @if($produk->umkm->no_hp)
            @php
                $waToko = preg_replace('/[^0-9]/', '', $produk->umkm->no_hp);
                if (str_starts_with($waToko, '0')) {
                    $waToko = '62' . substr($waToko, 1);
                }
            @endphp
            <a href="https://wa.me/{{ $waToko }}" target="_blank" rel="noopener"
                class="inline-flex items-center gap-1 text-[11px] font-semibold text-white bg-emerald-600 hover:bg-emerald-700 px-2.5 py-1 rounded-lg shadow-sm">
                <i class="fa-brands fa-whatsapp text-[13px]"></i>
                WA
            </a>
            @endif
            @if($produk->umkm->website)
                <a href="{{ $produk->umkm->website }}" target="_blank" rel="noopener"
                    class="inline-flex items-center gap-1 text-[11px] font-medium text-primary hover:text-accent bg-primary/5 hover:bg-primary/10 px-2.5 py-1 rounded-lg border border-primary/20 transition-colors">
                    <span class="material-symbols-outlined text-[14px]">language</span>
                    Web
                </a>
            @endif
        </div>
    </div>

    {{-- Daftar kontak lengkap penjual --}}
    @php
        $kontakRows = [];

        if ($produk->umkm->no_hp) {
            $waToko = preg_replace('/[^0-9]/', '', $produk->umkm->no_hp);
            if (str_starts_with($waToko, '0')) {
                $waToko = '62' . substr($waToko, 1);
            }
            $kontakRows[] = [
                'icon' => 'call',
                'brand' => 'whatsapp',
                'color' => 'text-[#25D366]',
                'label' => 'WhatsApp / HP',
                'value' => $produk->umkm->no_hp,
                'url' => 'https://wa.me/' . $waToko,
                'external' => true,
            ];
        }

        if ($produk->umkm->website) {
            $kontakRows[] = [
                'icon' => 'language',
                'label' => 'Website',
                'color' => 'text-primary',
                'value' => $produk->umkm->website,
                'url' => $produk->umkm->website,
                'external' => true,
            ];
        }

        if ($produk->umkm->medsos_facebook) {
            $fb = $produk->umkm->medsos_facebook;
            $kontakRows[] = [
                'brand' => 'facebook',
                'color' => 'text-[#1877F2]',
                'label' => 'Facebook',
                'value' => $fb,
                'url' => str_starts_with($fb, 'http') ? $fb : 'https://facebook.com/' . ltrim($fb, '@/'),
                'external' => true,
            ];
        }

        if ($produk->umkm->medsos_instagram) {
            $ig = $produk->umkm->medsos_instagram;
            $kontakRows[] = [
                'brand' => 'instagram',
                'color' => 'text-[#E4405F]',
                'label' => 'Instagram',
                'value' => $ig,
                'url' => str_starts_with($ig, 'http') ? $ig : 'https://instagram.com/' . ltrim($ig, '@/'),
                'external' => true,
            ];
        }

        if ($produk->umkm->medsos_twitter) {
            $tw = $produk->umkm->medsos_twitter;
            $kontakRows[] = [
                'brand' => 'x-twitter',
                'color' => 'text-[#000000]',
                'label' => 'Twitter / X',
                'value' => $tw,
                'url' => str_starts_with($tw, 'http') ? $tw : 'https://x.com/' . ltrim($tw, '@/'),
                'external' => true,
            ];
        }

        if ($produk->umkm->medsos_threads) {
            $th = $produk->umkm->medsos_threads;
            $kontakRows[] = [
                'brand' => 'threads',
                'color' => 'text-[#000000]',
                'label' => 'Threads',
                'value' => $th,
                'url' => str_starts_with($th, 'http') ? $th : 'https://threads.net/@' . ltrim($th, '@/'),
                'external' => true,
            ];
        }

        if ($produk->umkm->medsos_path) {
            $pt = $produk->umkm->medsos_path;
            $kontakRows[] = [
                'brand' => 'map-location-dot',
                'color' => 'text-[#E4121A]',
                'label' => 'Path',
                'value' => $pt,
                'url' => str_starts_with($pt, 'http') ? $pt : 'https://path.com/' . ltrim($pt, '@/'),
                'external' => true,
            ];
        }

        if ($produk->umkm->medsos_lainnya) {
            $ln = $produk->umkm->medsos_lainnya;
            $kontakRows[] = [
                'icon' => 'link',
                'color' => 'text-on-surface-variant',
                'label' => 'Media Sosial Lain',
                'value' => $ln,
                'url' => str_starts_with($ln, 'http') ? $ln : null,
                'external' => true,
            ];
        }
    @endphp

    @if(count($kontakRows))
    <div class="mt-2 pt-2 border-t border-surface-variant/50">
        <p class="text-[9px] font-semibold text-on-surface-variant uppercase tracking-wider mb-1.5">Kontak Penjual</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-3 gap-y-1">
            @foreach($kontakRows as $row)
            <div class="flex items-center gap-2.5 min-w-0">
                @if(!empty($row['brand']))
                    @if($row['brand'] === 'map-location-dot')
                        <i class="fa-solid fa-{{ $row['brand'] }} text-[14px] {{ $row['color'] }} shrink-0"></i>
                    @else
                        <i class="fa-brands fa-{{ $row['brand'] }} text-[14px] {{ $row['color'] }} shrink-0"></i>
                    @endif
                @else
                    <span class="material-symbols-outlined text-[14px] {{ $row['color'] }} shrink-0">{{ $row['icon'] }}</span>
                @endif
                <span class="text-[10px] text-on-surface-variant shrink-0">{{ $row['label'] }}</span>
                @if($row['url'] ?? null)
                <a href="{{ $row['url'] }}" @if($row['external'] ?? false) target="_blank" rel="noopener" @endif
                    class="text-[11px] text-primary font-medium hover:text-accent truncate transition-colors">{{ $row['value'] }}</a>
                @else
                <span class="text-[11px] text-on-surface font-medium truncate">{{ $row['value'] }}</span>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endif

{{-- ===== Produk Lain dari UMKM Ini ===== --}}
@if($produkLainnya->isNotEmpty())
<section class="mb-4">
    <h3 class="font-headline font-bold text-lg text-on-surface mb-4">Produk Lain dari {{ $produk->umkm->nama_usaha ?? 'UMKM Ini' }}</h3>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
        @foreach($produkLainnya as $lain)
        <div class="group bg-surface-container-lowest border border-surface-variant rounded-xl overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition-all relative flex flex-col h-full cursor-pointer">
            <a href="{{ route('marketplace.show', [$lain->id, $lain->slug]) }}" class="absolute inset-0 z-10" aria-label="{{ $lain->nama_produk }}"></a>
            <div class="relative w-full aspect-square bg-surface-container overflow-hidden flex items-center justify-center text-outline-variant">
                @if($lain->foto)
                    <img src="{{ \App\Helpers\FotoHelper::produk($lain->foto) }}" alt="Foto {{ $lain->nama_produk }} dari {{ $produk->umkm->nama_usaha ?? 'UMKM' }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy" />
                @else
                    <span class="material-symbols-outlined text-[40px]">image</span>
                @endif
            </div>
            <div class="p-3 flex flex-col flex-1 gap-1">
                <h4 class="text-sm text-on-surface font-medium line-clamp-2 leading-snug">{{ $lain->nama_produk }}</h4>
                <div class="font-bold text-accent text-sm mt-auto">Rp{{ number_format($lain->harga, 0, ',', '.') }}</div>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endif
@endsection
