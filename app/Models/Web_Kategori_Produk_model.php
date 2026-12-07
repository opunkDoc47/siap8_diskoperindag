<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class Web_Kategori_Produk_model extends Model
{
    protected $connection = 'mysql_disko';

	public $timestamps      = false;
	protected $table 		= "kategori_produk";
	protected $primaryKey 	= 'id_kategori_produk';

	public function product() {
        return $this->belongsTo(Web_Produk_model::class, 'id_kategori_produk', 'id_kategori_produk');
    }
}