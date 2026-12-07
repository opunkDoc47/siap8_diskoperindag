<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Image;
use App\Models\Web_Produk_model;
use App\Models\Web_Produk_Detail_model;
use App\Models\Web_Produk_Detail_Histori_model;
use App\Models\Web_Produk_rata_model;
use PDF;

class Web_Admin_ProdukController extends Controller
{
    // Main page
    public function index(Request $request, $id)
    {
    	if(Session()->get('username')=="") { return redirect('login')->with(['warning' => 'Mohon maaf, Anda belum login']);}

        $kategori_produk    = DB::table('kategori_produk')->orderBy('urutan','ASC')->get();
        $produk = Web_Produk_model::with('detail_sub')
                    ->with('produk_kategori')
                    ->where('id_kategori_produk', $id)
                    ->orderBy('produk.id_produk','ASC')
                    ->get();
                        
		$data = array(  'title'				=> 'Data Produk',
						'produk'			=> $produk,
						'kategori_produk'	=> $kategori_produk,
                        'id_produk_param'   => $id,
                        'content' => 'web_admin/produk/index'
                    );
        return view('web_admin/layout/wrapper',$data);
    }

    public function rata() {
        // Web_Produk_rata_model::truncate();
        $cek_produk = DB::table('produk')
            ->select('produk.id_kategori_produk',
                DB::raw("CONCAT(produk.nama_produk,' ',produk_detail.nama_produk_detail) as nama_produk"),
                'produk_detail.harga_minggu_lalu', 'produk_detail.harga_minggu_ini')
            ->join('produk_detail','produk_detail.id_produk','=','produk.id_produk')
            ->orderBy('produk.id_produk','ASC')
            ->get();

            $rata2 = Web_Produk_rata_model::orderBy('id_pro_rata', 'asc')->get();
            $panjangRata = count($rata2);
            if(count($cek_produk) !== $panjangRata) {
                $panjangRata+=1;
                foreach($cek_produk[$panjangRata] as $k => $v) {
                    DB::table('produk_rata_rata')->insert([
                        'id_kategori_produk'    => $v->id_kategori_produk,
                        'nama_produk'           => $v->nama_produk,
                        'harga_minggu_lalu'     => $v->harga_minggu_lalu,
                        'harga_minggu_ini'      => $v->harga_minggu_ini
                    ]);
                }
            }


        $tampilkan = DB::table('produk_rata_rata')
            ->select('id_pro_rata','nama_produk','lokal','luar',
                DB::raw("AVG(harga_minggu_lalu) as avg_minggu_lalu"),
                DB::raw("AVG(harga_minggu_ini) as avg_minggu_ini")
            )
            ->groupBy('nama_produk')
            ->orderBy(DB::raw("SUM(id_pro_rata)"), 'asc')
            ->get();


        $data = array(  'title'             => 'Data Rata-rata Komoditi',
                        'produk'            => $tampilkan,
                        'content' => 'web_admin/produk/rata_rata'
                    );
        return view('web_admin/layout/wrapper',$data);
    }

    public function edit_rata(Request $request, $id) {
        $rata = Web_Produk_rata_model::find($id);
        $rata->lokal = $request->input('lokal');
        $rata->luar = 100-$request->input('lokal');
        if($rata->save()) {
            return redirect()->route('pro.rata')->with(['sukses' => 'Data berhasil diperbaharui']);
        }

    }

    public function cetak($id)
    {
        $produk = Web_Produk_model::with('detail_sub')
                    // ->with('produk_kategori')
                    ->where('id_kategori_produk', $id)
                    ->orderBy('produk.id_produk','ASC')
                    ->get();

		$kategori_produk 	= DB::table('kategori_produk')->orderBy('urutan','ASC')->get();

		// $site      = DB::table('konfigurasi')->first();

        $data = array(  'title'     => 'Komoditi',
                        'produk' => $produk,
                        'id_produk_param'   => $id,
                        'kategori_produk' => $kategori_produk,
                        // 'site'      => $site,
                        'content' => 'web_admin/produk/cetak'
                    );

        $config = [ 'format' => 'Legal-P', // Landscape
                    // 'margin_top' => 0
                  ];

        $pdf = PDF::loadview('admin/produk/cetak',$data,[],$config);
        $nama_file = 'Daftar Komoditi-'.date('Y-m-d').'.pdf';
        return $pdf->download($nama_file);
    }

