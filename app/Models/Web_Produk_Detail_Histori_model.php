<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class Web_Produk_Detail_Histori_model extends Model
{
    protected $connection = 'mysql_disko';

	public $timestamps      = false;
	protected $table 		= "produk_detail_histori";
	protected $primaryKey 	= 'id_pd_histori';

	public function product_histori() {
        return $this->belongsTo(Web_Produk_Detail_model::class, 'id_produk_detail', 'id_produk_detail');
    }
}