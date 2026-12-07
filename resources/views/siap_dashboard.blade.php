@extends('siap_layouts.admin')

@section('content')
<div class="space-y-6">
    <!-- Top KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
        <!-- Card 1 -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex flex-col justify-between group hover:shadow-md transition">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Total UMKM</p>
                    <h3 class="text-2xl font-bold text-gray-900">{{ number_format($totalUmkm ?? 23948, 0, ',', '.') }}</h3>
                    <p class="text-[10px] text-gray-400 mt-1">Data Terverifikasi</p>
                </div>
                <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center text-white shadow-inner">
                    <i class="fa-solid fa-users text-xl"></i>
                </div>
            </div>
            <div class="flex items-center justify-between pt-2 border-t border-gray-50 mt-1">
                <a href="{{ route('umkm.export', ['format' => 'excel']) }}" class="text-[11px] font-medium text-emerald-600 hover:text-emerald-700 flex items-center gap-1" title="Export Excel Data UMKM">
                    <i class="fa-solid fa-file-excel"></i> Export
                </a>
                <a href="{{ route('umkm.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 flex items-center group-hover:translate-x-1 transition-transform">
                    Lihat Detail <i class="fa-solid fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>
        
        <!-- Card 2 -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex flex-col justify-between group hover:shadow-md transition">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Produk Terdaftar</p>
                    <h3 class="text-2xl font-bold text-gray-900">{{ number_format($totalProduk ?? 12685, 0, ',', '.') }}</h3>
                    <p class="text-[10px] text-gray-400 mt-1">Produk Unggulan</p>
                </div>
                <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center text-white shadow-inner">
                    <i class="fa-solid fa-bag-shopping text-xl"></i>
                </div>
            </div>
            <a href="{{ route('produk.index') }}" class="text-xs font-semibold text-green-600 hover:text-green-700 flex items-center justify-end group-hover:translate-x-1 transition-transform">
                Lihat Detail <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex flex-col justify-between group hover:shadow-md transition">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Media Promosi Aktif</p>
                    <h3 class="text-2xl font-bold text-gray-900">{{ number_format($totalMediaPromosi, 0, ',', '.') }}</h3>
                    <p class="text-[10px] text-gray-400 mt-1">Platform Aktif</p>
                </div>
                <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center text-white shadow-inner">
                    <i class="fa-solid fa-bullhorn text-xl"></i>
                </div>
            </div>
            <a href="{{ route('media-promosi.index') }}" class="text-xs font-semibold text-purple-600 hover:text-purple-700 flex items-center justify-end group-hover:translate-x-1 transition-transform">
                Lihat Detail <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        </div>

        <!-- Card 4 -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex flex-col justify-between group hover:shadow-md transition">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Total Pelatihan</p>
                    <h3 class="text-xl font-bold text-gray-900">{{ $totalPelatihan }}</h3>
                    <p class="text-[10px] text-gray-400 mt-1">Pelatihan Tersedia</p>
                </div>
                <div class="w-12 h-12 bg-orange-500 rounded-lg flex items-center justify-center text-white shadow-inner">
                    <i class="fa-solid fa-school text-xl"></i>
                </div>
            </div>
            <a href="{{ route('pelatihan.index') }}" class="text-xs font-semibold text-orange-600 hover:text-orange-700 flex items-center justify-end group-hover:translate-x-1 transition-transform">
                Lihat Detail <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        </div>

        <!-- Card 5 -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex flex-col justify-between group hover:shadow-md transition">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Mitra & Pasar</p>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $totalMitra }}</h3>
                    <p class="text-[10px] text-gray-400 mt-1">Mitra Aktif</p>
                </div>
                <div class="w-12 h-12 bg-teal-500 rounded-lg flex items-center justify-center text-white shadow-inner">
                    <i class="fa-solid fa-handshake text-xl"></i>
                </div>
            </div>
            <a href="{{ route('mitra.index') }}" class="text-xs font-semibold text-teal-600 hover:text-teal-700 flex items-center justify-end group-hover:translate-x-1 transition-transform">
                Lihat Detail <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- LEFT COLUMN (Statistik & Kalender) -->
        <div class="lg:col-span-5 flex flex-col space-y-6">
            
            <!-- Statistik UMKM -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wide mb-4 border-b border-gray-100 pb-2">Statistik UMKM</h3>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex items-center space-x-3 p-3 rounded-lg bg-gray-50 border border-gray-100">
                        <i class="fa-solid fa-mobile-screen text-blue-500 text-2xl"></i>
                        <div>
                            <p class="text-[10px] text-gray-500 font-medium">Memiliki Media Sosial</p>
                            <p class="text-lg font-bold text-gray-900 leading-tight">{{ number_format($persentaseMedsos, 2, ',', '.') }}%</p>
                            <p class="text-[9px] text-gray-400">{{ number_format($umkmWithMedsos, 0, ',', '.') }} dari {{ number_format($totalUmkm, 0, ',', '.') }} UMKM</p>
                        </div>
                    </div>

                    
                    <div class="flex items-center space-x-3 p-3 rounded-lg bg-gray-50 border border-gray-100">
                        <i class="fa-regular fa-eye text-indigo-500 text-2xl"></i>
                        <div>
                            <p class="text-[10px] text-gray-500 font-medium">Pengunjung Lihat Produk UMKM</p>
                            <p class="text-lg font-bold text-gray-900 leading-tight">{{ number_format($totalViewsProduk, 0, ',', '.') }}</p>
                            <p class="text-[9px] text-gray-400">Total dilihat pengunjung</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3 p-3 rounded-lg bg-gray-50 border border-gray-100">
                        <div class="w-8 h-8 bg-indigo-500 rounded-lg flex items-center justify-center text-white">
                            <i class="fa-solid fa-globe text-sm"></i>
                        </div>
                        <div>
                            <p class="text-[10px] text-gray-500 font-medium">Memiliki Website</p>
                            @php
                                $websitePercentage = $totalUmkm > 0 ? ($umkmWithWebsite / $totalUmkm) * 100 : 0;
                            @endphp
                            <p class="text-lg font-bold text-gray-900 leading-tight">{{ number_format($websitePercentage, 2, ',', '.') }}%</p>
                            <p class="text-[9px] text-gray-400">{{ number_format($umkmWithWebsite, 0, ',', '.') }} dari {{ number_format($totalUmkm, 0, ',', '.') }} UMKM</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3 p-3 rounded-lg bg-gray-50 border border-gray-100">
                        <i class="fa-solid fa-award text-orange-400 text-2xl"></i>
                        <div>
                            <p class="text-[10px] text-gray-500 font-medium">Produk Bersertifikat</p>
                            <p class="text-lg font-bold text-gray-900 leading-tight">{{ number_format($certifiedProducts, 0, ',', '.') }}</p>
                            <p class="text-[9px] text-gray-400">dari {{ number_format($totalProduk, 0, ',', '.') }} Produk</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3 p-3 rounded-lg bg-gray-50 border border-gray-100">
                        <i class="fa-solid fa-graduation-cap text-red-500 text-2xl"></i>
                        <div class="min-w-0">
                            <p class="text-[10px] text-gray-500 font-medium">UMKM Ikut Pelatihan</p>
                            <p class="text-lg font-bold text-gray-900 leading-tight">{{ number_format($umkmIkutPelatihan, 0, ',', '.') }}</p>
                            <p class="text-[9px] text-gray-400 truncate w-32" title="{{ $namaPelatihanTerbaru }}">{{ $namaPelatihanTerbaru }}</p>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3 p-3 rounded-lg bg-gray-50 border border-gray-100">
                        <i class="fa-solid fa-eye text-sky-500 text-2xl"></i>
                        <div>
                            <p class="text-[10px] text-gray-500 font-medium">Total Pengunjung Website</p>
                            <p class="text-lg font-bold text-gray-900 leading-tight">{{ number_format($totalPengunjung, 0, ',', '.') }}</p>
                            <p class="text-[9px] text-gray-400">Pengunjung Siap UMKM KLU</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kalender Event -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <div class="flex justify-between items-center mb-4 border-b border-gray-100 pb-2">
                    <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Kalender Event & Promosi</h3>
                    <a href="#" class="text-xs text-blue-600 font-medium hover:underline">Lihat Kalender</a>
                </div>
                
                <div class="space-y-4">
                    @forelse($upcomingEvents as $event)
                    <div class="flex items-start space-x-4 border-b border-gray-50 pb-3">
                        <div class="flex flex-col items-center justify-center bg-red-50 text-red-600 rounded-lg w-12 h-14 shrink-0">
                            <span class="text-lg font-bold">{{ \Carbon\Carbon::parse($event->start_date)->format('d') }}</span>
                            <span class="text-[9px] uppercase tracking-wider">{{ \Carbon\Carbon::parse($event->start_date)->translatedFormat('M') }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-bold text-gray-900 truncate">{{ $event->name }}</h4>
                            <p class="text-xs text-gray-500 mt-1 flex items-center">
                                <i class="fa-solid fa-location-dot mr-1.5 text-gray-400"></i> {{ $event->location }}
                            </p>
                        </div>
                        <span class="text-[10px] font-medium text-green-600 bg-green-50 px-2 py-1 rounded-md shrink-0">Akan Datang</span>
                    </div>
                    @empty
                    <div class="text-center py-4">
                        <p class="text-sm text-gray-500">Belum ada event mendatang.</p>
                    </div>
                    @endforelse
                </div>
                
                <div class="mt-4 text-center">
                    <a href="{{ route('events.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800 uppercase tracking-wide">Lihat Semua Event</a>
                </div>
            </div>

        </div>

        <!-- RIGHT COLUMN (Kategori, Produk, Mitra, Promo) -->
        <div class="lg:col-span-7 flex flex-col space-y-6">
            
            <!-- Kategori -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <div class="flex justify-between items-center mb-4 border-b border-gray-100 pb-2">
                    <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Kategori Produk</h3>
                    <a href="{{ route('produk.index') }}" class="text-xs text-blue-600 font-medium hover:underline">Lihat Semua</a>
                </div>
                <div class="flex justify-between items-center px-2">
                    <!-- Category Icons -->
                    @php
                        $categories = [
                            ['icon' => 'fa-utensils', 'color' => 'bg-orange-500', 'name' => 'Kuliner'],
                            ['icon' => 'fa-jar', 'color' => 'bg-teal-500', 'name' => 'Kerajinan'],
                            ['icon' => 'fa-shirt', 'color' => 'bg-purple-500', 'name' => 'Tenun'],
                            ['icon' => 'fa-fish', 'color' => 'bg-blue-500', 'name' => 'Perikanan'],
                            ['icon' => 'fa-leaf', 'color' => 'bg-green-500', 'name' => 'Pertanian'],
                            ['icon' => 'fa-gem', 'color' => 'bg-pink-500', 'name' => 'Mutiara'],
                            ['icon' => 'fa-umbrella-beach', 'color' => 'bg-yellow-500', 'name' => 'Pariwisata'],
                            ['icon' => 'fa-ellipsis', 'color' => 'bg-gray-400', 'name' => 'Lainnya'],
                        ];
                    @endphp
                    
                    @foreach($categories as $cat)
                    <a href="{{ route('produk.kategori', ['kategori' => $cat['name']]) }}" class="flex flex-col items-center group cursor-pointer">
                        <div class="w-12 h-12 {{ $cat['color'] }} rounded-2xl flex items-center justify-center text-white mb-2 shadow-sm group-hover:-translate-y-1 transition-transform">
                            <i class="fa-solid {{ $cat['icon'] }} text-xl"></i>
                        </div>
                        <span class="text-[10px] font-medium text-gray-600 group-hover:text-gray-900">{{ $cat['name'] }}</span>
                    </a>
                    @endforeach
                </div>
            </div>

            <!-- Produk Unggulan -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex-1">
                <div class="flex justify-between items-center mb-4 border-b border-gray-100 pb-2">
                    <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Produk Unggulan</h3>
                    <a href="{{ route('produk.index') }}" class="text-xs text-blue-600 font-medium hover:underline">Lihat Semua</a>
                </div>
                
                <div class="grid grid-cols-4 gap-4 relative">
                    @forelse($produkUnggulan as $produk)
                    <div class="bg-white border border-gray-100 rounded-lg overflow-hidden group cursor-pointer hover:shadow-md transition relative">
                        <a href="{{ route('produk.show', $produk->id) }}" class="absolute inset-0 z-10"></a>
                        <div class="h-28 bg-gray-200 relative overflow-hidden">
                            <img src="{{ \App\Helpers\FotoHelper::produk($produk->foto) }}" alt="{{ $produk->nama_produk }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <span class="absolute top-2 left-2 bg-green-600 text-white text-[9px] font-bold px-2 py-0.5 rounded">Unggulan</span>
                        </div>
                        <div class="p-3">
                            <h4 class="text-xs font-bold text-gray-900 truncate">{{ $produk->nama_produk }}</h4>
                            <p class="text-[10px] text-gray-500 mb-1">{{ $produk->kategori }}</p>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-bold text-green-700">Rp{{ number_format($produk->harga, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-[10px] text-gray-500"><i class="fa-solid fa-location-dot mr-1"></i>{{ $produk->umkm->kecamatan ?? 'KLU' }}</span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-4 py-10 flex flex-col items-center justify-center text-gray-400">
                        <i class="fa-solid fa-box-open text-3xl mb-3"></i>
                        <p class="text-sm text-gray-500">Belum ada produk unggulan.</p>
                    </div>
                    @endforelse
                </div>
            </div>
            
            <!-- Akses Pasar -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <div class="flex justify-between items-center mb-4 border-b border-gray-100 pb-2">
                    <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Akses Pasar & Mitra</h3>
                    <a href="{{ route('mitra.index') }}" class="text-xs text-blue-600 font-medium hover:underline">Lihat Semua</a>
                </div>
                <div class="flex justify-between px-4">
                    @foreach([
                        ['icon' => 'fa-building', 'name' => 'Hotel'],
                        ['icon' => 'fa-utensils', 'name' => 'Restoran'],
                        ['icon' => 'fa-store', 'name' => 'Retail Modern'],
                        ['icon' => 'fa-shop', 'name' => 'Marketplace'],
                        ['icon' => 'fa-building-columns', 'name' => 'Perbankan'],
                        ['icon' => 'fa-industry', 'name' => 'BUMN/BUMD'],
                        ['icon' => 'fa-users-rectangle', 'name' => 'Komunitas'],
                        ['icon' => 'fa-graduation-cap', 'name' => 'Perguruan Tinggi'],
                    ] as $mitra)
                    <a href="{{ route('mitra.index', ['kategori' => $mitra['name']]) }}" class="flex flex-col items-center group cursor-pointer text-gray-500 hover:text-green-700">
                        <i class="fa-solid {{ $mitra['icon'] }} text-2xl mb-2"></i>
                        <span class="text-[10px] font-medium text-center leading-tight">{{ $mitra['name'] }}</span>
                    </a>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    <!-- Banners (Dipindahkan ke luar grid agar memenuhi ruang penuh) -->
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-4">
        <!-- Promo 1 (Lebar) -->
        <div class="lg:col-span-3 rounded-xl overflow-hidden relative group flex bg-[#0d592b]">
            <!-- Text Area (Left) -->
            <div class="p-5 flex flex-col justify-between w-3/5 z-10">
                <div>
                    <h4 class="text-white font-bold text-sm md:text-base leading-tight mb-2">Dukung & Belanja Produk<br>UMKM Lombok Utara</h4>
                    <p class="text-green-100 text-[10px]">Belanja Produk Lokal, Ekonomi Kuat, KLU Hebat!</p>
                </div>
                <div class="mt-4 flex flex-col items-start gap-4">
                    <button class="bg-white text-green-900 text-[10px] font-bold py-1.5 px-4 rounded-md shadow hover:bg-green-50 transition">Lihat Produk</button>
                    <div class="flex space-x-1.5 mx-auto">
                        <div class="w-4 h-1.5 bg-white rounded-full"></div>
                        <div class="w-1.5 h-1.5 bg-white/50 rounded-full"></div>
                        <div class="w-1.5 h-1.5 bg-white/50 rounded-full"></div>
                    </div>
                </div>
            </div>
            <!-- Image Area (Right) -->
            <div class="w-2/5 relative h-full">
                <div class="absolute inset-y-0 -left-6 w-12 bg-[#0d592b] rounded-r-full z-10 scale-y-150"></div>
                <img src="https://images.unsplash.com/photo-1605280263929-1c42c62ef169?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Promo" class="w-full h-full object-cover">
            </div>
        </div>

        <!-- Katalog Banner -->
        <div class="bg-blue-50 rounded-xl border border-blue-100 p-4 flex flex-col items-start relative overflow-hidden">
            <i class="fa-solid fa-book-open text-blue-200 text-5xl absolute -right-2 -bottom-2"></i>
            <h4 class="text-sm font-bold text-gray-900 mb-1 relative z-10">Katalog Digital</h4>
            <p class="text-[9px] text-gray-600 mb-3 relative z-10 w-4/5">Temukan ribuan produk UMKM dalam satu katalog digital</p>
            <a href="#" class="text-xs font-semibold text-blue-600 mt-auto relative z-10 bg-white border border-blue-200 px-3 py-1 rounded-lg hover:bg-blue-600 hover:text-white transition">Lihat Katalog</a>
        </div>

        <!-- Hubungi Kami -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex flex-col">
            <h4 class="text-sm font-bold text-gray-900 mb-1">Hubungi Kami</h4>
            <div class="flex items-center space-x-2 mb-3">
                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-headset"></i>
                </div>
                <p class="text-[9px] text-gray-600 leading-tight">Butuh informasi atau bantuan? Tim kami siap melayani</p>
            </div>
            <button class="w-full bg-white border border-gray-200 text-gray-700 text-xs font-semibold py-1.5 rounded-lg hover:bg-gray-50 transition mt-auto">Chat Sekarang</button>
        </div>
    </div>
</div>
@endsection
