<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class Web_Rekening_model extends Model
{
    protected $connection = 'mysql_disko';
    public function listing()
    {
    	$query = DB::table('rekening')
            ->select('*')
            ->orderBy('id_rekening','DESC')
            ->get();
        return $query;
    }
}
