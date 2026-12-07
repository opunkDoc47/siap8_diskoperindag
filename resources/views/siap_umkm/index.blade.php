@extends('siap_layouts.admin')

@php
    $isOffTakerMenu = $isOffTakerMenu ?? request()->routeIs('admin.offtaker.*');
    $routeBase = $isOffTakerMenu ? 'admin.offtaker.' : 'umkm.';
    $entityLabel = $isOffTakerMenu ? 'Off-taker' : 'UMKM';
@endphp

@section('content')
{{-- Flash Message --}}
@if (session('success'))
<div class="flex items-center gap-3 bg-secondary-container/40 border border-secondary/30 text-on-secondary-container rounded-xl px-5 py-3.5 font-body-md text-body-md shadow-sm mb-6">
    <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
    <span class="flex-1">{{ session('success') }}</span>
    <button type="button" onclick="this.parentElement.remove()" class="text-on-secondary-container/70 hover:text-on-secondary-container transition-colors">
        <span class="material-symbols-outlined text-[18px]">close</span>
    </button>
</div>
@endif

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
    <!-- Header & Action Buttons -->
    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 border-b border-gray-100 pb-5">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Data Akun {{ $entityLabel }}</h2>
            <p class="text-sm text-gray-500">Kelola dan ekspor data akun {{ $entityLabel }} serta produk usahanya</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <!-- Dropdown: Export Produk Belum Verifikasi (Grouped UMKM) -->
            <div class="relative inline-block text-left">
                <button type="button" id="btn-export-produk-menu" onclick="event.stopPropagation(); document.getElementById('dropdown-export-produk').classList.toggle('hidden'); if(document.getElementById('dropdown-export-umkm')) document.getElementById('dropdown-export-umkm').classList.add('hidden');"
                    class="bg-amber-600 hover:bg-amber-700 text-white font-semibold py-2 px-3 rounded-lg flex items-center gap-1.5 text-xs shadow-sm transition"
                    title="Ekspor semua produk belum terverifikasi dikelompokkan sesuai UMKM">
                    <i class="fa-solid fa-boxes-stacked text-xs"></i>
                    <span>Export Produk Belum Verifikasi</span>
                    @if(($totalProdukMenunggu ?? 0) > 0)
                        <span class="bg-white text-amber-800 text-[10px] font-extrabold px-1.5 py-0.2 rounded-full">{{ $totalProdukMenunggu }}</span>
                    @endif
                    <i class="fa-solid fa-chevron-down text-[10px] ml-0.5"></i>
                </button>
                
                <!-- Dropdown Menu Produk -->
                <div id="dropdown-export-produk" class="hidden absolute right-0 mt-1.5 w-64 bg-white rounded-xl shadow-xl border border-gray-100 py-1.5 z-50 text-xs">
                    <div class="px-3 py-1.5 border-b border-gray-100 text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                        Produk Menunggu Verifikasi (Grouped UMKM)
                    </div>
                    <a href="{{ route('produk.export', ['status' => 'menunggu', 'format' => 'excel']) }}"
                        class="flex items-center gap-2.5 px-3 py-2.5 text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                        <i class="fa-solid fa-file-excel text-emerald-600 text-sm w-4 text-center"></i>
                        <div>
                            <p class="font-semibold text-gray-900">Unduh Excel / CSV</p>
                            <p class="text-[10px] text-gray-500">Dikelompokkan sesuai UMKM</p>
                        </div>
                    </a>
                    <a href="{{ route('produk.export', ['status' => 'menunggu', 'format' => 'print']) }}" target="_blank"
                        class="flex items-center gap-2.5 px-3 py-2.5 text-gray-700 hover:bg-blue-50 hover:text-blue-800 transition border-t border-gray-50">
                        <i class="fa-solid fa-print text-blue-600 text-sm w-4 text-center"></i>
                        <div>
                            <p class="font-semibold text-gray-900">Cetak Laporan / PDF</p>
                            <p class="text-[10px] text-gray-500">Format Resmi DISKOPERINDAG</p>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Dropdown: Export Data UMKM -->
            <div class="relative inline-block text-left">
                <button type="button" id="btn-export-umkm-menu" onclick="event.stopPropagation(); document.getElementById('dropdown-export-umkm').classList.toggle('hidden'); if(document.getElementById('dropdown-export-produk')) document.getElementById('dropdown-export-produk').classList.add('hidden');"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 px-3 rounded-lg flex items-center gap-1.5 text-xs shadow-sm transition"
                    title="Ekspor data {{ $entityLabel }}">
                    <i class="fa-solid fa-file-export text-xs"></i>
                    <span>Export Data {{ $entityLabel }}</span>
                    <i class="fa-solid fa-chevron-down text-[10px] ml-0.5"></i>
                </button>
                
                <!-- Dropdown Menu -->
                <div id="dropdown-export-umkm" class="hidden absolute right-0 mt-1.5 w-64 bg-white rounded-xl shadow-xl border border-gray-100 py-1.5 z-50 text-xs">
                    <div class="px-3 py-1.5 border-b border-gray-100 text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                        Data Pendaftaran {{ $entityLabel }}
                    </div>
                    <a href="{{ route($routeBase . 'export', array_merge(request()->all(), ['format' => 'excel'])) }}"
                        class="flex items-center gap-2.5 px-3 py-2.5 text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                        <i class="fa-solid fa-file-excel text-emerald-600 text-sm w-4 text-center"></i>
                        <div>
                            <p class="font-semibold text-gray-900">Unduh Excel / CSV</p>
                            <p class="text-[10px] text-gray-500">Data {{ $entityLabel }} Lombok Utara</p>
                        </div>
                    </a>
                    <a href="{{ route($routeBase . 'export', array_merge(request()->all(), ['format' => 'print'])) }}" target="_blank"
                        class="flex items-center gap-2.5 px-3 py-2.5 text-gray-700 hover:bg-blue-50 hover:text-blue-800 transition border-t border-gray-50">
                        <i class="fa-solid fa-print text-blue-600 text-sm w-4 text-center"></i>
                        <div>
                            <p class="font-semibold text-gray-900">Cetak Laporan / PDF</p>
                            <p class="text-[10px] text-gray-500">Format Resmi Kop Surat DISKOPERINDAG</p>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Tambah UMKM / Off-taker -->
            <a href="{{ route($routeBase . 'create') }}"
                class="bg-primary hover:bg-primary-dark text-white font-semibold py-2 px-3.5 rounded-lg flex items-center gap-1.5 text-xs shadow-sm transition">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Tambah {{ $entityLabel }}</span>
            </a>
        </div>
    </div>

    <!-- Status Tabs & Filter Toolbar -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <!-- Status Tabs -->
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 scrollbar-hide">
            <a href="{{ route($routeBase . 'index', array_merge(request()->except(['status', 'page']), [])) }}"
                class="px-3.5 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap transition {{ !request('status') || request('status') === 'all' ? 'bg-primary text-white shadow-sm' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                Semua ({{ $totalSemua }})
            </a>
            <a href="{{ route($routeBase . 'index', array_merge(request()->except(['status', 'page']), ['status' => 'terverifikasi'])) }}"
                class="px-3.5 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap transition {{ request('status') === 'terverifikasi' ? 'bg-green-600 text-white shadow-sm' : 'bg-green-50 text-green-700 hover:bg-green-100 border border-green-200' }}">
                <i class="fa-solid fa-check mr-1"></i> Terverifikasi ({{ $totalTerverifikasi }})
            </a>
            <a href="{{ route($routeBase . 'index', array_merge(request()->except(['status', 'page']), ['status' => 'menunggu'])) }}"
                class="px-3.5 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap transition {{ request('status') === 'menunggu' ? 'bg-yellow-500 text-white shadow-sm' : 'bg-yellow-50 text-yellow-800 hover:bg-yellow-100 border border-yellow-200' }}">
                <i class="fa-solid fa-clock mr-1"></i> Menunggu Verifikasi ({{ $totalMenunggu }})
            </a>
        </div>

        <!-- Search & Filter Form -->
        <form action="{{ route($routeBase . 'index') }}" method="GET" class="flex flex-wrap items-center gap-2">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif

            <!-- Filter Kecamatan -->
            <select name="kecamatan" onchange="this.form.submit()" class="text-xs bg-gray-50 border border-gray-200 rounded-lg px-2.5 py-1.5 text-gray-700 focus:ring-1 focus:ring-primary focus:outline-none">
                <option value="Semua">Semua Kecamatan</option>
                @foreach(['Tanjung', 'Gangga', 'Kayangan', 'Bayan', 'Pemenang'] as $kec)
                    <option value="{{ $kec }}" {{ request('kecamatan') === $kec ? 'selected' : '' }}>{{ $kec }}</option>
                @endforeach
            </select>

            <!-- Filter Sektor -->
            <select name="sektor" onchange="this.form.submit()" class="text-xs bg-gray-50 border border-gray-200 rounded-lg px-2.5 py-1.5 text-gray-700 focus:ring-1 focus:ring-primary focus:outline-none">
                <option value="Semua">Semua Sektor</option>
                @foreach(['Kuliner', 'Kerajinan', 'Tenun', 'Perikanan', 'Pertanian', 'Mutiara', 'Pariwisata', 'Lainnya'] as $sek)
                    <option value="{{ $sek }}" {{ request('sektor') === $sek ? 'selected' : '' }}>{{ $sek }}</option>
                @endforeach
            </select>

            <!-- Search Input -->
            <div class="relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari usaha / pemilik..."
                    class="text-xs bg-gray-50 border border-gray-200 rounded-lg pl-8 pr-3 py-1.5 text-gray-700 focus:ring-1 focus:ring-primary focus:outline-none w-44 sm:w-52">
                <i class="fa-solid fa-search absolute left-2.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
            </div>

            <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                Filter
            </button>

            @if(request()->hasAny(['search', 'kecamatan', 'sektor', 'status']))
                <a href="{{ route($routeBase . 'index') }}" class="text-xs text-red-600 hover:text-red-800 font-medium ml-1">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500 border border-gray-200 rounded-lg">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
                <tr>
                    <th scope="col" class="px-6 py-3">{{ $entityLabel }}</th>
                    <th scope="col" class="px-6 py-3">Pemilik & Kontak</th>
                    <th scope="col" class="px-6 py-3">Lokasi</th>
                    <th scope="col" class="px-6 py-3">Sektor</th>
                    <th scope="col" class="px-6 py-3">Status</th>
                    <th scope="col" class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($umkms as $umkm)
                <tr class="border-b {{ $umkm->status_verifikasi !== 'terverifikasi' ? 'bg-yellow-50/60 hover:bg-yellow-50' : 'bg-white hover:bg-gray-50' }}">
                    <td class="px-6 py-4 flex items-center space-x-3">
                        <img src="{{ \App\Helpers\FotoHelper::umkm($umkm->foto) }}" alt="Foto" class="w-10 h-10 rounded-lg object-cover">
                        <div>
                            <span class="font-bold text-gray-900 block">{{ $umkm->nama_usaha }}</span>
                            @if($umkm->isOffTaker())
                                <span class="inline-block mt-0.5 bg-indigo-100 text-indigo-800 text-[10px] font-bold px-2 py-0.5 rounded border border-indigo-200">Off-taker</span>
                            @else
                                <span class="inline-block mt-0.5 bg-gray-100 text-gray-700 text-[10px] font-semibold px-2 py-0.5 rounded border border-gray-200">UMKM</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-900">{{ $umkm->nama_pemilik }}</div>
                        <div class="text-xs text-gray-500"><i class="fa-brands fa-whatsapp text-green-500 mr-1"></i>{{ $umkm->no_hp }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-900">{{ $umkm->kecamatan }}</div>
                        <div class="text-xs text-gray-500 truncate w-32" title="{{ $umkm->alamat }}">{{ $umkm->alamat }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded border border-blue-200">{{ $umkm->sektor_usaha }}</span>
                    </td>
                    <td class="px-6 py-4">
                        @if($umkm->status_verifikasi == 'terverifikasi')
                            <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded border border-green-200"><i class="fa-solid fa-check mr-1"></i> Terverifikasi</span>
                        @else
                            <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded border border-yellow-200"><i class="fa-solid fa-clock mr-1"></i> Menunggu</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end space-x-2">
                            <a href="{{ route('admin.umkm.produk.index', $umkm->id) }}" class="text-green-600 hover:text-green-900 bg-green-50 px-3 py-2 rounded-lg hover:bg-green-100 flex items-center gap-1 font-medium text-xs" title="Kelola Produk UMKM">
                                <i class="fa-solid fa-box-open"></i> Produk
                            </a>
                            <form action="{{ route($routeBase . 'verifikasi', $umkm->id) }}" method="POST" class="inline">
                                @csrf
                                @if($umkm->status_verifikasi == 'terverifikasi')
                                    <button type="submit" class="text-yellow-600 hover:text-yellow-900 bg-yellow-50 p-2 rounded-lg hover:bg-yellow-100" title="Batalkan Verifikasi">
                                        <i class="fa-solid fa-user-xmark"></i>
                                    </button>
                                @else
                                    <button type="submit" class="text-green-600 hover:text-green-900 bg-green-50 p-2 rounded-lg hover:bg-green-100" title="Verifikasi {{ $entityLabel }}">
                                        <i class="fa-solid fa-user-check"></i>
                                    </button>
                                @endif
                            </form>
                            <a href="{{ route($routeBase . 'edit', $umkm->id) }}" class="text-blue-600 hover:text-blue-900 bg-blue-50 p-2 rounded-lg hover:bg-blue-100" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form action="{{ route($routeBase . 'destroy', $umkm->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 p-2 rounded-lg hover:bg-red-100" title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                        <i class="fa-solid fa-box-open text-3xl mb-3 text-gray-300"></i>
                        <p>Belum ada data {{ $entityLabel }}.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-4">
        {{ $umkms->links() }}
    </div>
</div>

<script>
    document.addEventListener('click', function(e) {
        var dropdownProduk = document.getElementById('dropdown-export-produk');
        var btnProduk = document.getElementById('btn-export-produk-menu');
        if (dropdownProduk && !dropdownProduk.classList.contains('hidden')) {
            if (!dropdownProduk.contains(e.target) && !btnProduk.contains(e.target)) {
                dropdownProduk.classList.add('hidden');
            }
        }

        var dropdownUmkm = document.getElementById('dropdown-export-umkm');
        var btnUmkm = document.getElementById('btn-export-umkm-menu');
        if (dropdownUmkm && !dropdownUmkm.classList.contains('hidden')) {
            if (!dropdownUmkm.contains(e.target) && !btnUmkm.contains(e.target)) {
                dropdownUmkm.classList.add('hidden');
            }
        }
    });
</script>
@endsection
