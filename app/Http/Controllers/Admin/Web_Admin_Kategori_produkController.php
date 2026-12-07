<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Image;

class Web_Admin_Kategori_produkController extends Controller
{
    // Index
    public function index()
    {
    	if(Session()->get('username')=="") { return redirect('login')->with(['warning' => 'Mohon maaf, Anda belum login']);}
		$kategori_produk 	= DB::table('kategori_produk')->orderBy('urutan','ASC')->get();

		$data = array(  'title'             => 'Lokasi Pendataan',
						'kategori_produk'	=> $kategori_produk,
                        'content' => 'web_admin/kategori_produk/index'
                    );
        return view('web_admin/layout/wrapper',$data);
    }

    // tambah
    public function tambah(Request $request)
    {
    	if(Session()->get('username')=="") { return redirect('login')->with(['warning' => 'Mohon maaf, Anda belum login']);}
    	request()->validate([
					        'nama_kategori_produk' => 'required|unique:kategori_produk',
					        'urutan' 		       => 'required'
                            // 'gambar'               => 'required|file|image|mimes:jpeg,png,jpg|max:2048',
					        ]);
        // UPLOAD START
        // $image                  = $request->file('gambar');
        // $filenamewithextension  = $request->file('gambar')->getClientOriginalName();
        // $filename               = pathinfo($filenamewithextension, PATHINFO_FILENAME);
        // $input['nama_file']     = Str::slug($filename, '-').'-'.time().'.'.$image->getClientOriginalExtension();
        // $destinationPath        = public_path('upload/image/thumbs/');
        // $img = Image::make($image->getRealPath(),array(
        //     'width'     => 150,
        //     'height'    => 150,
        //     'grayscale' => false
        // ));
        // $img->save($destinationPath.'/'.$input['nama_file']);
        // $destinationPath = public_path('upload/image/');
        // $image->move($destinationPath, $input['nama_file']);
        // END UPLOAD
    	$slug_kategori_produk = Str::slug($request->nama_kategori_produk, '-');
        DB::table('kategori_produk')->insert([
            'nama_kategori_produk'  => $request->nama_kategori_produk,
            'slug_kategori_produk'	=> $slug_kategori_produk,
            'urutan'   		        => $request->urutan,
            'keterangan'            => $request->keterangan
            // 'gambar'                => $input['nama_file']
        ]);
        return redirect('backend/kategori_produk')->with(['sukses' => 'Data telah ditambah']);
    }

    // edit
    public function edit(Request $request)
    {
    	if(Session()->get('username')=="") { return redirect('login')->with(['warning' => 'Mohon maaf, Anda belum login']);}
    	request()->validate([
					        'nama_kategori_produk' => 'required',
					        'urutan'               => 'required'
                            // 'gambar'               => 'file|image|mimes:jpeg,png,jpg|max:2048',
					        ]);
        // UPLOAD START
        // $image                  = $request->file('gambar');
        // if(!empty($image)) {
        //     // UPLOAD START
        //     $filenamewithextension  = $request->file('gambar')->getClientOriginalName();
        //     $filename               = pathinfo($filenamewithextension, PATHINFO_FILENAME);
        //     $input['nama_file']     = Str::slug($filename, '-').'-'.time().'.'.$image->getClientOriginalExtension();
        //     $destinationPath        = public_path('upload/image/thumbs/');
        //     $img = Image::make($image->getRealPath(),array(
        //         'width'     => 150,
        //         'height'    => 150,
        //         'grayscale' => false
        //     ));
        //     $img->save($destinationPath.'/'.$input['nama_file']);
        //     $destinationPath = public_path('upload/image/');
        //     $image->move($destinationPath, $input['nama_file']);
        //     // END UPLOAD
        //     $slug_kategori_produk = Str::slug($request->nama_kategori_produk, '-');
        //     DB::table('kategori_produk')->where('id_kategori_produk',$request->id_kategori_produk)->update([
        //         'nama_kategori_produk'  => $request->nama_kategori_produk,
        //         'slug_kategori_produk'  => $slug_kategori_produk,
        //         'urutan'                => $request->urutan,
        //         'keterangan'            => $request->keterangan,
        //         'gambar'                => $input['nama_file']
        //     ]);
        // }else{
            $slug_kategori_produk = Str::slug($request->nama_kategori_produk, '-');
            DB::table('kategori_produk')->where('id_kategori_produk',$request->id_kategori_produk)->update([
                'nama_kategori_produk'  => $request->nama_kategori_produk,
                'slug_kategori_produk'  => $slug_kategori_produk,
                'urutan'                => $request->urutan,
                'keterangan'            => $request->keterangan
            ]);
        // }
        return redirect('backend/kategori_produk')->with(['sukses' => 'Data telah diupdate']);
    }

    // Delete
    public function delete($id_kategori_produk)
    {
    	if(Session()->get('username')=="") { return redirect('login')->with(['warning' => 'Mohon maaf, Anda belum login']);}
    	DB::table('kategori_produk')->where('id_kategori_produk',$id_kategori_produk)->delete();
    	return redirect('backend/kategori_produk')->with(['sukses' => 'Data telah dihapus']);
    }
}
