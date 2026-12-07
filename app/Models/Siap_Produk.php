<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Siap_Produk extends Model
{
    protected $connection = 'mysql';
    protected $table = 'produks';
    use HasFactory;

    protected $fillable = [
        'umkm_id',
        'nama_produk',
        'deskripsi',
        'harga',
        'satuan',
        'stok',
        'foto',
        'kategori',
        'no_halal',
        'no_pirt',
        'no_bpom',
        'no_hki',
        'is_unggulan',
        'status_verifikasi',
        'views',
    ];

    public function scopeTerverifikasi($query)
    {
        return $query->where('status_verifikasi', 'terverifikasi');
    }

    public function umkm()
    {
        return $this->belongsTo(Siap_Umkm::class, 'umkm_id');
    }

    public function sertifikasi()
    {
        return $this->hasMany(Siap_SertifikasiProduk::class, 'produk_id');
    }

    public function getSlugAttribute(): string
    {
        return Str::slug($this->nama_produk) ?: 'produk-' . $this->id;
    }

    public function getFotoUrlAttribute(): ?string
    {
        if ($this->foto && Storage::disk('public')->exists($this->foto)) {
            return asset('storage/' . ltrim($this->foto, '/'));
        }
        return null;
    }

    public function getMetaDescriptionAttribute(): string
    {
        if ($this->deskripsi) {
            $clean = trim(preg_replace('/\s+/', ' ', strip_tags($this->deskripsi)));
            return Str::limit($clean, 155);
        }

        $umkmNama = $this->umkm->nama_usaha ?? 'UMKM Lombok Utara';
        return Str::limit("Beli {$this->nama_produk} dari {$umkmNama}. Produk UMKM Kabupaten Lombok Utara terpercaya dan berkualitas.", 155);
    }
}