<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Kategori produk kustom milik Off-taker.
 */
class Siap_KategoriProduk extends Model
{
    use HasFactory;

    protected $connection = 'mysql';
    protected $table = 'kategori_produks';

    protected $fillable = [
        'umkm_id',
        'nama_kategori',
        'slug',
    ];

    public function umkm()
    {
        return $this->belongsTo(Siap_Umkm::class, 'umkm_id');
    }
}
