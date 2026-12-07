@extends('siap_layouts.admin')

@section('title', 'Edit Event - SIAP UMKM KLU')

@section('content')
    <div>
        <h2 class="font-headline-lg text-headline-lg text-on-surface">Edit Event</h2>
        <p class="font-body-md text-body-md text-on-surface-variant mt-1">Perbarui detail untuk "{{ $event->name }}".</p>
    </div>

    <form method="POST" action="{{ route('events.update', $event) }}"
          class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl shadow-[0_2px_12px_rgba(0,0,0,0.03)] p-padding-card">
        @csrf
        @method('PUT')
        @include('siap_events._form')

        <div class="flex justify-end gap-3 mt-stack-lg">
            <a href="{{ route('events.index') }}"
               class="px-5 py-2.5 rounded-lg font-label-md text-label-md border border-outline-variant/50 text-on-surface-variant hover:bg-surface-container-low transition-colors">
                Batal
            </a>
            <button type="submit"
                    class="bg-secondary text-on-secondary font-label-md text-label-md px-5 py-2.5 rounded-lg hover:bg-secondary/90 transition-colors shadow-sm">
                Simpan Perubahan
            </button>
        </div>
    </form>
@endsection
