@extends('siap_layouts.umkm')

@php
    $portalPrefix = (isset($umkm) && $umkm->isOffTaker()) ? 'offtaker.' : 'umkm.';
@endphp

@section('title', 'Pelatihan & Workshop UMKM - Dashboard UMKM')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight">
                Pelatihan &amp; Workshop UMKM
            </h2>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-1">
                Tingkatkan kompetensi bisnis, digital marketing, manajemen keuangan, dan sertifikasi usaha Anda.
            </p>
        </div>
    </div>

    <!-- Summary Stat Cards -->
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-surface-container-lowest rounded-2xl p-5 shadow-sm border border-outline-variant/30 flex items-center gap-4">
            <div class="p-3.5 bg-surface-container text-primary rounded-2xl shrink-0">
                <span class="material-symbols-outlined text-[26px]">school</span>
            </div>
            <div>
                <p class="text-xs font-medium text-on-surface-variant">Total Pelatihan</p>
                <h4 class="text-2xl font-extrabold text-on-surface">{{ $stats['total'] }}</h4>
            </div>
        </div>

        <div class="bg-surface-container-lowest rounded-2xl p-5 shadow-sm border border-outline-variant/30 flex items-center gap-4">
            <div class="p-3.5 bg-secondary-container text-on-secondary-container rounded-2xl shrink-0">
                <span class="material-symbols-outlined text-[26px]">fact_check</span>
            </div>
            <div>
                <p class="text-xs font-medium text-on-surface-variant">Pelatihan Diikuti</p>
                <h4 class="text-2xl font-extrabold text-secondary">{{ $stats['joined'] }}</h4>
            </div>
        </div>

        <div class="bg-surface-container-lowest rounded-2xl p-5 shadow-sm border border-outline-variant/30 flex items-center gap-4">
            <div class="p-3.5 bg-blue-100 text-blue-800 rounded-2xl shrink-0">
                <span class="material-symbols-outlined text-[26px]">workspace_premium</span>
            </div>
            <div>
                <p class="text-xs font-medium text-on-surface-variant">Pelatihan Selesai</p>
                <h4 class="text-2xl font-extrabold text-blue-900">{{ $stats['completed'] }}</h4>
            </div>
        </div>
    </section>

    <!-- Filters & Status Tabs Toolbar -->
    <div class="bg-surface-container-lowest rounded-2xl p-4 shadow-sm border border-outline-variant/30 flex flex-col md:flex-row gap-4 justify-between items-stretch md:items-center">
        
        <!-- Status Tabs -->
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 md:pb-0 custom-scrollbar">
            <a href="{{ route($portalPrefix . 'pelatihan.index', array_merge(request()->query(), ['status' => 'all'])) }}"
                class="px-3.5 py-1.5 rounded-xl text-xs font-bold whitespace-nowrap transition-colors {{ ($statusTab ?? 'all') === 'all' ? 'bg-primary text-white shadow-sm' : 'bg-surface hover:bg-surface-container text-on-surface-variant' }}">
                Semua Pelatihan
            </a>
            <a href="{{ route($portalPrefix . 'pelatihan.index', array_merge(request()->query(), ['status' => 'dibuka'])) }}"
                class="px-3.5 py-1.5 rounded-xl text-xs font-bold whitespace-nowrap transition-colors {{ ($statusTab ?? '') === 'dibuka' ? 'bg-primary text-white shadow-sm' : 'bg-surface hover:bg-surface-container text-on-surface-variant' }}">
                Pendaftaran Dibuka
            </a>
            <a href="{{ route($portalPrefix . 'pelatihan.index', array_merge(request()->query(), ['status' => 'berlangsung'])) }}"
                class="px-3.5 py-1.5 rounded-xl text-xs font-bold whitespace-nowrap transition-colors {{ ($statusTab ?? '') === 'berlangsung' ? 'bg-primary text-white shadow-sm' : 'bg-surface hover:bg-surface-container text-on-surface-variant' }}">
                Sedang Berlangsung
            </a>
            <a href="{{ route($portalPrefix . 'pelatihan.index', array_merge(request()->query(), ['status' => 'selesai'])) }}"
                class="px-3.5 py-1.5 rounded-xl text-xs font-bold whitespace-nowrap transition-colors {{ ($statusTab ?? '') === 'selesai' ? 'bg-primary text-white shadow-sm' : 'bg-surface hover:bg-surface-container text-on-surface-variant' }}">
                Selesai
            </a>
        </div>

        <!-- Search Form -->
        <form action="{{ route($portalPrefix . 'pelatihan.index') }}" method="GET" class="relative flex-1 sm:max-w-xs">
            <input type="hidden" name="status" value="{{ $statusTab ?? 'all' }}" />
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[16px]">search</span>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari topik pelatihan..."
                class="w-full pl-9 pr-3 py-1.5 bg-surface text-xs rounded-xl border border-outline-variant focus:border-primary outline-none" />
        </form>
    </div>

    <!-- Training Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 pb-8">
        @forelse($pelatihans as $item)
            @php
                $isJoined = in_array($item->id, $registeredPelatihanIds);
                $pesertaCount = $item->umkms->count();
                $isFull = ($item->kuota && $pesertaCount >= $item->kuota);
                $parsedDate = \Carbon\Carbon::parse($item->tanggal_pelaksanaan);
            @endphp

            <div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm border border-outline-variant/30 flex flex-col justify-between hover:shadow-md transition-all">
                
                <!-- Card Header -->
                <div class="p-5 pb-3">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <div class="flex items-center gap-1.5">
                            <span class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-primary">
                                <span class="material-symbols-outlined text-[18px]">lightbulb</span>
                            </span>
                            <span class="text-[11px] font-bold text-on-surface-variant">Pelatihan UMKM</span>
                        </div>

                        @if($item->status === 'akan datang')
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-secondary-container text-on-secondary-container">
                                <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                                Dibuka
                            </span>
                        @elseif($item->status === 'berlangsung')
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-primary/10 text-primary">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                                Berlangsung
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-surface-container-high text-on-surface-variant">
                                <span class="material-symbols-outlined text-[13px]">check_circle</span>
                                Selesai
                            </span>
                        @endif
                    </div>

                    <h3 class="font-extrabold text-base text-on-surface mb-2 leading-snug">
                        {{ $item->judul }}
                    </h3>

                    <p class="text-xs text-on-surface-variant line-clamp-2 mb-4 leading-relaxed">
                        {{ $item->deskripsi }}
                    </p>

                    <!-- Info Badges -->
                    <div class="space-y-1.5 text-xs text-on-surface-variant">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[16px] text-primary shrink-0">calendar_month</span>
                            <span class="font-medium text-on-surface">
                                {{ $parsedDate->translatedFormat('l, d F Y') }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[16px] text-outline shrink-0">schedule</span>
                            <span>{{ $parsedDate->format('H:i') }} WITA s/d Selesai</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[16px] text-outline shrink-0">location_on</span>
                            <span class="truncate">{{ $item->lokasi }}</span>
                        </div>
                    </div>
                </div>

                <!-- Quota & Action Footer -->
                <div class="p-5 pt-3 bg-surface-container-low/50 border-t border-outline-variant/20 mt-auto">
                    <!-- Participant Counter -->
                    <div class="flex items-center justify-between text-[11px] mb-3">
                        <span class="text-on-surface-variant font-medium">Peserta Terdaftar:</span>
                        <span class="font-bold text-on-surface">
                            {{ $pesertaCount }} {{ $item->kuota ? '/ ' . $item->kuota : '' }} UMKM
                        </span>
                    </div>

                    <!-- Action Button -->
                    @if($isJoined)
                        @php
                            $userPelatihan = $registeredPelatihans[$item->id] ?? null;
                            $regStatus = $userPelatihan?->pivot?->status ?? 'menunggu_verifikasi';
                            $isCalonPeserta = ($regStatus === 'calon_peserta');
                        @endphp

                        <div class="space-y-2">
                            <div class="flex items-center gap-2">
                                @if($isCalonPeserta)
                                    <div class="flex-1 py-2 px-3 bg-emerald-100 text-emerald-800 rounded-xl text-xs font-bold text-center flex items-center justify-center gap-1.5 shadow-sm border border-emerald-300">
                                        <span class="material-symbols-outlined text-[16px]">verified</span>
                                        Calon Peserta Terpilih
                                    </div>
                                @else
                                    <div class="flex-1 py-2 px-3 bg-amber-100 text-amber-900 rounded-xl text-xs font-bold text-center flex items-center justify-center gap-1.5 border border-amber-300">
                                        <span class="material-symbols-outlined text-[16px]">schedule</span>
                                        Menunggu Verifikasi Admin
                                    </div>
                                @endif

                                @if($item->status !== 'selesai')
                                    <form action="{{ route($portalPrefix . 'pelatihan.batal', $item->id) }}" method="POST" onsubmit="return confirm('Batalkan pendaftaran pelatihan ini?');">
                                        @csrf
                                        <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-xl transition-colors text-xs font-bold" title="Batal Ikut">
                                            <span class="material-symbols-outlined text-[18px]">cancel</span>
                                        </button>
                                    </form>
                                @endif
                            </div>

                            @if($isCalonPeserta)
                                <a href="{{ route($portalPrefix . 'pelatihan.formulir', $item->id) }}" target="_blank"
                                    class="w-full py-2 px-3 bg-primary hover:bg-primary-container text-white rounded-xl text-xs font-bold shadow-sm transition flex items-center justify-center gap-1.5">
                                    <span class="material-symbols-outlined text-[16px]">description</span>
                                    Cetak Formulir Daftar Ulang
                                </a>
                            @endif
                        </div>
                    @elseif($item->status === 'akan datang')
                        @if($umkm->status_verifikasi !== 'terverifikasi')
                            <button type="button" disabled class="w-full py-2.5 px-4 bg-amber-50 border border-amber-300 text-amber-800 rounded-xl text-xs font-semibold cursor-not-allowed flex items-center justify-center gap-1.5"
                                title="Pendaftaran pelatihan hanya dapat dilakukan setelah akun UMKM Anda diverifikasi oleh DISKOPERINDAG">
                                <span class="material-symbols-outlined text-[16px] text-amber-600">lock</span>
                                Pendaftaran (Menunggu Verifikasi Akun)
                            </button>
                        @elseif($isFull)
                            <button disabled class="w-full py-2.5 px-4 bg-surface-container text-outline rounded-xl text-xs font-bold cursor-not-allowed">
                                Kuota Peserta Penuh
                            </button>
                        @else
                            <form action="{{ route($portalPrefix . 'pelatihan.daftar', $item->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full py-2.5 px-4 bg-primary hover:bg-primary-container text-white rounded-xl text-xs font-bold shadow-sm transition-all active:scale-95 flex items-center justify-center gap-1.5">
                                    <span class="material-symbols-outlined text-[16px]">school</span>
                                    Daftar Pelatihan Sekarang
                                </button>
                            </form>
                        @endif
                    @elseif($item->status === 'berlangsung')
                        <div class="w-full py-2 px-3 bg-primary/10 text-primary rounded-xl text-xs font-bold text-center">
                            Pelatihan Sedang Berlangsung
                        </div>
                    @else
                        <div class="w-full py-2 px-3 bg-surface-container text-on-surface-variant rounded-xl text-xs font-bold text-center">
                            Pelatihan Telah Selesai
                        </div>
                    @endif
                </div>

            </div>
        @empty
            <div class="col-span-full bg-surface-container-lowest rounded-2xl p-12 text-center border-2 border-dashed border-outline-variant/40">
                <span class="material-symbols-outlined text-[48px] text-outline mb-2">school</span>
                <h3 class="font-bold text-base text-on-surface mb-1">Tidak Ada Pelatihan Ditemukan</h3>
                <p class="text-xs text-on-surface-variant max-w-md mx-auto">
                    Saat ini belum ada jadwal pelatihan baru yang sesuai dengan filter atau pencarian Anda.
                </p>
            </div>
        @endforelse
    </div>
@endsection
