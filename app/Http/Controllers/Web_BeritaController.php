<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Web_Berita_model;

class Web_BeritaController extends Controller
{
    // Beritapage
    public function index()
    {
    	$site 	= DB::table('konfigurasi')->first();
    	$slider = DB::table('galeri')->where('jenis_galeri','Beritapage')->orderBy('id_galeri', 'DESC')->first();
    	// $berita = DB::table('berita')->where('status_berita','Publish')->orderBy('id_berita', 'DESC')->get();
    	$model 	= new Web_Berita_model();
		$berita = $model->listing();

        $data = array(  'title'     => $site->namaweb.' - Berita',
                        'deskripsi' => $site->namaweb.' - '.$site->tagline,
                        'keywords'  => $site->namaweb.' - '.$site->tagline,
                        'slider'    => $slider,
                        'site'		=> $site,
                        'beritas'	=> $berita,
                        'content' => 'web_berita/index'
                    );
        return view('web_layout/wrapper',$data);
    }

    // kontak
    public function read($slug_berita)
    {
        $site   = DB::table('konfigurasi')->first();
        $slider = DB::table('galeri')->where('jenis_galeri','Beritapage')->orderBy('id_galeri', 'DESC')->first();
        // $berita = DB::table('berita')->where('status_berita','Publish')->orderBy('id_berita', 'DESC')->get();
        $model  = new Web_Berita_model();
        $berita = $model->read($slug_berita);

        $data = array(  'title'     => $berita->judul_berita,
                        'deskripsi' => $berita->judul_berita,
                        'keywords'  => $berita->judul_berita,
                        'slider'    => $slider,
                        'site'      => $site,
                        'berita'    => $berita,
                        'content' => 'web_berita/read'
                    );
        return view('web_layout/wrapper',$data);
    }
    
    public function kategori($id_berita)
    {
        $site   = DB::table('konfigurasi')->first();
        $model  = new Web_Berita_model();
        $berita = $model->all_kategori($id_berita);

        $data = array(  'title'     => (is_array($berita) ? $berita[0]->nama_kategori : ''),
                        'deskripsi' => (is_array($berita) ? $berita[0]->nama_kategori : ''),
                        'keywords'  => (is_array($berita) ? $berita[0]->nama_kategori : ''),
                        'site'      => $site,
                        'beritas'    => $berita,
                        'content' => 'web_berita/kategori'
                    );
        return view('web_layout/wrapper',$data);
    }
  
  public function bidang($bidang) {
    	$site   = DB::table('konfigurasi')->first();
        $model  = new Web_Berita_model();
        $berita = $model->all_bidang($bidang);

        $data = array(  'title'     => (is_array($berita) ? $berita[0]->bidang : ''),
                        'deskripsi' => (is_array($berita) ? $berita[0]->bidang : ''),
                        'keywords'  => (is_array($berita) ? $berita[0]->bidang : ''),
                        'site'      => $site,
                        'beritas'    => $berita,
                        'content' => 'web_berita/bidang'
                    );
        return view('web_layout/wrapper',$data);
  }
}