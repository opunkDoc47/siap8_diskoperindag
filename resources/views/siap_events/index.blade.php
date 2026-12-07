@extends('siap_layouts.admin')

@section('title', 'Pengelolaan Event & Bazar - SIAP UMKM KLU')

@section('content')

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-headline-lg text-headline-lg text-on-surface">Pengelolaan Event &amp; Bazar</h2>
            <p class="font-body-md text-body-md text-on-surface-variant mt-1">Kelola jadwal, pendaftaran, dan partisipasi UMKM dalam pameran atau bazar.</p>
        </div>
        <a href="{{ route('events.create') }}"
           class="bg-secondary text-on-secondary font-label-md text-label-md px-5 py-2.5 rounded-lg hover:bg-secondary/90 transition-colors shadow-sm flex items-center justify-center gap-2 shrink-0">
            <span class="material-symbols-outlined text-[18px]">add</span>
            Buat Event Baru
        </a>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-grid">
        <x-stat-card icon="event_available" icon-bg="bg-primary-fixed/20 text-primary"
                     label="Total Event ({{ now()->year }})" :value="$stats['total_events']" />

        <x-stat-card icon="calendar_clock" icon-bg="bg-secondary-fixed/20 text-on-secondary-container"
                     label="Event Mendatang" :value="$stats['upcoming_events']" />

        <x-stat-card icon="storefront" icon-bg="bg-tertiary-fixed/40 text-tertiary"
                     label="UMKM Terdaftar" :value="$stats['registered_umkm']" />

        <x-stat-card icon="groups" icon-bg="bg-surface-container-high text-on-surface"
                     label="Total Pengunjung" :value="number_format($stats['total_visitors'] / 1000, 1) . 'K'" />
    </div>

    <!-- Main Content Area -->
    <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl shadow-[0_2px_12px_rgba(0,0,0,0.03)] flex flex-col flex-1 overflow-hidden">

        <!-- Toolbar -->
        <form method="GET" action="{{ route('events.index') }}"
              class="p-padding-card border-b border-outline-variant/30 flex flex-col sm:flex-row justify-between items-center gap-4 bg-surface-container-lowest">
            <div class="relative w-full sm:w-80">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant/60 icon-unfilled">search</span>
                <input type="text" name="search" value="{{ request('search') }}"
                       onchange="this.form.submit()"
                       class="w-full pl-10 pr-4 py-2 bg-surface-bright border border-outline-variant/50 rounded-lg font-body-sm text-body-sm text-on-surface focus:ring-2 focus:ring-primary focus:border-primary transition-shadow"
                       placeholder="Cari nama event...">
            </div>
            <div class="flex gap-2 w-full sm:w-auto overflow-x-auto pb-1 sm:pb-0">
                @php
                    $categories = ['Semua Kategori', 'Lokal', 'Nasional', 'Internasional'];
                    $activeCategory = request('category', 'Semua Kategori');
                @endphp
                @foreach ($categories as $cat)
                    <button type="submit" name="category" value="{{ $cat }}"
                        class="px-4 py-2 rounded-full font-label-sm text-label-sm whitespace-nowrap transition-colors border
                               {{ $activeCategory === $cat
                                    ? 'border-primary text-primary bg-primary-fixed/10 hover:bg-primary-fixed/20'
                                    : 'border-outline-variant/50 text-on-surface-variant hover:bg-surface-container-low' }}">
                        {{ $cat }}
                    </button>
                @endforeach
            </div>
        </form>

        <!-- Table Container -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="bg-surface-container-low border-b border-outline-variant/30">
                        <th class="py-3 px-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider w-12 text-center">No</th>
                        <th class="py-3 px-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama Event</th>
                        <th class="py-3 px-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Lokasi</th>
                        <th class="py-3 px-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tanggal</th>
                        <th class="py-3 px-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Kuota Tenant</th>
                        <th class="py-3 px-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Status</th>
                        <th class="py-3 px-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right pr-6">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @forelse ($events as $index => $event)
                        <tr class="hover:bg-surface-bright/50 transition-colors group">
                            <td class="py-4 px-4 font-body-sm text-body-sm text-on-surface-variant text-center">
                                {{ $events->firstItem() + $index }}
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-label-md text-label-md text-on-surface group-hover:text-primary transition-colors">{{ $event->name }}</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Kategori: {{ $event->category }}</p>
                            </td>
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-1.5 text-on-surface-variant font-body-sm text-body-sm">
                                    <span class="material-symbols-outlined text-[16px]">location_on</span>
                                    {{ $event->location }}
                                </div>
                            </td>
                            <td class="py-4 px-4 font-body-sm text-body-sm text-on-surface-variant">
                                {{ $event->date_range }}
                            </td>
                            <td class="py-4 px-4 text-center">
                                <a href="{{ route('events.peserta.index', $event) }}" title="Klik untuk kelola pendaftar stand"
                                   class="inline-flex items-center justify-center gap-1 px-2.5 py-1 rounded-md bg-surface-container hover:bg-secondary-fixed/40 font-label-sm text-label-sm text-on-surface transition-colors">
                                    <span class="material-symbols-outlined text-[15px] text-primary">groups</span>
                                    {{ $event->tenant_registered }} / {{ $event->tenant_quota }}
                                </a>
                            </td>
                            <td class="py-4 px-4">
                                @php $badge = $event->status_badge; @endphp
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-label-sm text-label-sm border {{ $badge['classes'] }}">
                                    @if ($badge['dot'])
                                        <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}"></span>
                                    @elseif ($badge['icon'])
                                        <span class="material-symbols-outlined text-[14px]">{{ $badge['icon'] }}</span>
                                    @endif
                                    {{ $event->status }}
                                </span>
                            </td>
                            <td class="py-4 px-4 pr-6 text-right">
                                <div class="flex items-center justify-end gap-2 opacity-60 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('events.peserta.index', $event) }}" title="Kelola Peserta Stand Bazar"
                                       class="p-1.5 text-on-surface-variant hover:text-secondary hover:bg-secondary-fixed/30 rounded-md transition-colors">
                                        <span class="material-symbols-outlined text-[20px] icon-unfilled">groups</span>
                                    </a>
                                    <a href="{{ route('events.show', $event) }}" title="Lihat Detail"
                                       class="p-1.5 text-on-surface-variant hover:text-primary hover:bg-primary-fixed/20 rounded-md transition-colors">
                                        <span class="material-symbols-outlined text-[20px] icon-unfilled">visibility</span>
                                    </a>
                                    <a href="{{ route('events.edit', $event) }}" title="Edit"
                                       class="p-1.5 text-on-surface-variant hover:text-primary hover:bg-primary-fixed/20 rounded-md transition-colors">
                                        <span class="material-symbols-outlined text-[20px] icon-unfilled">edit</span>
                                    </a>
                                    <form action="{{ route('events.destroy', $event) }}" method="POST"
                                          onsubmit="return confirm('Hapus event ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus"
                                                class="p-1.5 text-on-surface-variant hover:text-error hover:bg-error-container/50 rounded-md transition-colors">
                                            <span class="material-symbols-outlined text-[20px] icon-unfilled">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center font-body-md text-body-md text-on-surface-variant">
                                Belum ada event yang cocok dengan pencarian/filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-4 border-t border-outline-variant/30 flex items-center justify-between bg-surface-container-lowest mt-auto">
            <p class="font-body-sm text-body-sm text-on-surface-variant">
                Menampilkan {{ $events->firstItem() ?? 0 }}-{{ $events->lastItem() ?? 0 }} dari {{ $events->total() }} event
            </p>
            <div>
                {{ $events->onEachSide(1)->links('pagination::tailwind') }}
            </div>
        </div>
    </div>

@endsection
