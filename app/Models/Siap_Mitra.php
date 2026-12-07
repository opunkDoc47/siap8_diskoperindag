<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siap_Mitra extends Model
{
    protected $connection = 'mysql';
    protected $table = 'mitras';
    use HasFactory;

    protected $fillable = [
        'nama_mitra',
        'kategori',
        'deskripsi',
        'kontak',
        'logo',
        'status',
    ];

    public function umkms()
    {
        return $this->belongsToMany(Siap_Umkm::class, 'mitra_umkm', 'mitra_id', 'umkm_id');
    }
}