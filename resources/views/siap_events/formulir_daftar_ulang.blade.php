<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Registrasi Ulang Bazar - {{ $event->name }} - {{ $umkm->nama_usaha }}</title>
    <link rel="icon" type="image/png" href="{{ asset('upload/image/klu-1699326413.png') }}" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" />

    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000000;
            background-color: #f1f5f9;
            margin: 0;
            padding: 20px;
        }

        .paper-container {
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            padding: 35px 45px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            border-radius: 4px;
            position: relative;
        }

        .no-print {
            margin-bottom: 20px;
            text-align: center;
        }

        .btn-print {
            background-color: #003527;
            color: #ffffff;
            border: none;
            padding: 10px 24px;
            font-size: 14px;
            font-weight: bold;
            font-family: 'Plus Jakarta Sans', sans-serif;
            border-radius: 8px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }

        .btn-print:hover {
            background-color: #064e3b;
        }

        .btn-back {
            background-color: #e2e8f0;
            color: #1e293b;
            border: none;
            padding: 10px 18px;
            font-size: 14px;
            font-weight: 600;
            font-family: 'Plus Jakarta Sans', sans-serif;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-right: 10px;
        }

        /* Kop Surat */
        .kop-table {
            width: 100%;
            border-bottom: 3px double #000000;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .kop-logo {
            width: 80px;
            text-align: center;
            vertical-align: middle;
        }

        .kop-logo img {
            width: 70px;
            height: auto;
        }

        .kop-text {
            text-align: center;
            line-height: 1.25;
        }

        .kop-text h3 {
            margin: 0;
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .kop-text h2 {
            margin: 2px 0;
            font-size: 17px;
            font-weight: 900;
            letter-spacing: 0.5px;
        }

        .kop-text p {
            margin: 2px 0 0 0;
            font-size: 11px;
            font-style: italic;
        }

        .title-section {
            text-align: center;
            margin-bottom: 24px;
        }

        .title-section h4 {
            margin: 0;
            font-size: 15px;
            font-weight: bold;
            text-decoration: underline;
            letter-spacing: 0.5px;
        }

        .title-section .reg-number {
            margin-top: 4px;
            font-size: 12px;
            font-weight: 600;
            color: #333333;
        }

        .section-header {
            font-size: 13px;
            font-weight: bold;
            background-color: #f1f5f9;
            padding: 5px 8px;
            border-left: 4px solid #003527;
            margin: 16px 0 10px 0;
            text-transform: uppercase;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin-bottom: 14px;
        }

        .data-table td {
            padding: 5px 8px;
            vertical-align: top;
        }

        .data-table td.label {
            width: 32%;
            font-weight: bold;
            color: #111111;
        }

        .data-table td.colon {
            width: 2%;
            text-align: center;
        }

        .data-table td.val {
            width: 66%;
            color: #000000;
        }

        .rules-box {
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 10px 14px;
            font-size: 11px;
            line-height: 1.6;
            margin-bottom: 25px;
            background-color: #fafafa;
        }

        .rules-box ol {
            margin: 4px 0 0 0;
            padding-left: 18px;
        }

        /* Signatures */
        .sig-table {
            width: 100%;
            margin-top: 30px;
            font-size: 12px;
            page-break-inside: avoid;
        }

        .sig-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
        }

        .sig-space {
            height: 65px;
        }

        .sig-name {
            font-weight: bold;
            text-decoration: underline;
        }

        @media print {
            body {
                background: none;
                padding: 0;
                color: #000000;
            }

            .paper-container {
                box-shadow: none;
                padding: 15px 25px;
                max-width: 100%;
            }

            .no-print {
                display: none !important;
            }

            .section-header {
                background-color: #f1f5f9 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <a href="javascript:history.back()" class="btn-back">&larr; Kembali</a>
        <button onclick="window.print()" class="btn-print">
            <span class="material-symbols-outlined" style="font-size: 18px;">print</span>
            Cetak Formulir / Simpan PDF
        </button>
    </div>

    <div class="paper-container">
        
        <!-- Kop Surat Resmi -->
        <table class="kop-table" cellspacing="0" cellpadding="0">
            <tr>
                <td class="kop-logo">
                    <img src="{{ asset('Logo.png') }}" alt="Logo Lombok Utara">
                </td>
                <td class="kop-text">
                    <h3>PEMERINTAH KABUPATEN LOMBOK UTARA</h3>
                    <h2>DINAS KOPERASI, USAHA KECIL MENENGAH,<br>PERINDUSTRIAN DAN PERDAGANGAN</h2>
                    <p>Jl. Raya Tanjung - Bayan, Tanjung, Kabupaten Lombok Utara, Nusa Tenggara Barat</p>
                    <p>Website: diskoperindag.lombokutarakab.go.id &bull; Layanan SIAP UMKM KLU</p>
                </td>
            </tr>
        </table>

        <!-- Judul Dokumen -->
        <div class="title-section">
            <h4>FORMULIR REGISTRASI ULANG CALON PESERTA BAZAR / EVENT</h4>
            <div class="reg-number">
                NOMOR REGISTRASI: REG-BZR-{{ date('Y') }}-{{ str_pad($event->id, 3, '0', STR_PAD_LEFT) }}-{{ str_pad($umkm->id, 4, '0', STR_PAD_LEFT) }}
            </div>
        </div>

        <!-- Section 1: Data Kegiatan -->
        <div class="section-header">I. DATA KEGIATAN &amp; STAND BAZAR</div>
        <table class="data-table">
            <tr>
                <td class="label">Nama Kegiatan / Event</td>
                <td class="colon">:</td>
                <td class="val"><strong>{{ $event->name }}</strong></td>
            </tr>
            <tr>
                <td class="label">Skala Kegiatan</td>
                <td class="colon">:</td>
                <td class="val">Tingkat {{ $event->category }}</td>
            </tr>
            <tr>
                <td class="label">Waktu Pelaksanaan</td>
                <td class="colon">:</td>
                <td class="val">{{ $event->date_range }}</td>
            </tr>
            <tr>
                <td class="label">Lokasi Kegiatan</td>
                <td class="colon">:</td>
                <td class="val">{{ $event->location }}</td>
            </tr>
            <tr>
                <td class="label">Status Verifikasi</td>
                <td class="colon">:</td>
                <td class="val"><strong style="color: #047857;">CALON PESERTA TERVERIFIKASI</strong></td>
            </tr>
        </table>

        <!-- Section 2: Data Pelaku UMKM -->
        <div class="section-header">II. DATA PELAKU USAHA &amp; UMKM</div>
        <table class="data-table">
            <tr>
                <td class="label">Nama Usaha / Merk Dagang</td>
                <td class="colon">:</td>
                <td class="val"><strong>{{ $umkm->nama_usaha }}</strong></td>
            </tr>
            <tr>
                <td class="label">Nama Pemilik / Pimpinan Usaha</td>
                <td class="colon">:</td>
                <td class="val">{{ $umkm->nama_pemilik }}</td>
            </tr>
            <tr>
                <td class="label">Nomor Kontak / WhatsApp</td>
                <td class="colon">:</td>
                <td class="val">{{ $umkm->no_hp }}</td>
            </tr>
            <tr>
                <td class="label">Kecamatan Asal</td>
                <td class="colon">:</td>
                <td class="val">Kecamatan {{ $umkm->kecamatan }}</td>
            </tr>
            <tr>
                <td class="label">Alamat Lengkap Usaha</td>
                <td class="colon">:</td>
                <td class="val">{{ $umkm->alamat }}</td>
            </tr>
            <tr>
                <td class="label">Sektor / Bidang Usaha</td>
                <td class="colon">:</td>
                <td class="val">{{ $umkm->sektor_usaha }}</td>
            </tr>
            @if(isset($pivot) && $pivot->catatan)
            <tr>
                <td class="label">Catatan Pengajuan</td>
                <td class="colon">:</td>
                <td class="val"><em>{{ $pivot->catatan }}</em></td>
            </tr>
            @endif
        </table>

        <!-- Section 3: Ketentuan Daftar Ulang -->
        <div class="section-header">III. KETENTUAN &amp; SYARAT DAFTAR ULANG DI DISKOPERINDAG</div>
        <div class="rules-box">
            Pelaku UMKM yang telah dinyatakan sebagai <strong>Calon Peserta Terverifikasi</strong> diwajibkan melakukan daftar ulang / registrasi fisik di Kantor DISKOPERINDAG Kab. Lombok Utara dengan ketentuan:
            <ol>
                <li>Membawa dan menyerahkan cetakan <strong>Formulir Registrasi Ulang</strong> yang telah ditandatangani pemohon.</li>
                <li>Melampirkan 1 (satu) lembar Fotokopi KTP Pemilik Usaha / Penanggung Jawab Stand yang masih berlaku.</li>
                <li>Membawa 1 (satu) contoh/sampel produk berlabel yang akan dipamerkan untuk kurasi layout stand.</li>
                <li>Daftar ulang dilayani pada jam kerja di Bidang Perdagangan/Koperasi DISKOPERINDAG selambat-lambatnya <strong>H-2 sebelum pembukaan kegiatan</strong>.</li>
                <li>Peserta wajib menjaga ketertiban, kebersihan stand, serta mematuhi seluruh tata tertib bazar yang ditetapkan panitia dinas.</li>
            </ol>
        </div>

        <!-- Section 4: Lembar Pengesahan -->
        <table class="sig-table">
            <tr>
                <td>
                    Mengetahui,<br>
                    <strong>Petugas Verifikator Dinas</strong><br>
                    DISKOPERINDAG Kab. Lombok Utara
                    <div class="sig-space"></div>
                    <div class="sig-name">( ..................................................... )</div>
                    <div>NIP. ....................................................</div>
                </td>
                <td>
                    Tanjung, {{ date('d F Y') }}<br>
                    <strong>Pelaku UMKM (Pemohon Stand)</strong><br>
                    {{ $umkm->nama_usaha }}
                    <div class="sig-space"></div>
                    <div class="sig-name">{{ $umkm->nama_pemilik }}</div>
                    <div>Pemilik / Penanggung Jawab</div>
                </td>
            </tr>
        </table>

    </div>

</body>
</html>
