@extends('siap_layouts.admin')

@section('title', 'Kelola Produk UMKM - ' . $umkm->nama_usaha)

@section('content')
<div class="space-y-6">
    <!-- Header & UMKM Info Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <!-- UMKM Profile Snippet -->
            <div class="flex items-start gap-4">
                <div class="w-16 h-16 rounded-xl bg-gray-100 border border-gray-200 overflow-hidden shrink-0 flex items-center justify-center text-gray-400">
                    <img src="{{ \App\Helpers\FotoHelper::umkm($umkm->foto) }}" alt="{{ $umkm->nama_usaha }}" class="w-full h-full object-cover">
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <h1 class="text-xl font-bold text-gray-900">{{ $umkm->nama_usaha }}</h1>
                        @if($umkm->status_verifikasi === 'terverifikasi')
                            <span class="inline-flex items-center gap-1 bg-green-100 text-green-800 text-xs font-semibold px-2 py-0.5 rounded-full border border-green-200">
                                <i class="fa-solid fa-check text-[10px]"></i> UMKM Terverifikasi
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 bg-yellow-100 text-yellow-800 text-xs font-semibold px-2 py-0.5 rounded-full border border-yellow-200">
                                <i class="fa-solid fa-clock text-[10px]"></i> UMKM Menunggu Verifikasi
                            </span>
                        @endif
                    </div>
                    <div class="flex flex-wrap items-center gap-y-1 gap-x-4 text-xs text-gray-500">
                        <span><i class="fa-solid fa-user text-gray-400 mr-1"></i> {{ $umkm->nama_pemilik }}</span>
                        <span><i class="fa-brands fa-whatsapp text-green-500 mr-1"></i> {{ $umkm->no_hp }}</span>
                        <span><i class="fa-solid fa-location-dot text-red-400 mr-1"></i> {{ $umkm->kecamatan }}</span>
                        <span><i class="fa-solid fa-tag text-blue-400 mr-1"></i> {{ $umkm->sektor_usaha }}</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-wrap items-center gap-2 self-start lg:self-center">
                <a href="{{ route('umkm.index') }}"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2 px-3.5 rounded-lg flex items-center gap-1.5 text-xs transition">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Kembali ke Data UMKM</span>
                </a>

                <a href="{{ route('marketplace.toko', [$umkm->id, $umkm->slug]) }}" target="_blank"
                    class="bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-3.5 rounded-lg flex items-center gap-1.5 text-xs shadow-sm transition">
                    <i class="fa-solid fa-store"></i>
                    <span>Lihat Toko Publik</span>
                </a>

                <a href="{{ route('produk.create', ['umkm_id' => $umkm->id]) }}"
                    class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg flex items-center gap-1.5 text-xs shadow-sm transition">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah Produk Baru</span>
                </a>
            </div>
        </div>

        <!-- Quick KPI Stats Bar -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-6 pt-5 border-t border-gray-100">
            <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                <p class="text-[11px] text-gray-500 font-medium">Total Produk</p>
                <p class="text-lg font-bold text-gray-900">{{ $totalSemua }} Produk</p>
            </div>
            <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                <p class="text-[11px] text-gray-500 font-medium">Terverifikasi (Publik)</p>
                <p class="text-lg font-bold text-emerald-600">{{ $totalTerverifikasi }} Produk</p>
            </div>
            <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                <p class="text-[11px] text-gray-500 font-medium">Menunggu Verifikasi</p>
                <p class="text-lg font-bold text-amber-600">{{ $totalMenunggu }} Produk</p>
            </div>
            <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                <p class="text-[11px] text-gray-500 font-medium">Produk Unggulan</p>
                <p class="text-lg font-bold text-yellow-600">{{ $totalUnggulan }} Produk</p>
            </div>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-gray-100 pb-3">
            <div>
                <h2 class="text-base font-bold text-gray-800">Daftar Tabel Produk</h2>
                <p class="text-xs text-gray-500">Kelola informasi katalog, harga, legalitas, dan status verifikasi produk UMKM ini</p>
            </div>
        </div>

        <!-- Status Tabs & Filter -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-gray-100 pb-4">
            <!-- Status Tabs -->
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1 scrollbar-hide">
                <a href="{{ route('admin.umkm.produk.index', array_merge(['umkm' => $umkm->id], request()->except(['status', 'page']))) }}"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap transition {{ !request('status') || request('status') === 'all' ? 'bg-primary text-white shadow-sm' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    Semua ({{ $totalSemua }})
                </a>
                <a href="{{ route('admin.umkm.produk.index', array_merge(['umkm' => $umkm->id], request()->except(['status', 'page']), ['status' => 'terverifikasi'])) }}"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap transition {{ request('status') === 'terverifikasi' ? 'bg-green-600 text-white shadow-sm' : 'bg-green-50 text-green-700 hover:bg-green-100 border border-green-200' }}">
                    <i class="fa-solid fa-check mr-1"></i> Terverifikasi ({{ $totalTerverifikasi }})
                </a>
                <a href="{{ route('admin.umkm.produk.index', array_merge(['umkm' => $umkm->id], request()->except(['status', 'page']), ['status' => 'menunggu'])) }}"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap transition {{ request('status') === 'menunggu' ? 'bg-yellow-500 text-white shadow-sm' : 'bg-yellow-50 text-yellow-800 hover:bg-yellow-100 border border-yellow-200' }}">
                    <i class="fa-solid fa-clock mr-1"></i> Menunggu Verifikasi ({{ $totalMenunggu }})
                </a>
            </div>

            <!-- Filter & Search Form -->
            <form action="{{ route('admin.umkm.produk.index', $umkm->id) }}" method="GET" class="flex flex-wrap items-center gap-2">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif

                <select name="kategori" onchange="this.form.submit()" class="text-xs bg-gray-50 border border-gray-200 rounded-lg px-2.5 py-1.5 text-gray-700 focus:ring-1 focus:ring-primary focus:outline-none">
                    <option value="Semua">Semua Kategori</option>
                    @foreach(['Kuliner', 'Kerajinan', 'Tenun', 'Perikanan', 'Pertanian', 'Mutiara', 'Pariwisata', 'Lainnya'] as $cat)
                        <option value="{{ $cat }}" {{ request('kategori') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>

                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..."
                        class="text-xs bg-gray-50 border border-gray-200 rounded-lg pl-7 pr-3 py-1.5 text-gray-700 focus:ring-1 focus:ring-primary focus:outline-none w-40 sm:w-48">
                    <i class="fa-solid fa-search absolute left-2.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                </div>

                <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                    Cari
                </button>

                @if(request()->hasAny(['search', 'kategori', 'status']))
                    <a href="{{ route('admin.umkm.produk.index', $umkm->id) }}" class="text-xs text-red-600 hover:text-red-800 font-medium">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Table Container -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 border border-gray-200 rounded-lg">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-center w-12">No</th>
                        <th scope="col" class="px-4 py-3">Produk</th>
                        <th scope="col" class="px-4 py-3">Kategori</th>
                        <th scope="col" class="px-4 py-3">Harga</th>
                        <th scope="col" class="px-4 py-3">Legalitas & Sertifikasi</th>
                        <th scope="col" class="px-4 py-3 text-center">Status Verifikasi</th>
                        <th scope="col" class="px-4 py-3 text-center">Unggulan</th>
                        <th scope="col" class="px-4 py-3 text-center">Dilihat</th>
                        <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($produks as $index => $produk)
                    <tr class="hover:bg-gray-50/80 transition-colors {{ $produk->status_verifikasi !== 'terverifikasi' ? 'bg-yellow-50/40' : '' }}">
                        <!-- No -->
                        <td class="px-4 py-3.5 text-center font-medium text-gray-600">
                            {{ $produks->firstItem() + $index }}
                        </td>

                        <!-- Foto & Nama Produk -->
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-lg bg-gray-100 border border-gray-200 overflow-hidden shrink-0 flex items-center justify-center">
                                    <img src="{{ \App\Helpers\FotoHelper::produk($produk->foto) }}" alt="{{ $produk->nama_produk }}" class="w-full h-full object-cover">
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-bold text-gray-900 text-sm truncate max-w-xs" title="{{ $produk->nama_produk }}">
                                        {{ $produk->nama_produk }}
                                    </h3>
                                    @if($produk->deskripsi)
                                        <p class="text-xs text-gray-500 line-clamp-1 max-w-xs" title="{{ $produk->deskripsi }}">
                                            {{ Str::limit($produk->deskripsi, 60) }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <!-- Kategori -->
                        <td class="px-4 py-3.5">
                            <span class="inline-block bg-blue-50 text-blue-700 text-xs font-semibold px-2.5 py-1 rounded border border-blue-200">
                                {{ $produk->kategori ?? 'Lainnya' }}
                            </span>
                        </td>

                        <!-- Harga -->
                        <td class="px-4 py-3.5 font-bold text-gray-900 whitespace-nowrap">
                            Rp {{ number_format($produk->harga, 0, ',', '.') }}
                        </td>

                        <!-- Legalitas & Sertifikasi -->
                        <td class="px-4 py-3.5">
                            <div class="flex flex-wrap gap-1">
                                @if($produk->sertifikasi_halal)
                                    <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold px-1.5 py-0.5 rounded" title="Sertifikasi Halal">
                                        <i class="fa-solid fa-check-circle"></i> Halal
                                    </span>
                                @endif
                                @if($produk->izin_pirt)
                                    <span class="bg-blue-50 text-blue-700 border border-blue-200 text-[10px] font-bold px-1.5 py-0.5 rounded" title="P-IRT">
                                        P-IRT
                                    </span>
                                @endif
                                @if($produk->bpom)
                                    <span class="bg-purple-50 text-purple-700 border border-purple-200 text-[10px] font-bold px-1.5 py-0.5 rounded" title="BPOM">
                                        BPOM
                                    </span>
                                @endif
                                @if($produk->hki)
                                    <span class="bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-bold px-1.5 py-0.5 rounded" title="HKI / Hak Cipta">
                                        HKI
                                    </span>
                                @endif
                                @if(!$produk->sertifikasi_halal && !$produk->izin_pirt && !$produk->bpom && !$produk->hki)
                                    <span class="text-[11px] text-gray-400 italic">Belum ada</span>
                                @endif
                            </div>
                        </td>

                        <!-- Status Verifikasi & Toggle Admin -->
                        <td class="px-4 py-3.5 text-center">
                            <form action="{{ route('produk.verifikasi', $produk->id) }}" method="POST" class="inline-flex items-center gap-1.5">
                                @csrf
                                @if($produk->status_verifikasi === 'terverifikasi')
                                    <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-0.5 rounded-md border border-green-200 flex items-center gap-1">
                                        <i class="fa-solid fa-check text-[10px]"></i> Terverifikasi
                                    </span>
                                    <button type="submit" class="text-gray-400 hover:text-yellow-600 p-1 rounded hover:bg-yellow-50 transition" title="Batalkan Verifikasi Produk">
                                        <i class="fa-solid fa-xmark text-xs"></i>
                                    </button>
                                @else
                                    <span class="bg-yellow-100 text-yellow-800 text-xs font-semibold px-2 py-0.5 rounded-md border border-yellow-200 flex items-center gap-1">
                                        <i class="fa-solid fa-clock text-[10px]"></i> Menunggu
                                    </span>
                                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white text-[11px] font-bold px-2 py-1 rounded shadow-sm flex items-center gap-1 transition" title="Klik untuk verifikasi produk ini agar tampil di katalog publik">
                                        <i class="fa-solid fa-check text-[10px]"></i> Verifikasi
                                    </button>
                                @endif
                            </form>
                        </td>

                        <!-- Toggle Unggulan -->
                        <td class="px-4 py-3.5 text-center">
                            <form action="{{ route('produk.toggle-unggulan', $produk->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="p-1.5 rounded-lg hover:bg-gray-100 transition" title="{{ $produk->is_unggulan ? 'Klik untuk cabut status unggulan' : 'Klik untuk jadikan produk unggulan' }}">
                                    @if($produk->is_unggulan)
                                        <i class="fa-solid fa-star text-amber-400 text-base"></i>
                                    @else
                                        <i class="fa-regular fa-star text-gray-300 hover:text-amber-400 text-base"></i>
                                    @endif
                                </button>
                            </form>
                        </td>

                        <!-- Views -->
                        <td class="px-4 py-3.5 text-center text-xs text-gray-600 font-medium whitespace-nowrap">
                            <i class="fa-regular fa-eye mr-1 text-gray-400"></i> {{ number_format($produk->views ?? 0, 0, ',', '.') }}
                        </td>

                        <!-- Aksi -->
                        <td class="px-4 py-3.5 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end space-x-1.5">
                                <!-- Lihat Detail / Publik -->
                                <a href="{{ route('marketplace.show', [$produk->id, $produk->slug]) }}" target="_blank"
                                    class="text-gray-600 hover:text-gray-900 bg-gray-100 p-2 rounded-lg hover:bg-gray-200 transition"
                                    title="Lihat Halaman Publik">
                                    <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                                </a>

                                <!-- Edit Produk -->
                                <a href="{{ route('produk.edit', ['produk' => $produk->id, 'umkm_id' => $umkm->id]) }}"
                                    class="text-blue-600 hover:text-blue-900 bg-blue-50 p-2 rounded-lg hover:bg-blue-100 transition"
                                    title="Edit Data Produk">
                                    <i class="fa-solid fa-pen text-xs"></i>
                                </a>

                                <!-- Hapus Produk -->
                                <form action="{{ route('produk.destroy', $produk->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="redirect_umkm_id" value="{{ $umkm->id }}">
                                    <button type="submit"
                                        class="text-red-600 hover:text-red-900 bg-red-50 p-2 rounded-lg hover:bg-red-100 transition"
                                        title="Hapus Produk">
                                        <i class="fa-solid fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3 text-gray-400">
                                <i class="fa-solid fa-box-open text-2xl"></i>
                            </div>
                            <h3 class="text-sm font-bold text-gray-800 mb-1">Belum Ada Produk Terdaftar</h3>
                            <p class="text-xs text-gray-500 mb-4 max-w-sm mx-auto">UMKM ini belum memiliki produk terdaftar dalam katalog SIAP UMKM.</p>
                            <a href="{{ route('produk.create', ['umkm_id' => $umkm->id]) }}"
                                class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white font-semibold text-xs px-4 py-2 rounded-lg transition shadow-sm">
                                <i class="fa-solid fa-plus"></i> Tambah Produk Sekarang
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($produks->hasPages())
        <div class="pt-4 border-t border-gray-100">
            {{ $produks->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
