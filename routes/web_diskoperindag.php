<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web_HomeController;
use App\Http\Controllers\Web_LoginController;
use App\Http\Controllers\Web_BeritaController;
use App\Http\Controllers\Web_DownloadController;
use App\Http\Controllers\Web_GaleriController;
use App\Http\Controllers\Web_VideoController;
use App\Http\Controllers\Web_ProdukController;
use App\Http\Controllers\Admin\Web_Admin_DasborController;
use App\Http\Controllers\Admin\Web_Admin_PemesananController;
use App\Http\Controllers\Admin\Web_Admin_UserController;
use App\Http\Controllers\Admin\Web_Admin_KonfigurasiController;
use App\Http\Controllers\Admin\Web_Admin_BeritaController;
use App\Http\Controllers\Admin\Web_Admin_RekeningController;
use App\Http\Controllers\Admin\Web_Admin_KategoriController;
use App\Http\Controllers\Admin\Web_Admin_VideoController;
use App\Http\Controllers\Admin\Web_Admin_Kategori_produkController;
use App\Http\Controllers\Admin\Web_Admin_Kategori_downloadController;
use App\Http\Controllers\Admin\Web_Admin_Kategori_galeriController;
use App\Http\Controllers\Admin\Web_Admin_ProdukController;
use App\Http\Controllers\Admin\Web_Admin_GaleriController;
use App\Http\Controllers\Admin\Web_Admin_DownloadController;

/*
|--------------------------------------------------------------------------
| Web Diskoperindag Routes (Proyek 1)
|--------------------------------------------------------------------------
*/

/* FRONT END */
Route::get('/', [Web_HomeController::class, 'index'])->name('home.front');
Route::get('home', [Web_HomeController::class, 'index'])->name('web.home');
Route::get('kontak', [Web_HomeController::class, 'kontak'])->name('web.kontak');
Route::get('pemesanan', [Web_HomeController::class, 'pemesanan'])->name('web.pemesanan');
Route::get('konfirmasi', [Web_HomeController::class, 'konfirmasi'])->name('web.konfirmasi');
Route::get('pembayaran', [Web_HomeController::class, 'pembayaran'])->name('web.pembayaran');
Route::post('proses_pemesanan', [Web_HomeController::class, 'proses_pemesanan'])->name('web.proses_pemesanan');
Route::get('berhasil/{par1}', [Web_HomeController::class, 'berhasil'])->name('web.berhasil');
Route::get('cetak/{par1}', [Web_HomeController::class, 'cetak'])->name('web.cetak');

// Login Web Diskoperindag
Route::get('login', [Web_LoginController::class, 'index'])->name('web.login');
Route::post('login/cek', [Web_LoginController::class, 'cek'])->name('web.login.cek');
Route::get('login/lupa', [Web_LoginController::class, 'lupa'])->name('web.login.lupa');
Route::get('login/logout', [Web_LoginController::class, 'logout'])->name('web.login.logout');

// Berita
Route::get('berita', [Web_BeritaController::class, 'index'])->name('home.berita');
Route::get('berita/read/{par1}', [Web_BeritaController::class, 'read'])->name('web.berita.read');
Route::get('berita/kategori/{par1}', [Web_BeritaController::class, 'kategori'])->name('web.berita.kategori');

// Bidang
Route::get('bidang/semua/{par1}', [Web_BeritaController::class, 'bidang'])->name('web.bidang.semua');

// Download
Route::get('download', [Web_DownloadController::class, 'index'])->name('web.download');
Route::get('download/unduh/{par1}', [Web_DownloadController::class, 'unduh'])->name('web.download.unduh');

// Galeri
Route::get('galeri', [Web_GaleriController::class, 'index'])->name('web.galeri');
Route::get('galeri/detail/{par1}', [Web_GaleriController::class, 'detail'])->name('web.galeri.detail');

// Video
Route::get('video', [Web_VideoController::class, 'index'])->name('web.video');
Route::get('video/detail/{par1}', [Web_VideoController::class, 'detail'])->name('web.video.detail');

