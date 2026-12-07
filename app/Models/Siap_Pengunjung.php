<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siap_Pengunjung extends Model
{
    protected $connection = 'mysql';
    protected $table = 'pengunjung';
    protected $fillable = [
        'session_id',
        'ip_address',
    ];
}