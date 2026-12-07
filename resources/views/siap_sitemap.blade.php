{!! '<' . '?xml version="1.0" encoding="UTF-8"?' . '>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
    
    {{-- 1. Homepage Marketplace --}}
    <url>
        <loc>{{ route('marketplace.index') }}</loc>
        <lastmod>{{ now()->tz('UTC')->toAtomString() }}</lastmod>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>

    {{-- 2. Halaman Kategori Produk --}}
    @foreach($kategoriList as $kategori)
    <url>
        <loc>{{ route('marketplace.kategori', $kategori) }}</loc>
        <lastmod>{{ now()->tz('UTC')->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    @endforeach

    {{-- 3. Halaman Profil Toko UMKM --}}
    @foreach($umkms as $umkm)
    <url>
        <loc>{{ route('marketplace.toko', [$umkm->id, $umkm->slug]) }}</loc>
        <lastmod>{{ $umkm->updated_at->tz('UTC')->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
        @if($umkm->foto)
        <image:image>
            <image:loc>{{ asset(\App\Helpers\FotoHelper::umkm($umkm->foto)) }}</image:loc>
            <image:title>{{ $umkm->nama_usaha }} - UMKM Lombok Utara</image:title>
            <image:caption>{{ $umkm->meta_description }}</image:caption>
        </image:image>
        @endif
    </url>
    @endforeach

    {{-- 4. Halaman Produk Detail --}}
    @foreach($produks as $produk)
    <url>
        <loc>{{ route('marketplace.show', [$produk->id, $produk->slug]) }}</loc>
        <lastmod>{{ $produk->updated_at->tz('UTC')->toAtomString() }}</lastmod>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
        @if($produk->foto)
        <image:image>
            <image:loc>{{ asset(\App\Helpers\FotoHelper::produk($produk->foto)) }}</image:loc>
            <image:title>{{ $produk->nama_produk }} - {{ $produk->umkm->nama_usaha ?? 'UMKM KLU' }}</image:title>
            <image:caption>{{ $produk->meta_description }}</image:caption>
        </image:image>
        @endif
    </url>
    @endforeach

</urlset>
