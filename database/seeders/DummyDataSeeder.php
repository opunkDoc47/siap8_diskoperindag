<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Umkm;
use App\Models\Mitra;
use App\Models\Event;
use App\Models\Pelatihan;
use App\Models\Produk;
use Faker\Factory as Faker;
use Illuminate\Support\Carbon;

class DummyDataSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('id_ID');
        $kecamatanKLU = ['Tanjung', 'Gangga', 'Kayangan', 'Bayan', 'Pemenang'];
        $kategoriProduk = ['Kuliner', 'Kerajinan', 'Tenun', 'Perikanan', 'Pertanian', 'Mutiara', 'Pariwisata', 'Lainnya'];
        $kategoriMitra = ['Hotel', 'Restoran', 'Retail Modern', 'Marketplace', 'Perbankan', 'BUMN/BUMD', 'Komunitas', 'Perguruan Tinggi'];

        // 1. Buat 8 UMKM KLU
        $umkms = [];
        for ($i = 1; $i <= 8; $i++) {
            $umkms[] = Umkm::create([
                'nama_usaha' => 'UMKM ' . $faker->company,
                'nama_pemilik' => $faker->name,
                'no_hp' => $faker->phoneNumber,
                'alamat' => $faker->address,
                'kecamatan' => $faker->randomElement($kecamatanKLU),
                'sektor_usaha' => $faker->randomElement($kategoriProduk),
                'status_verifikasi' => 'terverifikasi',
                'medsos_facebook' => $faker->boolean(70) ? $faker->userName : null,
                'medsos_instagram' => $faker->boolean(80) ? $faker->userName : null,
                'foto' => 'https://ui-avatars.com/api/?name=UMKM&background=random',
            ]);
        }

        // 2. Buat 10 Mitra
        for ($i = 1; $i <= 10; $i++) {
            Mitra::create([
                'nama_mitra' => $faker->company,
                'kategori' => $faker->randomElement($kategoriMitra),
                'deskripsi' => $faker->sentence,
                'kontak' => $faker->phoneNumber,
                'status' => true,
                'logo' => 'https://ui-avatars.com/api/?name=Mitra&background=random',
            ]);
        }

        // 3. Buat 5 Event
        for ($i = 1; $i <= 5; $i++) {
            Event::create([
                'name' => 'Event ' . $faker->words(3, true),
                'category' => $faker->randomElement(['Lokal', 'Nasional', 'Internasional']),
                'location' => $faker->randomElement($kecamatanKLU),
                'start_date' => Carbon::now()->addDays(rand(1, 30)),
                'end_date' => Carbon::now()->addDays(rand(31, 35)),
                'tenant_quota' => rand(10, 50),
                'status' => $faker->randomElement(['Pendaftaran Dibuka', 'Berjalan', 'Selesai']),
            ]);
        }

        // 4. Buat 4 Pelatihan
        for ($i = 1; $i <= 4; $i++) {
            Pelatihan::create([
                'judul' => 'Pelatihan ' . $faker->words(3, true),
                'tanggal_pelaksanaan' => Carbon::now()->addDays(rand(1, 30)),
                'lokasi' => $faker->randomElement($kecamatanKLU),
                'kuota' => rand(20, 100),
                'status' => $faker->randomElement(['akan datang', 'berlangsung', 'selesai']),
                'deskripsi' => $faker->paragraph,
            ]);
        }

        // 5. Buat Produk untuk tiap UMKM (5 - 12 produk)
        foreach ($umkms as $umkm) {
            $jmlProduk = rand(5, 12);
            for ($j = 1; $j <= $jmlProduk; $j++) {
                Produk::create([
                    'umkm_id' => $umkm->id,
                    'nama_produk' => 'Produk ' . $faker->words(2, true),
                    'deskripsi' => $faker->sentence,
                    'harga' => $faker->numberBetween(10000, 500000),
                    'is_unggulan' => $faker->boolean(20), // 20% kemungkinan jadi unggulan
                    'kategori' => $faker->randomElement($kategoriProduk),
                    'foto' => 'https://ui-avatars.com/api/?name=Produk&background=random',
                ]);
            }
        }
    }
}