    public function cetak_rata()
    {
        $produk = DB::table('produk_rata_rata')
            ->select('nama_produk','lokal','luar',
                DB::raw("AVG(harga_minggu_lalu) as avg_minggu_lalu"),
                DB::raw("AVG(harga_minggu_ini) as avg_minggu_ini")
            )
            ->groupBy('nama_produk')
            ->orderBy(DB::raw("SUM(id_pro_rata)"), 'asc')
            ->get();

        $data = array(  'title'     => 'Komoditi',
                        'produk' => $produk,
                        'content' => 'web_admin/produk/cetak'
                    );

        $config = [ 'format' => 'Legal-P', // Landscape
                  ];

        $pdf = PDF::loadview('admin/produk/cetak_rata',$data,[],$config);
        $nama_file = 'Daftar Rata-rata Komoditi-'.date('Y-m-d').'.pdf';
        return $pdf->download($nama_file);
    }

    // Cari
    public function cari(Request $request)
    {
        if(Session()->get('username')=="") { return redirect('login')->with(['warning' => 'Mohon maaf, Anda belum login']);}
        $myproduk           = new Web_Produk_model();
        $keywords           = $request->keywords;
        $produk             = $myproduk->cari($keywords);
        $kategori_produk    = DB::table('kategori_produk')->orderBy('urutan','ASC')->get();

        $data = array(  'title'             => 'Data Produk',
                        'produk'            => $produk,
                        'kategori_produk'   => $kategori_produk,
                        'content' => 'web_admin/produk/index'
                    );
        return view('web_admin/layout/wrapper',$data);
    }

    // Proses
    public function proses(Request $request)
    {
        $site   = DB::table('konfigurasi')->first();
        // PROSES HAPUS MULTIPLE
        if(isset($_POST['hapus'])) {
            $id_produknya       = $request->id_produk;
            for($i=0; $i < sizeof($id_produknya);$i++) {
                DB::table('produk')->where('id_produk',$id_produknya[$i])->delete();
            }
            return redirect('backend/produk')->with(['sukses' => 'Data telah dihapus']);
        // PROSES SETTING DRAFT
        }elseif(isset($_POST['draft'])) {
            $id_produknya       = $request->id_produk;
            for($i=0; $i < sizeof($id_produknya);$i++) {
                DB::table('produk')->where('id_produk',$id_produknya[$i])->update([
                        'id_user'       => Session()->get('id_user'),
                        'status_produk' => 'Draft'
                    ]);
            }
            return redirect('backend/produk')->with(['sukses' => 'Data telah diubah menjadi Draft']);
        // PROSES SETTING PUBLISH
        }elseif(isset($_POST['publish'])) {
            $id_produknya       = $request->id_produk;
            for($i=0; $i < sizeof($id_produknya);$i++) {
                DB::table('produk')->where('id_produk',$id_produknya[$i])->update([
                        'id_user'       => Session()->get('id_user'),
                        'status_produk' => 'Publish'
                    ]);
            }
            return redirect('backend/produk')->with(['sukses' => 'Data telah diubah menjadi Publish']);
        }elseif(isset($_POST['update'])) {
            $id_produknya       = $request->id_produk;
            for($i=0; $i < sizeof($id_produknya);$i++) {
                DB::table('produk')->where('id_produk',$id_produknya[$i])->update([
                        'id_user'               => Session()->get('id_user'),
                        'id_kategori_produk'    => $request->id_kategori_produk
                    ]);
            }
            return redirect('backend/produk')->with(['sukses' => 'Data kategori telah diubah']);
        }
    }

