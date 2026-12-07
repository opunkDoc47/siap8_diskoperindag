<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class Web_Produk_model extends Model
{
    protected $connection = 'mysql_disko';

    public $timestamps      = false;
    protected $table 		= "produk";
	protected $primaryKey 	= 'id_produk';

    // listing
    public function semua()
    {
        $query = DB::table('produk')
            ->join('kategori_produk', 'kategori_produk.id_kategori_produk', '=', 'produk.id_kategori_produk','LEFT')
            ->select('produk.*', 'kategori_produk.slug_kategori_produk', 'kategori_produk.nama_kategori_produk')
            ->orderBy('id_produk','DESC')
            ->get();
        return $query;
    }

    // listing
    public function cari($keywords)
    {
        $query = DB::table('produk')
            ->join('kategori_produk', 'kategori_produk.id_kategori_produk', '=', 'produk.id_kategori_produk','LEFT')
            ->select('produk.*', 'kategori_produk.slug_kategori_produk', 'kategori_produk.nama_kategori_produk')
            ->where('produk.nama_produk', 'LIKE', "%{$keywords}%") 
            ->orWhere('produk.isi', 'LIKE', "%{$keywords}%") 
            ->orderBy('id_produk','DESC')
            ->get();
        return $query;
    }

    // listing
    public function listing()
    {
        $query = self::with('detail_sub')
                  ->with('produk_kategori')
                  ->orderBy('produk.id_produk','ASC')
                  ->paginate(50);

        return $query;
    }

    // listing
    public function lokasi()
    {
        $query 	= DB::table('kategori_produk')->orderBy('urutan','ASC')->first();
        return $query;
    }

    public function bulan()
    {
        $query = self::with('detail_sub')
                  ->orderBy('produk.id_produk','ASC')
                  ->first();
        return $query;
    }

    // kategori
    public function kategori_produk($id_kategori_produk)
    {
        $query = DB::table('produk')
            ->join('kategori_produk', 'kategori_produk.id_kategori_produk', '=', 'produk.id_kategori_produk','LEFT')
            ->select('produk.*', 'kategori_produk.slug_kategori_produk', 'kategori_produk.nama_kategori_produk')
            ->where(array(  'produk.status_produk'         => 'Publish',
                            'produk.id_kategori_produk'    => $id_kategori_produk))
            ->orderBy('id_produk','DESC')
            ->get();
        return $query;
    }

    // kategori
    public function all_kategori_produk($id_kategori_produk)
    {
        $query = DB::table('produk')
            ->join('kategori_produk', 'kategori_produk.id_kategori_produk', '=', 'produk.id_kategori_produk','LEFT')
            ->select('produk.*', 'kategori_produk.slug_kategori_produk', 'kategori_produk.nama_kategori_produk')
            ->where(array(  'produk.id_kategori_produk'    => $id_kategori_produk))
            ->orderBy('id_produk','DESC')
            ->get();
        return $query;
    }

    // kategori
    public function status_produk($status_produk)
    {
        $query = DB::table('produk')
            ->join('kategori_produk', 'kategori_produk.id_kategori_produk', '=', 'produk.id_kategori_produk','LEFT')
            ->select('produk.*', 'kategori_produk.slug_kategori_produk', 'kategori_produk.nama_kategori_produk')
            ->where(array(  'produk.status_produk'         => $status_produk))
            ->orderBy('id_produk','DESC')
            ->get();
        return $query;
    }

    // kategori
    public function detail_kategori_produk($id_kategori_produk)
    {
        $query = DB::table('produk')
            ->join('kategori_produk', 'kategori_produk.id_kategori_produk', '=', 'produk.id_kategori_produk','LEFT')
            ->select('produk.*', 'kategori_produk.slug_kategori_produk', 'kategori_produk.nama_kategori_produk')
            ->where(array(  'produk.status_produk'         => 'Publish',
                            'produk.id_kategori_produk'    => $id_kategori_produk))
            ->orderBy('id_produk','DESC')
            ->first();
        return $query;
    }

    // kategori
    public function detail_slug_kategori_produk($slug_kategori_produk)
    {
        $query = DB::table('produk')
            ->join('kategori_produk', 'kategori_produk.id_kategori_produk', '=', 'produk.id_kategori_produk','LEFT')
            ->select('produk.*', 'kategori_produk.slug_kategori_produk', 'kategori_produk.nama_kategori_produk')
            ->where(array(  'produk.status_produk'                  => 'Publish',
                            'kategori_produk.slug_kategori_produk'  => $slug_kategori_produk))
            ->orderBy('id_produk','DESC')
            ->first();
        return $query;
    }

    // kategori
    public function slug_kategori_produk($slug_kategori_produk)
    {
        $query = DB::table('produk')
            ->join('kategori_produk', 'kategori_produk.id_kategori_produk', '=', 'produk.id_kategori_produk','LEFT')
            ->select('produk.*', 'kategori_produk.slug_kategori_produk', 'kategori_produk.nama_kategori_produk')
            ->where(array(  'produk.status_produk'                  => 'Publish',
                            'kategori_produk.slug_kategori_produk'  => $slug_kategori_produk))
            ->orderBy('id_produk','DESC')
            ->get();
        return $query;
    }

    // detail
    public function read($slug_produk)
    {
        $query = DB::table('produk')
            ->join('kategori_produk', 'kategori_produk.id_kategori_produk', '=', 'produk.id_kategori_produk','LEFT')
            ->select('produk.*', 'kategori_produk.slug_kategori_produk', 'kategori_produk.nama_kategori_produk')
            ->where('produk.slug_produk',$slug_produk)
            ->orderBy('id_produk','DESC')
            ->first();
        return $query;
    }

     // detail
    public function detail($id_produk)
    {
        $query = DB::table('produk')
            ->join('kategori_produk', 'kategori_produk.id_kategori_produk', '=', 'produk.id_kategori_produk','LEFT')
            ->select('produk.*', 'kategori_produk.slug_kategori_produk', 'kategori_produk.nama_kategori_produk')
            ->where('produk.id_produk',$id_produk)
            ->orderBy('id_produk','DESC')
            ->first();
        return $query;
    }

    // Gambar
    public function gambar($id_produk)
    {
        $query = DB::table('gambar_produk')
            ->select('*')
            ->where('gambar_produk.id_produk',$id_produk)
            ->orderBy('id_produk','DESC')
            ->get();
        return $query;
    }

    public function detail_sub() {
        return $this->hasMany(Web_Produk_Detail_model::class, 'id_produk', 'id_produk');
    }

    public function produk_kategori() {
        return $this->hasOne(Web_Kategori_Produk_model::class, 'id_kategori_produk', 'id_kategori_produk');
    }

}
