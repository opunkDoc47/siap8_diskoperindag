<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Web_Produk_model;
use PDF;

class Web_ProdukController extends Controller
{

    // Produkpage
    public function index()
    {
    	$site 	= DB::table('konfigurasi')->first();
    	$slider = DB::table('galeri')->where('jenis_galeri','Produkpage')->orderBy('id_galeri', 'DESC')->first();
    	$model 	= new Web_Produk_model();
        $lokasi = $model->lokasi();
        $bulan = $model->bulan();

        $produk = Web_Produk_model::with('detail_sub')
                    ->with('pro_kategori')
                    ->orderBy('produk.id_produk','ASC')
                    ->paginate(50);

        $data = array(  'title'     => $site->namaweb.' - Produk',
                        'deskripsi' => $site->namaweb.' - '.$site->tagline,
                        'keywords'  => $site->namaweb.' - '.$site->tagline,
                        'slider'    => $slider,
                        'site'		=> $site,
                        'lokasi'	=> $lokasi,
                        'bulan'	=> $bulan,
                        'produk'	=> $produk,
                        'content' => 'web_produk/index'
                    );
        return view('web_layout/wrapper',$data);
    }

    // Produkpage
    public function kategori($slug_kategori_produk)
    {
        $site       = DB::table('konfigurasi')->first();
        $slider     = DB::table('galeri')->where('jenis_galeri','Produkpage')->orderBy('id_galeri', 'DESC')->first();
        $model      = new Web_Produk_model();
        $produk     = $model->slug_kategori_produk($slug_kategori_produk);
        $kategori   = $model->detail_slug_kategori_produk($slug_kategori_produk);

        $data = array(  'title'     => $kategori->nama_kategori_produk,
                        'deskripsi' => $kategori->nama_kategori_produk,
                        'keywords'  => $kategori->nama_kategori_produk,
                        'slider'    => $slider,
                        'site'      => $site,
                        'produk'    => $produk,
                        'content' => 'web_produk/index'
                    );
        return view('web_layout/wrapper',$data);
    }

    // kontak
    public function detail($slug_produk)
    {
        $site               = DB::table('konfigurasi')->first();
        $model              = new Web_Produk_model();
        $produk             = $model->read($slug_produk);
        $gambar             = $model->gambar($produk->id_produk);
        $produk_all         = $model->kategori_produk($produk->id_kategori_produk);
        $kategori_produk    = $model->detail_kategori_produk($produk->id_kategori_produk);

        $data = array(  'title'             => $produk->nama_produk,
                        'deskripsi'         => $produk->nama_produk,
                        'keywords'          => $produk->nama_produk,
                        'site'              => $site,
                        'produk'            => $produk,
                        'gambar'            => $gambar,
                        'gambar2'           => $gambar,
                        'produk_all'        => $produk_all,
                        'kategori_produk'   => $kategori_produk,
                        'content' => 'web_produk/detail'
                    );
        return view('web_layout/wrapper',$data);
    }

    // kontak
    public function cetak($slug_produk)
    {
        $site               = DB::table('konfigurasi')->first();
        $model              = new Web_Produk_model();
        $produk             = $model->read($slug_produk);
        $gambar             = $model->gambar($produk->id_produk);
        $produk_all         = $model->kategori_produk($produk->id_kategori_produk);
        $kategori_produk    = $model->detail_kategori_produk($produk->id_kategori_produk);

        $data = array(  'title'             => $produk->nama_produk,
                        'deskripsi'         => $produk->nama_produk,
                        'keywords'          => $produk->nama_produk,
                        'site'              => $site,
                        'produk'            => $produk,
                        'gambar'            => $gambar,
                        'gambar2'           => $gambar,
                        'produk_all'        => $produk_all,
                        'kategori_produk'   => $kategori_produk,
                    );
        $config = [ 'format' => 'A4-P', // Landscape
                    // 'margin_top' => 0
                  ];
        $pdf = PDF::loadview('produk/cetak',$data,[],$config);
        // OR :: $pdf = PDF::loadview('pdf_data_member',$data,[],['format' => 'A4-L']);
        $nama_file = $produk->nama_produk.'.pdf';
        return $pdf->stream($nama_file, 'I');
    }

    public function chart() {
        $site               = DB::table('konfigurasi')->first();
        $produks = Web_Produk_model::where('status_produk', 'Publish')
                    ->orderBy('produk.id_produk','ASC')
                    ->get();

        $data = array(  'title'     => $site->namaweb.' - Grafik Komoditi',
                        'deskripsi' => $site->namaweb.' - '.$site->tagline,
                        'keywords'  => $site->namaweb.' - '.$site->tagline,
                        'site'		=> $site,
                        'produks'   => $produks,
                        'param'     => 0,
                        'dataChart' => [],
                        'content' => 'web_produk/grafik'
                    );
        return view('web_layout/wrapper',$data);
    }

    public function chartById(Request $request) {
        $site = DB::table('konfigurasi')->first();
        if(empty($request->input('id_produk'))) {
            return redirect('produk/chart');
        } else {
            $produks = Web_Produk_model::where('status_produk', 'Publish')
                        ->orderBy('produk.id_produk','ASC')
                        ->get();

            $produk = Web_Produk_model::with('detail_sub.detail_histori')
                                ->with('pro_kategori')
                                ->where('id_produk', $request->input('id_produk'))
                                ->first();
            $dataChart = array();
            foreach ($produk->detail_sub as $key => $value) {
                foreach ($value->detail_histori as $keySub => $valueSub) {
                    $dataChart[$value->nama_produk_detail]['tanggal'][$keySub] = $valueSub->tanggal;
                    $dataChart[$value->nama_produk_detail]['harga'][$keySub] = $valueSub->harga;
                }
            }


            $data = array(  'title'     => $site->namaweb.' - Grafik Komoditi',
                            'deskripsi' => $site->namaweb.' - '.$site->tagline,
                            'keywords'  => $site->namaweb.' - '.$site->tagline,
                            'site'		=> $site,
                            'produk'    => $produk,
                            'produks'    => $produks,
                            'param'     => 1,
                            'dataChart'    => $dataChart,
                            'content' => 'web_produk/grafik'
                        );
            return view('web_layout/wrapper',$data);
        }
    }
}