    //Status
    public function status_produk($status_produk)
    {
        if(Session()->get('username')=="") { return redirect('login')->with(['warning' => 'Mohon maaf, Anda belum login']);}
        $myproduk           = new Web_Produk_model();
        $produk             = $myproduk->status_produk($status_produk);
        $kategori_produk    = DB::table('kategori_produk')->orderBy('urutan','ASC')->get();

        $data = array(  'title'             => 'Data Produk',
                        'produk'            => $produk,
                        'kategori_produk'   => $kategori_produk,
                        'content' => 'web_admin/produk/index'
                    );
        return view('web_admin/layout/wrapper',$data);
    }

    //Kategori
    public function kategori($id_kategori_produk)
    {
        if(Session()->get('username')=="") { return redirect('login')->with(['warning' => 'Mohon maaf, Anda belum login']);}
        $myproduk           = new Web_Produk_model();
        $produk             = $myproduk->all_kategori_produk($id_kategori_produk);
        $kategori_produk    = DB::table('kategori_produk')->orderBy('urutan','ASC')->get();

        $data = array(  'title'             => 'Data Produk',
                        'produk'            => $produk,
                        'kategori_produk'   => $kategori_produk,
                        'content' => 'web_admin/produk/index'
                    );
        return view('web_admin/layout/wrapper',$data);
    }

    // Tambah
    public function tambah()
    {
        if(Session()->get('username')=="") { return redirect('login')->with(['warning' => 'Mohon maaf, Anda belum login']);}
        $kategori_produk    = DB::table('kategori_produk')->orderBy('urutan','ASC')->get();

        $data = array(  'title'             => 'Tambah Produk',
                        'kategori_produk'   => $kategori_produk,
                        'content' => 'web_admin/produk/tambah'
                    );
        return view('web_admin/layout/wrapper',$data);
    }

    // detail
    public function detail($id_produk) {
        if(Session()->get('username')=="") { return redirect('login')->with(['warning' => 'Mohon maaf, Anda belum login']);}
        $produk = Web_Produk_model::with('detail_sub.detail_histori')
                                ->with('produk_kategori')
                                ->where('id_produk', $id_produk)
                                ->first();
                                               
        $dataChart = array();
        foreach ($produk->detail_sub as $key => $value) {
          foreach ($value->detail_histori as $keySub => $valueSub) {
            $dataChart[$value->nama_produk_detail]['tanggal'][$keySub] = $valueSub->tanggal;
            $dataChart[$value->nama_produk_detail]['harga'][$keySub] = $valueSub->harga;
          }
        }

        $data = array(  'title'             => 'Detail Produk',
                'produk'            => $produk,
                'dataChart'            => $dataChart,
                'content' => 'web_admin/produk/detail'
            );
        return view('web_admin/layout/wrapper',$data);
    }

    // edit
    public function edit($id_produk)
    {
        if(Session()->get('username')=="") { return redirect('login')->with(['warning' => 'Mohon maaf, Anda belum login']);}
        $myproduk           = new Web_Produk_model();
        $produk             = Web_Produk_model::with('detail_sub')
                                ->with('produk_kategori')
                                ->where('id_produk', $id_produk)
                                ->first();

        $kategori_produk    = DB::table('kategori_produk')->orderBy('urutan','ASC')->get();

        $data = array(  'title'             => 'Edit Produk',
                        'produk'            => $produk,
                        'kategori_produk'   => $kategori_produk,
                        'content' => 'web_admin/produk/edit'
                    );
        return view('web_admin/layout/wrapper',$data);
    }

