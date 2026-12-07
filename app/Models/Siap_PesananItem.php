<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Detail item produk di dalam satu pesanan (multi-item per checkout).
 */
class Siap_PesananItem extends Model
{
    use HasFactory;

    protected $connection = 'mysql';
    protected $table = 'pesanan_items';

    protected $fillable = [
        'pesanan_id',
        'produk_id',
        'nama_produk',
        'satuan',
        'jumlah',
        'harga_satuan',
        'subtotal',
        'catatan',
    ];

    protected $casts = [
        'harga_satuan' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Siap_Pesanan::class, 'pesanan_id');
    }

    public function produk()
    {
        return $this->belongsTo(Siap_Produk::class, 'produk_id');
    }
}
