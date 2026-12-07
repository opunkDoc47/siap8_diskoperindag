@extends('siap_layouts.admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 mb-1">Media Promosi UMKM</h1>
            <p class="text-sm text-gray-500">Statistik penggunaan media promosi digital oleh pelaku UMKM</p>
        </div>
        <div class="bg-green-50 text-green-700 px-4 py-2 rounded-lg border border-green-100 flex items-center">
            <i class="fa-solid fa-chart-line mr-2"></i>
            <span class="font-semibold text-lg">{{ $stats['total_aktif'] }}</span>
            <span class="text-sm ml-2">UMKM Aktif Media Sosial</span>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <!-- Facebook -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex flex-col items-center justify-center hover:border-blue-500 transition-colors">
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mb-3">
                <i class="fa-brands fa-facebook-f text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">{{ $stats['facebook'] }}</h3>
            <p class="text-xs text-gray-500 mt-1 uppercase tracking-wider font-semibold">Facebook</p>
        </div>
        
        <!-- Instagram -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex flex-col items-center justify-center hover:border-pink-500 transition-colors">
            <div class="w-12 h-12 bg-pink-50 text-pink-600 rounded-full flex items-center justify-center mb-3">
                <i class="fa-brands fa-instagram text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">{{ $stats['instagram'] }}</h3>
            <p class="text-xs text-gray-500 mt-1 uppercase tracking-wider font-semibold">Instagram</p>
        </div>
        
        <!-- Twitter / X -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex flex-col items-center justify-center hover:border-gray-800 transition-colors">
            <div class="w-12 h-12 bg-gray-100 text-gray-800 rounded-full flex items-center justify-center mb-3">
                <i class="fa-brands fa-x-twitter text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">{{ $stats['twitter'] }}</h3>
            <p class="text-xs text-gray-500 mt-1 uppercase tracking-wider font-semibold">X / Twitter</p>
        </div>
        
        <!-- Threads -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex flex-col items-center justify-center hover:border-black transition-colors">
            <div class="w-12 h-12 bg-gray-100 text-black rounded-full flex items-center justify-center mb-3">
                <i class="fa-brands fa-threads text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">{{ $stats['threads'] }}</h3>
            <p class="text-xs text-gray-500 mt-1 uppercase tracking-wider font-semibold">Threads</p>
        </div>
        
        <!-- Path -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex flex-col items-center justify-center hover:border-red-500 transition-colors">
            <div class="w-12 h-12 bg-red-50 text-red-600 rounded-full flex items-center justify-center mb-3">
                <i class="fa-solid fa-map-location-dot text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">{{ $stats['path'] }}</h3>
            <p class="text-xs text-gray-500 mt-1 uppercase tracking-wider font-semibold">Path</p>
        </div>
        
        <!-- Lainnya -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex flex-col items-center justify-center hover:border-gray-500 transition-colors">
            <div class="w-12 h-12 bg-gray-50 text-gray-500 rounded-full flex items-center justify-center mb-3">
                <i class="fa-solid fa-link text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">{{ $stats['lainnya'] }}</h3>
            <p class="text-xs text-gray-500 mt-1 uppercase tracking-wider font-semibold">Lainnya</p>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-lg font-bold text-gray-800">Daftar Pengguna Media Promosi</h2>
            <form action="{{ route('media-promosi.index') }}" method="GET" class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                    <i class="fa-solid fa-search"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari UMKM..." class="pl-9 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500">
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 border border-gray-200 rounded-lg">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th scope="col" class="px-6 py-3 w-1/3">Profil UMKM</th>
                        <th scope="col" class="px-6 py-3">Platform Terhubung</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($umkms as $umkm)
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <img src="{{ \App\Helpers\FotoHelper::umkm($umkm->foto) }}" alt="Foto" class="w-10 h-10 rounded-lg object-cover">
                                <div>
                                    <span class="block font-bold text-gray-900">{{ $umkm->nama_usaha }}</span>
                                    <span class="block text-xs text-gray-500">{{ $umkm->nama_pemilik }} &bull; {{ $umkm->sektor_usaha }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-2">
                                @if($umkm->medsos_facebook)
                                    <a href="{{ str_starts_with($umkm->medsos_facebook, 'http') ? $umkm->medsos_facebook : 'https://facebook.com/' . ltrim($umkm->medsos_facebook, '@') }}" target="_blank" class="inline-flex items-center px-2 py-1 bg-blue-50 text-blue-700 text-xs font-medium rounded border border-blue-200 hover:bg-blue-100 transition-colors" title="{{ $umkm->medsos_facebook }}">
                                        <i class="fa-brands fa-facebook-f mr-1"></i> Facebook
                                    </a>
                                @endif
                                
                                @if($umkm->medsos_instagram)
                                    <a href="{{ str_starts_with($umkm->medsos_instagram, 'http') ? $umkm->medsos_instagram : 'https://instagram.com/' . ltrim($umkm->medsos_instagram, '@') }}" target="_blank" class="inline-flex items-center px-2 py-1 bg-pink-50 text-pink-700 text-xs font-medium rounded border border-pink-200 hover:bg-pink-100 transition-colors" title="{{ $umkm->medsos_instagram }}">
                                        <i class="fa-brands fa-instagram mr-1"></i> Instagram
                                    </a>
                                @endif
                                
                                @if($umkm->medsos_twitter)
                                    <a href="{{ str_starts_with($umkm->medsos_twitter, 'http') ? $umkm->medsos_twitter : 'https://twitter.com/' . ltrim($umkm->medsos_twitter, '@') }}" target="_blank" class="inline-flex items-center px-2 py-1 bg-gray-100 text-gray-800 text-xs font-medium rounded border border-gray-300 hover:bg-gray-200 transition-colors" title="{{ $umkm->medsos_twitter }}">
                                        <i class="fa-brands fa-x-twitter mr-1"></i> X/Twitter
                                    </a>
                                @endif
                                
                                @if($umkm->medsos_threads)
                                    <a href="{{ str_starts_with($umkm->medsos_threads, 'http') ? $umkm->medsos_threads : 'https://threads.net/@' . ltrim($umkm->medsos_threads, '@') }}" target="_blank" class="inline-flex items-center px-2 py-1 bg-gray-100 text-black text-xs font-medium rounded border border-gray-300 hover:bg-gray-200 transition-colors" title="{{ $umkm->medsos_threads }}">
                                        <i class="fa-brands fa-threads mr-1"></i> Threads
                                    </a>
                                @endif
                                
                                @if($umkm->medsos_path)
                                    <a href="{{ str_starts_with($umkm->medsos_path, 'http') ? $umkm->medsos_path : 'https://' . $umkm->medsos_path }}" target="_blank" class="inline-flex items-center px-2 py-1 bg-red-50 text-red-700 text-xs font-medium rounded border border-red-200 hover:bg-red-100 transition-colors" title="{{ $umkm->medsos_path }}">
                                        <i class="fa-solid fa-map-location-dot mr-1"></i> Path
                                    </a>
                                @endif
                                
                                @if($umkm->medsos_lainnya)
                                    <a href="{{ str_starts_with($umkm->medsos_lainnya, 'http') ? $umkm->medsos_lainnya : 'https://' . $umkm->medsos_lainnya }}" target="_blank" class="inline-flex items-center px-2 py-1 bg-gray-50 text-gray-600 text-xs font-medium rounded border border-gray-200 hover:bg-gray-100 transition-colors" title="{{ $umkm->medsos_lainnya }}">
                                        <i class="fa-solid fa-link mr-1"></i> Lainnya
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="2" class="px-6 py-8 text-center text-gray-500">
                            <i class="fa-solid fa-chart-bar text-3xl mb-3 text-gray-300"></i>
                            <p>Belum ada data media promosi yang tersimpan.</p>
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
</div>
@endsection