    // tambah
    public function tambah_proses(Request $request)
    {
        if(Session()->get('username')=="") { return redirect('login')->with(['warning' => 'Mohon maaf, Anda belum login']);}
        request()->validate([
                            'nama_produk'   => 'required|unique:produk',
                            'tanggal'       => 'required',
                            'satuan'       => 'required'
                            ]);
        $slug_nama_produk = Str::slug($request->nama_produk, '-');
        $kategori_produk    = DB::table('kategori_produk')->orderBy('urutan','ASC')->get();
        foreach($kategori_produk as $val) {
            $id_param = $val->id_kategori_produk;
            DB::table('produk')->insert([
               'id_user'                => Session()->get('id_user'),
                'id_kategori_produk'    => $val->id_kategori_produk,
                'slug_produk'           => $slug_nama_produk,
                'nama_produk'           => $request->nama_produk,
                'status_produk'         => 'Publish',
                'satuan'                => $request->satuan,
                'tanggal_post'          => date('Y-m-d H:i:s')
            ]);

            $id = DB::getPdo()->lastInsertId();

            if($request->nama_sub_produk != null && $request->harga_sub != null) {
                if (!empty($id)) {
                    foreach ($request->nama_sub_produk as $key => $val) {
                        if($val != null) {
                            $data = array('id_produk' => $id,
                            'nama_produk_detail' => $request->nama_sub_produk[$key],
                            'harga_minggu_lalu' => 0,
                            'harga_minggu_ini' => $request->harga_sub[$key],
                            'tanggal' => $request->tanggal
                            );
                            Web_Produk_Detail_model::insert($data);
                        }

                    }
                }
            } else {
                $data = array('id_produk' => $id,
                            'nama_produk_detail' => '-',
                            'harga_minggu_lalu' => 0,
                            'harga_minggu_ini' => $request->harga_produk,
                            'tanggal' => $request->tanggal
                        );
                            Web_Produk_Detail_model::insert($data);
            }
        }

        return redirect('backend/produk/'.$id_param)->with(['sukses' => 'Data telah ditambah']);
    }

    // edit
    public function edit_proses(Request $request)
    {
        if(Session()->get('username')=="") { return redirect('login')->with(['warning' => 'Mohon maaf, Anda belum login']);}
        request()->validate([
                            'nama_produk'   => 'required',
                            ]);

            $data_update = Web_Produk_model::with('detail_sub')->where('id_produk',$request->id_produk)->first();
            $slug_nama_produk = Str::slug($request->nama_produk, '-');
            DB::table('produk')->where('id_produk',$request->id_produk)->update([
                'id_user'                => Session()->get('id_user'),
                'id_kategori_produk'    => $request->id_kategori_produk,
                'slug_produk'           => $slug_nama_produk,
                'nama_produk'           => $request->nama_produk,
                'status_produk'         => $request->status_produk,
                'tanggal_post'          => date('Y-m-d H:i:s')
            ]);

            if(is_array($request->harga_minggu_lalu)) {
                foreach ($request->nama_sub_produk as $key => $val) {
                    DB::table('produk_detail')->where('id_produk_detail',$data_update->detail_sub[$key]->id_produk_detail)->update([
                        'nama_produk_detail' => $request->nama_sub_produk[$key],
                        'harga_minggu_lalu' => $request->harga_minggu_lalu[$key],
                        'harga_minggu_ini' => $request->harga_minggu_ini[$key],
                        'tanggal' => date('Y-m-d H:i:s')
                    ]);

                    $cekhistori = Web_Produk_Detail_Histori_model::where('id_produk_detail', $data_update->detail_sub[$key]->id_produk_detail)->first();

                    if(empty($cekhistori)) {
                        $data = [
                                    [
                                    'id_produk_detail' => $data_update->detail_sub[$key]->id_produk_detail,
                                    'harga' => $request->harga_minggu_lalu[$key],
                                    'tanggal' => $data_update->detail_sub[$key]->tanggal,
                                    ],
                                    [
                                    'id_produk_detail' => $data_update->detail_sub[$key]->id_produk_detail,
                                    'harga' => $request->harga_minggu_ini[$key],
                                    'tanggal' => date('Y-m-d H:i:s'),
                                    ]
                                ];
                        Web_Produk_Detail_Histori_model::insert($data);
                    } else {
                        $data = [
                                    [
                                    'id_produk_detail' => $data_update->detail_sub[$key]->id_produk_detail,
                                    'harga' => $request->harga_minggu_ini[$key],
                                    'tanggal' => date('Y-m-d H:i:s'),
                                    ]
                                ];
                        Web_Produk_Detail_Histori_model::insert($data);
                    }
                }
            } else {
                  DB::table('produk_detail')->where('id_produk_detail',$data_update->detail_sub[0]->id_produk_detail)->update([
                      'nama_produk_detail' => '-',
                      'harga_minggu_lalu' => $request->harga_minggu_lalu,
                      'harga_minggu_ini' => $request->harga_minggu_ini,
                      'tanggal' => date('Y-m-d H:i:s')
                  ]);

                  $cekhistori = Web_Produk_Detail_Histori_model::where('id_produk_detail', $data_update->detail_sub[0]->id_produk_detail)->first();
                  if(empty($cekhistori)) {
                    $data = [
                                [
                                  'id_produk_detail' => $data_update->detail_sub[0]->id_produk_detail,
                                  'harga' => $request->harga_minggu_lalu,
                                  'tanggal' => $data_update->detail_sub[0]->tanggal,
                                ],
                                [
                                  'id_produk_detail' => $data_update->detail_sub[0]->id_produk_detail,
                                  'harga' => $request->harga_minggu_ini,
                                  'tanggal' => date('Y-m-d H:i:s'),
                                ]
                            ];
                    Web_Produk_Detail_Histori_model::insert($data);
                  } else {
                    $data = [
                                [
                                  'id_produk_detail' => $data_update->detail_sub[0]->id_produk_detail,
                                  'harga' => $request->harga_minggu_ini,
                                  'tanggal' => date('Y-m-d H:i:s'),
                                ]
                            ];
                    Web_Produk_Detail_Histori_model::insert($data);
                  }
            }

        return redirect('backend/produk/'.$request->id_kategori_produk)->with(['sukses' => 'Data telah ditambah']);
    }

