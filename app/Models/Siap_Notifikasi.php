<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siap_Notifikasi extends Model
{
    protected $connection = 'mysql';
    protected $table = 'notifikasis';
    use HasFactory;

    protected $fillable = [
        'umkm_id',
        'tipe',
        'judul',
        'pesan',
        'link',
        'dibaca',
    ];

    protected $casts = [
        'dibaca' => 'boolean',
    ];

    /**
     * Relasi ke UMKM (nullable, karena notifikasi admin tidak terikat UMKM tertentu).
     */
    public function umkm()
    {
        return $this->belongsTo(Siap_Umkm::class, 'umkm_id');
    }

    /**
     * Scope: notifikasi yang belum dibaca.
     */
    public function scopeBelumDibaca($query)
    {
        return $query->where('dibaca', false);
    }
}
