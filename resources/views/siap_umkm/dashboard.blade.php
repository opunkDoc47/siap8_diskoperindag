@extends('siap_layouts.umkm')

@section('title', 'Overview - SIAP UMKM KLU')

@php
    $adminWa = \App\Models\User::where('role', 'admin')->value('no_hp') ?: config('app.admin_whatsapp');
@endphp

@section('content')
    <!-- 1. Welcome Hero Banner -->
    <section class="bg-primary text-on-primary rounded-2xl p-6 sm:p-8 relative overflow-hidden shadow-lg border border-primary-container">
        <!-- Abstract Background Pattern -->
        <div class="absolute right-0 top-0 w-1/2 h-full opacity-10 pointer-events-none"
            style="background-image: radial-gradient(circle at 100% 50%, white 0%, transparent 50%);"></div>
        <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="space-y-3">
                <p class="text-xs font-bold text-primary-fixed-dim uppercase tracking-wider">
                    Selamat Datang Kembali, {{ $umkm->nama_pemilik }}
                </p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight leading-tight">
                    {{ $umkm->nama_usaha }}
                </h2>
                <div class="flex flex-wrap items-center gap-2 pt-1">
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

                    <span class="inline-flex items-center gap-1.5 bg-tertiary-container/90 text-on-tertiary-container px-3 py-1 rounded-full text-xs font-medium border border-tertiary-fixed/20">
                        <span class="material-symbols-outlined text-[15px]">category</span>
                        {{ $umkm->sektor_usaha }}
                    </span>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <button type="button" onclick="openProfilModal()"
                    class="inline-flex items-center gap-2 bg-on-primary text-primary hover:bg-primary-fixed transition-all px-4 py-2.5 rounded-xl text-xs font-bold shadow-md active:scale-95">
                    <span class="material-symbols-outlined text-[18px]">edit</span>
                    Edit Profil Usaha
                </button>
                <a href="{{ route('marketplace.toko', [$umkm->id, $umkm->slug]) }}" target="_blank"
                    class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 text-white transition-all px-4 py-2.5 rounded-xl text-xs font-bold border border-white/20">
                    <span class="material-symbols-outlined text-[18px]">storefront</span>
                    Katalog Produk
                </a>
            </div>
        </div>
    </section>

    <!-- 2. Summary Cards Grid -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Total Produk -->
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
                <p class="text-xs font-medium text-on-surface-variant mb-1">Total Produk Terdaftar</p>
                <h3 class="text-2xl font-bold text-on-surface">{{ $totalProduk }} <span class="text-sm font-normal text-on-surface-variant">produk</span></h3>
            </div>
        </div>

        <!-- Card 2: Jumlah Pengunjung / Views -->
        <div class="bg-surface-container-lowest rounded-2xl p-5 shadow-sm border border-outline-variant/30 flex flex-col justify-between hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2.5 bg-secondary-container text-on-secondary-container rounded-xl">
                    <span class="material-symbols-outlined text-[24px]">visibility</span>
                </div>
                <span class="text-xs font-semibold text-secondary flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px]">trending_up</span> SIAP UMKM
                </span>
            </div>
            <div>
                <p class="text-xs font-medium text-on-surface-variant mb-1">Total Dilihat Pengunjung</p>
                <h3 class="text-2xl font-bold text-on-surface">{{ number_format($totalViews) }} <span class="text-sm font-normal text-on-surface-variant">kali</span></h3>
            </div>
        </div>

        <!-- Card 3: Bazar & Event -->
        <div class="bg-surface-container-lowest rounded-2xl p-5 shadow-sm border border-outline-variant/30 flex flex-col justify-between hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2.5 bg-tertiary-fixed text-on-tertiary-fixed rounded-xl">
                    <span class="material-symbols-outlined text-[24px]">event</span>
                </div>
                <a href="{{ route('umkm.events.index') }}" class="text-xs font-bold text-primary hover:underline">Lihat Event &rarr;</a>
            </div>
            <div>
                <p class="text-xs font-medium text-on-surface-variant mb-1">Bazar &amp; Event Mendatang</p>
                <h3 class="text-2xl font-bold text-on-surface">{{ $upcomingEventsCount }} <span class="text-sm font-normal text-on-surface-variant">agenda</span></h3>
            </div>
        </div>

        <!-- Card 4: Pelatihan Diikuti -->
        <div class="bg-surface-container-lowest rounded-2xl p-5 shadow-sm border border-outline-variant/30 flex flex-col justify-between hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2.5 bg-secondary-fixed text-on-secondary-container rounded-xl">
                    <span class="material-symbols-outlined text-[24px]">school</span>
                </div>
                <a href="{{ route('umkm.pelatihan.index') }}" class="text-xs font-bold text-primary hover:underline">Lihat Pelatihan &rarr;</a>
            </div>
            <div>
                <p class="text-xs font-medium text-on-surface-variant mb-1">Pelatihan UMKM Diikuti</p>
                <h3 class="text-2xl font-bold text-on-surface">{{ $joinedPelatihanCount }} <span class="text-sm font-normal text-on-surface-variant">kegiatan</span></h3>
            </div>
        </div>
    </section>

    <!-- 3. Main Content Split (Left: Produk Terbaru, Right: Agenda & Widget) -->
    <div class="flex flex-col lg:flex-row gap-6">
        
        <!-- Left Column: Produk Terbaru -->
        <div class="flex-1 flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-on-surface">Produk Terbaru</h3>
                    <p class="text-xs text-on-surface-variant">Katalog produk aktif yang tampil di SIAP UMKM</p>
                </div>
                <a href="{{ route('umkm.produk.index') }}" class="text-xs font-bold text-primary hover:text-primary-container flex items-center gap-1 hover:underline">
                    <span>Lihat Semua ({{ $totalProduk }})</span>
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>

            @if($recentProducts->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($recentProducts as $item)
                        <div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm border border-outline-variant/30 group hover:shadow-md transition-all flex flex-col justify-between">
                            <!-- Product Image -->
                            <div class="relative h-44 w-full overflow-hidden bg-surface-variant">
                                @if($item->foto)
                                    <img src="{{ \App\Helpers\FotoHelper::produk($item->foto) }}" alt="{{ $item->nama_produk }}"
                                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-outline">
                                        <span class="material-symbols-outlined text-[36px]">image</span>
                                        <span class="text-[11px] mt-1">Tanpa Foto</span>
                                    </div>
                                @endif
                                
                                <div class="absolute top-2.5 left-2.5 bg-surface/90 backdrop-blur-sm px-2.5 py-1 rounded-lg text-on-surface text-[11px] font-semibold shadow-sm border border-outline-variant/30">
                                    {{ $item->kategori }}
                                </div>
                                <div class="absolute top-2.5 right-2.5 bg-surface/90 backdrop-blur-sm px-2 py-0.5 rounded-lg text-on-surface text-[11px] font-medium shadow-sm flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[13px] text-primary">visibility</span>
                                    {{ $item->views }}
                                </div>
                            </div>

                            <!-- Product Info -->
                            <div class="p-4 flex-1 flex flex-col justify-between">
                                <div>
                                    <h4 class="font-bold text-sm text-on-surface mb-1 line-clamp-1" title="{{ $item->nama_produk }}">
                                        {{ $item->nama_produk }}
                                    </h4>
                                    <p class="text-xs text-on-surface-variant line-clamp-2 mb-3">
                                        {{ $item->deskripsi ?: 'Tidak ada deskripsi produk.' }}
                                    </p>
                                </div>

                                <div class="flex items-center justify-between pt-2 border-t border-outline-variant/20 mt-auto">
                                    <span class="font-bold text-base text-primary">
                                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                                    </span>
                                    <a href="{{ route('umkm.produk.edit', $item->id) }}"
                                        class="p-2 bg-surface-container-low text-primary rounded-xl hover:bg-secondary-container transition-colors"
                                        title="Edit Produk">
                                        <span class="material-symbols-outlined text-[18px]">edit</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- Empty state for products -->
                <div class="bg-surface-container-lowest rounded-2xl p-8 text-center border-2 border-dashed border-outline-variant/40 flex flex-col items-center justify-center">
                    <div class="w-14 h-14 rounded-2xl bg-surface-container flex items-center justify-center text-outline mb-3">
                        <span class="material-symbols-outlined text-[32px]">inventory_2</span>
                    </div>
                    <h4 class="font-bold text-sm text-on-surface mb-1">Belum Ada Produk Ditambahkan</h4>
                    <p class="text-xs text-on-surface-variant max-w-sm mb-4">
                        Mulai tambahkan produk usaha Anda agar dapat dilihat dan dihubungi oleh calon pembeli di katalog SIAP UMKM.
                    </p>
                    @if($umkm->status_verifikasi === 'terverifikasi')
                        <a href="{{ route('umkm.produk.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-secondary text-white rounded-xl text-xs font-bold shadow-sm hover:bg-secondary/90 transition-colors">
                            <span class="material-symbols-outlined text-[16px]">add</span>
                            Tambah Produk Pertama
                        </a>
                    @else
                        <div class="inline-flex items-center gap-1.5 px-4 py-2 bg-amber-50 text-amber-900 border border-amber-300 rounded-xl text-xs font-semibold">
                            <span class="material-symbols-outlined text-[16px] text-amber-600">lock</span>
                            Penambahan produk aktif setelah akun diverifikasi
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <!-- Right Column: Agenda Terdekat & Widget Bantuan -->
        <div class="w-full lg:w-[360px] flex flex-col gap-6">
            
            <!-- Agenda Terdekat (Events & Pelatihan) -->
            <div class="flex flex-col gap-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-on-surface">Agenda Terdekat</h3>
                    <span class="text-xs text-primary font-semibold">Bazar &amp; Pelatihan</span>
                </div>

                <div class="bg-surface-container-lowest rounded-2xl p-4 shadow-sm border border-outline-variant/30 flex flex-col gap-4">
                    
                    <!-- 1. Upcoming Event -->
                    @if($upcomingEvents->isNotEmpty())
                        @foreach($upcomingEvents as $ev)
                            @php
                                $isReg = in_array($ev->id, $registeredEventIds);
                                $eventMonth = \Carbon\Carbon::parse($ev->start_date)->translatedFormat('M');
                                $eventDay = \Carbon\Carbon::parse($ev->start_date)->format('d');
                            @endphp
                            <div class="flex gap-3 items-start">
                                <div class="flex flex-col items-center justify-center w-12 h-12 bg-secondary-container text-on-secondary-container rounded-xl shrink-0 border border-secondary-fixed-dim/30">
                                    <span class="text-[10px] font-bold uppercase leading-none">{{ $eventMonth }}</span>
                                    <span class="text-lg font-extrabold leading-tight">{{ $eventDay }}</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-1.5 mb-0.5">
                                        <span class="text-[10px] font-bold bg-primary-fixed text-on-primary-fixed-variant px-2 py-0.2 rounded">Bazar &amp; Event</span>
                                    </div>
                                    <h4 class="font-bold text-xs text-on-surface truncate" title="{{ $ev->name }}">{{ $ev->name }}</h4>
                                    <p class="text-[11px] text-on-surface-variant flex items-center gap-1 mt-0.5 mb-2 truncate">
                                        <span class="material-symbols-outlined text-[13px] text-outline">location_on</span>
                                        {{ $ev->location }}
                                    </p>
                                    
                                    @if($isReg)
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-100 px-2.5 py-1 rounded-lg">
                                            <span class="material-symbols-outlined text-[14px]">check_circle</span>
                                            Sudah Terdaftar
                                        </span>
                                    @else
                                        <form action="{{ route('umkm.events.daftar', $ev->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="w-full py-1 px-3 bg-secondary text-on-secondary rounded-lg text-xs font-bold hover:bg-secondary/90 transition-colors text-center">
                                                Ikut Serta Bazar
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                            @if(!$loop->last || $upcomingPelatihans->isNotEmpty())
                                <div class="h-px bg-outline-variant/30 w-full"></div>
                            @endif
                        @endforeach
                    @endif

                    <!-- 2. Upcoming Pelatihan -->
                    @if($upcomingPelatihans->isNotEmpty())
                        @foreach($upcomingPelatihans as $pel)
                            @php
                                $isJoined = in_array($pel->id, $registeredPelatihanIds);
                                $pelMonth = \Carbon\Carbon::parse($pel->tanggal_pelaksanaan)->translatedFormat('M');
                                $pelDay = \Carbon\Carbon::parse($pel->tanggal_pelaksanaan)->format('d');
                            @endphp
                            <div class="flex gap-3 items-start">
                                <div class="flex flex-col items-center justify-center w-12 h-12 bg-surface-container-highest text-primary rounded-xl shrink-0 border border-outline-variant/30">
                                    <span class="text-[10px] font-bold uppercase leading-none text-on-surface-variant">{{ $pelMonth }}</span>
                                    <span class="text-lg font-extrabold leading-tight">{{ $pelDay }}</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-1.5 mb-0.5">
                                        <span class="text-[10px] font-bold bg-blue-100 text-blue-800 px-2 py-0.2 rounded">Pelatihan</span>
                                    </div>
                                    <h4 class="font-bold text-xs text-on-surface truncate" title="{{ $pel->judul }}">{{ $pel->judul }}</h4>
                                    <p class="text-[11px] text-on-surface-variant flex items-center gap-1 mt-0.5 mb-2 truncate">
                                        <span class="material-symbols-outlined text-[13px] text-outline">schedule</span>
                                        {{ \Carbon\Carbon::parse($pel->tanggal_pelaksanaan)->format('H:i') }} WITA &bull; {{ $pel->lokasi }}
                                    </p>

                                    @if($isJoined)
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-blue-700 bg-blue-100 px-2.5 py-1 rounded-lg">
                                            <span class="material-symbols-outlined text-[14px]">check_circle</span>
                                            Terdaftar
                                        </span>
                                    @else
                                        <form action="{{ route('umkm.pelatihan.daftar', $pel->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="w-full py-1 px-3 bg-surface-container border border-outline-variant text-on-surface rounded-lg text-xs font-bold hover:bg-surface-container-high transition-colors text-center">
                                                Daftar Pelatihan
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                            @if(!$loop->last)
                                <div class="h-px bg-outline-variant/30 w-full"></div>
                            @endif
                        @endforeach
                    @endif

                    @if($upcomingEvents->isEmpty() && $upcomingPelatihans->isEmpty())
                        <div class="text-center py-6 text-on-surface-variant">
                            <span class="material-symbols-outlined text-[32px] text-outline mb-1">event_busy</span>
                            <p class="text-xs">Belum ada agenda terdekat saat ini.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Action Widget: Butuh Bantuan -->
            <div class="bg-tertiary-container rounded-2xl p-5 text-on-tertiary-container relative overflow-hidden shadow-sm">
                <span class="material-symbols-outlined absolute -bottom-4 -right-4 text-[120px] opacity-10">lightbulb</span>
                <h4 class="font-bold text-base mb-1 relative z-10 text-white">Butuh Pendampingan?</h4>
                <p class="text-xs mb-4 relative z-10 text-white/85 leading-relaxed">
                    Konsultasikan legalitas usaha (NIB), sertifikasi halal, dan strategi pemasaran produk dengan pendamping UMKM Diskoperindag KLU.
                </p>
                <a href="https://wa.me/{{ $adminWa }}?text=Halo%20Pendamping%20UMKM%20Diskoperindag%20KLU,%20saya%20pemilik%20UMKM%20{{ urlencode($umkm->nama_usaha) }}%20ingin%20konsultasi." target="_blank"
                    class="bg-white text-tertiary font-bold px-4 py-2.5 rounded-xl text-xs relative z-10 w-full flex justify-center items-center gap-2 hover:bg-tertiary-fixed transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">chat</span>
                    Chat WhatsApp Pendamping
                </a>
            </div>

        </div>
    </div>
@endsection
