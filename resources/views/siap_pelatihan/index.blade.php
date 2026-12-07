@extends('siap_layouts.admin')

@section('title', 'Data Pelatihan')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-primary">Data Pelatihan UMKM</h1>
        <p class="text-on-surface-variant text-sm mt-1">Kelola data pelatihan yang dapat diikuti oleh UMKM</p>
    </div>
    <a href="{{ route('pelatihan.create') }}" class="bg-primary text-on-primary px-4 py-2 rounded-lg font-medium hover:bg-primary-container transition-colors shadow-sm flex items-center gap-2">
        <span class="material-symbols-outlined" style="font-size: 20px;">add</span>
        Tambah Pelatihan
    </a>
</div>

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
                    <th class="p-4 font-semibold text-primary">Judul</th>
                    <th class="p-4 font-semibold text-primary">Tanggal</th>
                    <th class="p-4 font-semibold text-primary">Lokasi</th>
                    <th class="p-4 font-semibold text-primary">Kuota</th>
                    <th class="p-4 font-semibold text-primary">Status</th>
                    <th class="p-4 font-semibold text-primary text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @forelse($pelatihans as $p)
                <tr class="border-b border-outline-variant/20 hover:bg-surface-container-low/50 transition-colors">
                    <td class="p-4 font-medium text-on-surface">{{ $p->judul }}</td>
                    <td class="p-4 text-on-surface-variant">{{ \Carbon\Carbon::parse($p->tanggal_pelaksanaan)->format('d M Y H:i') }}</td>
                    <td class="p-4 text-on-surface-variant">{{ $p->lokasi }}</td>
                    <td class="p-4 text-on-surface-variant">{{ $p->kuota ?? 'Tidak Terbatas' }}</td>
                    <td class="p-4">
                        @if($p->status == 'akan datang')
                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full font-medium">Akan Datang</span>
                        @elseif($p->status == 'berlangsung')
                            <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-medium">Berlangsung</span>
                        @else
                            <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full font-medium">Selesai</span>
                        @endif
                    </td>
                    <td class="p-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('pelatihan.peserta.index', $p->id) }}" class="text-green-600 hover:text-green-800 bg-green-50 p-1.5 rounded-md" title="Kelola Peserta">
                                <span class="material-symbols-outlined text-[18px]">group</span>
                            </a>
                            <a href="{{ route('pelatihan.show', $p->id) }}" class="text-primary hover:text-primary-container bg-primary/10 p-1.5 rounded-md" title="Lihat">
                                <span class="material-symbols-outlined text-[18px]">visibility</span>
                            </a>
                            <a href="{{ route('pelatihan.edit', $p->id) }}" class="text-blue-600 hover:text-blue-800 bg-blue-50 p-1.5 rounded-md" title="Edit">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </a>
                            <form action="{{ route('pelatihan.destroy', $p->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus pelatihan ini?');">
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
                    <td colspan="6" class="p-8 text-center text-on-surface-variant">Belum ada data pelatihan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($pelatihans->hasPages())
    <div class="p-4 border-t border-outline-variant/30">
        {{ $pelatihans->links() }}
    </div>
    @endif
</div>
@endsection