    // Delete
    public function delete($id_produk)
    {

        if(Session()->get('username')=="") { return redirect('login')->with(['warning' => 'Mohon maaf, Anda belum login']);}

        Web_Produk_model::where('id_produk',$id_produk)->delete();
        $pro_detailID = Web_Produk_Detail_model::selectRaw('id_produk_detail')->where('id_produk',$id_produk)->first();
        Web_Produk_Detail_model::where('id_produk',$id_produk)->delete();
        if(!empty($pro_detailID)) {
          Web_Produk_Detail_Histori_model::where('id_produk_detail',$pro_detailID->id_produk_detail)->delete();
        }

        return redirect()->route('pro.list', ['id' => 6])->with(['sukses' => 'Data telah dihapus']);
    }



    public static function getAVGMultiple($param) {
        $produk = Web_Produk_model::with('detail_sub')
                    ->where('slug_produk', $param)
                    ->orderBy('produk.id_produk','ASC')
                    ->get();

        // foreach($produk[0] as $val) {
        //     dd($val);
            foreach($produk[0]->detail_sub as $k => $v) {
                $html = '<td>';
                $html .= $v->nama_produk_detail;
                $html .= '</td>';

                return $html;
            }
        // }
    }

    public static function getAVGMingguLalu($param) {
        $produk = Web_Produk_model::with('detail_sub')
                    ->where('slug_produk', $param)
                    ->orderBy('produk.id_produk','ASC')
                    ->get();
        $total = 0;
        $pembagi = count($produk);
        foreach($produk as $key => $val) {
                $total += $val->detail_sub[0]->harga_minggu_lalu;
        }

        $avg = $total/$pembagi;

        return $avg;
    }

    public static function getAVGMingguIni($param) {
        $produk = Web_Produk_model::with('detail_sub')
                    ->where('slug_produk', $param)
                    ->orderBy('produk.id_produk','ASC')
                    ->get();
        $total = 0;
        $pembagi = count($produk);
        foreach($produk as $key => $val) {
                $total += $val->detail_sub[0]->harga_minggu_ini;
        }

        $avg = $total/$pembagi;

        return $avg;
    }
}
