@extends('siap_layouts.admin')

@section('title', 'Detail Pelatihan')

@section('content')
<div class="mb-6">
    <a href="{{ route('pelatihan.index') }}" class="text-primary hover:underline flex items-center gap-1 mb-2 text-sm">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span> Kembali
    </a>
    <div class="flex flex-wrap justify-between items-center gap-3">
        <h1 class="text-2xl font-bold text-primary">Detail Pelatihan</h1>
        <div class="flex items-center gap-2">
            <a href="{{ route('pelatihan.peserta.index', $pelatihan->id) }}" class="bg-primary text-white px-4 py-2 rounded-lg font-medium hover:bg-primary-container transition-colors flex items-center gap-2 text-sm shadow-sm">
                <span class="material-symbols-outlined text-[18px]">group</span>
                Kelola &amp; Verifikasi Peserta ({{ $pelatihan->umkms()->count() }})
            </a>
            <a href="{{ route('pelatihan.edit', $pelatihan->id) }}" class="bg-secondary text-on-secondary px-4 py-2 rounded-lg font-medium hover:bg-secondary/90 transition-colors flex items-center gap-2 text-sm shadow-sm">
                <span class="material-symbols-outlined text-[18px]">edit</span>
                Edit Pelatihan
            </a>
        </div>
    </div>
</div>

<div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 overflow-hidden p-6 max-w-3xl">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-on-surface">{{ $pelatihan->judul }}</h2>
        <div class="flex gap-3 mt-3">
            @if($pelatihan->status == 'akan datang')
                <span class="bg-blue-100 text-blue-800 text-xs px-2.5 py-1 rounded-md font-semibold border border-blue-200">Akan Datang</span>
            @elseif($pelatihan->status == 'berlangsung')
                <span class="bg-green-100 text-green-800 text-xs px-2.5 py-1 rounded-md font-semibold border border-green-200">Berlangsung</span>
            @else
                <span class="bg-gray-100 text-gray-800 text-xs px-2.5 py-1 rounded-md font-semibold border border-gray-200">Selesai</span>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 bg-surface-container-low p-4 rounded-lg">
        <div class="flex items-start gap-3">
            <span class="material-symbols-outlined text-primary mt-0.5">event</span>
            <div>
                <p class="text-sm text-on-surface-variant font-medium">Tanggal Pelaksanaan</p>
                <p class="text-on-surface font-semibold">{{ \Carbon\Carbon::parse($pelatihan->tanggal_pelaksanaan)->format('l, d F Y - H:i') }}</p>
            </div>
        </div>
        <div class="flex items-start gap-3">
            <span class="material-symbols-outlined text-primary mt-0.5">location_on</span>
            <div>
                <p class="text-sm text-on-surface-variant font-medium">Lokasi</p>
                <p class="text-on-surface font-semibold">{{ $pelatihan->lokasi }}</p>
            </div>
        </div>
        <div class="flex items-start gap-3">
            <span class="material-symbols-outlined text-primary mt-0.5">groups</span>
            <div>
                <p class="text-sm text-on-surface-variant font-medium">Kuota Peserta</p>
                <p class="text-on-surface font-semibold">{{ $pelatihan->kuota ? $pelatihan->kuota . ' Orang' : 'Tidak Terbatas' }}</p>
            </div>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-bold text-on-surface mb-3 border-b border-outline-variant/30 pb-2">Deskripsi Pelatihan</h3>
        <div class="prose prose-sm max-w-none text-on-surface-variant leading-relaxed whitespace-pre-line">
            {{ $pelatihan->deskripsi }}
        </div>
    </div>

    <div class="mt-8 pt-6 border-t border-outline-variant/30">
        <h3 class="text-lg font-bold text-on-surface mb-4">Data Peserta & Kehadiran</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div class="bg-surface-container-low p-4 rounded-lg flex items-start gap-3 border border-outline-variant/20">
                <span class="material-symbols-outlined text-green-600 mt-0.5 text-2xl">group_add</span>
                <div>
                    <p class="text-xs text-on-surface-variant font-medium uppercase tracking-wider">Jumlah Hadir</p>
                    <p class="text-on-surface font-bold text-xl">{{ $pelatihan->jumlah_peserta ?? '-' }} <span class="text-sm font-normal text-gray-500">Orang</span></p>
                </div>
            </div>

            <div class="bg-surface-container-low p-4 rounded-lg flex items-start gap-3 border border-outline-variant/20">
                <span class="material-symbols-outlined text-red-500 mt-0.5 text-2xl">picture_as_pdf</span>
                <div>
                    <p class="text-xs text-on-surface-variant font-medium uppercase tracking-wider">Daftar Hadir (PDF)</p>
                    @if($pelatihan->daftar_hadir)
                        <a href="{{ Storage::url($pelatihan->daftar_hadir) }}" target="_blank" class="text-blue-600 hover:text-blue-800 hover:underline font-semibold flex items-center mt-1 text-sm bg-blue-50 px-3 py-1 rounded-md transition-colors w-fit">
                            Lihat Dokumen <span class="material-symbols-outlined text-[16px] ml-1">open_in_new</span>
                        </a>
                    @else
                        <p class="text-on-surface font-semibold text-sm mt-1 text-gray-500">Belum diunggah</p>
                    @endif
                </div>
            </div>
        </div>

        <h4 class="text-md font-bold text-on-surface mb-3 flex items-center gap-2">
            <span class="material-symbols-outlined text-[20px]">storefront</span> 
            Daftar UMKM yang Mengikuti
        </h4>
        @if($pelatihan->umkms->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach($pelatihan->umkms as $umkm)
                <div class="flex items-center gap-3 p-3 border border-outline-variant/30 rounded-lg bg-surface-container-lowest hover:border-primary/50 transition-colors">
                    <img src="{{ \App\Helpers\FotoHelper::umkm($umkm->foto) }}" class="w-12 h-12 rounded-md object-cover bg-gray-100 shrink-0">
                    <div class="min-w-0">
                        <span class="block font-bold text-primary text-sm truncate">{{ $umkm->nama_usaha }}</span>
                        <span class="block text-xs text-on-surface-variant truncate">{{ $umkm->sektor_usaha }} &bull; {{ $umkm->kecamatan }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="p-6 bg-gray-50 border border-gray-200 rounded-lg text-center text-gray-500 text-sm">
                <span class="material-symbols-outlined text-3xl mb-2 text-gray-300 block">group_off</span>
                Belum ada UMKM yang ditandai sebagai peserta pelatihan ini.
            </div>
        @endif
    </div>
</div>
@endsection
