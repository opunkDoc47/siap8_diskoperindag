<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class Web_Produk_Detail_model extends Model
{
    protected $connection = 'mysql_disko';

	public $timestamps      = false;
	protected $table 		= "produk_detail";
	protected $primaryKey 	= 'id_produk_detail';

	public function product() {
        return $this->belongsTo(Web_Produk_model::class, 'id_produk', 'id_produk');
    }

    public function detail_histori() {
        return $this->hasMany(Web_Produk_Detail_Histori_model::class, 'id_produk_detail', 'id_produk_detail')->orderBy('tanggal');
    }
}