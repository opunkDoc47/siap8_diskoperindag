<?php
use Illuminate\Support\Facades\DB;
use App\Models\Web_Nav_model;
$site                 = DB::table('konfigurasi')->first();
// Produk
$myproduk             = new \App\Models\Web_Nav_model();
$nav_kategori_produk  = $myproduk->nav_produk();
// Nav profil
$myprofil             = new \App\Models\Web_Nav_model();
$nav_profil           = $myproduk->nav_profil();
$nav_berita           = $myproduk->nav_cat_berita();
$nav_bidang           = $myproduk->nav_bidang();

?>
<!-- ======= Header ======= -->
  <header id="header" class="fixed-top d-flex align-items-center">
    <div class="container d-flex align-items-center">

      <div class="logo mr-auto">
        <h1 class="text-light"><a href="{{ asset('/') }}"><span>
          <img src="{{ asset('upload/image/'.$site->logo) }}" alt="Diskoprindag" style="min-height: 50px; width: auto;">
        </span></a></h1>
      </div>

      <nav class="nav-menu d-none d-lg-block">
        <ul>

            <li class="active"><a href="{{ asset('/') }}">Beranda</a></li>
            <li class="drop-down"><a href="#">Profil</a>
              <ul>
                <?php foreach($nav_profil as $nav_profil) { ?>
                <li><a href="{{ asset('berita/read/'.$nav_profil->slug_berita) }}"><?php echo $nav_profil->judul_berita ?></a></li>
                <?php } ?>
              </ul>
            </li>
            <li class="drop-down"><a href="#">Bidang</a>
              <ul>
                <?php foreach($nav_bidang as $nav_bidang) { ?>
                <li><a href="{{ asset('bidang/semua/'.$nav_bidang->bidang) }}"><?php echo $nav_bidang->bidang ?></a></li>
                <?php } ?>
              </ul>
            </li>
            <li class="drop-down"><a href="#">Berita</a>
              <ul>
                <?php foreach($nav_berita as $nkp) { ?>
                <li><a href="{{ asset('berita/kategori/'.$nkp->id_kategori) }}"><?php echo $nkp->nama_kategori ?></a></li>
                <?php } ?>
                <li><a href="#"><hr style="margin: 0; padding: 0;"></a></li>
                <li><a href="{{ asset('berita') }}">Semua Berita</a></li>
              </ul>
            </li>
            <!-- <li class="drop-down"><a href="#">Komoditi</a>
              <ul>
                <li><a href="{{ asset('produk') }}">Tabel Komoditi</a></li>
                <li><a href="{{ asset('produk/chart') }}">Grafik Komoditi</a></li>
              </ul>
            </li> -->
            <li class="drop-down"><a href="#">Galeri</a>
              <ul>
{{--                <li><a href="{{ asset('video') }}">Video Youtube</a></li>--}}
                <li><a href="{{ asset('galeri') }}">Galeri Gambar</a></li>
              </ul>
            </li>
            <li><a href="{{ asset('download') }}">Data</a></li>
            <li><a href="{{ asset('kontak') }}">Kontak</a></li>
            <li><a href="{{ asset('siap-umkm') }}">Produk UMKM</a></li>


        </ul>
      </nav><!-- .nav-menu -->

    </div>
  </header><!-- End Header --><!-- ======= Hero Section ======= -->
