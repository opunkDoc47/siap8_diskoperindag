<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Akun Pembeli / Pelaku Usaha (Restoran, Hotel, Villa, dll.) di SIAP UMKM.
 */
class Siap_Pembeli extends Model
{
    use HasFactory;

    protected $connection = 'mysql';
    protected $table = 'pembelis';

    protected $fillable = [
        'google_id',
        'nama_usaha',
        'jenis_usaha',
        'nama_pic',
        'no_hp',
        'email',
        'alamat',
        'kecamatan',
        'password',
        'status',
    ];

    protected $hidden = [
        'password',
    ];

    public function isProfileComplete(): bool
    {
        return !empty($this->nama_usaha) && !empty($this->no_hp) && !empty($this->alamat);
    }

    public function pesanans()
    {
        return $this->hasMany(Siap_Pesanan::class, 'pembeli_id');
    }
}
