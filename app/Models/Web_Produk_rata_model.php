<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class Web_Produk_rata_model extends Model
{
    protected $connection = 'mysql_disko';

    public $timestamps      = false;
    protected $table 		= "produk_rata_rata";
	protected $primaryKey 	= 'id_pro_rata';
}