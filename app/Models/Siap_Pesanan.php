<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Pesanan produk dari marketplace publik untuk Off-taker.
 */
class Siap_Pesanan extends Model
{
    use HasFactory;

    protected $connection = 'mysql';
    protected $table = 'pesanans';

    protected $fillable = [
        'pembeli_id',
        'kode_pesanan',
        'umkm_id',
        'produk_id',
        'nama_pemesan',
        'nama_usaha_pemesan',
        'no_hp_pemesan',
        'email_pemesan',
        'alamat_pemesan',
        'jumlah',
        'harga_satuan',
        'total_harga',
        'catatan_pemesan',
        'status',
        'catatan_penjual',
        'direspon_at',
    ];

    protected $casts = [
        'direspon_at' => 'datetime',
        'harga_satuan' => 'decimal:2',
        'total_harga' => 'decimal:2',
    ];

    public function pembeli()
    {
        return $this->belongsTo(Siap_Pembeli::class, 'pembeli_id');
    }

    public function umkm()
    {
        return $this->belongsTo(Siap_Umkm::class, 'umkm_id');
    }

    public function produk()
    {
        return $this->belongsTo(Siap_Produk::class, 'produk_id');
    }

    public function items()
    {
        return $this->hasMany(Siap_PesananItem::class, 'pesanan_id');
    }

    /**
     * Kembalikan daftar item pesanan (mendukung pesanan lama 1-item maupun multi-item).
     */
    public function getItemsListAttribute()
    {
        if ($this->relationLoaded('items') ? $this->items->isNotEmpty() : $this->items()->exists()) {
            return $this->items;
        }

        return collect([
            (object) [
                'produk_id' => $this->produk_id,
                'produk' => $this->produk,
                'nama_produk' => $this->produk->nama_produk ?? 'Produk tidak tersedia',
                'satuan' => $this->produk->satuan ?? 'unit',
                'jumlah' => $this->jumlah,
                'harga_satuan' => $this->harga_satuan,
                'subtotal' => $this->total_harga,
            ],
        ]);
    }
}
