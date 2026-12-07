<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengajuan Produk UMKM - DISKOPERINDAG Lombok Utara</title>
    <link rel="icon" type="image/png" href="{{ asset('upload/image/klu-1699326413.png') }}" />
    <style>
        @page {
            size: A4 portrait;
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
            max-width: 900px;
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
            gap: 18px;
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }
        .header img {
            width: 70px;
            height: 70px;
            object-fit: contain;
        }
        .header-text h3 {
            margin: 0;
            font-size: 13pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .header-text h2 {
            margin: 2px 0;
            font-size: 15pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }
        .header-text p {
            margin: 2px 0 0 0;
            font-size: 8.5pt;
            color: #374151;
        }
        .title {
            text-align: center;
            margin: 15px 0 10px 0;
        }
        .title h4 {
            margin: 0;
            font-size: 12pt;
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: underline;
        }
        .meta-info {
            display: flex;
            justify-content: space-between;
            font-size: 8.5pt;
            margin-bottom: 16px;
            color: #4b5563;
        }
        .umkm-card {
            border: 1px solid #d1d5db;
            border-radius: 6px;
            margin-bottom: 18px;
            overflow: hidden;
            page-break-inside: avoid;
        }
        .umkm-header {
            background-color: #f3f4f6;
            padding: 8px 12px;
            border-bottom: 1px solid #d1d5db;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 9pt;
        }
        .umkm-title {
            font-weight: bold;
            color: #1e3a8a;
            font-size: 10pt;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
        }
        th, td {
            border: 1px solid #e5e7eb;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f9fafb;
            font-weight: bold;
            font-size: 8pt;
            text-transform: uppercase;
            color: #4b5563;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .badge-pending {
            display: inline-block;
            background: #fef3c7;
            color: #92400e;
            padding: 1px 5px;
            border-radius: 3px;
            font-size: 7.5pt;
            font-weight: bold;
        }
        .badge-verified {
            display: inline-block;
            background: #dcfce7;
            color: #166534;
            padding: 1px 5px;
            border-radius: 3px;
            font-size: 7.5pt;
            font-weight: bold;
        }
        .signature-section {
            display: flex;
            justify-content: flex-end;
            margin-top: 30px;
            font-size: 9.5pt;
            page-break-inside: avoid;
        }
        .signature-box {
            text-align: center;
            width: 250px;
        }
        .signature-space {
            height: 65px;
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
                <strong>Laporan Produk UMKM (Dikelompokkan per UMKM)</strong> &mdash; <span>Total {{ $produks->count() }} Produk dari {{ $groupedByUmkm->count() }} UMKM</span>
            </div>
            <div style="display: flex; gap: 8px;">
                <button onclick="window.print()" class="btn">
                    🖨️ Cetak / Simpan PDF
                </button>
                <a href="{{ route('produk.export', array_merge(request()->all(), ['format' => 'excel'])) }}" class="btn" style="background: #2563eb;">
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
                <h4>Daftar Pengajuan Produk UMKM (Menunggu Verifikasi)</h4>
            @elseif(($status ?? 'menunggu') === 'terverifikasi')
                <h4>Daftar Produk UMKM Terverifikasi</h4>
            @else
                <h4>Daftar Seluruh Produk UMKM</h4>
            @endif
        </div>

        <!-- Informasi Filter -->
        <div class="meta-info">
            <div>
                <strong>Status Produk:</strong> 
                @if(($status ?? 'menunggu') === 'menunggu')
                    Menunggu Verifikasi Admin
                @elseif(($status ?? 'menunggu') === 'terverifikasi')
                    Terverifikasi (Tayang)
                @else
                    Semua Status
                @endif
                &bull; <strong>Total:</strong> {{ $produks->count() }} Produk ({{ $groupedByUmkm->count() }} Pelaku Usaha)
            </div>
            <div>
                <strong>Tanggal Cetak:</strong> {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y, HH:mm') }} WITA
            </div>
        </div>

        <!-- Daftar Produk Grouped per UMKM -->
        @forelse($groupedByUmkm as $umkmId => $items)
            @php
                $first = $items->first();
                $umkm = $first->umkm;
            @endphp
            <div class="umkm-card">
                <div class="umkm-header">
                    <div>
                        <span class="umkm-title">{{ $umkm->nama_usaha ?? 'UMKM ID #' . $umkmId }}</span>
                        <span style="color: #6b7280; font-size: 8pt; margin-left: 8px;">
                            (Pemilik: {{ $umkm->nama_pemilik ?? '-' }} &bull; WA: {{ $umkm->no_hp ?? '-' }} &bull; Kec. {{ $umkm->kecamatan ?? '-' }})
                        </span>
                    </div>
                    <span style="font-weight: bold; font-size: 8pt; color: #4b5563;">{{ $items->count() }} Produk</span>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th style="width: 5%;" class="text-center">No</th>
                            <th style="width: 32%;">Nama Produk</th>
                            <th style="width: 18%;">Kategori</th>
                            <th style="width: 17%;">Harga</th>
                            <th style="width: 16%;">Legalitas</th>
                            <th style="width: 12%;" class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $i => $item)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td><strong>{{ $item->nama_produk }}</strong></td>
                            <td>{{ $item->kategori ?? 'Lainnya' }}</td>
                            <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td>
                                @php
                                    $serts = array_filter([
                                        $item->no_halal ? 'Halal' : null,
                                        $item->no_pirt ? 'PIRT' : null,
                                        $item->no_bpom ? 'BPOM' : null,
                                        $item->no_hki ? 'HKI' : null,
                                    ]);
                                @endphp
                                {{ count($serts) ? implode(', ', $serts) : '-' }}
                            </td>
                            <td class="text-center">
                                @if($item->status_verifikasi === 'terverifikasi')
                                    <span class="badge-verified">Terverifikasi</span>
                                @else
                                    <span class="badge-pending">Menunggu</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @empty
            <div style="text-align: center; padding: 30px; color: #6b7280; border: 1px dashed #d1d5db; border-radius: 8px;">
                Tidak ada data produk yang sesuai dengan kriteria filter saat ini.
            </div>
        @endforelse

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
