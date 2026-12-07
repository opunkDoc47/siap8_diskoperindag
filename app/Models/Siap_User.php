<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Config;

class Siap_User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $connection = 'mysql';
    protected $table = 'users';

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