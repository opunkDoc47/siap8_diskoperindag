<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Pendaftaran UMKM - DISKOPERINDAG Lombok Utara</title>
    <link rel="icon" type="image/png" href="{{ asset('upload/image/klu-1699326413.png') }}" />
    <style>
        @page {
            size: A4 landscape;
            margin: 1.2cm 1.5cm;
        }
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
            color: #111827;
        }
        body {
            margin: 0;
            padding: 20px;
            background: #f9fafb;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .header img {
            width: 75px;
            height: 75px;
            object-fit: contain;
        }
        .header-text h3 {
            margin: 0;
            font-size: 14pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .header-text h2 {
            margin: 2px 0;
            font-size: 16pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }
        .header-text p {
            margin: 2px 0 0 0;
            font-size: 9pt;
            color: #374151;
        }
        .title {
            text-align: center;
            margin: 15px 0 10px 0;
        }
        .title h4 {
            margin: 0;
            font-size: 13pt;
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: underline;
        }
        .meta-info {
            display: flex;
            justify-content: space-between;
            font-size: 9pt;
            margin-bottom: 12px;
            color: #4b5563;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
            margin-bottom: 25px;
        }
        th, td {
            border: 1px solid #9ca3af;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f3f4f6;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            font-size: 8pt;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .badge-verified {
            display: inline-block;
            background: #dcfce7;
            color: #166534;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 7.5pt;
            font-weight: bold;
        }
        .badge-pending {
            display: inline-block;
            background: #fef3c7;
            color: #92400e;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 7.5pt;
            font-weight: bold;
        }
        .signature-section {
            display: flex;
            justify-content: flex-end;
            margin-top: 30px;
            font-size: 10pt;
            page-break-inside: avoid;
        }
        .signature-box {
            text-align: center;
            width: 250px;
        }
        .signature-space {
            height: 70px;
        }
        .no-print-bar {
            position: sticky;
            top: 0;
            background: #1e293b;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            z-index: 50;
        }
        .btn {
            background: #10b981;
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn:hover { background: #059669; }
        .btn-secondary {
            background: #64748b;
        }
        .btn-secondary:hover { background: #475569; }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .container {
                box-shadow: none;
                padding: 0;
                width: 100%;
                max-width: 100%;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <!-- Bar Aksi (Hanya Tampil di Layar / Hilang Saat Diprint) -->
    <div class="container no-print" style="padding: 0; background: transparent; box-shadow: none;">
        <div class="no-print-bar">
            <div>
                <strong>Laporan Data UMKM KLU</strong> &mdash; <span>Total {{ $umkms->count() }} Data Ditemukan</span>
            </div>
            <div style="display: flex; gap: 8px;">
                <button onclick="window.print()" class="btn">
                    🖨️ Cetak / Simpan PDF
                </button>
                <a href="{{ route('umkm.export', array_merge(request()->all(), ['format' => 'excel'])) }}" class="btn" style="background: #2563eb;">
                    📥 Unduh Excel / CSV
                </a>
                <button onclick="window.close()" class="btn btn-secondary">
                    ✕ Tutup
                </button>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Kop Surat Resmi Pemkab Lombok Utara -->
        <div class="header">
            <img src="{{ asset('Logo.png') }}" alt="Logo Lombok Utara">
            <div class="header-text">
                <h3>Pemerintah Kabupaten Lombok Utara</h3>
                <h2>Dinas Koperasi, UKM, Perindustrian dan Perdagangan</h2>
                <p>Jl. Raya Tanjung - Bayan, Tanjung, Kabupaten Lombok Utara, Nusa Tenggara Barat</p>
                <p>Website: diskoperindag.lombokutarakab.go.id &bull; Layanan SIAP UMKM KLU</p>
            </div>
        </div>

        <!-- Judul Laporan -->
        <div class="title">
            @if(($status ?? 'menunggu') === 'menunggu')
                <h4>Daftar Pendaftaran Pelaku Usaha (UMKM) &mdash; Belum Diverifikasi</h4>
            @elseif(($status ?? 'menunggu') === 'terverifikasi')
                <h4>Daftar Pelaku Usaha (UMKM) &mdash; Terverifikasi</h4>
            @else
                <h4>Daftar Seluruh Pendaftaran Pelaku Usaha (UMKM)</h4>
            @endif
        </div>

        <!-- Informasi Filter -->
        <div class="meta-info">
            <div>
                <strong>Filter Kecamatan:</strong> {{ $kecamatan ?? 'Semua' }} &bull;
                <strong>Sektor Usaha:</strong> {{ $sektor ?? 'Semua' }} &bull;
                <strong>Status:</strong> 
                @if(($status ?? 'menunggu') === 'terverifikasi')
                    Terverifikasi
                @elseif(($status ?? 'menunggu') === 'menunggu' || ($status ?? 'menunggu') === 'belum_diverifikasi')
                    Belum Diverifikasi (Menunggu)
                @else
                    Semua Status
                @endif
            </div>
            <div>
                <strong>Tanggal Cetak:</strong> {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y, HH:mm') }} WITA
            </div>
        </div>

        <!-- Tabel Data -->
        <table>
            <thead>
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 18%;">Nama Usaha</th>
                    <th style="width: 14%;">Nama Pemilik</th>
                    <th style="width: 11%;">No. HP / WA</th>
                    <th style="width: 11%;">Kecamatan</th>
                    <th style="width: 16%;">Alamat Lengkap</th>
                    <th style="width: 10%;">Sektor Usaha</th>
                    <th style="width: 6%;" class="text-center">Produk</th>
                    <th style="width: 10%;" class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($umkms as $index => $umkm)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $umkm->nama_usaha }}</strong>
                        @if($umkm->website)
                            <div style="font-size: 7.5pt; color: #2563eb;">{{ $umkm->website }}</div>
                        @endif
                    </td>
                    <td>{{ $umkm->nama_pemilik }}</td>
                    <td>{{ $umkm->no_hp }}</td>
                    <td>{{ $umkm->kecamatan }}</td>
                    <td>{{ $umkm->alamat }}</td>
                    <td>{{ $umkm->sektor_usaha }}</td>
                    <td class="text-center"><strong>{{ $umkm->produks_count }}</strong></td>
                    <td class="text-center">
                        @if($umkm->status_verifikasi === 'terverifikasi')
                            <span class="badge-verified">Terverifikasi</span>
                        @else
                            <span class="badge-pending">Menunggu</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center" style="padding: 20px; color: #6b7280;">
                        Tidak ada data UMKM yang sesuai dengan kriteria filter.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Total Data Ringkasan -->
        <div style="font-size: 9pt; margin-bottom: 20px;">
            <strong>Ringkasan:</strong> Total <strong>{{ $umkms->count() }}</strong> UMKM terdaftar 
            (Terverifikasi: <strong>{{ $umkms->where('status_verifikasi', 'terverifikasi')->count() }}</strong>, 
            Menunggu Verifikasi: <strong>{{ $umkms->where('status_verifikasi', '!=', 'terverifikasi')->count() }}</strong>).
        </div>

        <!-- Bagian Tanda Tangan -->
        <div class="signature-section">
            <div class="signature-box">
                <p>Tanjung, {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}<br>
                <strong>Kepala Dinas Koperasi, UKM,<br>Perindustrian dan Perdagangan</strong><br>
                Kabupaten Lombok Utara</p>
                <div class="signature-space"></div>
                <p><strong>(......................................................)</strong><br>
                NIP. ...................................................</p>
            </div>
        </div>
    </div>

</body>
</html>
