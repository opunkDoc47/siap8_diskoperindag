<?php

namespace Tests\Feature;

use App\Models\Siap_Pengunjung as Pengunjung;
use App\Models\Siap_Umkm as Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UmkmAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_pending_umkm_notification_on_index(): void
    {
        $admin = User::factory()->create();
        Umkm::factory()->create(['nama_usaha' => 'Kopi Menunggu', 'status_verifikasi' => 'belum diverifikasi']);
        Umkm::factory()->create(['nama_usaha' => 'Kopi Terverif', 'status_verifikasi' => 'terverifikasi']);

        $response = $this->actingAs($admin)->get(route('umkm.index'));

        $response->assertOk()
            ->assertSee('Kopi Menunggu')
            ->assertSee('1 UMKM menunggu verifikasi');
    }

    public function test_admin_dashboard_shows_total_marketplace_visitors(): void
    {
        $admin = User::factory()->create();
        foreach (['sesi-a', 'sesi-b', 'sesi-c'] as $i => $sesi) {
            Pengunjung::create(['session_id' => $sesi, 'ip_address' => '127.0.0.1']);
        }

        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Total Pengunjung Website')
            ->assertSee('3');
    }

    public function test_admin_can_verify_pending_umkm(): void
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['status_verifikasi' => 'belum diverifikasi']);

        $this->actingAs($admin)->post(route('umkm.verifikasi', $umkm->id))
            ->assertRedirect();

        $this->assertDatabaseHas('umkms', ['id' => $umkm->id, 'status_verifikasi' => 'terverifikasi']);
    }

    public function test_admin_can_export_umkm_list_as_csv_excel(): void
    {
        $admin = User::factory()->create();
        Umkm::factory()->create(['nama_usaha' => 'UD Tenun Bayan', 'kecamatan' => 'Bayan', 'status_verifikasi' => 'terverifikasi']);
        Umkm::factory()->create(['nama_usaha' => 'Madu Super Tanjung', 'kecamatan' => 'Tanjung', 'status_verifikasi' => 'belum diverifikasi']);

        $response = $this->actingAs($admin)->get(route('umkm.export', ['format' => 'excel']));

        $response->assertOk();
        $this->assertStringStartsWith('text/csv', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment; filename="data-pendaftaran-umkm-belum-verifikasi-klu-', $response->headers->get('Content-Disposition'));
    }

    public function test_admin_can_export_umkm_list_as_print_view(): void
    {
        $admin = User::factory()->create();
        Umkm::factory()->create(['nama_usaha' => 'Madu Super Tanjung', 'kecamatan' => 'Tanjung', 'status_verifikasi' => 'belum diverifikasi']);
        Umkm::factory()->create(['nama_usaha' => 'UD Tenun Bayan', 'kecamatan' => 'Bayan', 'status_verifikasi' => 'terverifikasi']);

        $response = $this->actingAs($admin)->get(route('umkm.export', ['format' => 'print']));

        $response->assertOk()
            ->assertSee('Belum Diverifikasi')
            ->assertSee('Madu Super Tanjung')
            ->assertDontSee('UD Tenun Bayan')
            ->assertSee('Cetak / Simpan PDF');
    }

    public function test_admin_can_filter_umkm_index_by_status(): void
    {
        $admin = User::factory()->create();
        Umkm::factory()->create(['nama_usaha' => 'Toko Lolos Verif', 'status_verifikasi' => 'terverifikasi']);
        Umkm::factory()->create(['nama_usaha' => 'Toko Masih Nunggu', 'status_verifikasi' => 'belum diverifikasi']);

        $response = $this->actingAs($admin)->get(route('umkm.index', ['status' => 'terverifikasi']));

        $response->assertOk()
            ->assertSee('Toko Lolos Verif')
            ->assertDontSee('Toko Masih Nunggu');
    }

    public function test_admin_can_view_products_table_of_specific_umkm(): void
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['nama_usaha' => 'Kopi Sasak Asli', 'kecamatan' => 'Bayan']);
        \App\Models\Siap_Produk::create([
            'umkm_id' => $umkm->id,
            'nama_produk' => 'Kopi Arabika Bayan 250g',
            'kategori' => 'Kuliner',
            'harga' => 45000,
            'foto' => 'produk/kopi.jpg',
            'is_unggulan' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.umkm.produk.index', $umkm->id));

        $response->assertOk()
            ->assertSee('Kopi Sasak Asli')
            ->assertSee('Kopi Arabika Bayan 250g')
            ->assertSee('45.000')
            ->assertSee('Kuliner')
            ->assertSee('Daftar Tabel Produk');
    }

    public function test_admin_can_toggle_product_verification(): void
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['nama_usaha' => 'Kain Songket Lombok']);
        $produk = \App\Models\Siap_Produk::create([
            'umkm_id' => $umkm->id,
            'nama_produk' => 'Songket Tenun Motif Rinjani',
            'kategori' => 'Tenun',
            'harga' => 350000,
            'foto' => 'produk/songket.jpg',
            'status_verifikasi' => 'belum diverifikasi',
        ]);

        $this->actingAs($admin)->post(route('produk.verifikasi', $produk->id))
            ->assertRedirect();

        $produk->refresh();
        $this->assertEquals('terverifikasi', $produk->status_verifikasi);
    }

    public function test_unverified_product_is_hidden_from_marketplace(): void
    {
        $umkm = Umkm::factory()->create(['nama_usaha' => 'Pengrajin Rotan']);
        $unverified = \App\Models\Siap_Produk::create([
            'umkm_id' => $umkm->id,
            'nama_produk' => 'Kursi Rotan Alami Super',
            'kategori' => 'Kerajinan',
            'harga' => 250000,
            'foto' => 'produk/rotan.jpg',
            'status_verifikasi' => 'belum diverifikasi',
        ]);
        $verified = \App\Models\Siap_Produk::create([
            'umkm_id' => $umkm->id,
            'nama_produk' => 'Tas Anyaman Bambu',
            'kategori' => 'Kerajinan',
            'harga' => 85000,
            'foto' => 'produk/bambu.jpg',
            'status_verifikasi' => 'terverifikasi',
        ]);

        // Marketplace Catalog
        $response = $this->get(route('marketplace.index'));
        $response->assertOk()
            ->assertSee('Tas Anyaman Bambu')
            ->assertDontSee('Kursi Rotan Alami Super');

        // Storefront
        $tokoResponse = $this->get(route('marketplace.toko', [$umkm->id, $umkm->slug]));
        $tokoResponse->assertOk()
            ->assertSee('Tas Anyaman Bambu')
            ->assertDontSee('Kursi Rotan Alami Super');

        // Public Product Detail Access -> 404 for unverified
        $showResponse = $this->get(route('marketplace.show', [$unverified->id, $unverified->slug]));
        $showResponse->assertStatus(404);
    }

    public function test_admin_can_export_unverified_products_to_csv_grouped_by_umkm(): void
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create([
            'nama_usaha' => 'Tenun Bayan Lestari',
            'nama_pemilik' => 'Inaq Aminah',
            'no_hp' => '081999888777',
            'kecamatan' => 'Bayan'
        ]);

        $unverified = \App\Models\Siap_Produk::create([
            'umkm_id' => $umkm->id,
            'nama_produk' => 'Sarung Tenun Adat Bayan',
            'kategori' => 'Tenun',
            'harga' => 450000,
            'foto' => 'produk/sarung.jpg',
            'status_verifikasi' => 'belum diverifikasi',
        ]);

        $response = $this->actingAs($admin)->get(route('produk.export', [
            'status' => 'menunggu',
            'format' => 'excel'
        ]));

        $response->assertOk();
        $this->assertTrue($response->headers->contains('content-type', 'text/csv; charset=UTF-8'));

        $content = $response->streamedContent();
        $this->assertStringContainsString('Tenun Bayan Lestari', $content);
        $this->assertStringContainsString('Sarung Tenun Adat Bayan', $content);
        $this->assertStringContainsString('Inaq Aminah', $content);
        $this->assertStringContainsString('450000', $content);
        $this->assertStringContainsString('Menunggu Verifikasi', $content);
    }

    public function test_admin_can_view_printable_unverified_products_report_grouped_by_umkm(): void
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create([
            'nama_usaha' => 'Mutiara Lombok Indah',
            'nama_pemilik' => 'Lalu Rusdi',
            'kecamatan' => 'Pemenang'
        ]);

        $unverified = \App\Models\Siap_Produk::create([
            'umkm_id' => $umkm->id,
            'nama_produk' => 'Gelang Mutiara Air Laut Grade A',
            'kategori' => 'Mutiara',
            'harga' => 1250000,
            'foto' => 'produk/mutiara.jpg',
            'status_verifikasi' => 'belum diverifikasi',
        ]);

        $response = $this->actingAs($admin)->get(route('produk.export', [
            'status' => 'menunggu',
            'format' => 'print'
        ]));

        $response->assertOk()
            ->assertSee('Daftar Pengajuan Produk UMKM (Menunggu Verifikasi)')
            ->assertSee('Mutiara Lombok Indah')
            ->assertSee('Gelang Mutiara Air Laut Grade A')
            ->assertSee('Lalu Rusdi')
            ->assertSee('Pemenang')
            ->assertSee('1.250.000');
    }

    public function test_admin_can_access_unverified_product_export_from_umkm_index(): void
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['nama_usaha' => 'Gula Aren Gangga']);
        \App\Models\Siap_Produk::create([
            'umkm_id' => $umkm->id,
            'nama_produk' => 'Gula Semut Aren Organik',
            'kategori' => 'Kuliner',
            'harga' => 35000,
            'foto' => 'produk/aren.jpg',
            'status_verifikasi' => 'belum diverifikasi',
        ]);

        $response = $this->actingAs($admin)->get(route('umkm.index'));

        $response->assertOk()
            ->assertSee('Export Produk Belum Verifikasi')
            ->assertSee(route('produk.export', ['status' => 'menunggu', 'format' => 'excel']))
            ->assertSee(route('produk.export', ['status' => 'menunggu', 'format' => 'print']));
    }

    public function test_admin_verifying_umkm_sends_notification_email(): void
    {
        \Illuminate\Support\Facades\Mail::fake();

        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['status_verifikasi' => 'belum diverifikasi']);
        \App\Models\Siap_AkunUmkm::create([
            'umkm_id' => $umkm->id,
            'email' => 'pelaku.umkm@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
        ]);

        $this->actingAs($admin)
            ->post(route('umkm.verifikasi', $umkm->id))
            ->assertRedirect();

        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\Siap_UmkmTerverifikasiMail::class, function ($mail) use ($umkm) {
            return $mail->hasTo('pelaku.umkm@example.com') && $mail->umkm->id === $umkm->id;
        });
    }

    public function test_admin_verifying_product_sends_notification_email(): void
    {
        \Illuminate\Support\Facades\Mail::fake();

        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['status_verifikasi' => 'terverifikasi']);
        \App\Models\Siap_AkunUmkm::create([
            'umkm_id' => $umkm->id,
            'email' => 'pelaku.umkm@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
        ]);

        $produk = \App\Models\Siap_Produk::create([
            'umkm_id' => $umkm->id,
            'nama_produk' => 'Madu Trigona Lombok',
            'kategori' => 'Kuliner',
            'harga' => 150000,
            'foto' => 'produk/madu.jpg',
            'status_verifikasi' => 'belum diverifikasi',
        ]);

        $this->actingAs($admin)
            ->post(route('produk.verifikasi', $produk->id))
            ->assertRedirect();

        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\Siap_ProdukTerverifikasiMail::class, function ($mail) use ($produk) {
            return $mail->hasTo('pelaku.umkm@example.com') && $mail->produk->id === $produk->id;
        });
    }
}
