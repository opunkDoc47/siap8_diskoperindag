<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siap_SertifikasiProduk extends Model
{
    protected $connection = 'mysql';
    protected $table = 'sertifikasi_produks';
    use HasFactory;

    protected $fillable = [
        'produk_id',
        'jenis_sertifikasi',
        'nomor_sertifikat',
        'tanggal_terbit',
        'tanggal_berlaku',
    ];

    public function produk()
    {
        return $this->belongsTo(Siap_Produk::class, 'produk_id');
    }
}