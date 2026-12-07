<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siap_Katalog extends Model
{
    protected $connection = 'mysql';
    protected $table = 'katalogs';
    use HasFactory;

    protected $fillable = [
        'umkm_id',
        'title',
        'description',
        'cover_image',
        'file_path',
        'file_type',
        'file_size',
    ];

    public function umkm()
    {
        return $this->belongsTo(Siap_Umkm::class, 'umkm_id');
    }
}