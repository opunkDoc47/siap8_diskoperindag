@extends('siap_layouts.admin')

@section('title', 'Detail Mitra & Akses Pasar')

@section('content')
<div class="mb-6">
    <a href="{{ route('mitra.index') }}" class="text-primary hover:underline flex items-center gap-1 mb-2 text-sm">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span> Kembali
    </a>
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-primary">Detail Mitra</h1>
        <a href="{{ route('mitra.edit', $mitra->id) }}" class="bg-blue-100 text-blue-700 px-4 py-2 rounded-lg font-medium hover:bg-blue-200 transition-colors flex items-center gap-2 text-sm">
            <span class="material-symbols-outlined text-[18px]">edit</span>
            Edit Mitra
        </a>
    </div>
</div>

<div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 overflow-hidden p-6 max-w-3xl">
    <div class="flex flex-col md:flex-row gap-6 items-start mb-6">
        <div class="w-32 h-32 rounded-lg bg-surface-variant overflow-hidden flex items-center justify-center shrink-0 border border-outline-variant/30 shadow-inner">
            @if($mitra->logo)
                <img src="{{ asset('storage/' . $mitra->logo) }}" alt="Logo {{ $mitra->nama_mitra }}" class="w-full h-full object-cover">
            @else
                <span class="material-symbols-outlined text-outline" style="font-size: 48px;">handshake</span>
            @endif
        </div>
        
        <div class="flex-1">
            <h2 class="text-2xl font-bold text-on-surface mb-2">{{ $mitra->nama_mitra }}</h2>
            <div class="flex gap-2 mb-3">
                <span class="bg-surface-container-high text-on-surface px-3 py-1 rounded-md text-sm font-medium border border-outline-variant/30">{{ $mitra->kategori }}</span>
                @if($mitra->status)
                    <span class="bg-green-100 text-green-800 text-sm px-3 py-1 rounded-md font-semibold border border-green-200">Aktif</span>
                @else
                    <span class="bg-red-100 text-red-800 text-sm px-3 py-1 rounded-md font-semibold border border-red-200">Tidak Aktif</span>
                @endif
            </div>
            
            <div class="flex items-center gap-2 mt-4 text-on-surface-variant">
                <span class="material-symbols-outlined text-[18px]">contact_page</span>
                <span class="font-medium text-sm">Kontak/Email:</span>
                <span class="text-on-surface">{{ $mitra->kontak ?? 'Belum ada kontak' }}</span>
            </div>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-bold text-on-surface mb-3 border-b border-outline-variant/30 pb-2">Deskripsi Mitra</h3>
        <div class="prose prose-sm max-w-none text-on-surface-variant leading-relaxed whitespace-pre-line bg-surface-container-low p-4 rounded-lg">
            {{ $mitra->deskripsi ?? 'Tidak ada deskripsi yang ditambahkan.' }}
        </div>
    </div>
</div>
@endsection
