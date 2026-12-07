<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Panduan Penggunaan Sistem SIAP UMKM - DISKOPERINDAG Kab. Lombok Utara</title>
    <link rel="icon" type="image/png" href="{{ asset('upload/image/klu-1699326413.png') }}" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" />

    <style>
        :root {
            --primary: #003527;
            --primary-light: #064e3b;
            --primary-surface: #f0fdf4;
            --secondary: #0284c7;
            --amber: #d97706;
            --amber-bg: #fffbeb;
            --emerald: #059669;
            --emerald-bg: #ecfdf5;
            --dark: #0f172a;
            --gray-text: #475569;
            --border-color: #e2e8f0;
            --bg-page: #f8fafc;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: var(--dark);
            background-color: var(--bg-page);
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }

        /* Fixed Navigation Toolbar (Screen Only) */
        .toolbar-top {
            position: sticky;
            top: 0;
            z-index: 999;
            background: #ffffff;
            border-bottom: 1px solid var(--border-color);
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .toolbar-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn {
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            padding: 8px 16px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .btn-primary {
            background-color: var(--primary);
            color: #ffffff;
        }

        .btn-primary:hover {
            background-color: var(--primary-light);
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--border-color);
            color: var(--dark);
        }

        .btn-outline:hover {
            background: #f1f5f9;
        }

        /* Document Container */
        .doc-container {
            max-width: 900px;
            margin: 30px auto;
            background: #ffffff;
            padding: 50px 65px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border: 1px solid var(--border-color);
        }

        /* Cover Page */
        .cover-page {
            text-align: center;
            padding: 40px 20px 60px 20px;
            border-bottom: 3px double var(--border-color);
            margin-bottom: 40px;
            page-break-after: always;
        }

        .cover-logo {
            width: 100px;
            height: auto;
            margin-bottom: 20px;
        }

        .cover-instansi {
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 1px;
            color: var(--primary);
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .cover-subinstansi {
            font-size: 12px;
            font-weight: 600;
            color: var(--gray-text);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 30px;
        }

        .cover-badge {
            display: inline-block;
            background-color: var(--primary-surface);
            color: var(--primary);
            border: 1px solid #bbf7d0;
            font-size: 12px;
            font-weight: 700;
            padding: 6px 16px;
            border-radius: 9999px;
            margin-bottom: 20px;
        }

        .cover-title {
            font-size: 28px;
            font-weight: 800;
            color: #000000;
            line-height: 1.3;
            margin: 0 0 12px 0;
        }

        .cover-subtitle {
            font-size: 15px;
            color: var(--gray-text);
            max-width: 650px;
            margin: 0 auto 35px auto;
            line-height: 1.6;
        }

        .cover-meta {
            background: #f8fafc;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 16px 24px;
            display: inline-flex;
            gap: 40px;
            text-align: left;
            font-size: 12px;
        }

        .cover-meta-item strong {
            display: block;
            color: var(--primary);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Typography & Headings */
        h1.section-title {
            font-size: 20px;
            font-weight: 800;
            color: #ffffff;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            padding: 12px 18px;
            border-radius: 8px;
            margin: 40px 0 20px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        h2.subsection-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--primary);
            border-left: 4px solid var(--primary);
            padding-left: 12px;
            margin: 28px 0 12px 0;
        }

        h3.subsubsection-title {
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
            margin: 20px 0 8px 0;
        }

        p, li {
            font-size: 13.5px;
            color: #334155;
            line-height: 1.7;
        }

        /* Role Cards Matrix */
        .role-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin: 20px 0;
        }

        .role-card {
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 18px;
            background: #ffffff;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
        }

        .role-card-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .role-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .role-public .role-icon { background: #e0f2fe; color: #0284c7; }
        .role-umkm .role-icon { background: #ecfdf5; color: #059669; }
        .role-admin .role-icon { background: #fef3c7; color: #d97706; }

        .role-title {
            font-size: 14px;
            font-weight: 800;
            color: var(--dark);
        }

        .role-desc {
            font-size: 12px;
            color: var(--gray-text);
            margin-bottom: 12px;
            line-height: 1.5;
        }

        .role-features {
            margin: 0;
            padding-left: 18px;
            font-size: 12px;
            color: #475569;
        }

        .role-features li {
            font-size: 12px;
            margin-bottom: 4px;
        }

        /* Step by Step Boxes */
        .step-container {
            margin: 20px 0;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .step-item {
            display: flex;
            gap: 16px;
            background: #f8fafc;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 16px 20px;
        }

        .step-num {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--primary);
            color: #ffffff;
            font-weight: 800;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            shrink: 0;
        }

        .step-content {
            flex: 1;
        }

        .step-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--dark);
            margin: 0 0 4px 0;
        }

        .step-desc {
            font-size: 12.5px;
            color: var(--gray-text);
            margin: 0;
            line-height: 1.6;
        }

        /* Badges & Callouts */
        .alert-box {
            border-radius: 8px;
            padding: 14px 18px;
            font-size: 12.5px;
            line-height: 1.6;
            margin: 16px 0;
            display: flex;
            gap: 12px;
            align-items: flex-start;
        }

        .alert-info {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
        }

        .alert-warning {
            background: var(--amber-bg);
            border: 1px solid #fde68a;
            color: #92400e;
        }

        .alert-success {
            background: var(--emerald-bg);
            border: 1px solid #a7f3d0;
            color: #065f46;
        }

        .badge-verified {
            background: var(--emerald-bg);
            color: var(--emerald);
            border: 1px solid #a7f3d0;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge-unverified {
            background: var(--amber-bg);
            color: var(--amber);
            border: 1px solid #fde68a;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        /* Tables */
        .guide-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12.5px;
            margin: 16px 0;
        }

        .guide-table th {
            background: #f1f5f9;
            color: var(--primary);
            font-weight: 700;
            text-align: left;
            padding: 10px 14px;
            border: 1px solid var(--border-color);
        }

        .guide-table td {
            padding: 9px 14px;
            border: 1px solid var(--border-color);
            color: #334155;
            vertical-align: top;
        }

        .guide-table tr:nth-child(even) {
            background: #f8fafc;
        }

        /* Table of Contents */
        .toc-box {
            background: #f8fafc;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 24px;
            margin: 30px 0 40px 0;
        }

        .toc-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--primary);
            margin: 0 0 16px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .toc-list {
            list-style: none;
            margin: 0;
            padding: 0;
            columns: 2;
            column-gap: 30px;
        }

        .toc-item {
            font-size: 12.5px;
            margin-bottom: 8px;
            break-inside: avoid;
        }

        .toc-link {
            color: #334155;
            text-decoration: none;
            font-weight: 600;
        }

        .toc-link:hover {
            color: var(--primary);
            text-decoration: underline;
        }

        /* Workflow diagram cards */
        .workflow-flow {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            background: #f1f5f9;
            padding: 16px;
            border-radius: 10px;
            margin: 18px 0;
            overflow-x: auto;
        }

        .wf-step {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 10px 14px;
            text-align: center;
            font-size: 11.5px;
            font-weight: 700;
            min-width: 140px;
            flex: 1;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        }

        .wf-arrow {
            color: var(--primary);
            font-size: 18px;
            font-weight: bold;
        }

        /* Print Style Optimization */
        @media print {
            body {
                background: none;
                padding: 0;
                color: #000000;
                font-size: 11pt;
            }

            .toolbar-top {
                display: none !important;
            }

            .doc-container {
                box-shadow: none;
                border: none;
                padding: 0;
                margin: 0;
                max-width: 100%;
            }

            .page-break {
                page-break-before: always;
            }

            .avoid-break {
                page-break-inside: avoid;
            }

            h1.section-title {
                color: #000000 !important;
                background: #f1f5f9 !important;
                border: 1px solid #cbd5e1 !important;
                page-break-after: avoid;
            }

            h2.subsection-title {
                page-break-after: avoid;
            }

            .btn {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <!-- Fixed Top Toolbar (Web view) -->
    <div class="toolbar-top">
        <div class="toolbar-title">
            <span class="material-symbols-outlined" style="font-size: 20px; color: var(--primary);">menu_book</span>
            <span>BUKU PANDUAN PENGGUNAAN SIAP UMKM KAB. LOMBOK UTARA</span>
        </div>
        <div style="display: flex; gap: 8px;">
            <a href="{{ route('home') }}" class="btn btn-outline">
                <span class="material-symbols-outlined" style="font-size: 16px;">storefront</span>
                Katalog Publik
            </a>
            <a href="{{ route('umkm.login') }}" class="btn btn-outline">
                <span class="material-symbols-outlined" style="font-size: 16px;">dashboard</span>
                Dashboard UMKM
            </a>
            <a href="{{ route('panduan.download') }}" class="btn btn-outline" style="border-color: var(--primary); color: var(--primary);">
                <span class="material-symbols-outlined" style="font-size: 16px;">download</span>
                Unduh File PDF
            </a>
            <button onclick="window.print()" class="btn btn-primary">
                <span class="material-symbols-outlined" style="font-size: 16px;">print</span>
                Cetak / Simpan PDF
            </button>
        </div>
    </div>

    <!-- Main Content Container -->
    <div class="doc-container">

        <!-- COVER PAGE -->
        <div class="cover-page">
            <img src="{{ asset('Logo.png') }}" alt="Logo Lombok Utara" class="cover-logo">
            <div class="cover-instansi">PEMERINTAH KABUPATEN LOMBOK UTARA</div>
            <div class="cover-subinstansi">DINAS KOPERASI, USAHA KECIL MENENGAH, PERINDUSTRIAN DAN PERDAGANGAN</div>
            
            <div class="cover-badge">BUKU PANDUAN RESMI (USER MANUAL &amp; SOP SISTEM)</div>

            <h1 class="cover-title">SIAP UMKM<br>KABUPATEN LOMBOK UTARA</h1>
            <p class="cover-subtitle">
                Panduan Komprehensif Fitur, Peran Pengguna (Role Matrix), dan Prosedur Operasional Terintegrasi untuk Publik, Pelaku Usaha Mikro Kecil Menengah, dan Administrator Dinas.
            </p>

            <div class="cover-meta">
                <div class="cover-meta-item">
                    <strong>Penerbit</strong>
                    DISKOPERINDAG Lombok Utara
                </div>
                <div class="cover-meta-item">
                    <strong>Versi Sistem</strong>
                    SIAP UMKM v3.0 (Terbaru)
                </div>
                <div class="cover-meta-item">
                    <strong>Tahun Rilis</strong>
                    {{ date('Y') }}
                </div>
            </div>
        </div>

        <!-- TABLE OF CONTENTS -->
        <div class="toc-box avoid-break">
            <div class="toc-title">
                <span class="material-symbols-outlined" style="font-size: 20px;">list_alt</span>
                DAFTAR ISI PANDUAN
            </div>
            <ul class="toc-list">
                <li class="toc-item"><a href="#bab1" class="toc-link">BAB I. Profil Sistem &amp; Matriks Peran (Role)</a></li>
                <li class="toc-item"><a href="#bab2" class="toc-link">BAB II. Panduan Role Publik / Pembeli</a></li>
                <li class="toc-item"><a href="#bab3" class="toc-link">BAB III. Panduan Role Pelaku Usaha UMKM</a></li>
                <li class="toc-item"><a href="#bab3-produk" class="toc-link">&bull; Alur Tambah &amp; Verifikasi Produk</a></li>
                <li class="toc-item"><a href="#bab3-bazar" class="toc-link">&bull; Alur Daftar Bazar &amp; Cetak Formulir</a></li>
                <li class="toc-item"><a href="#bab3-pelatihan" class="toc-link">&bull; Alur Pelatihan &amp; Cetak Formulir</a></li>
                <li class="toc-item"><a href="#bab4" class="toc-link">BAB IV. Panduan Role Administrator Dinas</a></li>
                <li class="toc-item"><a href="#bab4-umkm" class="toc-link">&bull; Verifikasi Akun &amp; Export Data</a></li>
                <li class="toc-item"><a href="#bab4-produk" class="toc-link">&bull; Kurasi &amp; Verifikasi Produk Unggulan</a></li>
                <li class="toc-item"><a href="#bab4-event" class="toc-link">&bull; Manajemen Calon Peserta Bazar</a></li>
                <li class="toc-item"><a href="#bab4-pelatihan" class="toc-link">&bull; Manajemen Peserta &amp; Presensi PDF</a></li>
                <li class="toc-item"><a href="#bab4-mitra" class="toc-link">&bull; Manajemen Mitra &amp; Akses Pasar</a></li>
                <li class="toc-item"><a href="#bab4-promosi" class="toc-link">&bull; Media Promosi</a></li>
                <li class="toc-item"><a href="#bab4-fitur" class="toc-link">&bull; Fitur Tambahan (Dark Mode, Notifikasi, Profil)</a></li>
                <li class="toc-item"><a href="#bab5" class="toc-link">BAB V. Diagram Alur Kerja (Workflows)</a></li>
                <li class="toc-item"><a href="#bab6" class="toc-link">BAB VI. Tanya Jawab (FAQ &amp; Solusi Masalah)</a></li>
                <li class="toc-item"><a href="#bab7" class="toc-link">BAB VII. Daftar URL &amp; Path Akses Sistem</a></li>
            </ul>
        </div>

        <!-- ========================================================================= -->
        <!-- BAB I: PROFIL SISTEM & MATRIKS ROLE -->
        <!-- ========================================================================= -->
        <div id="bab1" class="avoid-break">
            <h1 class="section-title">
                <span class="material-symbols-outlined">info</span>
                BAB I. PROFIL SISTEM &amp; MATRIKS PERAN (ROLE)
            </h1>

            <p>
                <strong>SIAP UMKM</strong> adalah portal digital terpadu Pemerintah Kabupaten Lombok Utara yang dikelola oleh <strong>Dinas Koperasi, UKM, Perindustrian dan Perdagangan (DISKOPERINDAG)</strong>. Sistem ini menghubungkan pelaku usaha mikro, masyarakat konsumen/wisatawan, dan dinas dalam ekosistem digital yang transparan, terkurasi, dan aman.
            </p>

            <h2 class="subsection-title">1.1 Matriks Hak Akses &amp; Peran Pengguna</h2>
            <p>Aplikasi SIAP UMKM memiliki 3 (tiga) peran pengguna utama dengan batasan dan wewenang kerja yang jelas:</p>

            <div class="role-grid">
                <!-- Role 1: Publik -->
                <div class="role-card role-public">
                    <div class="role-card-header">
                        <div class="role-icon">
                            <span class="material-symbols-outlined">public</span>
                        </div>
                        <div class="role-title">1. Publik / Pembeli</div>
                    </div>
                    <div class="role-desc">Masyarakat umum, wisatawan, dan calon pembeli tanpa perlu login.</div>
                    <ul class="role-features">
                        <li>Jelajah katalog produk lokal terverifikasi</li>
                        <li>Pencarian &amp; filter sektor/kategori</li>
                        <li>Hubungi penjual langsung via WhatsApp</li>
                        <li>Lihat display toko/profil UMKM</li>
                        <li>Lihat jadwal bazar &amp; pelatihan</li>
                        <li>Pendaftaran akun UMKM baru</li>
                    </ul>
                </div>

                <!-- Role 2: UMKM -->
                <div class="role-card role-umkm">
                    <div class="role-card-header">
                        <div class="role-icon">
                            <span class="material-symbols-outlined">storefront</span>
                        </div>
                        <div class="role-title">2. Pelaku UMKM</div>
                    </div>
                    <div class="role-desc">Pelaku usaha terdaftar yang mengelola toko dan produk mandiri.</div>
                    <ul class="role-features">
                        <li>Login berbasis Email &amp; Password</li>
                        <li>Kelola profil &amp; etalase display toko</li>
                        <li>Input produk (pengajuan verifikasi)</li>
                        <li>Daftar stand bazar &amp; cetak formulir</li>
                        <li>Daftar pelatihan &amp; cetak formulir</li>
                        <li>Terima notifikasi email resmi</li>
                    </ul>
                </div>

                <!-- Role 3: Admin -->
                <div class="role-card role-admin">
                    <div class="role-card-header">
                        <div class="role-icon">
                            <span class="material-symbols-outlined">admin_panel_settings</span>
                        </div>
                        <div class="role-title">3. Admin Dinas</div>
                    </div>
                    <div class="role-desc">Petugas verifikator DISKOPERINDAG Lombok Utara.</div>
                    <ul class="role-features">
                        <li>Dashboard statistik &amp; pelayanan</li>
                        <li>Verifikasi akun UMKM baru + Auto Email</li>
                        <li>Verifikasi produk unggulan + Auto Email</li>
                        <li>Export data UMKM &amp; produk belum lolos</li>
                        <li>Kelola stand bazar &amp; penetapan calon</li>
                        <li>Kelola peserta pelatihan &amp; upload PDF</li>
                        <li>Manajemen Mitra &amp; Akses Pasar</li>
                        <li>Kelola Media Promosi</li>
                        <li>Pencarian global lintas modul</li>
                        <li>Mode Gelap (Dark Mode)</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="page-break"></div>

        <!-- ========================================================================= -->
        <!-- BAB II: PANDUAN ROLE PUBLIK / PEMBELI -->
        <!-- ========================================================================= -->
        <div id="bab2" class="avoid-break">
            <h1 class="section-title">
                <span class="material-symbols-outlined">public</span>
                BAB II. PANDUAN ROLE PUBLIK / PENGUNJUNG
            </h1>

            <p>Masyarakat atau wisatawan dapat langsung mengakses portal SIAP UMKM melalui peramban web pada komputer atau smartphone di alamat utama (URL: <code>/siap-umkm</code> atau <code>/siap-umkm/marketplace</code>).</p>

            <h2 class="subsection-title">2.1 Menjelajahi Katalog &amp; Mencari Produk</h2>
            <div class="step-container">
                <div class="step-item">
                    <div class="step-num">1</div>
                    <div class="step-content">
                        <div class="step-title">Membuka Halaman Katalog Produk</div>
                        <div class="step-desc">
                            Akses halaman utama. Di bagian atas terdapat bilah pencarian cerdas serta kategori cepat (Kuliner, Kerajinan, Fashion, Pertanian, Jasa, dll).
                        </div>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-num">2</div>
                    <div class="step-content">
                        <div class="step-title">Menggunakan Filter &amp; Pencarian</div>
                        <div class="step-desc">
                            Ketik nama produk atau merk dagang yang diinginkan pada kolom pencarian, lalu klik tombol cari atau pilih filter sektor usaha. Hanya produk yang <strong>telah disetujui/diverifikasi Admin</strong> yang akan ditampilkan.
                        </div>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-num">3</div>
                    <div class="step-content">
                        <div class="step-title">Melihat Detail Produk &amp; Menghubungi Penjual</div>
                        <div class="step-desc">
                            Klik pada salah satu kartu produk untuk membuka jendela detail: deskripsi, foto produk, harga, legalitas, serta nama pemilik. Klik tombol hijau <strong>"Hubungi Penjual via WhatsApp"</strong> untuk langsung tersambung ke nomor kontak pelaku UMKM secara otomatis dengan pesan pembuka siap kirim.
                        </div>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-num">4</div>
                    <div class="step-content">
                        <div class="step-title">Mengunjungi Display Toko Digital UMKM</div>
                        <div class="step-desc">
                            Klik nama toko UMKM untuk melihat seluruh koleksi produk yang dijual oleh satu pelaku usaha, jam operasional, alamat fisik di peta (Google Maps), serta tautan media sosial.
                        </div>
                    </div>
                </div>
            </div>

            <h2 class="subsection-title">2.2 Pendaftaran Akun Pelaku Usaha Baru</h2>
            <p>Bagi pelaku usaha di Kabupaten Lombok Utara yang belum terdaftar, pendaftaran dapat dilakukan mandiri:</p>
            <ol>
                <li>Klik tombol <strong>"Daftar UMKM Baru"</strong> di pojok kanan atas navbar katalog publik, atau akses langsung <code>/siap-umkm/daftar</code>.</li>
                <li>Isi formulir pendaftaran: <em>Nama Pemilik Usaha, Nomor WhatsApp, Kecamatan Asal, Alamat Usaha, Sektor Usaha, Email Aktif</em>, dan <em>Password Baru</em>.</li>
                <li>Klik <strong>"Kirim Formulir Pendaftaran"</strong>. Akun akan langsung dibuat dan diarahkan masuk ke Dashboard UMKM dengan status <strong>Menunggu Verifikasi</strong>.</li>
            </ol>
        </div>

        <div class="page-break"></div>

        <!-- ========================================================================= -->
        <!-- BAB III: PANDUAN ROLE PELAKU USAHA UMKM -->
        <!-- ========================================================================= -->
        <div id="bab3" class="avoid-break">
            <h1 class="section-title">
                <span class="material-symbols-outlined">storefront</span>
                BAB III. PANDUAN ROLE PELAKU USAHA UMKM
            </h1>

            <h2 class="subsection-title">3.1 Login &amp; Pemahaman Status Verifikasi Akun</h2>
            <p>Pelaku UMKM masuk ke sistem melalui halaman login di <code>/siap-umkm/umkm/login</code> menggunakan <strong>Email</strong> dan <strong>Password</strong> yang didaftarkan.</p>

            <div class="alert-box alert-warning">
                <span class="material-symbols-outlined">lock_clock</span>
                <div>
                    <strong>Penting tentang Batasan Akun Belum Terverifikasi:</strong><br>
                    Akun yang baru mendaftar dapat masuk ke Dashboard untuk melengkapi profil toko, namun fitur transaksi utama (Tambah Produk, Daftar Stand Bazar, Daftar Pelatihan) <strong>dikunci sementara</strong> hingga Petugas DISKOPERINDAG memverifikasi keabsahan data usaha Anda.
                </div>
            </div>

            <table class="guide-table">
                <thead>
                    <tr>
                        <th width="35%">Fitur / Menu</th>
                        <th width="32%">Akun Menunggu Verifikasi</th>
                        <th width="33%">Akun Terverifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Edit Profil &amp; Display Toko</strong></td>
                        <td><span class="badge-verified">✓ Terbuka</span></td>
                        <td><span class="badge-verified">✓ Terbuka</span></td>
                    </tr>
                    <tr>
                        <td><strong>Tambah Produk Baru</strong></td>
                        <td><span class="badge-unverified">🔒 Terkunci (Perlu Verifikasi)</span></td>
                        <td><span class="badge-verified">✓ Terbuka Penuh</span></td>
                    </tr>
                    <tr>
                        <td><strong>Daftar Stand Bazar &amp; Event</strong></td>
                        <td><span class="badge-unverified">🔒 Hanya Bisa Melihat Jadwal</span></td>
                        <td><span class="badge-verified">✓ Bisa Mengajukan Stand</span></td>
                    </tr>
                    <tr>
                        <td><strong>Daftar Pelatihan / Bimtek</strong></td>
                        <td><span class="badge-unverified">🔒 Hanya Bisa Melihat Jadwal</span></td>
                        <td><span class="badge-verified">✓ Bisa Mengajukan Peserta</span></td>
                    </tr>
                </tbody>
            </table>

            <!-- 3.2 Manajemen Produk -->
            <h2 id="bab3-produk" class="subsection-title">3.2 Alur Menambahkan Produk &amp; Kurasi Verifikasi</h2>
            <p>Untuk menjaga mutu dan keamanan konsumen di portal publik, setiap produk baru yang ditambahkan oleh UMKM harus melalui persetujuan kurasi admin:</p>

            <div class="workflow-flow">
                <div class="wf-step">1. UMKM Input Produk &amp; Foto</div>
                <div class="wf-arrow">&rarr;</div>
                <div class="wf-step">2. Status: Menunggu Verifikasi</div>
                <div class="wf-arrow">&rarr;</div>
                <div class="wf-step">3. Kurasi oleh Admin DISKOPERINDAG</div>
                <div class="wf-arrow">&rarr;</div>
                <div class="wf-step" style="background: var(--emerald-bg); color: var(--emerald);">4. Disetujui &amp; Tayang Publik + Auto Email</div>
            </div>

            <div class="step-container">
                <div class="step-item">
                    <div class="step-num">1</div>
                    <div class="step-content">
                        <div class="step-title">Klik Menu Produk &rarr; Tambah Produk Baru</div>
                        <div class="step-desc">
                            Masukkan Nama Produk, Kategori, Harga Jual (Rp), Deskripsi Lengkap Produk, Legalitas/Izin (P-IRT, Halal, BPOM jika ada), dan unggah Foto Produk yang menarik dan jernih.
                        </div>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-num">2</div>
                    <div class="step-content">
                        <div class="step-title">Status Produk: Menunggu Verifikasi</div>
                        <div class="step-desc">
                            Setelah disimpan, produk akan tercatat dengan badge kuning <em>"Menunggu Verifikasi"</em>. Produk ini belum muncul di katalog publik bagi pembeli.
                        </div>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-num">3</div>
                    <div class="step-content">
                        <div class="step-title">Persetujuan &amp; Notifikasi Email</div>
                        <div class="step-desc">
                            Ketika admin menyetujui produk, status otomatis berubah menjadi <em>"Terverifikasi"</em>. Sistem secara otomatis mengirimkan <strong>Email Pemberitahuan</strong> ke alamat email Anda bahwa produk telah tayang resmi di katalog publik.
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3.3 Bazar -->
            <h2 id="bab3-bazar" class="subsection-title">3.3 Alur Pendaftaran Stand Bazar &amp; Cetak Formulir Registrasi Ulang</h2>
            <div class="step-container">
                <div class="step-item">
                    <div class="step-num">1</div>
                    <div class="step-content">
                        <div class="step-title">Buka Menu "Event &amp; Bazar"</div>
                        <div class="step-desc">Pilih agenda bazar atau expo yang sedang berstatus <strong>"Pendaftaran Dibuka"</strong>. Anda dapat memfilter berdasarkan skala event (Lokal, Nasional, Internasional) dan menggunakan pencarian. Periksa kuota stand dan lokasi pelaksanaan.</div>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-num">2</div>
                    <div class="step-content">
                        <div class="step-title">Klik "Daftar Stand / Ikut Serta"</div>
                        <div class="step-desc">Pengajuan Anda akan berstatus <strong>"⏳ Menunggu Verifikasi Admin"</strong>. Anda akan menerima notifikasi di dashboard.</div>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-num">3</div>
                    <div class="step-content">
                        <div class="step-title">Menerima Verifikasi &amp; Email Calon Peserta Terpilih</div>
                        <div class="step-desc">
                            Setelah admin menyetujui, Anda menerima email konfirmasi resmi dan status di dashboard berubah menjadi <strong>"✓ Calon Peserta Terpilih"</strong>.
                        </div>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-num">4</div>
                    <div class="step-content">
                        <div class="step-title">Cetak Lembar Formulir Registrasi Ulang</div>
                        <div class="step-desc">
                            Klik tombol hijau <strong>"📄 Cetak Formulir Daftar Ulang"</strong>. Lembar resmi ber-Kop DISKOPERINDAG dan bertanda nomor registrasi unik akan terbuka. Cetak lembar tersebut dan bawa ke Kantor DISKOPERINDAG beserta fotokopi KTP dan NIB untuk registrasi ulang fisik.
                        </div>
                    </div>
                </div>
            </div>

            <div class="alert-box alert-info">
                <span class="material-symbols-outlined">info</span>
                <div>
                    <strong>Membatalkan Pendaftaran:</strong><br>
                    Jika berubah pikiran, Anda dapat membatalkan pendaftaran dengan mengklik ikon <strong>batalkan</strong> (merah) di kartu event. Pembatalan hanya bisa dilakukan selama event belum berstatus <em>Selesai</em>.
                </div>
            </div>

            <!-- 3.4 Pelatihan -->
            <h2 id="bab3-pelatihan" class="subsection-title">3.4 Alur Pendaftaran Pelatihan / Bimtek &amp; Cetak Formulir</h2>
            <p>Alur keikutsertaan pelatihan dinas bekerja serupa dengan bazar:</p>
            <ol>
                <li>Buka menu <strong>"Pelatihan UMKM"</strong> &rarr; pilih pelatihan yang berstatus <em>Akan Datang</em> &rarr; klik <strong>"Daftar Pelatihan Sekarang"</strong>.</li>
                <li>Status awal: <em>Menunggu Verifikasi Admin</em>.</li>
                <li>Setelah diverifikasi admin, status berubah menjadi <em>Calon Peserta Terpilih</em> dan email notifikasi resmi terkirim ke email UMKM.</li>
                <li>Klik tombol <strong>"📄 Cetak Formulir Daftar Ulang"</strong> &rarr; bawa formulir cetak dan persyaratan ke lokasi bimtek.</li>
            </ol>

            <div class="alert-box alert-info">
                <span class="material-symbols-outlined">info</span>
                <div>
                    <strong>Membatalkan Pendaftaran Pelatihan:</strong><br>
                    Sama seperti bazar, Anda dapat membatalkan pendaftaran pelatihan dengan mengklik ikon batalkan (merah) di kartu pelatihan sebelum pelatihan dilaksanakan.
                </div>
            </div>
        </div>

        <div class="page-break"></div>

        <!-- ========================================================================= -->
        <!-- BAB IV: PANDUAN ROLE ADMINISTRATOR DISKOPERINDAG -->
        <!-- ========================================================================= -->
        <div id="bab4" class="avoid-break">
            <h1 class="section-title">
                <span class="material-symbols-outlined">admin_panel_settings</span>
                BAB IV. PANDUAN ROLE ADMINISTRATOR DISKOPERINDAG
            </h1>

            <h2 class="subsection-title">4.1 Login &amp; Dashboard Utama</h2>
            <p>Petugas administrator masuk ke sistem di <code>/siap-umkm/login</code> menggunakan akun administrator. Dashboard menyajikan metrik statistik: total UMKM terdaftar, produk terkurasi, event aktif, transaksi, dan grafik persebaran usaha per kecamatan di Lombok Utara.</p>

            <div class="alert-box alert-info">
                <span class="material-symbols-outlined">info</span>
                <div>
                    <strong>Sidebar Navigasi Admin:</strong><br>
                    Panel navigasi samping (sidebar) dapat dibuka/ditutup dengan mengklik ikon panah di bagian bawah logo DISKOPERINDAG. Menu sidebar meliputi: Beranda, Data UMKM, Produk Unggulan, Event &amp; Bazar, Pelatihan, Mitra &amp; Akses Pasar, Media Promosi, dan Buku Panduan.
                </div>
            </div>

            <!-- 4.2 Verifikasi UMKM -->
            <h2 id="bab4-umkm" class="subsection-title">4.2 Manajemen &amp; Verifikasi Data UMKM</h2>
            <div class="step-container">
                <div class="step-item">
                    <div class="step-num">1</div>
                    <div class="step-content">
                        <div class="step-title">Membuka Menu "Data UMKM" (/admin/umkm)</div>
                        <div class="step-desc">Tabel menampilkan seluruh UMKM beserta status verifikasi, kontak, kecamatan, dan sektor.</div>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-num">2</div>
                    <div class="step-content">
                        <div class="step-title">Verifikasi 1-Klik &amp; Pengiriman Email Otomatis</div>
                        <div class="step-desc">
                            Klik tombol centang <strong>[Verifikasi UMKM]</strong> pada baris usaha terkait. Sistem akan mengaktifkan hak akses penuh akun UMKM tersebut dan <strong>otomatis mengirimkan email selamat &amp; aktivasi</strong> ke email pelaku UMKM.
                        </div>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-num">3</div>
                    <div class="step-content">
                        <div class="step-title">Mengekspor Data UMKM</div>
                        <div class="step-desc">Klik tombol <strong>"Export Data UMKM (Excel/CSV)"</strong> di kanan atas untuk mengunduh rekap database lengkap seluruh pelaku usaha.</div>
                    </div>
                </div>
            </div>

            <!-- 4.3 Verifikasi Produk Unggulan -->
            <h2 id="bab4-produk" class="subsection-title">4.3 Kurasi &amp; Verifikasi Produk Unggulan</h2>
            <div class="step-container">
                <div class="step-item">
                    <div class="step-num">1</div>
                    <div class="step-content">
                        <div class="step-title">Membuka Menu "Produk Unggulan" (/admin/produk)</div>
                        <div class="step-desc">Filter produk berdasarkan status verifikasi (Semua, Terverifikasi, Belum Terverifikasi). Admin juga dapat memfilter berdasarkan kategori produk.</div>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-num">2</div>
                    <div class="step-content">
                        <div class="step-title">Menyetujui Produk &amp; Auto Notifikasi Email</div>
                        <div class="step-desc">
                            Klik tombol <strong>[Setujui / Verifikasi Produk]</strong>. Produk akan langsung tayang di katalog publik dan sistem otomatis mengirimkan <strong>email pemberitahuan resmi</strong> kepada pemilik UMKM.
                        </div>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-num">3</div>
                    <div class="step-content">
                        <div class="step-title">Menandai Produk Unggulan</div>
                        <div class="step-desc">
                            Admin dapat menandai produk tertentu sebagai <strong>Produk Unggulan</strong> dengan mengklik tombol <strong>[Toggle Unggulan]</strong>. Produk unggulan akan mendapat badge khusus dan ditampilkan lebih menonjol di katalog publik.
                        </div>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-num">4</div>
                    <div class="step-content">
                        <div class="step-title">Fitur Ekspor Produk Belum Terverifikasi</div>
                        <div class="step-desc">
                            Admin dapat mengekspor rekap produk yang belum terverifikasi yang dikelompokkan per UMKM melalui tombol <strong>"Export Produk Belum Terverifikasi"</strong> untuk keperluan kurasi luring.
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4.4 Bazar Stand -->
            <h2 id="bab4-event" class="subsection-title">4.4 Manajemen Peserta Stand Bazar &amp; Cetak Formulir</h2>
            <div class="step-container">
                <div class="step-item">
                    <div class="step-num">1</div>
                    <div class="step-content">
                        <div class="step-title">Memilih Event &amp; Klik "Kelola Peserta Stand"</div>
                        <div class="step-desc">Buka <code>/admin/events/{event}/peserta</code>. Tampil daftar pengajuan stand oleh UMKM.</div>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-num">2</div>
                    <div class="step-content">
                        <div class="step-title">Klik [Verifikasi Calon Peserta]</div>
                        <div class="step-desc">
                            Status UMKM berubah menjadi <em>Calon Peserta Terpilih</em>, kuota stand terisi terupdate, dan <strong>email notifikasi instruksi daftar ulang terkirim secara instan</strong> ke email UMKM.
                        </div>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-num">3</div>
                    <div class="step-content">
                        <div class="step-title">Mencetak Lembar Formulir dari Sisi Admin</div>
                        <div class="step-desc">
                            Admin dapat mengklik ikon printer pada baris UMKM untuk mencetak lembar formulir registrasi ulang arsip dinas.
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4.5 Pelatihan -->
            <h2 id="bab4-pelatihan" class="subsection-title">4.5 Manajemen Peserta Pelatihan &amp; Presensi PDF</h2>
            <div class="step-container">
                <div class="step-item">
                    <div class="step-num">1</div>
                    <div class="step-content">
                        <div class="step-title">Memilih Pelatihan &amp; Klik "Kelola &amp; Verifikasi Peserta"</div>
                        <div class="step-desc">Buka <code>/admin/pelatihan/{pelatihan}/peserta</code>.</div>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-num">2</div>
                    <div class="step-content">
                        <div class="step-title">Verifikasi Calon Peserta &amp; Auto Email</div>
                        <div class="step-desc">
                            Klik <strong>[Verifikasi Calon Peserta]</strong>. Peserta disetujui dan email resmi penerimaan pelatihan terkirim ke email pelaku usaha.
                        </div>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-num">3</div>
                    <div class="step-content">
                        <div class="step-title">Rekap Presensi &amp; Unggah Berkas Daftar Hadir Fisik (PDF)</div>
                        <div class="step-desc">
                            Setelah pelatihan terlaksana, admin dapat menginput total peserta hadir fisik dan mengunggah berkas scan lembar tanda tangan presensi resmi berformat PDF.
                        </div>
                    </div>
                </div>
            </div>
        </div>

            <!-- 4.6 Mitra & Akses Pasar -->
            <h2 id="bab4-mitra" class="subsection-title">4.6 Manajemen Mitra &amp; Akses Pasar</h2>
            <div class="step-container">
                <div class="step-item">
                    <div class="step-num">1</div>
                    <div class="step-content">
                        <div class="step-title">Membuka Menu "Mitra &amp; Akses Pasar"</div>
                        <div class="step-desc">Admin dapat mengelola daftar mitra strategis (ritel, hotel, restoran, pasar modern) yang bekerja sama dengan DISKOPERINDAG untuk membuka akses pasar bagi produk UMKM.</div>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-num">2</div>
                    <div class="step-content">
                        <div class="step-title">Menambahkan Mitra Baru</div>
                        <div class="step-desc">
                            Klik tombol <strong>"Tambah Mitra"</strong> lalu isi data: nama mitra, jenis usaha, alamat, kontak, dan deskripsi kerja sama.
                        </div>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-num">3</div>
                    <div class="step-content">
                        <div class="step-title">Mengelola Koneksi Mitra-UMKM</div>
                        <div class="step-desc">
                            Admin dapat menugaskan UMKM tertentu ke mitra tertentu melalui menu <strong>"Kelola Mitra"</strong> pada halaman detail UMKM. Hubungan mitra-UMKM dapat ditambahkan atau dilepas sesuai kebutuhan.
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4.7 Media Promosi -->
            <h2 id="bab4-promosi" class="subsection-title">4.7 Manajemen Media Promosi</h2>
            <div class="step-container">
                <div class="step-item">
                    <div class="step-num">1</div>
                    <div class="step-content">
                        <div class="step-title">Membuka Menu "Media Promosi"</div>
                        <div class="step-desc">Admin dapat mengelola konten promosi seperti banner, pamflet, dan materi digital untuk kegiatan pemasaran produk UMKM.</div>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-num">2</div>
                    <div class="step-content">
                        <div class="step-title">Upload &amp; Kelola Konten Promosi</div>
                        <div class="step-desc">
                            Upload gambar/banner promosi baru, edit konten yang sudah ada, atau hapus materi promosi yang sudah tidak relevan.
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4.8 Fitur Tambahan Admin -->
            <h2 id="bab4-fitur" class="subsection-title">4.8 Fitur Tambahan Admin</h2>

            <h3 class="subsubsection-title">Pencarian Global</h3>
            <p>Gunakan bilah pencarian di bagian atas halaman untuk mencari data lintas modul. Ketik kata kunci (nama UMKM, nama produk, atau kata kunci lainnya) dan tekan Enter. Hasil pencarian akan menampilkan data yang relevan dari seluruh modul sistem.</p>

            <h3 class="subsubsection-title">Mode Gelap (Dark Mode)</h3>
            <p>Klik ikon <strong>🌙 (bulanan)</strong> di pojok kanan atas untuk beralih ke mode gelap. Mode gelap membantu mengurangi kelelahan mata saat bekerja dalam waktu lama. Pengaturan mode gelap tersimpan secara otomatis di browser Anda.</p>

            <h3 class="subsubsection-title">Profil Admin</h3>
            <p>Klik nama admin di pojok kanan atas &rarr; pilih <strong>"Profil Saya"</strong>. Di sini Anda dapat mengubah:</p>
            <ul>
                <li>Foto profil</li>
                <li>Nama tampilan</li>
                <li>Username login</li>
                <li>Nomor WhatsApp</li>
                <li>Password</li>
            </ul>

            <h3 class="subsubsection-title">Sistem Notifikasi</h3>
            <p>Ikon lonceng di pojok kanan atas menampilkan notifikasi terbaru (produk baru, pendaftaran event/pelatihan). Klik notifikasi untuk menandai sebagai sudah dibaca, atau gunakan tombol <strong>"Tandai semua dibaca"</strong> untuk menandai seluruh notifikasi sekaligus.</p>

            <h3 class="subsubsection-title">Pencarian di Dashboard Admin</h3>
            <p>Gunakan menu <strong>"Cari"</strong> di sidebar untuk mencari data UMKM atau produk secara spesifik. Hasil pencarian akan menampilkan data yang cocok beserta status verifikasinya.</p>

        <div class="page-break"></div>

        <!-- ========================================================================= -->
        <!-- BAB V: DIAGRAM ALUR KERJA SISTEM -->
        <!-- ========================================================================= -->
        <div id="bab5" class="avoid-break">
            <h1 class="section-title">
                <span class="material-symbols-outlined">account_tree</span>
                BAB V. DIAGRAM ALUR KERJA (WORKFLOW CHARTS)
            </h1>

            <h2 class="subsection-title">5.1 Diagram Alur Pendaftaran Akun UMKM Baru</h2>
            <div class="workflow-flow">
                <div class="wf-step">Formulir Daftar Mandiri di Katalog</div>
                <div class="wf-arrow">&rarr;</div>
                <div class="wf-step">Login Akses Terbatas (Menunggu Verifikasi)</div>
                <div class="wf-arrow">&rarr;</div>
                <div class="wf-step">Admin Review Dokumen &amp; 1-Klik Verifikasi</div>
                <div class="wf-arrow">&rarr;</div>
                <div class="wf-step" style="background: var(--emerald-bg); color: var(--emerald);">Auto Email Notifikasi + Akun Aktif Penuh</div>
            </div>

            <h2 class="subsection-title">5.2 Diagram Alur Pendaftaran Bazar &amp; Pelatihan Dinas</h2>
            <div class="workflow-flow">
                <div class="wf-step">Admin Buat Event/Bimtek di Portal Dinas</div>
                <div class="wf-arrow">&rarr;</div>
                <div class="wf-step">UMKM Terverifikasi Ajukan Daftar Stand/Bimtek</div>
                <div class="wf-arrow">&rarr;</div>
                <div class="wf-step">Admin Verifikasi Calon Peserta Terpilih</div>
                <div class="wf-arrow">&rarr;</div>
                <div class="wf-step" style="background: var(--emerald-bg); color: var(--emerald);">Auto Email + Unduh/Cetak Formulir Daftar Ulang Resmi</div>
            </div>

            <div class="alert-box alert-info" style="margin-top: 16px;">
                <span class="material-symbols-outlined">info</span>
                <div>
                    <strong>Catatan Pembatalan:</strong> UMKM dapat membatalkan pendaftaran kapan saja selama event/pelatihan belum berstatus Selesai. Pembatalan dilakukan langsung dari dashboard UMKM.
                </div>
            </div>

            <h2 class="subsection-title">5.3 Diagram Alur Verifikasi Produk Unggulan</h2>
            <div class="workflow-flow">
                <div class="wf-step">UMKM Input Produk &amp; Foto</div>
                <div class="wf-arrow">&rarr;</div>
                <div class="wf-step">Status: Menunggu Verifikasi</div>
                <div class="wf-arrow">&rarr;</div>
                <div class="wf-step">Admin Kurasi &amp; Verifikasi</div>
                <div class="wf-arrow">&rarr;</div>
                <div class="wf-step" style="background: var(--emerald-bg); color: var(--emerald);">Disetujui + Auto Email + Tayang di Katalog</div>
            </div>

            <div class="workflow-flow" style="margin-top: 12px;">
                <div class="wf-step">Admin Tandai Produk Unggulan</div>
                <div class="wf-arrow">&rarr;</div>
                <div class="wf-step" style="background: var(--amber-bg); color: var(--amber);">Produk Muncul di Katalog dengan Badge Unggulan</div>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- BAB VI: FAQ & SOLUSI MASALAH -->
        <!-- ========================================================================= -->
        <div id="bab6" class="avoid-break">
            <h1 class="section-title">
                <span class="material-symbols-outlined">help</span>
                BAB VI. TANYA JAWAB &amp; SOLUSI MASALAH (FAQ)
            </h1>

            <table class="guide-table">
                <thead>
                    <tr>
                        <th width="40%">Pertanyaan / Kendala</th>
                        <th width="60%">Penyebab &amp; Langkah Solusi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Mengapa tombol "Tambah Produk" atau "Daftar Event" terkunci?</strong></td>
                        <td>Akun UMKM Anda masih berstatus <em>Menunggu Verifikasi</em>. Harap tunggu petugas DISKOPERINDAG memverifikasi data profil Anda.</td>
                    </tr>
                    <tr>
                        <td><strong>Mengapa produk yang baru saya tambahkan belum muncul di katalog publik?</strong></td>
                        <td>Setiap produk baru berstatus <em>Draft Menunggu Verifikasi</em>. Produk akan otomatis tayang sesaat setelah dikurasi dan disetujui oleh admin dinas.</td>
                    </tr>
                    <tr>
                        <td><strong>Bagaimana cara mencetak Formulir Daftar Ulang Bazar / Pelatihan?</strong></td>
                        <td>Setelah pengajuan Anda disetujui sebagai <em>Calon Peserta Terpilih</em>, tombol hijau <strong>"📄 Cetak Formulir Daftar Ulang"</strong> akan aktif di kartu kegiatan. Klik tombol tersebut untuk membuka lembar cetak siap cetak atau simpan ke PDF.</td>
                    </tr>
                    <tr>
                        <td><strong>Bagaimana jika nomor WhatsApp pembeli tidak tersambung?</strong></td>
                        <td>Pastikan nomor telepon/HP pada profil UMKM diisi dengan awalan nomor aktif (contoh: <code>081234567890</code> atau <code>6281234567890</code>) agar sistem tautan WhatsApp otomatis berfungsi dengan baik.</td>
                    </tr>
                    <tr>
                        <td><strong>Bagaimana cara membatalkan pendaftaran event/pelatihan?</strong></td>
                        <td>Pada kartu event/pelatihan yang sudah terdaftar, klik ikon batalkan (merah) di sebelah status pendaftaran. Pembatalan hanya bisa dilakukan selama event belum berstatus <em>Selesai</em> atau pelatihan belum terlaksana.</td>
                    </tr>
                    <tr>
                        <td><strong>Bagaimana cara mengaktifkan mode gelap di dashboard admin?</strong></td>
                        <td>Klik ikon bulan (🌙) di pojok kanan atas halaman dashboard. Pengaturan mode gelap akan tersimpan secara otomatis di browser Anda.</td>
                    </tr>
                    <tr>
                        <td><strong>Bagaimana cara melihat notifikasi terbaru?</strong></td>
                        <td>Klik ikon lonceng di pojok kanan atas halaman dashboard. Notifikasi akan menampilkan informasi terbaru tentang produk, event, atau pelatihan yang terkait dengan akun Anda.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- ========================================================================= -->
        <!-- BAB VII: DAFTAR URL & PATH AKSES SISTEM -->
        <!-- ========================================================================= -->
        <div id="bab7" class="avoid-break">
            <h1 class="section-title">
                <span class="material-symbols-outlined">link</span>
                BAB VII. DAFTAR URL &amp; PATH AKSES SISTEM
            </h1>

            <table class="guide-table">
                <thead>
                    <tr>
                        <th width="45%">Halaman / Fitur</th>
                        <th width="55%">URL / Path</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="2" style="background: #f1f5f9; font-weight: 700; color: var(--primary);">PUBLIK (Tanpa Login)</td>
                    </tr>
                    <tr>
                        <td>Halaman Utama / Katalog</td>
                        <td><code>/siap-umkm</code> atau <code>/siap-umkm/marketplace</code></td>
                    </tr>
                    <tr>
                        <td>Filter Kategori Produk</td>
                        <td><code>/siap-umkm/marketplace/kategori/{kategori}</code></td>
                    </tr>
                    <tr>
                        <td>Halaman Toko UMKM</td>
                        <td><code>/siap-umkm/marketplace/toko/{umkm}/{slug}</code></td>
                    </tr>
                    <tr>
                        <td>Detail Produk</td>
                        <td><code>/siap-umkm/marketplace/{produk}/{slug}</code></td>
                    </tr>
                    <tr>
                        <td>Formulir Pendaftaran UMKM Baru</td>
                        <td><code>/siap-umkm/daftar</code></td>
                    </tr>
                    <tr>
                        <td>Login UMKM</td>
                        <td><code>/siap-umkm/umkm/login</code></td>
                    </tr>
                    <tr>
                        <td>Login Admin</td>
                        <td><code>/siap-umkm/login</code></td>
                    </tr>
                    <tr>
                        <td>Buku Panduan Online</td>
                        <td><code>/siap-umkm/panduan</code></td>
                    </tr>
                    <tr>
                        <td colspan="2" style="background: #f1f5f9; font-weight: 700; color: var(--primary);">DASHBOARD UMKM (Wajib Login UMKM)</td>
                    </tr>
                    <tr>
                        <td>Dashboard Utama</td>
                        <td><code>/siap-umkm/umkm/dashboard</code></td>
                    </tr>
                    <tr>
                        <td>Kelola Produk</td>
                        <td><code>/siap-umkm/umkm/produk</code></td>
                    </tr>
                    <tr>
                        <td>Tambah Produk Baru</td>
                        <td><code>/siap-umkm/umkm/produk/create</code></td>
                    </tr>
                    <tr>
                        <td>Event &amp; Bazar</td>
                        <td><code>/siap-umkm/umkm/events</code></td>
                    </tr>
                    <tr>
                        <td>Pelatihan</td>
                        <td><code>/siap-umkm/umkm/pelatihan</code></td>
                    </tr>
                    <tr>
                        <td>Formulir Daftar Ulang Event</td>
                        <td><code>/siap-umkm/umkm/events/{event}/formulir</code></td>
                    </tr>
                    <tr>
                        <td>Formulir Daftar Ulang Pelatihan</td>
                        <td><code>/siap-umkm/umkm/pelatihan/{pelatihan}/formulir</code></td>
                    </tr>
                    <tr>
                        <td colspan="2" style="background: #f1f5f9; font-weight: 700; color: var(--primary);">DASHBOARD ADMIN (Wajib Login Admin)</td>
                    </tr>
                    <tr>
                        <td>Dashboard Utama</td>
                        <td><code>/siap-umkm/admin/dashboard</code></td>
                    </tr>
                    <tr>
                        <td>Data UMKM</td>
                        <td><code>/siap-umkm/admin/umkm</code></td>
                    </tr>
                    <tr>
                        <td>Produk Unggulan</td>
                        <td><code>/siap-umkm/admin/produk</code></td>
                    </tr>
                    <tr>
                        <td>Event &amp; Bazar</td>
                        <td><code>/siap-umkm/admin/events</code></td>
                    </tr>
                    <tr>
                        <td>Pelatihan</td>
                        <td><code>/siap-umkm/admin/pelatihan</code></td>
                    </tr>
                    <tr>
                        <td>Mitra &amp; Akses Pasar</td>
                        <td><code>/siap-umkm/admin/mitra</code></td>
                    </tr>
                    <tr>
                        <td>Media Promosi</td>
                        <td><code>/siap-umkm/admin/media-promosi</code></td>
                    </tr>
                    <tr>
                        <td>Profil Admin</td>
                        <td><code>/siap-umkm/admin/profil</code></td>
                    </tr>
                    <tr>
                        <td>Pencarian Global</td>
                        <td><code>/siap-umkm/admin/cari?q={kata_kunci}</code></td>
                    </tr>
                </tbody>
            </table>
        </div>

            <div style="margin-top: 40px; padding: 20px; background: #f1f5f9; border-radius: 10px; text-align: center; font-size: 12px; color: #64748b;">
                <strong>LAYANAN INFORMASI &amp; BANTUAN TEKNIS:</strong><br>
                Dinas Koperasi, Usaha Kecil Menengah, Perindustrian dan Perdagangan Kabupaten Lombok Utara<br>
                Jl. Raya Tanjung - Bayan, Tanjung, Kab. Lombok Utara, NTB &bull; Layanan Pengaduan SIAP UMKM
            </div>
        </div>

    </div>

</body>
</html>
