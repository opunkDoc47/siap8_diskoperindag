@extends('siap_layouts.admin')

@section('title', 'Mitra & Akses Pasar')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-primary">Mitra & Akses Pasar</h1>
        <p class="text-on-surface-variant text-sm mt-1">Kelola data mitra bisnis dan akses pasar untuk UMKM</p>
    </div>
    <a href="{{ route('mitra.create') }}" class="bg-primary text-on-primary px-4 py-2 rounded-lg font-medium hover:bg-primary-container transition-colors shadow-sm flex items-center gap-2">
        <span class="material-symbols-outlined" style="font-size: 20px;">add</span>
        Tambah Mitra
    </a>
</div>

@if(request('kategori'))
<div class="mb-6 flex items-center gap-2">
    <span class="text-sm text-on-surface-variant">Menampilkan kategori:</span>
    <span class="bg-primary/10 text-primary px-3 py-1 rounded-full text-sm font-semibold flex items-center gap-2">
        {{ request('kategori') }}
        <a href="{{ route('mitra.index') }}" class="hover:text-primary-container transition-colors" title="Hapus Filter">
            <span class="material-symbols-outlined text-[16px]">close</span>
        </a>
    </span>
</div>
@endif

@if(session('success'))
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
    <span class="block sm:inline">{{ session('success') }}</span>
</div>
@endif

<div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low border-b border-outline-variant/30 text-sm">
                    <th class="p-4 font-semibold text-primary">Mitra</th>
                    <th class="p-4 font-semibold text-primary">Kategori</th>
                    <th class="p-4 font-semibold text-primary">Kontak</th>
                    <th class="p-4 font-semibold text-primary">Status</th>
                    <th class="p-4 font-semibold text-primary text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @forelse($mitras as $m)
                <tr class="border-b border-outline-variant/20 hover:bg-surface-container-low/50 transition-colors">
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded bg-surface-variant overflow-hidden flex items-center justify-center shrink-0 border border-outline-variant/30">
                                @if($m->logo)
                                    <img src="{{ asset('storage/' . $m->logo) }}" alt="Logo {{ $m->nama_mitra }}" class="w-full h-full object-cover">
                                @else
                                    <span class="material-symbols-outlined text-outline">handshake</span>
                                @endif
                            </div>
                            <span class="font-medium text-on-surface">{{ $m->nama_mitra }}</span>
                        </div>
                    </td>
                    <td class="p-4 text-on-surface-variant">
                        <span class="bg-surface-container-high px-2 py-1 rounded-md text-xs font-medium">{{ $m->kategori }}</span>
                    </td>
                    <td class="p-4 text-on-surface-variant">{{ $m->kontak ?? '-' }}</td>
                    <td class="p-4">
                        @if($m->status)
                            <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-medium">Aktif</span>
                        @else
                            <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full font-medium">Tidak Aktif</span>
                        @endif
                    </td>
                    <td class="p-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('mitra.show', $m->id) }}" class="text-primary hover:text-primary-container bg-primary/10 p-1.5 rounded-md" title="Lihat">
                                <span class="material-symbols-outlined text-[18px]">visibility</span>
                            </a>
                            <a href="{{ route('mitra.edit', $m->id) }}" class="text-blue-600 hover:text-blue-800 bg-blue-50 p-1.5 rounded-md" title="Edit">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </a>
                            <form action="{{ route('mitra.destroy', $m->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus mitra ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 bg-red-50 p-1.5 rounded-md" title="Hapus">
                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-on-surface-variant">Belum ada data mitra.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($mitras->hasPages())
    <div class="p-4 border-t border-outline-variant/30">
        {{ $mitras->links() }}
    </div>
    @endif
</div>
@endsection
