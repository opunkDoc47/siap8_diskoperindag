<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Config;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Koneksi mengikuti database aktif: db_siap (mysql) untuk SIAP UMKM,
     * disk_oprindag (mysql_disko) untuk web utama — sama seperti getKeyName()
     * agar primary key dan koneksi selalu konsisten (id vs id_user).
     */
    public function getConnectionName()
    {
        return Config::get('database.default') === 'mysql_disko' ? 'mysql_disko' : 'mysql';
    }

    public function getKeyName()
    {
        return Config::get('database.default') === 'mysql_disko' ? 'id_user' : 'id';
    }

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'no_hp',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}