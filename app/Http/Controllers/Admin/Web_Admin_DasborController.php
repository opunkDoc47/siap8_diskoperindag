<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Web_Konfigurasi_model;
use Image;
use App\Models\Web_Produk_model;
use PDF;

class Web_Admin_DasborController extends Controller
{
    // Index
    public function index()
    {
        if(Session()->get('username')=="") { return redirect('login')->with(['warning' => 'Mohon maaf, Anda belum login']);}
    	$mysite = new Web_Konfigurasi_model();
		$site 	= $mysite->listing();
        $berita    = DB::table('berita')->where('status_berita','Publish')->count();
        $komoditi   = DB::table('produk')->where('status_produk','Publish')->count();
        $dokumen   = DB::table('download')->count();
        $foto   = DB::table('galeri')->count();

        $grafik = Web_Produk_model::with('detail_sub.detail_histori')->orderBy('tanggal_post', 'desc')->get();

        $dataChart = array();
        foreach ($grafik as $key1 => $val) {
            foreach ($val->detail_sub as $key => $value) {
                foreach ($value->detail_histori as $keySub => $valueSub) {
                    $dataChart[$val->nama_produk][$value->nama_produk_detail]['tanggal'][$keySub] = $valueSub->tanggal;
                    $dataChart[$val->nama_produk][$value->nama_produk_detail]['harga'][$keySub] = $valueSub->harga;
                }
            }
        }

		$data = array(  'title'     => $site->namaweb.' - '.$site->tagline,
                        'berita' => $berita,
                        'komoditi'  => $komoditi,
                        'dokumen'  => $dokumen,
                        'foto'=> $foto,
                        'dataChart'=> $dataChart,
                        'content' => 'web_admin/dasbor/index'
                    );

        return view('web_admin/layout/wrapper',$data);
    }
}
