<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siap_AkunUmkm extends Model
{
    protected $connection = 'mysql';
    protected $table = 'akun_umkm';
    use HasFactory;

    protected $fillable = [
        'umkm_id',
        'email',
        'username',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    public function umkm()
    {
        return $this->belongsTo(Siap_Umkm::class, 'umkm_id');
    }
}