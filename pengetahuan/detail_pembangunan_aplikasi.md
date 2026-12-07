# PROMPT PENGEMBANGAN APLIKASI
## SIAP UMKM KLU— Diskoperindag Kabupaten Lombok Utara

---

## 1. RINGKASAN PROYEK

Buatkan aplikasi web **Sistem Informasi Pendataan, Katalog, dan Monitoring UMKM** untuk Dinas Koperasi, Perindustrian, dan Perdagangan (Diskoperindag) Kabupaten Lombok Utara, menggunakan:

- **Backend:** PHP dengan framework **Laravel** (versi terbaru/LTS)
- **Frontend:** **Blade Template Engine** + **Tailwind CSS** (tanpa Livewire, tanpa Vue/React — server-rendered biasa)
- **Database:** **MySQL**
- **Autentikasi:** Laravel Breeze (Blade stack) — login **admin saja** untuk versi ini
- **Scope pengembangan:** **MVP (Minimum Viable Product)** — fitur inti dulu, fitur lanjutan disiapkan strukturnya tapi tidak wajib difungsikan penuh di tahap ini (lihat Fase 2)

Cakupan wilayah: **5 kecamatan** di Kabupaten Lombok Utara — Pemenang, Tanjung, Gangga, Kayangan, Bayan (data ini **fixed**, tidak perlu CRUD, cukup seeder).

---

## 2. AKTOR / PENGGUNA

Untuk versi ini, sistem hanya memiliki **1 role: Admin (Admin Diskoperindag)**.
- Admin login untuk mengelola seluruh data (UMKM, produk, sertifikasi, laporan, pengaturan).
- Struktur database & kode sebaiknya dibuat **mudah dikembangkan** ke role tambahan (Publik/UMKM) di masa depan — misalnya dengan field `role` pada tabel `users` meski saat ini hanya diisi `admin`.

---

## 3. MODUL FASE 1 (MVP — WAJIB DIBANGUN SEKARANG)

### 3.1 Autentikasi Admin
- Login, logout, (opsional) reset password.
- Middleware proteksi seluruh route admin (`/admin/*`).

### 3.2 Dashboard & Statistik (KPI Cards)
Halaman utama admin menampilkan ringkasan:
- Total UMKM terverifikasi vs belum terverifikasi.
- Total produk terdaftar.
- Jumlah produk per status sertifikasi (Halal, PIRT, BPOM, HKI).
- Distribusi UMKM per kecamatan (bisa dalam bentuk chart sederhana — Chart.js via CDN).
- Total nilai transaksi tercatat (dari input manual, akumulasi/sum).

### 3.3 Manajemen Data UMKM
CRUD data pelaku usaha, dengan field minimal:
- Nama UMKM/pemilik, NIK (opsional), nomor HP/WhatsApp, alamat.
- Kecamatan (dropdown fixed: Pemenang, Tanjung, Gangga, Kayangan, Bayan).
- Sektor usaha (dropdown: Kuliner, Kerajinan, Tenun, Perikanan, Pertanian, Mutiara, Pariwisata, Lainnya).
- Foto usaha (upload, wajib).
- Status verifikasi: `belum diverifikasi` / `terverifikasi` (admin bisa ubah status).
- Tanggal didaftarkan.

### 3.4 Manajemen Produk & Sertifikasi
CRUD produk milik UMKM, dengan field:
- Nama produk, deskripsi, harga.
- Foto produk (upload, wajib, minimal 1 foto).
- Relasi ke UMKM (belongsTo).
- Kategori produk (sama seperti sektor usaha di atas, dropdown fixed).
- Status sertifikasi (bisa lebih dari satu, gunakan tabel pivot atau kolom boolean): Halal, PIRT, BPOM, HKI — masing-masing punya status (ada/tidak ada) dan nomor sertifikat (opsional).

### 3.5 Katalog Produk (Read-only, Admin View)
- Halaman daftar seluruh produk dalam bentuk **card** (foto, nama, harga, UMKM pemilik, kecamatan).
- Filter berdasarkan kategori dan kecamatan.
- **Pencarian global** (nama produk / nama UMKM / kategori) — search bar sederhana di navbar admin.
- *(Catatan: di Fase 2, halaman ini akan diduplikasi/dibuka jadi halaman publik tanpa login.)*

### 3.6 Pencatatan Transaksi (Manual)
- Form input manual untuk mencatat estimasi/nilai transaksi UMKM (bukan payment gateway).
- Field: UMKM terkait, nominal, tanggal, keterangan.
- Ditampilkan sebagai akumulasi total di dashboard.

