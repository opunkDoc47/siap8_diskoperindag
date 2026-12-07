<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Siap_Umkm extends Model
{
    protected $connection = 'mysql';
    protected $table = 'umkms';
    use HasFactory;

    protected $fillable = [
        'nama_usaha',
        'nama_pemilik',
        'no_hp',
        'alamat',
        'lokasi_map',
        'kecamatan',
        'sektor_usaha',
        'website',
        'medsos_facebook',
        'medsos_instagram',
        'medsos_path',
        'medsos_twitter',
        'medsos_threads',
        'medsos_lainnya',
        'foto',
        'foto_usahas',
        'status_verifikasi',
        'role',
    ];

    protected $casts = [
        'foto_usahas' => 'array',
    ];

    public function isOffTaker(): bool
    {
        return $this->role === 'off-taker';
    }

    public function kategoriProduks()
    {
        return $this->hasMany(Siap_KategoriProduk::class, 'umkm_id');
    }

    public function pesanans()
    {
        return $this->hasMany(Siap_Pesanan::class, 'umkm_id');
    }

    public function akun()
    {
        return $this->hasOne(Siap_AkunUmkm::class, 'umkm_id');
    }

    public function produks()
    {
        return $this->hasMany(Siap_Produk::class, 'umkm_id');
    }

    public function katalogs()
    {
        return $this->hasMany(Siap_Katalog::class, 'umkm_id');
    }

    public function transaksis()
    {
        return $this->hasMany(Siap_Transaksi::class, 'umkm_id');
    }

    public function mitras()
    {
        return $this->belongsToMany(Siap_Mitra::class, 'mitra_umkm', 'umkm_id', 'mitra_id');
    }

    public function pelatihans()
    {
        return $this->belongsToMany(Siap_Pelatihan::class, 'pelatihan_umkm', 'umkm_id', 'pelatihan_id')
            ->withPivot('id', 'status', 'catatan')
            ->withTimestamps();
    }

    public function events()
    {
        return $this->belongsToMany(Siap_Event::class, 'event_umkm', 'umkm_id', 'event_id')
            ->withPivot('id', 'status', 'catatan')
            ->withTimestamps();
    }

    public function getSlugAttribute(): string
    {
        return Str::slug($this->nama_usaha) ?: 'toko-' . $this->id;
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
        $kategori = $this->sektor_usaha ?? 'UMKM';
        $kec = $this->kecamatan ? ' di ' . $this->kecamatan : '';
        return Str::limit("Profil dan aneka produk dari {$this->nama_usaha}, usaha {$kategori}{$kec}, Lombok Utara.", 155);
    }
}