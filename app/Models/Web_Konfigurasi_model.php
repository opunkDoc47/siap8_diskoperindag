<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class Web_Konfigurasi_model extends Model
{
    protected $connection = 'mysql_disko';
    // Main Setting
    public function listing()
    {
    	 $query = DB::table('konfigurasi')
            ->select('*')
            ->orderBy('id_konfigurasi','DESC')
            ->first();
        return $query;
    }
}
