<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Buku Panduan Penggunaan SIAP UMKM KLU</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 10.5pt;
            color: #1e293b;
            line-height: 1.55;
        }
        .cover {
            text-align: center;
            padding: 70px 25px 40px 25px;
            border: 2px solid #003527;
            border-radius: 10px;
            background-color: #f8fafc;
        }
        .cover-instansi {
            font-size: 13pt;
            font-weight: bold;
            color: #003527;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .cover-sub {
            font-size: 10pt;
            color: #475569;
            margin-bottom: 35px;
        }
        .cover-badge {
            display: inline-block;
            background-color: #dcfce7;
            color: #003527;
            font-weight: bold;
            font-size: 9.5pt;
            padding: 5px 14px;
            border-radius: 20px;
            margin-bottom: 18px;
        }
        .cover-title {
            font-size: 24pt;
            font-weight: bold;
            color: #0f172a;
            margin: 0 0 12px 0;
        }
        .cover-desc {
            font-size: 11pt;
            color: #475569;
            margin-bottom: 40px;
        }
        .page-break {
            page-break-before: always;
        }
        h1 {
            font-size: 15pt;
            color: #003527;
            border-bottom: 2px solid #003527;
            padding-bottom: 5px;
            margin-top: 18px;
            margin-bottom: 12px;
        }
        h2 {
            font-size: 11.5pt;
            color: #064e3b;
            margin-top: 14px;
            margin-bottom: 6px;
        }
        p {
            margin: 0 0 8px 0;
        }
        ul, ol {
            margin: 4px 0 10px 18px;
            padding: 0;
        }
        li {
            margin-bottom: 4px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0 14px 0;
            font-size: 9.5pt;
        }
        table.data-table th {
            background-color: #003527;
            color: #ffffff;
            text-align: left;
            padding: 7px 9px;
            border: 1px solid #003527;
        }
        table.data-table td {
            padding: 7px 9px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
        }
        table.data-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .box-info {
            background-color: #f0fdf4;
            border-left: 4px solid #059669;
            padding: 9px 12px;
            margin: 10px 0;
            font-size: 9.5pt;
        }
        .box-warn {
            background-color: #fffbeb;
            border-left: 4px solid #d97706;
            padding: 9px 12px;
            margin: 10px 0;
            font-size: 9.5pt;
        }
        .flow-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 6px;
            margin: 10px 0 14px 0;
        }
        .flow-step {
            background-color: #eff6ff;
            border: 1px solid #93c5fd;
            border-radius: 6px;
            padding: 8px;
            text-align: center;
            font-size: 9pt;
            width: 22%;
            vertical-align: top;
        }
        .flow-step strong {
            display: block;
            color: #1e3a8a;
            margin-bottom: 3px;
        }
        .flow-arrow {
            text-align: center;
            font-weight: bold;
            font-size: 13pt;
            color: #003527;
            width: 4%;
            vertical-align: middle;
        }
        .mockup-box {
            border: 1px solid #cbd5e1;
            background-color: #ffffff;
            border-radius: 6px;
            padding: 10px 12px;
            margin: 10px 0;
            font-size: 9pt;
        }
        .mockup-header {
            background-color: #003527;
            color: #ffffff;
            padding: 5px 10px;
            font-weight: bold;
            font-size: 9pt;
            margin: -10px -12px 8px -12px;
        }
        .badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 4px;
            font-size: 8.5pt;
            font-weight: bold;
        }
        .badge-green { background-color: #dcfce7; color: #166534; }
        .badge-amber { background-color: #fef3c7; color: #92400e; }
        .badge-blue { background-color: #dbeafe; color: #1e40af; }
        .code {
            font-family: monospace;
            background-color: #f1f5f9;
            padding: 1px 4px;
            border-radius: 3px;
            font-size: 9pt;
        }
    </style>
</head>
<body>

    <!-- COVER -->
    <div class="cover">
        @if(file_exists(public_path('Logo.png')))
            <img src="{{ public_path('Logo.png') }}" style="width: 85px; margin-bottom: 14px;" alt="Logo KLU">
        @endif
        <div class="cover-instansi">Pemerintah Kabupaten Lombok Utara</div>
        <div class="cover-sub">Dinas Koperasi, Usaha Kecil Menengah, Perindustrian dan Perdagangan</div>

        <div class="cover-badge">BUKU PETUNJUK PENGGUNAAN SISTEM</div>
        <div class="cover-title">SIAP UMKM KLU</div>
        <div class="cover-desc">
            Panduan Lengkap Penggunaan Aplikasi untuk 4 Peran Pengguna:<br>
            <strong>Admin Diskoperindag &bull; Pelaku UMKM &bull; Off-taker &bull; Pembeli (Hotel &amp; Restoran)</strong>
        </div>

        <table class="data-table" style="text-align: left; margin-top: 25px;">
            <tr>
                <th style="width: 30%;">Role Pengguna</th>
                <th style="width: 35%;">URL Login</th>
                <th style="width: 35%;">Fokus Utama</th>
            </tr>
            <tr>
                <td><strong>Admin Diskoperindag</strong></td>
                <td><span class="code">/siap-umkm/login</span></td>
                <td>Verifikasi UMKM, buat akun Off-taker, kurasi produk, event &amp; pelatihan.</td>
            </tr>
            <tr>
                <td><strong>Pelaku UMKM</strong></td>
                <td><span class="code">/siap-umkm/umkm/login</span></td>
                <td>Kelola produk UMKM, daftar bazar/event &amp; pelatihan dinas.</td>
            </tr>
            <tr>
                <td><strong>Off-taker</strong></td>
                <td><span class="code">/siap-umkm/off-taker/login</span></td>
                <td>Kategori kustom, stok &amp; satuan barang, ACC/tolak pesanan masuk.</td>
            </tr>
            <tr>
                <td><strong>Pembeli (Hotel/Resto)</strong></td>
                <td><span class="code">/siap-umkm/pembeli/login</span></td>
                <td>Login 1 klik Google, pesan via keranjang, koordinasi via WhatsApp.</td>
            </tr>
        </table>
    </div>

    <!-- BAB 1: ALUR BESAR -->
    <div class="page-break"></div>
    <h1>BAB 1. ALUR BESAR EKOSISTEM SIAP UMKM</h1>
    <p>Sistem <strong>SIAP UMKM KLU</strong> menghubungkan pelaku usaha lokal (UMKM &amp; Off-taker) dengan pembeli B2B (seperti Hotel, Restoran, Villa, dan Kafe di Gili Trawangan maupun wilayah Kabupaten Lombok Utara) di bawah pembinaan Diskoperindag.</p>

    <h2>Ilustrasi Alur Pemesanan Off-taker &harr; Pembeli</h2>
    <table class="flow-table">
        <tr>
            <td class="flow-step">
                <strong>1. Admin Buat Akun</strong>
                Admin membuat akun Off-taker &amp; memverifikasi produk yang diajukan.
            </td>
            <td class="flow-arrow">&rarr;</td>
            <td class="flow-step">
                <strong>2. Off-taker Atur Stok</strong>
                Off-taker membuat kategori kustom, input satuan (Kg/Liter/Pcs) &amp; stok.
            </td>
            <td class="flow-arrow">&rarr;</td>
            <td class="flow-step">
                <strong>3. Pembeli Pesan</strong>
                Hotel/Resto login 1 klik Google, pilih produk di keranjang, lalu kirim pesanan.
            </td>
            <td class="flow-arrow">&rarr;</td>
            <td class="flow-step">
                <strong>4. ACC &amp; Lanjut WA</strong>
                Off-taker ACC pesanan (stok berkurang), lalu kedua pihak lanjut via WhatsApp.
            </td>
        </tr>
    </table>

    <div class="box-info">
        <strong>Catatan Penting:</strong> Pesanan dari keranjang untuk satu Off-taker yang sama otomatis digabung menjadi <strong>1 kode order</strong> berisi seluruh daftar item dan keterangan masing-masing item.
    </div>

    <!-- BAB 2: ADMIN -->
    <h1>BAB 2. PANDUAN ADMIN DISKOPERINDAG</h1>
    <p>Admin masuk melalui <span class="code">/siap-umkm/login</span> untuk mengakses panel manajemen di <span class="code">/siap-umkm/admin/dashboard</span>.</p>

    <h2>2.1 Menambahkan &amp; Mengelola Akun Off-taker</h2>
    <p>Akun Off-taker hanya dapat dibuat oleh Admin agar kualitas mitra penampung terjamin:</p>
    <ol>
        <li>Pada sidebar kiri, buka menu <strong>Data Off-taker</strong> (<span class="code">/siap-umkm/admin/off-taker</span>).</li>
        <li>Klik tombol <strong>+ Tambah Off-taker</strong>.</li>
        <li>Isi <strong>Nama Off-taker</strong>, <strong>Nomor WhatsApp</strong> (aktif untuk direct WA pesanan), <strong>Kecamatan</strong>, dan <strong>Alamat Lengkap</strong>.</li>
        <li><em>Opsional:</em> Tambahkan <strong>Lokasi Usaha / Google Maps</strong> dan beberapa <strong>Foto-foto Usaha</strong>.</li>
        <li>Isi <strong>Email</strong>, <strong>Username</strong>, dan <strong>Password</strong> pada bagian <em>Akun Login Off-taker</em>.</li>
        <li>Unggah <strong>Logo Badan Usaha</strong> dan pilih <strong>Status Verifikasi = Terverifikasi</strong> agar Off-taker dapat langsung menginput produk.</li>
    </ol>

    <h2>2.2 Verifikasi UMKM &amp; Kurasi Produk</h2>
    <ul>
        <li><strong>Data UMKM</strong> (<span class="code">/siap-umkm/admin/umkm</span>): Periksa pendaftar UMKM mandiri, lalu klik ikon verifikasi agar toko dan produk UMKM dapat tayang di publik.</li>
        <li><strong>Produk Unggulan</strong> (<span class="code">/siap-umkm/admin/produk</span>): Verifikasi produk baru dari UMKM maupun Off-taker sebelum muncul di Marketplace.</li>
        <li><strong>Event &amp; Pelatihan</strong>: Kelola jadwal bazar/event dan pelatihan serta verifikasi peserta yang mendaftar.</li>
    </ul>

    <!-- BAB 3: UMKM -->
    <div class="page-break"></div>
    <h1>BAB 3. PANDUAN PELAKU UMKM</h1>
    <p>Pelaku UMKM dapat mendaftar mandiri di <span class="code">/siap-umkm/daftar</span> atau login di <span class="code">/siap-umkm/umkm/login</span>.</p>
    <ol>
        <li><strong>Overview &amp; Profil:</strong> Pantau jumlah produk dan views katalog, serta perbarui profil usaha atau media sosial lewat tombol <em>Edit Profil Usaha</em>.</li>
        <li><strong>Produk Saya:</strong> Setelah akun berstatus <span class="badge badge-green">Terverifikasi</span>, tambahkan produk beserta foto, harga, kategori, dan nomor sertifikasi (Halal, PIRT, BPOM, HKI).</li>
        <li><strong>Bazar &amp; Event / Pelatihan:</strong> Daftar kegiatan bazar atau pelatihan dinas dan cetak formulir daftar ulang langsung dari portal UMKM.</li>
    </ol>

    <!-- BAB 4: OFF-TAKER -->
    <h1>BAB 4. PANDUAN OFF-TAKER (SUPPLIER / PENAMPUNG)</h1>
    <p>Off-taker masuk melalui halaman khusus di <span class="code">/siap-umkm/off-taker/login</span> menggunakan email/username dan password dari Admin.</p>

    <h2>4.1 Membuat Kategori Produk Sendiri</h2>
    <ol>
        <li>Buka menu <strong>Kategori Produk</strong> (<span class="code">/siap-umkm/off-taker/kategori</span>).</li>
        <li>Masukkan nama kategori baru (contoh: <em>Buah Segar</em>, <em>Seafood</em>, <em>Sayuran</em>) lalu klik <strong>Simpan Kategori</strong>.</li>
    </ol>

    <h2>4.2 Menginput Produk, Satuan &amp; Stok Barang</h2>
    <ol>
        <li>Buka menu <strong>Produk &amp; Stok &rarr; Tambah Produk</strong>.</li>
        <li>Pilih <strong>Kategori Produk</strong> (termasuk kategori kustom yang sudah dibuat) dan pilih <strong>Satuan Barang</strong> (<span class="code">Kg</span>, <span class="code">Liter</span>, <span class="code">Pcs</span>, <span class="code">Ikat</span>, <span class="code">Karung</span>, dll.).</li>
        <li>Isi <strong>Harga per Satuan (Rp)</strong> — label otomatis menyesuaikan satuan (misal: <em>Harga per Kg</em>).</li>
        <li>Isi <strong>Stok Tersedia</strong>. Untuk mengubah stok harian dengan cepat, ubah angka stok langsung pada kartu produk lalu klik <strong>Update</strong>.</li>
    </ol>

    <h2>4.3 Mengelola Pesanan Masuk (ACC / Tolak &amp; WhatsApp)</h2>
    <div class="mockup-box">
        <div class="mockup-header">Ilustrasi Kartu Pesanan Masuk (Dashboard Off-taker)</div>
        <strong>ORD-20261206-ABCD</strong> &nbsp; <span class="badge badge-amber">Menunggu Konfirmasi</span><br>
        <strong>Pemesan:</strong> Resto Sunset Gili (Waluyo) &bull; WA: 08988818122 &bull; Alamat: Gili Trawangan<br>
        <strong>Daftar Item:</strong><br>
        &bull; Susu Kuda Liar &mdash; 1 Liter &times; Rp 5.000 = Rp 5.000 <em>(Ket: kemasan botol kaca)</em><br>
        &bull; Kopi Setum &mdash; 1 Kg &times; Rp 20.000 = Rp 20.000<br>
        <strong>Total: Rp 25.000</strong> &nbsp;&rarr;&nbsp; Aksi: <span class="badge badge-green">ACC / Sanggupi</span> &nbsp; <span class="badge badge-amber">Tolak Pesanan</span>
    </div>
    <ul>
        <li>Klik <strong>ACC / Sanggupi</strong> jika stok siap: stok seluruh item berkurang otomatis dan muncul tombol <strong>Hubungi Pembeli (WA)</strong>.</li>
        <li>Klik <strong>Tolak Pesanan</strong> jika tidak dapat dipenuhi dan isi catatan alasannya.</li>
    </ul>

    <!-- BAB 5: PEMBELI -->
    <div class="page-break"></div>
    <h1>BAB 5. PANDUAN PEMBELI (HOTEL, RESTORAN, VILLA &amp; KAFE)</h1>
    <p>Dirancang agar pelaku usaha (termasuk di Gili Trawangan) dapat memesan bahan baku dengan cepat tanpa perlu mengingat password baru.</p>

    <h2>5.1 Masuk 1 Klik dengan Akun Google</h2>
    <ol>
        <li>Buka Marketplace di <span class="code">/siap-umkm/marketplace</span>. Produk-produk Off-taker tampil dalam section tersendiri di bagian atas katalog.</li>
        <li>Klik <strong>Masuk Pembeli</strong> (atau langsung klik <strong>Pesan Sekarang</strong> / checkout keranjang), lalu pilih <strong>Masuk dengan Google (1 Klik)</strong>.</li>
        <li>Sistem otomatis membuat akun dari email Google Anda dan mengembalikan Anda ke halaman produk/keranjang.</li>
    </ol>

    <h2>5.2 Memesan Barang &amp; Menambah Keterangan Item</h2>
    <ol>
        <li><strong>Pesan 1 Produk:</strong> Klik <strong>Pesan Sekarang</strong> di halaman detail produk, atur jumlah dengan tombol <span class="code">-</span> / <span class="code">+</span>, lalu klik <strong>Kirim Pesanan</strong>.</li>
        <li><strong>Pesan Banyak Produk (Keranjang):</strong> Klik <strong>+ Keranjang</strong> pada produk-produk yang dibutuhkan, lalu buka ikon Keranjang (<span class="code">/siap-umkm/keranjang</span>).</li>
        <li>Di dalam keranjang, Anda dapat mengatur <strong>Qty</strong> dan mengisi <strong>Keterangan item (opsional)</strong> per barang (misalnya: <em>"pilih yang matang"</em>) lalu klik <strong>Simpan</strong>.</li>
        <li>Pada pesanan pertama setelah login Google, isi <strong>Nama Usaha/Hotel/Resto</strong>, <strong>No. WhatsApp</strong>, dan <strong>Alamat Pengantaran</strong>. Data ini otomatis tersimpan sehingga pesanan berikutnya tidak perlu mengetik ulang.</li>
    </ol>

    <h2>5.3 Memantau Status &amp; Lanjut ke WhatsApp Off-taker</h2>
    <div class="mockup-box">
        <div class="mockup-header">Ilustrasi Halaman Pesanan Saya (/siap-umkm/pembeli/pesanan)</div>
        <strong>ORD-20261206-ABCD</strong> &nbsp; <span class="badge badge-green">Disanggupi (ACC)</span><br>
        Penjual: <strong>Fiki Bumi Sentosa</strong> &bull; Total: <strong>Rp 25.000</strong><br>
        Tombol Aksi: <span class="badge badge-green">Lanjutkan via WhatsApp</span> &nbsp; <span class="badge badge-blue">Pesan Lagi</span>
    </div>
    <p>Begitu status berubah menjadi <strong>Disanggupi (ACC)</strong>, klik tombol hijau <strong>Lanjutkan via WhatsApp</strong> untuk langsung terhubung ke WhatsApp personal Off-taker dengan rincian pesanan yang sudah terisi otomatis.</p>

</body>
</html>
