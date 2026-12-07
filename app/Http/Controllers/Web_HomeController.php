<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Web_Produk_model;
use App\Models\Web_Produk_Detail_model;
use App\Models\Web_Rekening_model;
use App\Models\Web_Berita_model;
use App\Models\Web_Pemesanan_model;
use PDF;

class Web_HomeController extends Controller
{
    // Homepage
    public function index()
    {
        $site = DB::table('konfigurasi')->first();
        $slider = DB::table('galeri')->where('jenis_galeri', 'Homepage')->limit(5)->orderBy('id_galeri', 'DESC')->get();
        $model = new Web_Produk_model();
        // $produks = $model->listing();
        $produks = DB::table('produk_rata_rata')
            ->select('id_pro_rata', 'nama_produk', 'lokal', 'luar',
                DB::raw("AVG(harga_minggu_lalu) as avg_minggu_lalu"),
                DB::raw("AVG(harga_minggu_ini) as avg_minggu_ini")
            )
            ->groupBy('nama_produk')
            ->orderBy(DB::raw("SUM(id_pro_rata)"), 'asc')
            ->get();

        $news = new Web_Berita_model();
        $berita = $news->home();
        $kategori_produk = DB::table('kategori_produk')->orderBy('urutan', 'ASC')->get();
        $tampPasar = array();
        foreach ($kategori_produk as $val) {
            $tampPasar[$val->slug_kategori_produk][] = Web_Produk_model::with('detail_sub')
                ->with('produk_kategori')
                ->where('id_kategori_produk', $val->id_kategori_produk)
                ->orderBy('produk.id_produk', 'ASC')
                ->get();
        }

        $grafik = Web_Produk_model::with('detail_sub.detail_histori')->orderBy('tanggal_post', 'desc')->get()->random(10);

        $dataChart = array();
        foreach ($grafik as $key1 => $val) {
            foreach ($val->detail_sub as $key => $value) {
                foreach ($value->detail_histori as $keySub => $valueSub) {
                    $dataChart[$val->nama_produk][$value->nama_produk_detail]['tanggal'][$keySub] = $valueSub->tanggal;
                    $dataChart[$val->nama_produk][$value->nama_produk_detail]['harga'][$keySub] = $valueSub->harga;
                }
            }
        }

        $data = array('title' => $site->namaweb . ' - Beranda',
            'deskripsi' => $site->namaweb . ' - ' . $site->tagline,
            'keywords' => $site->namaweb . ' - ' . $site->tagline,
            'slider' => $slider,
            'site' => $site,
            'produks' => $produks,
            'perPasar' => $tampPasar,
            'berita' => $berita,
            'dataChart' => $dataChart,
            'content' => 'web_home/index'
        );
        return view('web_layout/wrapper', $data);
    }

    public function grafik() {
        $site   = DB::table('konfigurasi')->first();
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

        $data = array(  'title'     => 'Grafik Perkembangan Harga Pasar',
            'deskripsi' => 'Grafik Perkembangan Harga Pasar',
            'keywords'  => 'Grafik Perkembangan Harga Pasar',
            'site'      => $site,
            'dataChart' => $dataChart,
            'content' => 'web_home/grafik'
        );
        return view('web_layout/wrapper',$data);
    }

    // kontak
    public function kontak()
    {
        $site = DB::table('konfigurasi')->first();
        $model = new Web_Produk_model();
        $produk = $model->listing();

        $data = array('title' => 'Kontak Kami: ' . $site->namaweb . ' - ' . $site->tagline,
            'deskripsi' => 'Kontak ' . $site->namaweb,
            'keywords' => 'Kontak ' . $site->namaweb,
            'site' => $site,
            'produk' => $produk,
            'content' => 'web_home/kontak'
        );
        return view('web_layout/wrapper', $data);
    }

    // pemesanan
    public function pemesanan()
    {
        $site = DB::table('konfigurasi')->first();
        $model = new Web_Produk_model();
        $produk = $model->listing();

        $data = array('title' => 'Formulir Pemesanan',
            'deskripsi' => 'Formulir Pemesanan',
            'keywords' => 'Formulir Pemesanan',
            'site' => $site,
            'produk' => $produk,
            'content' => 'web_home/pemesanan'
        );
        return view('web_layout/wrapper', $data);
    }

