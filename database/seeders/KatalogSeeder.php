<?php

namespace Database\Seeders;

use App\Models\Katalog;
use App\Models\Umkm;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KatalogSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $katalogs = [
            [
                'umkm' => 'Warung Kopi Rinjani',
                'judul' => 'Katalog Kopi & Kuliner Khas Lombok Utara',
                'kategori' => 'Kuliner',
                'jumlah_produk' => 5,
                'status' => 'publik',
                'cover' => 'katalog/cover-kuliner.svg',
                'views' => 420,
            ],
            [
                'umkm' => 'Tenun Sari Asih',
                'judul' => 'Koleksi Tenun Tradisional Bayan',
                'kategori' => 'Tenun',
                'jumlah_produk' => 8,
                'status' => 'publik',
                'cover' => 'katalog/cover-tenun.svg',
                'views' => 312,
            ],
            [
                'umkm' => 'Abon Ikan Gili Mas',
                'judul' => 'Olahan Ikan & Abon Gili Mas',
                'kategori' => 'Perikanan',
                'jumlah_produk' => 4,
                'status' => 'draft',
                'cover' => 'katalog/cover-perikanan.svg',
                'views' => 0,
            ],
            [
                'umkm' => 'Kripik Pisang Gangga',
                'judul' => 'Camilan Khas Gangga',
                'kategori' => 'Kuliner',
                'jumlah_produk' => 6,
                'status' => 'publik',
                'cover' => 'katalog/cover-kuliner.svg',
                'views' => 156,
            ],
            [
                'umkm' => 'Anyaman Bambu Kayangan',
                'judul' => 'Karya Anyaman Bambu Kayangan',
                'kategori' => 'Kerajinan',
                'jumlah_produk' => 12,
                'status' => 'publik',
                'cover' => 'katalog/cover-kerajinan.svg',
                'views' => 289,
            ],
            [
                'umkm' => 'Mutu Manikam Mutiara',
                'judul' => 'Mutiara & Perhiasan Pemenang',
                'kategori' => 'Mutiara',
                'jumlah_produk' => 3,
                'status' => 'draft',
                'cover' => 'katalog/cover-mutiara.svg',
                'views' => 0,
            ],
            [
                'umkm' => 'Kopi Bayan Organik',
                'judul' => 'Kopi Organik Lereng Rinjani',
                'kategori' => 'Pertanian',
                'jumlah_produk' => 7,
                'status' => 'publik',
                'cover' => 'katalog/cover-pertanian.svg',
                'views' => 534,
            ],
            [
                'umkm' => 'Tenun Goyang Baleq',
                'judul' => 'Tenun Goyang Baleq Edisi Spesial',
                'kategori' => 'Tenun',
                'jumlah_produk' => 5,
                'status' => 'publik',
                'cover' => 'katalog/cover-tenun.svg',
                'views' => 201,
            ],
            [
                'umkm' => 'Homestay Bale Purnama',
                'judul' => 'Paket Wisata & Homestay Bale Purnama',
                'kategori' => 'Pariwisata',
                'jumlah_produk' => 9,
                'status' => 'publik',
                'cover' => 'katalog/cover-pariwisata.svg',
                'views' => 178,
            ],
            [
                'umkm' => 'Dodol Nangka Lombok',
                'judul' => 'Aneka Oleh-Oleh Gangga',
                'kategori' => 'Kuliner',
                'jumlah_produk' => 10,
                'status' => 'publik',
                'cover' => 'katalog/cover-kuliner.svg',
                'views' => 98,
            ],
            [
                'umkm' => 'Gerabah & Keramik Bayan',
                'judul' => 'Gerabah Hias & Souvenir Bayan',
                'kategori' => 'Kerajinan',
                'jumlah_produk' => 6,
                'status' => 'draft',
                'cover' => 'katalog/cover-kerajinan.svg',
                'views' => 0,
            ],
            [
                'umkm' => 'Rumput Laut Gili Tramena',
                'judul' => 'Hasil Laut Gili Tramena',
                'kategori' => 'Perikanan',
                'jumlah_produk' => 4,
                'status' => 'publik',
                'cover' => 'katalog/cover-perikanan.svg',
                'views' => 67,
            ],
        ];

        foreach ($katalogs as $katalog) {
            $umkm = Umkm::where('nama_usaha', $katalog['umkm'])->first();
            if (! $umkm) {
                continue;
            }

            // firstOrCreate: tidak menimpa data yang sudah ada agar aman dijalankan ulang
            Katalog::firstOrCreate(
                ['judul' => $katalog['judul']],
                [
                    'umkm_id' => $umkm->id,
                    'kategori' => $katalog['kategori'],
                    'jumlah_produk' => $katalog['jumlah_produk'],
                    'status' => $katalog['status'],
                    'cover_image' => $katalog['cover'],
                    'views' => $katalog['views'],
                    'published_at' => $katalog['status'] === 'publik' ? now()->subDays(random_int(3, 30)) : null,
                ]
            );
        }
    }
}
