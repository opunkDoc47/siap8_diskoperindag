<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Web_Download_model;

class Web_DownloadController extends Controller
{
    // Main page
    public function index()
    {
        $download = DB::table('download')
                    ->join('kategori_download', 'kategori_download.id_kategori_download', '=', 'download.id_kategori_download','LEFT')
                    ->select('download.*', 'kategori_download.nama_kategori_download')
                    ->orderBy('download.id_download','DESC')
                    ->paginate(10);

		$data = array(  'title'		=> 'Data Unduhan File',
						'deskripsi'	=> 'Data Unduhan File',
						'keywords'	=> 'Data Unduhan File',
						'downloads'	=> $download,
                        'content' => 'web_download/index'
                    );
        return view('web_layout/wrapper',$data);
    }

     // Unduh
    public function unduh($id_download)
    {
        $mydownload = new Web_Download_model();
        $download   = $mydownload->detail($id_download);
        $hits       = $download->hits+1;
        DB::table('download')->where('id_download',$download->id_download)->update([
            'hits'      => $hits
        ]);
        $pathToFile           = asset('upload/file/'.$download->gambar);
        return response()->download($pathToFile, $download->gambar);
    }

}