// Produk Komoditi
Route::get('produk', [Web_ProdukController::class, 'index'])->name('web.produk');
Route::get('produk/chart', [Web_ProdukController::class, 'chart'])->name('web.produk.chart');
Route::post('produk/chart/proses', [Web_ProdukController::class, 'chartById'])->name('web.produk.chart.proses');
Route::get('produk/kategori/{par1}', [Web_ProdukController::class, 'kategori'])->name('web.produk.kategori');
Route::get('produk/detail/{par1}', [Web_ProdukController::class, 'detail'])->name('web.produk.detail');
Route::get('produk/cetak/{par1}', [Web_ProdukController::class, 'cetak'])->name('web.produk.cetak');

// Grafik
Route::get('grafik', [Web_HomeController::class, 'grafik'])->name('web.grafik');
/* END FRONT END */

/* BACK END (Admin Web Diskoperindag) */
Route::group([], function () {
    // Dasbor
    Route::get('backend/dasbor', [Web_Admin_DasborController::class, 'index'])->name('web.admin.dasbor');
    Route::get('backend/dasbor/konfigurasi', [Web_Admin_DasborController::class, 'konfigurasi'])->name('web.admin.dasbor.konfigurasi');

    // Pemesanan
    Route::get('backend/pemesanan', [Web_Admin_PemesananController::class, 'index'])->name('web.admin.pemesanan');
    Route::get('backend/pemesanan/tambah', [Web_Admin_PemesananController::class, 'tambah'])->name('web.admin.pemesanan.tambah');
    Route::get('backend/pemesanan/detail/{par1}', [Web_Admin_PemesananController::class, 'detail'])->name('web.admin.pemesanan.detail');
    Route::get('backend/pemesanan/status_pemesanan/{par1}', [Web_Admin_PemesananController::class, 'status_pemesanan'])->name('web.admin.pemesanan.status');
    Route::get('backend/pemesanan/cetak/{par1}', [Web_Admin_PemesananController::class, 'cetak'])->name('web.admin.pemesanan.cetak');
    Route::get('backend/pemesanan/edit/{par1}', [Web_Admin_PemesananController::class, 'edit'])->name('web.admin.pemesanan.edit');
    Route::get('backend/pemesanan/filter/{par1}/{par2}/{par3}', [Web_Admin_PemesananController::class, 'filter'])->name('web.admin.pemesanan.filter');
    Route::get('backend/pemesanan/cari', [Web_Admin_PemesananController::class, 'cari'])->name('web.admin.pemesanan.cari');
    Route::post('backend/pemesanan/proses', [Web_Admin_PemesananController::class, 'proses'])->name('web.admin.pemesanan.proses');
    Route::post('backend/pemesanan/tambah_proses', [Web_Admin_PemesananController::class, 'tambah_proses'])->name('web.admin.pemesanan.tambah_proses');
    Route::post('backend/pemesanan/edit_proses', [Web_Admin_PemesananController::class, 'edit_proses'])->name('web.admin.pemesanan.edit_proses');

    // User
    Route::get('backend/user', [Web_Admin_UserController::class, 'index'])->name('web.admin.user');
    Route::post('backend/user/tambah', [Web_Admin_UserController::class, 'tambah'])->name('web.admin.user.tambah');
    Route::get('backend/user/edit/{par1}', [Web_Admin_UserController::class, 'edit'])->name('web.admin.user.edit');
    Route::post('backend/user/proses_edit', [Web_Admin_UserController::class, 'proses_edit'])->name('web.admin.user.proses_edit');
    Route::get('backend/user/delete/{par1}', [Web_Admin_UserController::class, 'delete'])->name('web.admin.user.delete');
    Route::post('backend/user/proses', [Web_Admin_UserController::class, 'proses'])->name('web.admin.user.proses');

    // Konfigurasi
    Route::get('backend/konfigurasi', [Web_Admin_KonfigurasiController::class, 'index'])->name('web.admin.konfigurasi');
    Route::get('backend/konfigurasi/logo', [Web_Admin_KonfigurasiController::class, 'logo'])->name('web.admin.konfigurasi.logo');
    Route::get('backend/konfigurasi/icon', [Web_Admin_KonfigurasiController::class, 'icon'])->name('web.admin.konfigurasi.icon');
    Route::get('backend/konfigurasi/email', [Web_Admin_KonfigurasiController::class, 'email'])->name('web.admin.konfigurasi.email');
    Route::get('backend/konfigurasi/gambar', [Web_Admin_KonfigurasiController::class, 'gambar'])->name('web.admin.konfigurasi.gambar');
    Route::get('backend/konfigurasi/pembayaran', [Web_Admin_KonfigurasiController::class, 'pembayaran'])->name('web.admin.konfigurasi.pembayaran');
    Route::post('backend/konfigurasi/proses', [Web_Admin_KonfigurasiController::class, 'proses'])->name('web.admin.konfigurasi.proses');
    Route::post('backend/konfigurasi/proses_logo', [Web_Admin_KonfigurasiController::class, 'proses_logo'])->name('web.admin.konfigurasi.proses_logo');
    Route::post('backend/konfigurasi/proses_icon', [Web_Admin_KonfigurasiController::class, 'proses_icon'])->name('web.admin.konfigurasi.proses_icon');
    Route::post('backend/konfigurasi/proses_email', [Web_Admin_KonfigurasiController::class, 'proses_email'])->name('web.admin.konfigurasi.proses_email');
    Route::post('backend/konfigurasi/proses_gambar', [Web_Admin_KonfigurasiController::class, 'proses_gambar'])->name('web.admin.konfigurasi.proses_gambar');
    Route::post('backend/konfigurasi/proses_pembayaran', [Web_Admin_KonfigurasiController::class, 'proses_pembayaran'])->name('web.admin.konfigurasi.proses_pembayaran');

    // Berita
    Route::get('backend/berita', [Web_Admin_BeritaController::class, 'index'])->name('web.admin.berita');
    Route::get('backend/berita/cari', [Web_Admin_BeritaController::class, 'cari'])->name('web.admin.berita.cari');
    Route::get('backend/berita/status_berita/{par1}', [Web_Admin_BeritaController::class, 'status_berita'])->name('web.admin.berita.status');
    Route::get('backend/berita/kategori/{par1}', [Web_Admin_BeritaController::class, 'kategori'])->name('web.admin.berita.kategori');
    Route::get('backend/berita/jenis_berita/{par1}', [Web_Admin_BeritaController::class, 'jenis_berita'])->name('web.admin.berita.jenis');
    Route::get('backend/berita/author/{par1}', [Web_Admin_BeritaController::class, 'author'])->name('web.admin.berita.author');
    Route::get('backend/berita/tambah', [Web_Admin_BeritaController::class, 'tambah'])->name('web.admin.berita.tambah');
    Route::get('backend/berita/edit/{par1}', [Web_Admin_BeritaController::class, 'edit'])->name('web.admin.berita.edit');
    Route::get('backend/berita/delete/{par1}', [Web_Admin_BeritaController::class, 'delete'])->name('web.admin.berita.delete');
    Route::post('backend/berita/tambah_proses', [Web_Admin_BeritaController::class, 'tambah_proses'])->name('web.admin.berita.tambah_proses');
    Route::post('backend/berita/edit_proses', [Web_Admin_BeritaController::class, 'edit_proses'])->name('web.admin.berita.edit_proses');
    Route::post('backend/berita/proses', [Web_Admin_BeritaController::class, 'proses'])->name('web.admin.berita.proses');

    // Rekening
    Route::get('backend/rekening', [Web_Admin_RekeningController::class, 'index'])->name('web.admin.rekening');
    Route::get('backend/rekening/edit/{par1}', [Web_Admin_RekeningController::class, 'edit'])->name('web.admin.rekening.edit');
    Route::post('backend/rekening/tambah', [Web_Admin_RekeningController::class, 'tambah'])->name('web.admin.rekening.tambah');
    Route::post('backend/rekening/proses_edit', [Web_Admin_RekeningController::class, 'proses_edit'])->name('web.admin.rekening.proses_edit');
    Route::get('backend/rekening/delete/{par1}', [Web_Admin_RekeningController::class, 'delete'])->name('web.admin.rekening.delete');
    Route::post('backend/rekening/proses', [Web_Admin_RekeningController::class, 'proses'])->name('web.admin.rekening.proses');

    // Kategori Berita
    Route::get('backend/kategori', [Web_Admin_KategoriController::class, 'index'])->name('web.admin.kategori');
    Route::post('backend/kategori/tambah', [Web_Admin_KategoriController::class, 'tambah'])->name('web.admin.kategori.tambah');
    Route::post('backend/kategori/edit', [Web_Admin_KategoriController::class, 'edit'])->name('web.admin.kategori.edit');
    Route::get('backend/kategori/delete/{par1}', [Web_Admin_KategoriController::class, 'delete'])->name('web.admin.kategori.delete');

    // Video
    Route::get('backend/video', [Web_Admin_VideoController::class, 'index'])->name('web.admin.video');
    Route::get('backend/video/edit/{par1}', [Web_Admin_VideoController::class, 'edit'])->name('web.admin.video.edit');
    Route::post('backend/video/tambah', [Web_Admin_VideoController::class, 'tambah'])->name('web.admin.video.tambah');
    Route::post('backend/video/proses_edit', [Web_Admin_VideoController::class, 'proses_edit'])->name('web.admin.video.proses_edit');
    Route::get('backend/video/delete/{par1}', [Web_Admin_VideoController::class, 'delete'])->name('web.admin.video.delete');
    Route::post('backend/video/proses', [Web_Admin_VideoController::class, 'proses'])->name('web.admin.video.proses');

    // Kategori Produk
    Route::get('backend/kategori_produk', [Web_Admin_Kategori_produkController::class, 'index'])->name('web.admin.kategori_produk');
    Route::post('backend/kategori_produk/tambah', [Web_Admin_Kategori_produkController::class, 'tambah'])->name('web.admin.kategori_produk.tambah');
    Route::post('backend/kategori_produk/edit', [Web_Admin_Kategori_produkController::class, 'edit'])->name('web.admin.kategori_produk.edit');
    Route::get('backend/kategori_produk/delete/{par1}', [Web_Admin_Kategori_produkController::class, 'delete'])->name('web.admin.kategori_produk.delete');

    // Kategori Download
    Route::get('backend/kategori_download', [Web_Admin_Kategori_downloadController::class, 'index'])->name('web.admin.kategori_download');
    Route::post('backend/kategori_download/tambah', [Web_Admin_Kategori_downloadController::class, 'tambah'])->name('web.admin.kategori_download.tambah');
    Route::post('backend/kategori_download/edit', [Web_Admin_Kategori_downloadController::class, 'edit'])->name('web.admin.kategori_download.edit');
    Route::get('backend/kategori_download/delete/{par1}', [Web_Admin_Kategori_downloadController::class, 'delete'])->name('web.admin.kategori_download.delete');

    // Kategori Galeri
    Route::get('backend/kategori_galeri', [Web_Admin_Kategori_galeriController::class, 'index'])->name('web.admin.kategori_galeri');
    Route::post('backend/kategori_galeri/tambah', [Web_Admin_Kategori_galeriController::class, 'tambah'])->name('web.admin.kategori_galeri.tambah');
    Route::post('backend/kategori_galeri/edit', [Web_Admin_Kategori_galeriController::class, 'edit'])->name('web.admin.kategori_galeri.edit');
    Route::get('backend/kategori_galeri/delete/{par1}', [Web_Admin_Kategori_galeriController::class, 'delete'])->name('web.admin.kategori_galeri.delete');

    // Produk
    Route::get('backend/produk/{id?}', [Web_Admin_ProdukController::class, 'index'])->name('pro.list');
    Route::get('backend/produk/cari', [Web_Admin_ProdukController::class, 'cari'])->name('web.admin.produk.cari');
    Route::get('backend/produk/status_produk/{par1}', [Web_Admin_ProdukController::class, 'status_produk'])->name('web.admin.produk.status');
    Route::get('backend/produk/kategori/{par1}', [Web_Admin_ProdukController::class, 'kategori'])->name('web.admin.produk.kategori');
    Route::get('backend/produk/tambah/baru', [Web_Admin_ProdukController::class, 'tambah'])->name('web.admin.produk.tambah');
    Route::get('backend/produk/cetak/{id}', [Web_Admin_ProdukController::class, 'cetak'])->name('pro.cetak');
    Route::get('backend/produk/cetak/rata/all', [Web_Admin_ProdukController::class, 'cetak_rata'])->name('pro.cetak.rata');
    Route::get('backend/produk/rata/all', [Web_Admin_ProdukController::class, 'rata'])->name('pro.rata');
    Route::get('backend/produk/detail/{par1}', [Web_Admin_ProdukController::class, 'detail'])->name('web.admin.produk.detail');
    Route::get('backend/produk/edit/{par1}', [Web_Admin_ProdukController::class, 'edit'])->name('web.admin.produk.edit');
    Route::post('backend/produk/edit/rata/all/{id}', [Web_Admin_ProdukController::class, 'edit_rata'])->name('edit.rata');
    Route::get('backend/produk/delete/{par1}', [Web_Admin_ProdukController::class, 'delete'])->name('web.admin.produk.delete');
    Route::post('backend/produk/tambah_proses', [Web_Admin_ProdukController::class, 'tambah_proses'])->name('web.admin.produk.tambah_proses');
    Route::post('backend/produk/edit_proses', [Web_Admin_ProdukController::class, 'edit_proses'])->name('web.admin.produk.edit_proses');
    Route::post('backend/produk/proses', [Web_Admin_ProdukController::class, 'proses'])->name('web.admin.produk.proses');

    // Galeri
    Route::get('backend/galeri', [Web_Admin_GaleriController::class, 'index'])->name('web.admin.galeri');
    Route::get('backend/galeri/cari', [Web_Admin_GaleriController::class, 'cari'])->name('web.admin.galeri.cari');
    Route::get('backend/galeri/status_galeri/{par1}', [Web_Admin_GaleriController::class, 'status_galeri'])->name('web.admin.galeri.status');
    Route::get('backend/galeri/kategori/{par1}', [Web_Admin_GaleriController::class, 'kategori'])->name('web.admin.galeri.kategori');
    Route::get('backend/galeri/tambah', [Web_Admin_GaleriController::class, 'tambah'])->name('web.admin.galeri.tambah');
    Route::get('backend/galeri/edit/{par1}', [Web_Admin_GaleriController::class, 'edit'])->name('web.admin.galeri.edit');
    Route::get('backend/galeri/delete/{par1}', [Web_Admin_GaleriController::class, 'delete'])->name('web.admin.galeri.delete');
    Route::post('backend/galeri/tambah_proses', [Web_Admin_GaleriController::class, 'tambah_proses'])->name('web.admin.galeri.tambah_proses');
    Route::post('backend/galeri/edit_proses', [Web_Admin_GaleriController::class, 'edit_proses'])->name('web.admin.galeri.edit_proses');
    Route::post('backend/galeri/proses', [Web_Admin_GaleriController::class, 'proses'])->name('web.admin.galeri.proses');

    // Download
    Route::get('backend/download', [Web_Admin_DownloadController::class, 'index'])->name('web.admin.download');
    Route::get('backend/download/cari', [Web_Admin_DownloadController::class, 'cari'])->name('web.admin.download.cari');
    Route::get('backend/download/status_download/{par1}', [Web_Admin_DownloadController::class, 'status_download'])->name('web.admin.download.status');
    Route::get('backend/download/kategori/{par1}', [Web_Admin_DownloadController::class, 'kategori'])->name('web.admin.download.kategori');
    Route::get('backend/download/tambah', [Web_Admin_DownloadController::class, 'tambah'])->name('web.admin.download.tambah');
    Route::get('backend/download/edit/{par1}', [Web_Admin_DownloadController::class, 'edit'])->name('web.admin.download.edit');
    Route::get('backend/download/unduh/{par1}', [Web_Admin_DownloadController::class, 'unduh'])->name('web.admin.download.unduh');
    Route::get('backend/download/delete/{par1}', [Web_Admin_DownloadController::class, 'delete'])->name('web.admin.download.delete');
    Route::post('backend/download/tambah_proses', [Web_Admin_DownloadController::class, 'tambah_proses'])->name('web.admin.download.tambah_proses');
    Route::post('backend/download/edit_proses', [Web_Admin_DownloadController::class, 'edit_proses'])->name('web.admin.download.edit_proses');
    Route::post('backend/download/proses', [Web_Admin_DownloadController::class, 'proses'])->name('web.admin.download.proses');
});
/* END BACK END */
