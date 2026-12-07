@extends('siap_layouts.admin')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Mitra UMKM: <span class="text-green-700">{{ $umkm->nama_usaha }}</span></h2>
            <p class="text-sm text-gray-500">Daftar mitra dan akses pasar yang terhubung dengan UMKM ini.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('umkm.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2 px-4 rounded-lg flex items-center shadow-sm transition">
                <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
            </a>
            <a href="{{ route('umkm.mitra.assign', $umkm->id) }}" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg flex items-center shadow-sm transition">
                <i class="fa-solid fa-plus mr-2"></i> Tambah Mitra
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500 border border-gray-200 rounded-lg">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
                <tr>
                    <th scope="col" class="px-6 py-3">Mitra</th>
                    <th scope="col" class="px-6 py-3">Kategori</th>
                    <th scope="col" class="px-6 py-3">Kontak</th>
                    <th scope="col" class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mitras as $mitra)
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-6 py-4 flex items-center space-x-3">
                        @if($mitra->logo)
                            <img src="{{ Storage::url($mitra->logo) }}" alt="Logo" class="w-10 h-10 rounded object-contain bg-white border border-gray-100 p-1">
                        @else
                            <div class="w-10 h-10 rounded bg-gray-100 flex items-center justify-center text-gray-400">
                                <i class="fa-solid fa-image"></i>
                            </div>
                        @endif
                        <span class="font-bold text-gray-900">{{ $mitra->nama_mitra }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded border border-blue-200">{{ $mitra->kategori }}</span>
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        {{ $mitra->kontak ?? '-' }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        <form action="{{ route('umkm.mitra.detach', [$umkm->id, $mitra->id]) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin melepas mitra ini dari UMKM?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 px-3 py-2 rounded-lg hover:bg-red-100 font-medium text-xs inline-flex items-center gap-1" title="Hapus Relasi">
                                <i class="fa-solid fa-unlink"></i> Lepas
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                        <i class="fa-solid fa-handshake-slash text-3xl mb-3 text-gray-300"></i>
                        <p>Belum ada mitra yang terhubung.</p>
                        <a href="{{ route('umkm.mitra.assign', $umkm->id) }}" class="text-green-600 hover:underline mt-2 inline-block font-medium">Tambah Mitra Sekarang</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-4">
        {{ $mitras->links() }}
    </div>
</div>
@endsection
