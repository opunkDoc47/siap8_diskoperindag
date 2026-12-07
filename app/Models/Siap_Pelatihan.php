<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siap_Pelatihan extends Model
{
    protected $connection = 'mysql';
    protected $table = 'pelatihans';
    use HasFactory;

    protected $fillable = [
        'judul',
        'deskripsi',
        'tanggal_pelaksanaan',
        'lokasi',
        'kuota',
        'status',
        'jumlah_peserta',
        'daftar_hadir',
    ];

    protected $casts = [
        'tanggal_pelaksanaan' => 'datetime',
    ];

    public function umkms()
    {
        return $this->belongsToMany(Siap_Umkm::class, 'pelatihan_umkm', 'pelatihan_id', 'umkm_id')
            ->withPivot('id', 'status', 'catatan')
            ->withTimestamps();
    }
}