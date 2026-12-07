<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siap_Transaksi extends Model
{
    protected $connection = 'mysql';
    protected $table = 'transaksis';
    use HasFactory;

    protected $fillable = [
        'umkm_id',
        'tanggal',
        'jumlah_omset',
        'jumlah_transaksi',
        'keterangan',
    ];

    public function umkm()
    {
        return $this->belongsTo(Siap_Umkm::class, 'umkm_id');
    }
}