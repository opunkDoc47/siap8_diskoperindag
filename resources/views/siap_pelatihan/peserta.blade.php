@extends('siap_layouts.admin')

@section('title', 'Kelola Peserta: ' . $pelatihan->judul . ' - SIAP UMKM KLU')

@section('content')
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('pelatihan.index') }}" class="text-primary hover:underline text-xs font-semibold flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    Daftar Pelatihan
                </a>
                <span class="text-outline text-xs">&bull;</span>
                <span class="text-xs text-on-surface-variant">Manajemen Pendaftaran Pelatihan</span>
            </div>
            <h2 class="font-headline font-extrabold text-2xl text-on-surface mt-1">
                Kelola Peserta: {{ $pelatihan->judul }}
            </h2>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-0.5">
                Verifikasi pendaftaran pelaku UMKM dan tetapkan status sebagai Calon Peserta resmi pelatihan.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('pelatihan.show', $pelatihan) }}" class="px-4 py-2 bg-surface-container text-on-surface hover:bg-surface-container-high rounded-xl text-xs font-bold transition flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]">visibility</span>
                Detail
            </a>
            <a href="{{ route('pelatihan.edit', $pelatihan) }}" class="px-4 py-2 bg-secondary text-on-secondary hover:bg-secondary/90 rounded-xl text-xs font-bold transition shadow-sm flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]">edit</span>
                Edit Pelatihan
            </a>
        </div>
    </div>

    <!-- Summary Metrics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-2xl p-4 shadow-sm flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[22px]">calendar_month</span>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase text-on-surface-variant tracking-wider">Jadwal Pelaksanaan</p>
                <p class="text-xs font-extrabold text-on-surface mt-0.5">
                    {{ \Carbon\Carbon::parse($pelatihan->tanggal_pelaksanaan)->translatedFormat('d F Y') }}
                </p>
            </div>
        </div>

        <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-2xl p-4 shadow-sm flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-700 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[22px]">school</span>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase text-on-surface-variant tracking-wider">Kuota Peserta</p>
                <p class="text-base font-extrabold text-on-surface mt-0.5">
                    {{ $totalCalonPeserta }} {{ $pelatihan->kuota ? '/ ' . $pelatihan->kuota : '' }} Peserta
                </p>
            </div>
        </div>

        <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-2xl p-4 shadow-sm flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-700 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[22px]">pending_actions</span>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase text-on-surface-variant tracking-wider">Menunggu Verifikasi</p>
                <p class="text-base font-extrabold text-amber-800 mt-0.5">
                    {{ $totalMenunggu }} UMKM
                </p>
            </div>
        </div>

        <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-2xl p-4 shadow-sm flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-700 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[22px]">verified</span>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase text-on-surface-variant tracking-wider">Calon Peserta Lolos</p>
                <p class="text-base font-extrabold text-emerald-800 mt-0.5">
                    {{ $totalCalonPeserta }} UMKM
                </p>
            </div>
        </div>
    </div>

    <!-- Table of Registered UMKM -->
    <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-2xl shadow-sm overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-outline-variant/20 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-surface-container-low/30">
            <div>
                <h3 class="font-headline font-bold text-base text-on-surface flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px] text-primary">groups</span>
                    Daftar Pengajuan Peserta UMKM ({{ $pesertas->count() }})
                </h3>
                <p class="text-xs text-on-surface-variant">Klik verifikasi untuk menyetujui UMKM sebagai Calon Peserta resmi dan mengirimkan email notifikasi.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-surface-container border-b border-outline-variant/30 text-on-surface-variant uppercase font-bold text-[10px] tracking-wider">
                        <th class="py-3 px-4 text-center w-12">No</th>
                        <th class="py-3 px-4">Nama Usaha &amp; Pemilik</th>
                        <th class="py-3 px-4">Kontak &amp; Kecamatan</th>
                        <th class="py-3 px-4">Sektor Usaha</th>
                        <th class="py-3 px-4">Catatan / Keterangan</th>
                        <th class="py-3 px-4">Tanggal Daftar</th>
                        <th class="py-3 px-4 text-center">Status Verifikasi</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @forelse($pesertas as $index => $item)
                        @php
                            $pivot = $item->pivot;
                            $isCalonPeserta = ($pivot->status === 'calon_peserta');
                        @endphp
                        <tr class="hover:bg-surface-container-low/40 transition-colors">
                            <td class="py-3.5 px-4 text-center font-bold text-on-surface-variant">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-sm text-on-surface">{{ $item->nama_usaha }}</div>
                                <div class="text-[11px] text-on-surface-variant flex items-center gap-1 mt-0.5">
                                    <span class="material-symbols-outlined text-[13px]">person</span>
                                    {{ $item->nama_pemilik }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-on-surface">{{ $item->no_hp }}</div>
                                <div class="text-[11px] text-on-surface-variant">Kec. {{ $item->kecamatan }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="bg-surface-container px-2.5 py-1 rounded-md font-semibold text-primary text-[11px]">
                                    {{ $item->sektor_usaha }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 max-w-xs">
                                <span class="text-on-surface-variant italic">
                                    {{ $pivot->catatan ?: '-' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-on-surface-variant whitespace-nowrap">
                                {{ $pivot->created_at ? $pivot->created_at->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                @if($isCalonPeserta)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300 shadow-sm">
                                        <span class="material-symbols-outlined text-[14px]">verified</span>
                                        Calon Peserta Lolos
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                        <span class="material-symbols-outlined text-[14px]">schedule</span>
                                        Menunggu Verifikasi
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1.5">
                                    <!-- Toggle Verifikasi Button -->
                                    <form action="{{ route('pelatihan.peserta.verifikasi', [$pelatihan->id, $item->id]) }}" method="POST">
                                        @csrf
                                        @if($isCalonPeserta)
                                            <button type="submit" title="Batalkan status calon peserta"
                                                class="px-2.5 py-1.5 bg-amber-100 hover:bg-amber-200 text-amber-800 rounded-lg text-xs font-bold transition flex items-center gap-1">
                                                <span class="material-symbols-outlined text-[15px]">undo</span>
                                                Batal Lolos
                                            </button>
                                        @else
                                            <button type="submit" title="Setujui sebagai calon peserta & kirim email"
                                                class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold transition shadow-sm flex items-center gap-1">
                                                <span class="material-symbols-outlined text-[15px]">check_circle</span>
                                                Verifikasi Calon Peserta
                                            </button>
                                        @endif
                                    </form>

                                    <!-- Print Formulir Button -->
                                    @if($isCalonPeserta)
                                        <a href="{{ route('pelatihan.peserta.formulir', [$pelatihan->id, $item->id]) }}" target="_blank"
                                            class="p-1.5 bg-surface-container text-primary hover:bg-primary-fixed rounded-lg text-xs font-bold transition"
                                            title="Cetak Formulir Daftar Ulang">
                                            <span class="material-symbols-outlined text-[16px]">print</span>
                                        </a>
                                    @endif

                                    <!-- Delete Registration Button -->
                                    <form action="{{ route('pelatihan.peserta.destroy', [$pelatihan->id, $item->id]) }}" method="POST" onsubmit="return confirm('Hapus pendaftaran peserta dari UMKM {{ $item->nama_usaha }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus Pendaftaran">
                                            <span class="material-symbols-outlined text-[16px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-on-surface-variant">
                                <div class="flex flex-col items-center justify-center">
                                    <span class="material-symbols-outlined text-[36px] text-outline mb-2">school</span>
                                    <p class="font-bold text-sm text-on-surface">Belum Ada Pelaku UMKM yang Mendaftar</p>
                                    <p class="text-xs text-on-surface-variant mt-0.5">Pelaku UMKM terverifikasi dapat mengajukan pendaftaran melalui portal SIAP UMKM.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Presensi & Dokumen Pelaksanaan Pelatihan (Form Upload Daftar Hadir) -->
    <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-2xl p-5 sm:p-6 shadow-sm">
        <h3 class="font-headline font-bold text-base text-on-surface mb-1 flex items-center gap-2">
            <span class="material-symbols-outlined text-[20px] text-primary">upload_file</span>
            Presensi &amp; Dokumen Pelaksanaan Pelatihan
        </h3>
        <p class="text-xs text-on-surface-variant mb-5">Simpan total peserta hadir fisik dan unggah berkas daftar hadir resmi bertanda tangan.</p>

        <form action="{{ route('pelatihan.peserta.sync', $pelatihan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-on-surface mb-1">Jumlah Peserta Hadir Fisik</label>
                    <input type="number" name="jumlah_peserta" value="{{ old('jumlah_peserta', $pelatihan->jumlah_peserta) }}" min="0"
                        class="w-full px-3.5 py-2 text-sm bg-surface rounded-xl border border-outline-variant focus:border-primary outline-none" placeholder="Contoh: 30">
                    <p class="text-[11px] text-on-surface-variant mt-1">Total peserta yang hadir pada hari pelaksanaan pelatihan.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-on-surface mb-1">Daftar Hadir Fisik (PDF)</label>
                    <input type="file" name="daftar_hadir" accept="application/pdf"
                        class="w-full text-xs text-on-surface-variant file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-primary file:text-white hover:file:bg-primary-container">
                    @if($pelatihan->daftar_hadir)
                        <div class="mt-2 flex items-center gap-2 text-xs text-emerald-800 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-lg">
                            <span class="material-symbols-outlined text-[16px] text-emerald-600">picture_as_pdf</span>
                            <span>Berkas tersimpan</span>
                            <a href="{{ Storage::url($pelatihan->daftar_hadir) }}" target="_blank" class="font-bold underline text-primary ml-auto">Lihat Berkas &rarr;</a>
                        </div>
                    @endif
                </div>
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit" class="px-5 py-2.5 bg-primary hover:bg-primary-container text-white rounded-xl text-xs font-bold transition shadow-sm flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]">save</span>
                    Simpan Presensi &amp; Dokumen
                </button>
            </div>
        </form>
    </div>
@endsection