    // Proses
    public function proses_pemesanan(Request $request)
    {
        $model = new Web_Produk_model();
        // insert data ke table pegawai
        $produk = $model->detail($request->id_produk);
        $pesan = new Web_Pemesanan_model();
        $check = $pesan->nomor_akhir();
        if ($check) {
            $nomor_transaksi = $check->nomor_transaksi + 1;
        } else {
            $nomor_transaksi = 1;
        }

        if ($nomor_transaksi < 10) {
            $kode_transaksi = date('Ymd') . '000' . $nomor_transaksi;
        } elseif ($nomor_transaksi < 100) {
            $kode_transaksi = date('Ymd') . '00' . $nomor_transaksi;
        } elseif ($nomor_transaksi < 1000) {
            $kode_transaksi = date('Ymd') . '0' . $nomor_transaksi;
        } elseif ($nomor_transaksi < 1000) {
            $kode_transaksi = date('Ymd') . $nomor_transaksi;
        }
        $kd_tansaksi = 'JWM' . $kode_transaksi;
        $token_transaksi = Str::random(32);

        DB::table('pemesanan')->insert([
            'id_produk' => $request->id_produk,
            'kode_transaksi' => $kd_tansaksi,
            'token_transaksi' => $token_transaksi,
            'tanggal_order' => date('Y-m-d'),
            'status_pemesanan' => 'Menunggu',
            'nomor_transaksi' => $nomor_transaksi,
            'nama_pemesan' => $request->nama_pemesan,
            'telepon_pemesan' => $request->telepon_pemesan,
            'email_pemesan' => $request->email_pemesan,
            'alamat' => $request->alamat,
            'jumlah_produk' => $request->jumlah_produk,
            'harga_produk' => $produk->harga_jual,
            'total_harga' => $request->jumlah_produk * $produk->harga_jual,
            'tanggal_pemesanan' => date('Y-m-d H:i:s'),
            'tanggal_post' => date('Y-m-d H:i:s')
        ]);
        // alihkan halaman ke halaman pegawai
        return redirect('berhasil/' . $token_transaksi);
        // End proses
    }

    // konfirmasi
    public function berhasil($token_transaksi)
    {
        $site = DB::table('konfigurasi')->first();
        $model = new Web_Pemesanan_model();
        $pemesanan = $model->token_transaksi($token_transaksi);

        $data = array('title' => 'Pemesanan Berhasil',
            'deskripsi' => 'Pemesanan Berhasil',
            'keywords' => 'Pemesanan Berhasil',
            'site' => $site,
            'pemesanan' => $pemesanan,
            'content' => 'web_home/berhasil'
        );
        return view('web_layout/wrapper', $data);
    }

    // cetak
    public function cetak($token_transaksi)
    {
        $site = DB::table('konfigurasi')->first();
        $model = new Web_Pemesanan_model();
        $pemesanan = $model->token_transaksi($token_transaksi);

        $data = array('title' => 'Cetak Pemesanan',
            'deskripsi' => 'Cetak Pemesanan Berhasil',
            'keywords' => 'Cetak Pemesanan Berhasil',
            'site' => $site,
            'pemesanan' => $pemesanan
        );
        $config = ['format' => 'A4-P', // Landscape
            // 'margin_top' => 0
        ];
        $pdf = PDF::loadview('home/cetak', $data, [], $config);
        // OR :: $pdf = PDF::loadview('pdf_data_member',$data,[],['format' => 'A4-L']);
        $nama_file = $pemesanan->kode_transaksi . '.pdf';
        return $pdf->stream($nama_file, 'I');
    }

    // Testimoni
    public function testimoni()
    {

    }

    // konfirmasi
    public function konfirmasi()
    {
        $site = DB::table('konfigurasi')->first();
        $model = new Web_Rekening_model();
        $rekening = $model->listing();

        if (isset($_GET['token_transaksi'])) {
            $token_transaksi = $_GET['token_transaksi'];
            $model = new Web_Pemesanan_model();
            $pemesanan = $model->token_transaksi($token_transaksi);
        } else {
            $pemesanan = '';
        }

        $data = array('title' => 'Konfirmasi Pembayaran',
            'deskripsi' => 'Konfirmasi Pembayaran',
            'keywords' => 'Konfirmasi Pembayaran',
            'site' => $site,
            'rekening' => $rekening,
            'pemesanan' => $pemesanan,
            'content' => 'web_home/konfirmasi'
        );
        return view('web_layout/wrapper', $data);
    }

    // pembayaran
    public function pembayaran()
    {
        $site = DB::table('konfigurasi')->first();
        $model = new Web_Rekening_model();
        $rekening = $model->listing();

        $data = array('title' => 'Metode Pembayaran',
            'deskripsi' => 'Metode Pembayaran',
            'keywords' => 'Metode Pembayaran',
            'site' => $site,
            'rekening' => $rekening,
            'content' => 'web_home/pembayaran'
        );
        return view('web_layout/wrapper', $data);
    }
}
