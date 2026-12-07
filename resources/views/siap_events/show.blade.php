@extends('siap_layouts.admin')

@section('title', $event->name . ' - SIAP UMKM KLU')

@section('content')
    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-headline-lg text-headline-lg text-on-surface">{{ $event->name }}</h2>
            <p class="font-body-md text-body-md text-on-surface-variant mt-1">Kategori: {{ $event->category }}</p>
        </div>
        <a href="{{ route('events.index') }}" class="font-label-md text-label-md text-primary hover:underline">
            &larr; Kembali ke daftar
        </a>
    </div>

    <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl shadow-[0_2px_12px_rgba(0,0,0,0.03)] p-padding-card grid grid-cols-1 md:grid-cols-2 gap-gutter-grid">
        <div>
            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Lokasi</p>
            <p class="font-body-md text-body-md text-on-surface mt-1">{{ $event->location }}</p>
        </div>
        <div>
            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tanggal</p>
            <p class="font-body-md text-body-md text-on-surface mt-1">{{ $event->date_range }}</p>
        </div>
        <div>
            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kuota Tenant</p>
            <p class="font-body-md text-body-md text-on-surface mt-1">{{ $event->tenant_registered }} / {{ $event->tenant_quota }}</p>
        </div>
        <div>
            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Status</p>
            @php $badge = $event->status_badge; @endphp
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 mt-1 rounded-full font-label-sm text-label-sm border {{ $badge['classes'] }}">
                {{ $event->status }}
            </span>
        </div>
        <div>
            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Jumlah Pengunjung</p>
            <p class="font-body-md text-body-md text-on-surface mt-1">{{ number_format($event->visitor_count) }}</p>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('events.peserta.index', $event) }}"
           class="bg-primary text-white font-label-md text-label-md px-5 py-2.5 rounded-lg hover:bg-primary-container transition-colors shadow-sm flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">groups</span>
            Kelola Peserta Stand ({{ $event->umkms()->count() }})
        </a>
        <a href="{{ route('events.edit', $event) }}"
           class="bg-secondary text-on-secondary font-label-md text-label-md px-5 py-2.5 rounded-lg hover:bg-secondary/90 transition-colors shadow-sm">
            Edit Event
        </a>
        <form action="{{ route('events.destroy', $event) }}" method="POST" onsubmit="return confirm('Hapus event ini?');">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="px-5 py-2.5 rounded-lg font-label-md text-label-md border border-error/40 text-error hover:bg-error-container/30 transition-colors">
                Hapus Event
            </button>
        </form>
    </div>
@endsection
