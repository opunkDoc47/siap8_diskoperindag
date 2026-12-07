<?php

namespace Tests\Feature;

use App\Models\Siap_AkunUmkm as AkunUmkm;
use App\Models\Siap_Umkm as Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfilTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_profile_page_with_whatsapp_number(): void
    {
        $admin = User::factory()->create(['no_hp' => '6281234567890']);

        $this->actingAs($admin)->get(route('profil.index'))
            ->assertOk()
            ->assertSee('Ubah No. WhatsApp')
            ->assertSee('6281234567890')
            ->assertSee('Nomor tujuan tombol "Chat WhatsApp Pendamping" untuk UMKM', false);
    }

    public function test_admin_can_update_whatsapp_number(): void
    {
        $admin = User::factory()->create(['no_hp' => '6281234567890']);

        $this->actingAs($admin)
            ->put(route('profil.update-whatsapp'), ['no_hp' => '6287712345678'])
            ->assertRedirect()
            ->assertSessionHas('profile_success', 'Nomor WhatsApp berhasil diubah.');

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'no_hp' => '6287712345678']);
    }

    public function test_whatsapp_number_is_required_when_updating(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->from(route('profil.index'))
            ->put(route('profil.update-whatsapp'), ['no_hp' => ''])
            ->assertSessionHasErrors('no_hp');

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'no_hp' => null]);
    }

    public function test_guest_cannot_update_whatsapp_number(): void
    {
        $this->put(route('profil.update-whatsapp'), ['no_hp' => '6281234567890'])
            ->assertRedirect(route('login'));
    }

    public function test_profile_page_renders_all_modals_and_scripts(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->get(route('profil.index'))
            ->assertOk()
            ->assertSee('openProfileModal')
            ->assertSee('modal-photo')
            ->assertSee('modal-name')
            ->assertSee('modal-username')
            ->assertSee('modal-password')
            ->assertSee('modal-whatsapp');
    }

    public function test_admin_can_update_photo(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->put(route('profil.update-photo'), [
                'profile_photo' => UploadedFile::fake()->image('profil.jpg'),
            ])
            ->assertRedirect()
            ->assertSessionHas('profile_success', 'Foto profil berhasil diubah.');

        $admin->refresh();
        $this->assertNotNull($admin->profile_photo);
        Storage::disk('public')->assertExists($admin->profile_photo);
    }

    public function test_admin_can_update_name(): void
    {
        $admin = User::factory()->create(['name' => 'Administrator']);

        $this->actingAs($admin)
            ->put(route('profil.update-name'), ['name' => 'Admin Diskoperindag KLU'])
            ->assertRedirect()
            ->assertSessionHas('profile_success', 'Nama berhasil diubah.');

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'name' => 'Admin Diskoperindag KLU']);
    }

    public function test_admin_can_update_username(): void
    {
        $admin = User::factory()->create(['username' => 'admin']);

        $this->actingAs($admin)
            ->put(route('profil.update-username'), ['username' => 'admin.klu'])
            ->assertRedirect()
            ->assertSessionHas('profile_success', 'Username berhasil diubah.');

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'username' => 'admin.klu']);
    }

    public function test_admin_can_update_password(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->put(route('profil.update-password'), [
                'current_password' => 'password',
                'password' => 'passwordbaru123',
                'password_confirmation' => 'passwordbaru123',
            ])
            ->assertRedirect()
            ->assertSessionHas('profile_success', 'Password berhasil diubah.');

        $this->assertTrue(Hash::check('passwordbaru123', $admin->fresh()->password));
    }

    public function test_umkm_dashboard_chat_link_uses_admin_whatsapp_number(): void
    {
        // Nomor admin disimpan di database
        User::factory()->create(['role' => 'admin', 'no_hp' => '6287777777777']);

        $umkm = Umkm::factory()->create([
            'nama_usaha' => 'UD Lancar Jaya KLU',
            'nama_pemilik' => 'Nyoman Arya',
            'status_verifikasi' => 'terverifikasi',
        ]);
        AkunUmkm::create([
            'umkm_id' => $umkm->id,
            'email' => 'nyoman@example.com',
            'username' => 'nyoman',
            'password' => Hash::make('password123'),
        ]);

        $this->withSession(['umkm_id' => $umkm->id])
            ->get(route('umkm.dashboard'))
            ->assertOk()
            ->assertSee('wa.me/6287777777777');
    }
}
