<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::updateOrCreate(
            ['email' => 'admin@example.com'], // cari berdasarkan email
            [
                'name' => 'Administrator',
                'username' => 'admin',
                'password' => Hash::make('password'), // password default (bcrypt)
            ]
        );

        // Isi nomor WhatsApp admin dari config bila belum diatur (tidak menimpa nomor yang sudah diubah)
        User::where('email', 'admin@example.com')
            ->whereNull('no_hp')
            ->update(['no_hp' => config('app.admin_whatsapp')]);

    }
}
