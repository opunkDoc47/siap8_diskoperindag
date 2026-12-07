<?php

namespace Tests\Feature;

use App\Models\Siap_AkunUmkm as AkunUmkm;
use App\Models\Siap_Produk as Produk;
use App\Models\Siap_Umkm as Umkm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UmkmAuthTest extends TestCase
{
    use RefreshDatabase;


    private function daftarData(array $overrides = []): array
    {
        return array_merge([
            'nama_usaha' => 'Kopi Gaharu Lombok',
            'nama_pemilik' => 'Budi Santoso',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Raya Tanjung No. 1',
            'kecamatan' => 'Tanjung',
            'sektor_usaha' => 'Kuliner',
            'email' => 'budi.kopi@example.com',
            'username' => 'budi.kopi',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ], $overrides);
    }

    public function test_umkm_can_register_with_email_and_auto_login_to_dashboard(): void
    {
        Storage::fake('public');

        $response = $this->post(route('registrasi.store'), $this->daftarData() + [
            'foto' => UploadedFile::fake()->image('usaha.jpg'),
        ]);

        $response->assertRedirect(route('umkm.dashboard'));

        $umkm = Umkm::where('nama_usaha', 'Kopi Gaharu Lombok')->first();
        $this->assertNotNull($umkm);

        $akun = AkunUmkm::where('umkm_id', $umkm->id)->first();
        $this->assertNotNull($akun);
        $this->assertEquals('budi.kopi@example.com', $akun->email);
        $this->assertTrue(Hash::check('rahasia123', $akun->password));

        // Setelah mendaftar langsung login dan melihat peringatan akun belum terverifikasi
        $this->get(route('umkm.dashboard'))
            ->assertOk()
            ->assertSee('Kopi Gaharu Lombok')
            ->assertSee('Akun UMKM Belum Terverifikasi')
            ->assertSee('Akses Terbatas');
    }

    public function test_unverified_umkm_can_login_and_sees_warning_banner(): void
    {
        $umkm = Umkm::factory()->create(['status_verifikasi' => 'belum diverifikasi']);
        AkunUmkm::create([
            'umkm_id' => $umkm->id,
            'email' => 'belum.verif@example.com',
            'username' => 'belum.verif@example.com',
            'password' => Hash::make('rahasia123'),
        ]);

        // Login dengan email dan password berhasil
        $this->post(route('umkm.login.post'), [
            'email' => 'belum.verif@example.com',
            'password' => 'rahasia123',
        ])->assertRedirect(route('umkm.dashboard'));

        // Dashboard dapat diakses dengan peringatan status belum terverifikasi
        $this->get(route('umkm.dashboard'))
            ->assertOk()
            ->assertSee($umkm->nama_usaha)
            ->assertSee('Akun UMKM Belum Terverifikasi');
    }

    public function test_umkm_can_login_with_email_and_access_dashboard(): void
    {
        $umkm = Umkm::factory()->create(['status_verifikasi' => 'terverifikasi']);
        AkunUmkm::create([
            'umkm_id' => $umkm->id,
            'email' => 'juni@example.com',
            'username' => 'juni@example.com',
            'password' => Hash::make('rahasia123'),
        ]);

        // Belum login -> dialihkan ke halaman login
        $this->get(route('umkm.dashboard'))->assertRedirect(route('umkm.login'));

        // Login salah
        $this->post(route('umkm.login.post'), [
            'email' => 'juni@example.com',
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        // Login benar
        $this->post(route('umkm.login.post'), [
            'email' => 'juni@example.com',
            'password' => 'rahasia123',
        ])->assertRedirect(route('umkm.dashboard'));

        $this->get(route('umkm.dashboard'))
            ->assertOk()
            ->assertSee($umkm->nama_usaha)
            ->assertSee('Terverifikasi')
            ->assertDontSee('Akun UMKM Belum Terverifikasi');
    }

    public function test_umkm_can_add_product_and_appears_in_marketplace(): void
    {
        Storage::fake('public');

        $umkm = Umkm::factory()->create(['status_verifikasi' => 'terverifikasi']);
        $otherUmkm = Umkm::factory()->create();
        AkunUmkm::create([
            'umkm_id' => $umkm->id,
            'email' => 'juni@example.com',
            'username' => 'juni@example.com',
            'password' => Hash::make('rahasia123'),
        ]);

        $this->withSession(['umkm_id' => $umkm->id]);

        $response = $this->post(route('umkm.produk.store'), [
            'umkm_id' => $otherUmkm->id, // coba pakai UMKM lain, harus dipaksa milik UMKM yang login
            'nama_produk' => 'Kopi Gaharu 250gr',
            'kategori' => 'Kuliner',
            'harga' => 50000,
            'deskripsi' => 'Kopi bubuk asli Lombok.',
            'foto' => UploadedFile::fake()->image('kopi.jpg'),
        ]);

        $produk = Produk::where('nama_produk', 'Kopi Gaharu 250gr')->first();
        $this->assertNotNull($produk);
        $this->assertEquals($umkm->id, $produk->umkm_id);
        $this->assertEquals('belum diverifikasi', $produk->status_verifikasi);

        // Sebelum diverifikasi, produk belum tampil di marketplace publik
        $this->get(route('marketplace.index'))
            ->assertDontSee('Kopi Gaharu 250gr');

        // Setelah diverifikasi oleh admin, produk tampil di marketplace
        $produk->update(['status_verifikasi' => 'terverifikasi']);

        $this->get(route('marketplace.index'))
            ->assertSee('Kopi Gaharu 250gr')
            ->assertSee($umkm->no_hp)
            ->assertSee('WA');

        // Hapus produk
        $this->delete(route('umkm.produk.destroy', $produk->id))->assertRedirect();
        $this->assertDatabaseMissing('produks', ['id' => $produk->id]);
    }

    public function test_product_view_count_increments_and_wa_number_is_shown(): void
    {
        $umkm = Umkm::factory()->create([
            'no_hp' => '081234567890',
            'medsos_instagram' => 'kopi.gaharu',
            'medsos_facebook' => 'kopigaharu.lombok',
            'website' => 'https://kopigaharu.example',
            'alamat' => 'Jl. Raya Tanjung No. 1',
        ]);
        $produk = Produk::create([
            'umkm_id' => $umkm->id,
            'nama_produk' => 'Kopi Gaharu 250gr',
            'deskripsi' => 'Kopi bubuk asli Lombok.',
            'harga' => 50000,
            'foto' => 'produk/kopi.jpg',
            'kategori' => 'Kuliner',
            'status_verifikasi' => 'terverifikasi',
            'views' => 0,
        ]);

        // Buka halaman produk dua kali -> views bertambah
        $this->get(route('marketplace.show', $produk))->assertOk()->assertSee('1 kali dilihat');
        $this->get(route('marketplace.show', $produk))->assertOk()->assertSee('2 kali dilihat');

        $this->assertDatabaseHas('produks', ['id' => $produk->id, 'views' => 2]);

        // Nomor HP/WA dan seluruh kontak penjual tampil di halaman produk
        $this->get(route('marketplace.show', $produk))
            ->assertOk()
            ->assertSee('Pesan via WhatsApp')
            ->assertSee('Kontak Penjual')
            ->assertSee('081234567890')
            ->assertSee('kopi.gaharu')
            ->assertSee('kopigaharu.lombok')
            ->assertSee('https://kopigaharu.example')
            ->assertSee('Jl. Raya Tanjung No. 1');
    }

    public function test_marketplace_visitors_are_counted_once_per_session(): void
    {
        $this->assertDatabaseCount('pengunjung', 0);

        // Kunjungan pertama ke marketplace dicatat sebagai 1 pengunjung
        $this->get(route('marketplace.index'))->assertOk();
        $this->assertDatabaseCount('pengunjung', 1);

        // Halaman lain pada sesi yang sama tidak menambah pengunjung baru
        $this->get(route('registrasi.create'))->assertOk();
        $this->assertDatabaseCount('pengunjung', 1);

        // Simulasikan pengunjung baru dengan sesi baru (id baru + data dibersihkan)
        $session = $this->app['session'];
        $session->setId('sesi-pengunjung-baru-' . \Illuminate\Support\Str::random(10));
        $session->flush();
        $this->get(route('marketplace.index'))->assertOk();
        $this->assertDatabaseCount('pengunjung', 2);
    }

    public function test_umkm_cannot_delete_other_umkm_product(): void
    {
        $umkm = Umkm::factory()->create();
        $other = Umkm::factory()->create();
        AkunUmkm::create([
            'umkm_id' => $umkm->id,
            'username' => 'juni',
            'password' => Hash::make('rahasia123'),
        ]);

        $produkLain = Produk::create([
            'umkm_id' => $other->id,
            'nama_produk' => 'Produk UMKM Lain',
            'deskripsi' => null,
            'harga' => 10000,
            'foto' => 'produk/x.jpg',
            'kategori' => 'Lainnya',
        ]);

        $this->withSession(['umkm_id' => $umkm->id])
            ->delete(route('umkm.produk.destroy', $produkLain->id))
            ->assertForbidden();

        $this->assertDatabaseHas('produks', ['id' => $produkLain->id]);
    }
}
