<?php

namespace Tests\Feature;

use App\Models\Siap_AkunUmkm as AkunUmkm;
use App\Models\Siap_Event as Event;
use App\Models\Siap_Pelatihan as Pelatihan;
use App\Models\Siap_Produk as Produk;
use App\Models\Siap_Umkm as Umkm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UmkmDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function createUmkmUser(): array
    {
        $umkm = Umkm::factory()->create([
            'nama_usaha' => 'UD Lancar Jaya KLU',
            'nama_pemilik' => 'Nyoman Arya',
            'status_verifikasi' => 'terverifikasi',
            'kecamatan' => 'Tanjung',
            'sektor_usaha' => 'Pertanian',
        ]);

        $akun = AkunUmkm::create([
            'umkm_id' => $umkm->id,
            'email' => 'nyoman@example.com',
            'username' => 'nyoman',
            'password' => Hash::make('password123'),
        ]);

        return [$umkm, $akun];
    }

    public function test_umkm_can_view_overview_dashboard(): void
    {
        [$umkm] = $this->createUmkmUser();

        // Create sample product
        Produk::create([
            'umkm_id' => $umkm->id,
            'nama_produk' => 'Kopi Robusta Senaru',
            'harga' => 45000,
            'kategori' => 'Kuliner',
            'foto' => 'produk/kopi.jpg',
            'views' => 120,
        ]);

        // Create sample event
        $event = Event::create([
            'name' => 'Bazar UMKM KLU 2026',
            'category' => 'Lokal',
            'location' => 'Alun-alun Tanjung',
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(7)->toDateString(),
            'tenant_quota' => 30,
            'tenant_registered' => 5,
            'status' => 'Pendaftaran Dibuka',
        ]);

        // Create sample pelatihan
        $pelatihan = Pelatihan::create([
            'judul' => 'Workshop Digital Marketing & Foto Produk',
            'deskripsi' => 'Pelatihan cara memasarkan produk UMKM secara online.',
            'tanggal_pelaksanaan' => now()->addDays(10),
            'lokasi' => 'Aula Diskoperindag KLU',
            'kuota' => 25,
            'status' => 'akan datang',
        ]);

        $response = $this->withSession(['umkm_id' => $umkm->id])
            ->get(route('umkm.dashboard'));

        $response->assertOk()
            ->assertSee('UD Lancar Jaya KLU')
            ->assertSee('Nyoman Arya')
            ->assertSee('Kopi Robusta Senaru')
            ->assertSee('Bazar UMKM KLU 2026')
            ->assertSee('Workshop Digital Marketing & Foto Produk');
    }

    public function test_umkm_can_update_profile(): void
    {
        Storage::fake('public');
        [$umkm] = $this->createUmkmUser();

        $response = $this->withSession(['umkm_id' => $umkm->id])
            ->put(route('umkm.profil.update'), [
                'nama_usaha' => 'UD Lancar Jaya Mandiri',
                'nama_pemilik' => 'Nyoman Arya Pratama',
                'no_hp' => '081987654321',
                'alamat' => 'Jl. Pariwisata Senaru No. 45',
                'kecamatan' => 'Bayan',
                'sektor_usaha' => 'Kuliner',
                'medsos_instagram' => '@lancarjaya.klu',
                'foto' => UploadedFile::fake()->image('logo.png'),
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('umkms', [
            'id' => $umkm->id,
            'nama_usaha' => 'UD Lancar Jaya Mandiri',
            'nama_pemilik' => 'Nyoman Arya Pratama',
            'no_hp' => '081987654321',
            'kecamatan' => 'Bayan',
            'sektor_usaha' => 'Kuliner',
            'medsos_instagram' => '@lancarjaya.klu',
        ]);
    }

    public function test_umkm_can_manage_products(): void
    {
        Storage::fake('public');
        [$umkm] = $this->createUmkmUser();

        // 1. Index produk
        $this->withSession(['umkm_id' => $umkm->id])
            ->get(route('umkm.produk.index'))
            ->assertOk()
            ->assertSee('Pengelolaan Produk');

        // 2. Create product view
        $this->withSession(['umkm_id' => $umkm->id])
            ->get(route('umkm.produk.create'))
            ->assertOk()
            ->assertSee('Tambah Produk Baru');

        // 3. Store product
        $storeResponse = $this->withSession(['umkm_id' => $umkm->id])
            ->post(route('umkm.produk.store'), [
                'nama_produk' => 'Madu Hutan Asli Lombok',
                'kategori' => 'Kuliner',
                'harga' => 120000,
                'deskripsi' => 'Madu murni dari hutan Gunung Rinjani.',
                'foto' => UploadedFile::fake()->image('madu.jpg'),
                'no_halal' => 'ID521100012345',
            ]);

        $storeResponse->assertRedirect();
        $produk = Produk::where('nama_produk', 'Madu Hutan Asli Lombok')->first();
        $this->assertNotNull($produk);
        $this->assertEquals($umkm->id, $produk->umkm_id);

        // 4. Edit product view
        $this->withSession(['umkm_id' => $umkm->id])
            ->get(route('umkm.produk.edit', $produk->id))
            ->assertOk()
            ->assertSee('Madu Hutan Asli Lombok');

        // 5. Update product
        $updateResponse = $this->withSession(['umkm_id' => $umkm->id])
            ->put(route('umkm.produk.update', $produk->id), [
                'nama_produk' => 'Madu Hutan Asli Lombok 500ml',
                'kategori' => 'Kuliner',
                'harga' => 135000,
                'deskripsi' => 'Kemasan botol kaca 500ml.',
            ]);

        $updateResponse->assertRedirect(route('umkm.produk.index'));
        $this->assertDatabaseHas('produks', [
            'id' => $produk->id,
            'nama_produk' => 'Madu Hutan Asli Lombok 500ml',
            'harga' => 135000,
        ]);

        // 6. Delete product
        $this->withSession(['umkm_id' => $umkm->id])
            ->delete(route('umkm.produk.destroy', $produk->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('produks', ['id' => $produk->id]);
    }

    public function test_umkm_can_view_and_register_for_event(): void
    {
        [$umkm] = $this->createUmkmUser();

        $event = Event::create([
            'name' => 'Lombok Utara Expo 2026',
            'category' => 'Nasional',
            'location' => 'Pusat Kebudayaan Tanjung',
            'start_date' => now()->addDays(15)->toDateString(),
            'end_date' => now()->addDays(20)->toDateString(),
            'tenant_quota' => 20,
            'tenant_registered' => 0,
            'status' => 'Pendaftaran Dibuka',
        ]);

        // View events index
        $this->withSession(['umkm_id' => $umkm->id])
            ->get(route('umkm.events.index'))
            ->assertOk()
            ->assertSee('Lombok Utara Expo 2026')
            ->assertSee('Daftar Stand / Ikut Serta');

        // Register for event (status starts as menunggu_verifikasi)
        $regResponse = $this->withSession(['umkm_id' => $umkm->id])
            ->post(route('umkm.events.daftar', $event->id));

        $regResponse->assertRedirect();
        $this->assertDatabaseHas('event_umkm', [
            'event_id' => $event->id,
            'umkm_id' => $umkm->id,
            'status' => 'menunggu_verifikasi',
        ]);

        // Belum bisa cetak formulir saat masih menunggu verifikasi
        $this->withSession(['umkm_id' => $umkm->id])
            ->get(route('umkm.events.formulir', $event->id))
            ->assertRedirect(route('umkm.events.index'))
            ->assertSessionHas('error');

        // Admin verifikasi pendaftar menjadi calon peserta
        $admin = \App\Models\User::factory()->create();
        \Illuminate\Support\Facades\Mail::fake();

        $this->actingAs($admin)
            ->post(route('events.peserta.verifikasi', [$event->id, $umkm->id]))
            ->assertRedirect();

        $this->assertDatabaseHas('event_umkm', [
            'event_id' => $event->id,
            'umkm_id' => $umkm->id,
            'status' => 'calon_peserta',
        ]);
        $this->assertEquals(1, $event->fresh()->tenant_registered);

        // Email calon peserta terverifikasi terkirim
        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\Siap_EventPesertaTerverifikasiMail::class, function ($mail) use ($event, $umkm) {
            return $mail->hasTo('nyoman@example.com') && $mail->event->id === $event->id;
        });

        // Sekarang UMKM bisa mencetak Formulir Registrasi Ulang resmi
        $this->withSession(['umkm_id' => $umkm->id])
            ->get(route('umkm.events.formulir', $event->id))
            ->assertOk()
            ->assertSee('FORMULIR REGISTRASI ULANG CALON PESERTA BAZAR')
            ->assertSee($event->name)
            ->assertSee($umkm->nama_usaha)
            ->assertSee('CALON PESERTA TERVERIFIKASI');

        // Cancel registration
        $cancelResponse = $this->withSession(['umkm_id' => $umkm->id])
            ->post(route('umkm.events.batal', $event->id));

        $cancelResponse->assertRedirect();
        $this->assertDatabaseMissing('event_umkm', [
            'event_id' => $event->id,
            'umkm_id' => $umkm->id,
        ]);
        $this->assertEquals(0, $event->fresh()->tenant_registered);
    }

    public function test_umkm_can_view_and_register_for_pelatihan(): void
    {
        [$umkm] = $this->createUmkmUser();

        $pelatihan = Pelatihan::create([
            'judul' => 'Pelatihan Ekspor Komoditas Pertanian',
            'deskripsi' => 'Bimbingan teknis ekspor bagi pelaku UMKM lokal.',
            'tanggal_pelaksanaan' => now()->addDays(12),
            'lokasi' => 'Ruang Rapat Diskoperindag KLU',
            'kuota' => 30,
            'status' => 'akan datang',
        ]);

        // View pelatihan index
        $this->withSession(['umkm_id' => $umkm->id])
            ->get(route('umkm.pelatihan.index'))
            ->assertOk()
            ->assertSee('Pelatihan Ekspor Komoditas Pertanian')
            ->assertSee('Daftar Pelatihan Sekarang');

        // Register for pelatihan (status starts as menunggu_verifikasi)
        $regResponse = $this->withSession(['umkm_id' => $umkm->id])
            ->post(route('umkm.pelatihan.daftar', $pelatihan->id));

        $regResponse->assertRedirect();
        $this->assertDatabaseHas('pelatihan_umkm', [
            'pelatihan_id' => $pelatihan->id,
            'umkm_id' => $umkm->id,
            'status' => 'menunggu_verifikasi',
        ]);

        // Belum bisa cetak formulir saat masih menunggu verifikasi
        $this->withSession(['umkm_id' => $umkm->id])
            ->get(route('umkm.pelatihan.formulir', $pelatihan->id))
            ->assertRedirect(route('umkm.pelatihan.index'))
            ->assertSessionHas('error');

        // Admin verifikasi pendaftar menjadi calon peserta
        $admin = \App\Models\User::factory()->create();
        \Illuminate\Support\Facades\Mail::fake();

        $this->actingAs($admin)
            ->post(route('pelatihan.peserta.verifikasi', [$pelatihan->id, $umkm->id]))
            ->assertRedirect();

        $this->assertDatabaseHas('pelatihan_umkm', [
            'pelatihan_id' => $pelatihan->id,
            'umkm_id' => $umkm->id,
            'status' => 'calon_peserta',
        ]);
        $this->assertEquals(1, $pelatihan->fresh()->jumlah_peserta);

        // Email calon peserta terverifikasi terkirim
        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\Siap_PelatihanPesertaTerverifikasiMail::class, function ($mail) use ($pelatihan, $umkm) {
            return $mail->hasTo('nyoman@example.com') && $mail->pelatihan->id === $pelatihan->id;
        });

        // Sekarang UMKM bisa mencetak Formulir Registrasi Ulang Pelatihan
        $this->withSession(['umkm_id' => $umkm->id])
            ->get(route('umkm.pelatihan.formulir', $pelatihan->id))
            ->assertOk()
            ->assertSee('FORMULIR REGISTRASI ULANG PESERTA PELATIHAN')
            ->assertSee($pelatihan->judul)
            ->assertSee($umkm->nama_usaha)
            ->assertSee('CALON PESERTA TERVERIFIKASI');

        // Cancel pelatihan registration
        $cancelResponse = $this->withSession(['umkm_id' => $umkm->id])
            ->post(route('umkm.pelatihan.batal', $pelatihan->id));

        $cancelResponse->assertRedirect();
        $this->assertDatabaseMissing('pelatihan_umkm', [
            'pelatihan_id' => $pelatihan->id,
            'umkm_id' => $umkm->id,
        ]);
        $this->assertEquals(0, $pelatihan->fresh()->jumlah_peserta);
    }

    public function test_visitor_can_view_storefront_display_toko(): void
    {
        [$umkm] = $this->createUmkmUser();

        Produk::create([
            'umkm_id' => $umkm->id,
            'nama_produk' => 'Kain Tenun Bayan Asli',
            'harga' => 350000,
            'kategori' => 'Tenun',
            'foto' => 'produk/tenun.jpg',
            'views' => 15,
        ]);

        // Direct canonical slug access
        $response = $this->get(route('marketplace.toko', [$umkm->id, $umkm->slug]));

        $response->assertOk()
            ->assertSee($umkm->nama_usaha)
            ->assertSee($umkm->kecamatan)
            ->assertSee('Kain Tenun Bayan Asli')
            ->assertSee('Hubungi Penjual');

        // Access with mismatched slug should 301 redirect to canonical slug
        $redirectResponse = $this->get(route('marketplace.toko', [$umkm->id, 'wrong-store-slug']));
        $redirectResponse->assertStatus(301);
        $redirectResponse->assertRedirect(route('marketplace.toko', [$umkm->id, $umkm->slug]));
    }

    public function test_product_seo_canonical_redirect_and_schema(): void
    {
        [$umkm] = $this->createUmkmUser();

        $produk = Produk::create([
            'umkm_id' => $umkm->id,
            'nama_produk' => 'Kopi Robusta Senaru Premium 250g',
            'deskripsi' => 'Kopi robusta asli dari lereng Gunung Rinjani Lombok Utara.',
            'harga' => 65000,
            'kategori' => 'Kuliner',
            'foto' => 'produk/kopi.jpg',
            'views' => 5,
        ]);

        // 1. Check 301 redirect if accessed with mismatched slug
        $wrongSlugResponse = $this->get(route('marketplace.show', [$produk->id, 'wrong-product-slug']));
        $wrongSlugResponse->assertStatus(301);
        $wrongSlugResponse->assertRedirect(route('marketplace.show', [$produk->id, $produk->slug]));

        // 2. Check canonical SEO page
        $canonicalResponse = $this->get(route('marketplace.show', [$produk->id, $produk->slug]));
        $canonicalResponse->assertOk()
            ->assertSee($produk->nama_produk)
            ->assertSee('schema.org')
            ->assertSee('"@type": "Product"', false)
            ->assertSee('"@type": "BreadcrumbList"', false)
            ->assertSee('product:price:amount', false);
    }

    public function test_category_seo_page_and_xml_sitemap(): void
    {
        [$umkm] = $this->createUmkmUser();

        $produk = Produk::create([
            'umkm_id' => $umkm->id,
            'nama_produk' => 'Madu Hutan Rinjani Super',
            'harga' => 120000,
            'kategori' => 'Kuliner',
            'foto' => 'produk/madu.jpg',
            'views' => 20,
        ]);

        // Category page
        $catResponse = $this->get(route('marketplace.kategori', 'Kuliner'));
        $catResponse->assertOk()
            ->assertSee('Madu Hutan Rinjani Super')
            ->assertSee('Produk Kuliner');

        // Dynamic XML Sitemap
        $sitemapResponse = $this->get(route('sitemap'));
        $sitemapResponse->assertOk();
        $this->assertStringStartsWith('text/xml', $sitemapResponse->headers->get('Content-Type'));
        $sitemapResponse->assertSee('<urlset', false)
            ->assertSee(route('marketplace.kategori', 'Kuliner'))
            ->assertSee(route('marketplace.show', [$produk->id, $produk->slug]));
    }

    public function test_unverified_umkm_cannot_create_or_store_products(): void
    {
        $umkm = Umkm::factory()->create(['status_verifikasi' => 'belum diverifikasi']);

        // 1. Cannot access create page
        $this->withSession(['umkm_id' => $umkm->id])
            ->get(route('umkm.produk.create'))
            ->assertRedirect(route('umkm.produk.index'))
            ->assertSessionHas('error');

        // 2. Cannot store product
        $this->withSession(['umkm_id' => $umkm->id])
            ->post(route('umkm.produk.store'), [
                'nama_produk' => 'Produk Ilegal Draft',
                'harga' => 50000,
                'kategori' => 'Kuliner',
                'foto' => UploadedFile::fake()->image('produk.jpg'),
            ])
            ->assertRedirect(route('umkm.produk.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('produks', ['nama_produk' => 'Produk Ilegal Draft']);
    }

    public function test_unverified_umkm_can_view_events_and_pelatihans_but_cannot_register(): void
    {
        $umkm = Umkm::factory()->create(['status_verifikasi' => 'belum diverifikasi']);
        $event = Event::create([
            'name' => 'Bazar UMKM KLU 2026',
            'category' => 'Lokal',
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(7)->toDateString(),
            'location' => 'Lapangan Tanjung',
            'status' => 'Pendaftaran Dibuka',
            'tenant_quota' => 20,
            'tenant_registered' => 0,
        ]);
        $pelatihan = Pelatihan::create([
            'judul' => 'Pelatihan Packaging KLU',
            'deskripsi' => 'Pelatihan desain kemasan produk',
            'tanggal_pelaksanaan' => now()->addDays(10)->toDateString(),
            'lokasi' => 'Aula Diskoperindag',
            'kuota' => 30,
            'status' => 'akan datang',
        ]);

        // Dapat melihat halaman event dan pelatihan
        $this->withSession(['umkm_id' => $umkm->id])
            ->get(route('umkm.events.index'))
            ->assertOk()
            ->assertSee('Bazar UMKM KLU 2026');

        $this->withSession(['umkm_id' => $umkm->id])
            ->get(route('umkm.pelatihan.index'))
            ->assertOk()
            ->assertSee('Pelatihan Packaging KLU');

        // Ditolak saat mendaftar event
        $this->withSession(['umkm_id' => $umkm->id])
            ->post(route('umkm.events.daftar', $event->id))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertFalse($umkm->events()->where('events.id', $event->id)->exists());

        // Ditolak saat mendaftar pelatihan
        $this->withSession(['umkm_id' => $umkm->id])
            ->post(route('umkm.pelatihan.daftar', $pelatihan->id))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertFalse($umkm->pelatihans()->where('pelatihans.id', $pelatihan->id)->exists());
    }
}
