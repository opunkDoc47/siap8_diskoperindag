<?php

namespace Database\Factories;

use App\Models\Siap_Umkm;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Siap_Umkm>
 */
class Siap_UmkmFactory extends Factory
{
    /**
     * Nama model yang dibuat oleh factory ini.
     *
     * @var class-string<\App\Models\Siap_Umkm>
     */
    protected $model = Siap_Umkm::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_usaha' => fake()->company(),
            'nama_pemilik' => fake()->name(),
            'no_hp' => '08' . fake()->numerify('##########'),
            'alamat' => fake()->address(),
            'kecamatan' => fake()->randomElement(['Pemenang', 'Tanjung', 'Gangga', 'Kayangan', 'Bayan']),
            'sektor_usaha' => fake()->randomElement(['Kuliner', 'Kerajinan', 'Tenun', 'Perikanan', 'Pertanian', 'Peternakan', 'Mutiara', 'Pariwisata', 'Lainnya']),
            'foto' => 'umkm/placeholder.jpg',
            'status_verifikasi' => 'belum diverifikasi',
        ];
    }
}
