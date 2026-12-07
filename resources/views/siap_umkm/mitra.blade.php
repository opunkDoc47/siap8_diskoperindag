@extends('siap_layouts.admin')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <div class="flex justify-between items-center mb-6 border-b border-gray-100 pb-4">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Kelola Mitra UMKM</h2>
            <p class="text-sm text-gray-500">Pilih mitra/akses pasar untuk <span class="font-bold text-green-700">{{ $umkm->nama_usaha }}</span></p>
        </div>
        <a href="{{ route('umkm.mitra.index', $umkm->id) }}" class="text-gray-500 hover:text-gray-700 font-medium text-sm flex items-center">
            <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
        </a>
    </div>

    <form action="{{ route('umkm.mitra.sync', $umkm->id) }}" method="POST">
        @csrf
        
        <div class="mb-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-4 gap-4">
                <h3 class="text-md font-semibold text-gray-800">Pilih Mitra & Akses Pasar</h3>
                <div class="relative w-full md:w-64">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                        <i class="fa-solid fa-search"></i>
                    </span>
                    <input type="text" id="searchMitra" placeholder="Cari mitra..." class="w-full pl-9 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500">
                </div>
            </div>
            
            @if($mitras->isEmpty())
                <div class="bg-yellow-50 text-yellow-800 p-4 rounded-lg border border-yellow-200">
                    Belum ada data Mitra yang terdaftar di sistem. Silakan tambahkan mitra terlebih dahulu di menu Mitra & Akses Pasar.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="mitraList">
                    @foreach($mitras as $mitra)
                    <label class="mitra-item flex items-start space-x-3 p-4 border rounded-xl cursor-pointer hover:bg-gray-50 transition-colors {{ in_array($mitra->id, $assignedMitraIds) ? 'border-green-600 bg-green-50/50' : 'border-gray-200 bg-white' }}">
                        <div class="flex items-center h-5 mt-1">
                            <input type="checkbox" name="mitra_ids[]" value="{{ $mitra->id }}" class="w-4 h-4 text-green-600 bg-gray-100 border-gray-300 rounded focus:ring-green-500" {{ in_array($mitra->id, $assignedMitraIds) ? 'checked' : '' }}>
                        </div>
                        <div class="flex-1">
                            <h4 class="text-sm font-bold text-gray-900 mitra-name">{{ $mitra->nama_mitra }}</h4>
                            <p class="text-[10px] text-gray-500 mt-1 px-2 py-0.5 bg-gray-100 inline-block rounded mitra-cat">{{ $mitra->kategori }}</p>
                        </div>
                        @if($mitra->logo)
                            <img src="{{ Storage::url($mitra->logo) }}" alt="Logo" class="w-10 h-10 rounded object-contain bg-white border border-gray-100 p-1">
                        @else
                            <div class="w-10 h-10 rounded bg-gray-100 flex items-center justify-center text-gray-400">
                                <i class="fa-solid fa-image"></i>
                            </div>
                        @endif
                    </label>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="flex justify-end pt-4 border-t border-gray-100">
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-6 rounded-lg shadow-sm transition">
                <i class="fa-solid fa-save mr-2"></i> Simpan Pilihan Mitra
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchMitra');
        if (searchInput) {
            searchInput.addEventListener('input', function(e) {
                const term = e.target.value.toLowerCase();
                const items = document.querySelectorAll('.mitra-item');
                
                items.forEach(item => {
                    const name = item.querySelector('.mitra-name').innerText.toLowerCase();
                    const cat = item.querySelector('.mitra-cat').innerText.toLowerCase();
                    
                    if (name.includes(term) || cat.includes(term)) {
                        item.style.display = 'flex';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        }
    });
</script>
@endpush
@endsection
