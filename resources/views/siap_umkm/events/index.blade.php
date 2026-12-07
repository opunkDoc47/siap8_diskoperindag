@extends('siap_layouts.umkm')

@php
    $portalPrefix = (isset($umkm) && $umkm->isOffTaker()) ? 'offtaker.' : 'umkm.';
@endphp

@section('title', 'Bazar & Event UMKM - Dashboard UMKM')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight">
                Bazar &amp; Event UMKM
            </h2>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-1">
                Ikuti pameran, bazar daerah, dan expo perdagangan untuk memperluas jangkauan pasar usaha Anda.
            </p>
        </div>
    </div>

    <!-- Summary Stats Bar -->
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-surface-container-lowest rounded-2xl p-4 shadow-sm border border-outline-variant/30 flex items-center gap-3">
            <div class="p-3 bg-surface-container text-primary rounded-xl shrink-0">
                <span class="material-symbols-outlined text-[24px]">event</span>
            </div>
            <div>
                <p class="text-[11px] font-medium text-on-surface-variant">Total Event</p>
                <h4 class="text-xl font-extrabold text-on-surface">{{ $stats['total'] }}</h4>
            </div>
        </div>

        <div class="bg-surface-container-lowest rounded-2xl p-4 shadow-sm border border-outline-variant/30 flex items-center gap-3">
            <div class="p-3 bg-secondary-container text-on-secondary-container rounded-xl shrink-0">
                <span class="material-symbols-outlined text-[24px]">verified</span>
            </div>
            <div>
                <p class="text-[11px] font-medium text-on-surface-variant">Event Diikuti</p>
                <h4 class="text-xl font-extrabold text-secondary">{{ $stats['registered'] }}</h4>
            </div>
        </div>

        <div class="bg-surface-container-lowest rounded-2xl p-4 shadow-sm border border-outline-variant/30 flex items-center gap-3">
            <div class="p-3 bg-primary-fixed text-on-primary-fixed-variant rounded-xl shrink-0">
                <span class="material-symbols-outlined text-[24px]">how_to_reg</span>
            </div>
            <div>
                <p class="text-[11px] font-medium text-on-surface-variant">Pendaftaran Dibuka</p>
                <h4 class="text-xl font-extrabold text-primary">{{ $stats['open'] }}</h4>
            </div>
        </div>

        <div class="bg-surface-container-lowest rounded-2xl p-4 shadow-sm border border-outline-variant/30 flex items-center gap-3">
            <div class="p-3 bg-tertiary-fixed text-on-tertiary-fixed rounded-xl shrink-0">
                <span class="material-symbols-outlined text-[24px]">groups</span>
            </div>
            <div>
                <p class="text-[11px] font-medium text-on-surface-variant">Estimasi Pengunjung</p>
                <h4 class="text-xl font-extrabold text-on-surface">{{ number_format($stats['visitors']) }}</h4>
            </div>
        </div>
    </section>

    <!-- Filters & Status Tabs -->
    <div class="bg-surface-container-lowest rounded-2xl p-4 shadow-sm border border-outline-variant/30 flex flex-col md:flex-row gap-4 justify-between items-stretch md:items-center">
        
        <!-- Status Tabs -->
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 md:pb-0 custom-scrollbar">
            <a href="{{ route($portalPrefix . 'events.index', array_merge(request()->query(), ['status' => 'all'])) }}"
                class="px-3.5 py-1.5 rounded-xl text-xs font-bold whitespace-nowrap transition-colors {{ ($statusTab ?? 'all') === 'all' ? 'bg-primary text-white shadow-sm' : 'bg-surface hover:bg-surface-container text-on-surface-variant' }}">
                Semua Event
            </a>
            <a href="{{ route($portalPrefix . 'events.index', array_merge(request()->query(), ['status' => 'dibuka'])) }}"
                class="px-3.5 py-1.5 rounded-xl text-xs font-bold whitespace-nowrap transition-colors {{ ($statusTab ?? '') === 'dibuka' ? 'bg-primary text-white shadow-sm' : 'bg-surface hover:bg-surface-container text-on-surface-variant' }}">
                Pendaftaran Dibuka
            </a>
            <a href="{{ route($portalPrefix . 'events.index', array_merge(request()->query(), ['status' => 'berjalan'])) }}"
                class="px-3.5 py-1.5 rounded-xl text-xs font-bold whitespace-nowrap transition-colors {{ ($statusTab ?? '') === 'berjalan' ? 'bg-primary text-white shadow-sm' : 'bg-surface hover:bg-surface-container text-on-surface-variant' }}">
                Sedang Berjalan
            </a>
            <a href="{{ route($portalPrefix . 'events.index', array_merge(request()->query(), ['status' => 'selesai'])) }}"
                class="px-3.5 py-1.5 rounded-xl text-xs font-bold whitespace-nowrap transition-colors {{ ($statusTab ?? '') === 'selesai' ? 'bg-primary text-white shadow-sm' : 'bg-surface hover:bg-surface-container text-on-surface-variant' }}">
                Selesai
            </a>
        </div>

        <!-- Search & Category Filter -->
        <form action="{{ route($portalPrefix . 'events.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2.5 items-stretch md:items-center">
            <input type="hidden" name="status" value="{{ $statusTab ?? 'all' }}" />
            
            <div class="relative min-w-[140px]">
                <select name="category" onchange="this.form.submit()"
                    class="w-full pl-3 pr-8 py-1.5 bg-surface text-xs text-on-surface rounded-xl border border-outline-variant focus:border-primary outline-none cursor-pointer">
                    <option value="all">Semua Skala</option>
                    <option value="Lokal" {{ request('category') == 'Lokal' ? 'selected' : '' }}>Lokal</option>
                    <option value="Nasional" {{ request('category') == 'Nasional' ? 'selected' : '' }}>Nasional</option>
                    <option value="Internasional" {{ request('category') == 'Internasional' ? 'selected' : '' }}>Internasional</option>
                </select>
            </div>

            <div class="relative flex-1 sm:w-56">
                <span class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-outline text-[16px]">search</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama event / lokasi..."
                    class="w-full pl-8 pr-3 py-1.5 bg-surface text-xs rounded-xl border border-outline-variant focus:border-primary outline-none" />
            </div>
        </form>
    </div>

    <!-- Event Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 pb-8">
        @forelse($events as $event)
            @php
                $isRegistered = in_array($event->id, $registeredEventIds);
                $isFull = ($event->tenant_quota > 0 && $event->tenant_registered >= $event->tenant_quota);
                $percentage = $event->tenant_quota > 0 ? min(100, round(($event->tenant_registered / $event->tenant_quota) * 100)) : 0;
            @endphp

            <div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm border border-outline-variant/30 flex flex-col justify-between hover:shadow-md transition-all">
                
                <!-- Event Header / Badge Card -->
                <div class="p-5 pb-3">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold tracking-wide uppercase bg-surface-container text-primary border border-outline-variant/30">
                            {{ $event->category }}
                        </span>

                        @if($event->status === 'Pendaftaran Dibuka')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-secondary-container text-on-secondary-container">
                                <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                                Pendaftaran Dibuka
                            </span>
                        @elseif($event->status === 'Berjalan')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-primary/10 text-primary">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                                Sedang Berjalan
                            </span>
                        @elseif($event->status === 'Selesai')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-surface-container-high text-on-surface-variant">
                                <span class="material-symbols-outlined text-[13px]">check_circle</span>
                                Selesai
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-red-100 text-red-700">
                                {{ $event->status }}
                            </span>
                        @endif
                    </div>

                    <h3 class="font-extrabold text-base text-on-surface mb-2 leading-snug">
                        {{ $event->name }}
                    </h3>

                    <!-- Details -->
                    <div class="space-y-1.5 text-xs text-on-surface-variant">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[16px] text-primary shrink-0">calendar_today</span>
                            <span class="font-medium text-on-surface">{{ $event->date_range }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[16px] text-outline shrink-0">location_on</span>
                            <span class="truncate">{{ $event->location }}</span>
                        </div>
                    </div>
                </div>

                <!-- Quota & Action Bar -->
                <div class="p-5 pt-3 bg-surface-container-low/50 border-t border-outline-variant/20 mt-auto">
                    <!-- Stand Quota Progress -->
                    <div class="mb-4">
                        <div class="flex items-center justify-between text-[11px] mb-1">
                            <span class="text-on-surface-variant font-medium">Kuota Stand UMKM:</span>
                            <span class="font-bold text-on-surface">
                                {{ $event->tenant_registered }} / {{ $event->tenant_quota > 0 ? $event->tenant_quota : '&infin;' }} Stand
                            </span>
                        </div>
                        @if($event->tenant_quota > 0)
                            <div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden">
                                <div class="h-full rounded-full transition-all duration-500 {{ $percentage >= 100 ? 'bg-red-500' : 'bg-primary' }}" style="width: {{ $percentage }}%"></div>
                            </div>
                        @endif
                    </div>

                    <!-- Action Button -->
                    @if($isRegistered)
                        @php
                            $userEvent = $registeredEvents[$event->id] ?? null;
                            $regStatus = $userEvent?->pivot?->status ?? 'menunggu_verifikasi';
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

                                @if($event->status !== 'Selesai')
                                    <form action="{{ route($portalPrefix . 'events.batal', $event->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan keikutsertaan dalam event ini?');">
                                        @csrf
                                        <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-xl transition-colors text-xs font-bold" title="Batalkan Pendaftaran">
                                            <span class="material-symbols-outlined text-[18px]">cancel</span>
                                        </button>
                                    </form>
                                @endif
                            </div>

                            @if($isCalonPeserta)
                                <a href="{{ route($portalPrefix . 'events.formulir', $event->id) }}" target="_blank"
                                    class="w-full py-2 px-3 bg-primary hover:bg-primary-container text-white rounded-xl text-xs font-bold shadow-sm transition flex items-center justify-center gap-1.5">
                                    <span class="material-symbols-outlined text-[16px]">description</span>
                                    Cetak Formulir Daftar Ulang
                                </a>
                            @endif
                        </div>
                    @elseif($event->status === 'Pendaftaran Dibuka')
                        @if($umkm->status_verifikasi !== 'terverifikasi')
                            <button type="button" disabled class="w-full py-2.5 px-4 bg-amber-50 border border-amber-300 text-amber-800 rounded-xl text-xs font-semibold cursor-not-allowed flex items-center justify-center gap-1.5"
                                title="Pendaftaran stand event hanya dapat dilakukan setelah akun UMKM Anda diverifikasi oleh DISKOPERINDAG">
                                <span class="material-symbols-outlined text-[16px] text-amber-600">lock</span>
                                Pendaftaran (Menunggu Verifikasi Akun)
                            </button>
                        @elseif($isFull)
                            <button disabled class="w-full py-2.5 px-4 bg-surface-container text-outline rounded-xl text-xs font-bold cursor-not-allowed">
                                Kuota Stand Penuh
                            </button>
                        @else
                            <form action="{{ route($portalPrefix . 'events.daftar', $event->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full py-2.5 px-4 bg-secondary hover:bg-secondary/90 text-on-secondary rounded-xl text-xs font-bold shadow-sm transition-all active:scale-95 flex items-center justify-center gap-1.5">
                                    <span class="material-symbols-outlined text-[16px]">how_to_reg</span>
                                    Daftar Stand / Ikut Serta
                                </button>
                            </form>
                        @endif
                    @elseif($event->status === 'Berjalan')
                        <div class="w-full py-2 px-3 bg-primary/10 text-primary rounded-xl text-xs font-bold text-center">
                            Event Sedang Berlangsung
                        </div>
                    @else
                        <div class="w-full py-2 px-3 bg-surface-container text-on-surface-variant rounded-xl text-xs font-bold text-center">
                            Event Selesai
                        </div>
                    @endif
                </div>

            </div>
        @empty
            <div class="col-span-full bg-surface-container-lowest rounded-2xl p-12 text-center border-2 border-dashed border-outline-variant/40">
                <span class="material-symbols-outlined text-[48px] text-outline mb-2">event_busy</span>
                <h3 class="font-bold text-base text-on-surface mb-1">Tidak Ada Event Ditemukan</h3>
                <p class="text-xs text-on-surface-variant max-w-md mx-auto">
                    Saat ini belum ada jadwal bazar atau event baru yang sesuai dengan filter yang Anda tentukan.
                </p>
            </div>
        @endforelse
    </div>
@endsection
