<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Umkm;
use App\Models\Produk;
use App\Models\Katalog;
use App\Models\Pelatihan;
use Faker\Factory as Faker;

class UpdateStatsSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('id_ID');
        
        $umkms = Umkm::all();
        $kategoriProduk = ['Kuliner', 'Kerajinan', 'Tenun', 'Perikanan', 'Pertanian', 'Mutiara', 'Pariwisata', 'Lainnya'];
        
        foreach($umkms as $umkm) {
            // Update Website
            if(rand(1, 100) > 40) { // 60% chance to have a website
                $umkm->update(['website' => 'https://www.' . $faker->domainName]);
            }
            
            // Create Katalog
            if(rand(1, 100) > 30) { // 70% chance to have a catalog
                Katalog::create([
                    'umkm_id' => $umkm->id,
                    'judul' => 'Katalog Produk ' . $umkm->nama_usaha,
                    'kategori' => $umkm->sektor_usaha ?? $faker->randomElement($kategoriProduk),
                    'jumlah_produk' => rand(3, 10),
                    'status' => 'publik',
                    'published_at' => now(),
                ]);
            }
        }
        
        // Update Produk Certifications
        $produks = Produk::all();
        foreach($produks as $produk) {
            if(rand(1, 100) > 70) { // 30% of products get certification
                $produk->update([
                    'no_halal' => 'ID' . $faker->randomNumber(8),
                    'no_pirt' => 'P-IRT' . $faker->randomNumber(8)
                ]);
            }
        }
        
        // Attach UMKM to Pelatihans
        $pelatihans = Pelatihan::all();
        foreach($pelatihans as $pelatihan) {
            $randomUmkms = Umkm::inRandomOrder()->take(rand(3, 8))->pluck('id');
            $pelatihan->umkms()->syncWithoutDetaching($randomUmkms);
        }
    }
}