### 3.7 Laporan
- Halaman laporan dengan filter (per kecamatan, per kategori, per rentang tanggal).
- Export ke **PDF** dan/atau **Excel** (gunakan package seperti `barryvdh/laravel-dompdf` dan `maatwebsite/excel`).

### 3.8 Pengaturan
- Halaman sederhana untuk profil admin (ubah nama, email, password).

---

## 4. MODUL FASE 2 (DISIAPKAN STRUKTURNYA, BELUM WAJIB DIFUNGSIKAN PENUH)

Cukup pastikan desain database/kode tidak menutup kemungkinan pengembangan berikut:
- Akses publik (tanpa login) untuk melihat katalog produk.
- Tombol aksi cepat WhatsApp & link marketplace eksternal per produk.
- Statistik adopsi digital UMKM (media sosial, marketplace, website, pelatihan).
- Modul Kemitraan (Hotel/Restoran, Retail, Perbankan, BUMN/BUMD, Komunitas/Kampus).
- Kalender event & promosi (Pasar Lelang, Bazar, Festival).
- Manajemen pelatihan/capacity building UMKM.
- Notifikasi sistem & live chat/helpdesk.
- Payment gateway sungguhan (jika suatu saat dibutuhkan transaksi online riil).

---

## 5. STRUKTUR DATABASE (USULAN AWAL)

Silakan sesuaikan/optimalkan, tapi ini kerangka tabel minimal untuk Fase 1:

- `users` (id, name, email, password, role, timestamps)
- `umkm` (id, nama_usaha, nama_pemilik, no_hp, alamat, kecamatan, sektor_usaha, foto, status_verifikasi, timestamps)
- `produk` (id, umkm_id FK, nama_produk, deskripsi, harga, foto, kategori, timestamps)
- `sertifikasi_produk` (id, produk_id FK, jenis [halal/pirt/bpom/hki], status, nomor_sertifikat, timestamps)
- `transaksi` (id, umkm_id FK, nominal, tanggal, keterangan, timestamps)

Kecamatan dan kategori/sektor usaha cukup disimpan sebagai **enum/konstanta** di kode (bukan tabel terpisah), karena datanya fixed:
- Kecamatan: Pemenang, Tanjung, Gangga, Kayangan, Bayan
- Kategori: Kuliner, Kerajinan, Tenun, Perikanan, Pertanian, Mutiara, Pariwisata, Lainnya

---

## 6. KETENTUAN TEKNIS TAMBAHAN

- Gunakan **Laravel Breeze (Blade version)** untuk scaffolding autentikasi.
- Gunakan **Tailwind CSS** murni untuk styling (tanpa Livewire/Alpine kecuali dibutuhkan interaksi kecil seperti dropdown/modal — boleh pakai Alpine.js ringan untuk itu saja).
- Upload foto disimpan di `storage/app/public`, jangan lupa `php artisan storage:link`.
- Validasi form di sisi server (Laravel Form Request) untuk semua input, terutama upload gambar (jenis file, ukuran maksimal).
- Gunakan **seeder** untuk data awal (misal beberapa contoh UMKM & produk dummy untuk testing).
- Terapkan **pagination** pada semua list data (UMKM, produk, transaksi).
- UI harus rapi dan modern menggunakan komponen Tailwind (card, table, badge status, dsb) — buat layout admin dengan sidebar navigasi.
- Ikuti konvensi Laravel: gunakan Eloquent Model + Relationship, Controller resource, Route resource, Migration, dan Form Request.

---

## 7. LANGKAH PENGERJAAN YANG DIHARAPKAN

1. Setup project Laravel baru + install Breeze (Blade) + Tailwind.
2. Buat migration & model untuk semua tabel di atas beserta relasinya.
3. Buat seeder data dummy.
4. Buat CRUD Data UMKM (lengkap dengan upload foto & verifikasi status).
5. Buat CRUD Produk & Sertifikasi (relasi ke UMKM).
6. Buat halaman Katalog Produk (card view + filter + search).
7. Buat modul Pencatatan Transaksi.
8. Buat Dashboard dengan KPI cards & chart statistik.
9. Buat fitur Laporan (export PDF/Excel).
10. Buat halaman Pengaturan profil admin.
11. Rapikan layout keseluruhan (sidebar, navbar, responsive dasar).

---

*Prompt ini disusun berdasarkan hasil wawancara analisis kebutuhan (requirement gathering) sebelumnya. Jika ada penyesuaian scope, silakan edit bagian modul Fase 1/Fase 2 sesuai kebutuhan.*
