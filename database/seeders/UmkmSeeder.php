<?php

namespace Database\Seeders;

use App\Models\Umkm;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UmkmSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $umkms = [
            [
                'nama_usaha' => 'Warung Kopi Rinjani',
                'nama_pemilik' => 'Budi Santoso',
                'no_hp' => '081234567801',
                'alamat' => 'Jl. Raya Tanjung No. 12, Tanjung',
                'kecamatan' => 'Tanjung',
                'sektor_usaha' => 'Kuliner',
                'foto' => 'umkm/placeholder.svg',
                'status_verifikasi' => 'terverifikasi',
            ],
            [
                'nama_usaha' => 'Tenun Sari Asih',
                'nama_pemilik' => 'Ni Made Sari',
                'no_hp' => '081234567802',
                'alamat' => 'Desa Karang Bajo, Bayan',
                'kecamatan' => 'Bayan',
                'sektor_usaha' => 'Tenun',
                'foto' => 'umkm/placeholder.svg',
                'status_verifikasi' => 'terverifikasi',
            ],
            [
                'nama_usaha' => 'Abon Ikan Gili Mas',
                'nama_pemilik' => 'Ahmad Fauzi',
                'no_hp' => '081234567803',
                'alamat' => 'Gili Mas, Pemenang',
                'kecamatan' => 'Pemenang',
                'sektor_usaha' => 'Perikanan',
                'foto' => 'umkm/placeholder.svg',
                'status_verifikasi' => 'terverifikasi',
            ],
            [
                'nama_usaha' => 'Kripik Pisang Gangga',
                'nama_pemilik' => 'Siti Aminah',
                'no_hp' => '081234567804',
                'alamat' => 'Jl. Pendidikan No. 3, Gangga',
                'kecamatan' => 'Gangga',
                'sektor_usaha' => 'Kuliner',
                'foto' => 'umkm/placeholder.svg',
                'status_verifikasi' => 'belum diverifikasi',
            ],
            [
                'nama_usaha' => 'Anyaman Bambu Kayangan',
                'nama_pemilik' => 'Ketut Wirya',
                'no_hp' => '081234567805',
                'alamat' => 'Desa Anyar, Kayangan',
                'kecamatan' => 'Kayangan',
                'sektor_usaha' => 'Kerajinan',
                'foto' => 'umkm/placeholder.svg',
                'status_verifikasi' => 'terverifikasi',
            ],
            [
                'nama_usaha' => 'Mutu Manikam Mutiara',
                'nama_pemilik' => 'Lalu Firmansyah',
                'no_hp' => '081234567806',
                'alamat' => 'Jl. Pelabuhan Bangsal, Pemenang',
                'kecamatan' => 'Pemenang',
                'sektor_usaha' => 'Mutiara',
                'foto' => 'umkm/placeholder.svg',
                'status_verifikasi' => 'belum diverifikasi',
            ],
            [
                'nama_usaha' => 'Kopi Bayan Organik',
                'nama_pemilik' => 'Husni Mubarak',
                'no_hp' => '081234567807',
                'alamat' => 'Lereng Rinjani, Bayan',
                'kecamatan' => 'Bayan',
                'sektor_usaha' => 'Pertanian',
                'foto' => 'umkm/placeholder.svg',
                'status_verifikasi' => 'terverifikasi',
            ],
            [
                'nama_usaha' => 'Tenun Goyang Baleq',
                'nama_pemilik' => 'Baiq Sri Wahyuni',
                'no_hp' => '081234567808',
                'alamat' => 'Desa Santong, Kayangan',
                'kecamatan' => 'Kayangan',
                'sektor_usaha' => 'Tenun',
                'foto' => 'umkm/placeholder.svg',
                'status_verifikasi' => 'terverifikasi',
            ],
            [
                'nama_usaha' => 'Homestay Bale Purnama',
                'nama_pemilik' => 'Gede Saputra',
                'no_hp' => '081234567809',
                'alamat' => 'Pantai Sira, Tanjung',
                'kecamatan' => 'Tanjung',
                'sektor_usaha' => 'Pariwisata',
                'foto' => 'umkm/placeholder.svg',
                'status_verifikasi' => 'belum diverifikasi',
            ],
            [
                'nama_usaha' => 'Dodol Nangka Lombok',
                'nama_pemilik' => 'Nurhayati',
                'no_hp' => '081234567810',
                'alamat' => 'Dusun Rempek, Gangga',
                'kecamatan' => 'Gangga',
                'sektor_usaha' => 'Kuliner',
                'foto' => 'umkm/placeholder.svg',
                'status_verifikasi' => 'terverifikasi',
            ],
            [
                'nama_usaha' => 'Gerabah & Keramik Bayan',
                'nama_pemilik' => 'I Wayan Supar',
                'no_hp' => '081234567811',
                'alamat' => 'Desa Loloan, Bayan',
                'kecamatan' => 'Bayan',
                'sektor_usaha' => 'Kerajinan',
                'foto' => 'umkm/placeholder.svg',
                'status_verifikasi' => 'terverifikasi',
            ],
            [
                'nama_usaha' => 'Rumput Laut Gili Tramena',
                'nama_pemilik' => 'Zulkifli',
                'no_hp' => '081234567812',
                'alamat' => 'Gili Tramena, Pemenang',
                'kecamatan' => 'Pemenang',
                'sektor_usaha' => 'Perikanan',
                'foto' => 'umkm/placeholder.svg',
                'status_verifikasi' => 'terverifikasi',
            ],
        ];

        foreach ($umkms as $umkm) {
            // firstOrCreate: tidak menimpa data yang sudah ada agar aman dijalankan ulang
            Umkm::firstOrCreate(['nama_usaha' => $umkm['nama_usaha']], $umkm);
        }
    }
}
