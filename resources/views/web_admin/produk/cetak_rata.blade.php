<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo $title ?></title>
    <link rel="stylesheet" href="{{ asset('css/print.css') }}" media="print">
    <link rel="stylesheet" href="{{ asset('css/print.css') }}" media="screen">
    <link href="{{ asset('admin/vendor/fontawesome-free/css/all.min.css') }}" media="print" rel="stylesheet"
          type="text/css">
    <link href="{{ asset('admin/vendor/fontawesome-free/css/all.min.css') }}" media="screen" rel="stylesheet"
          type="text/css">
    <style>
        table, td, th {
            border: 1px solid black;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }
    </style>
</head>
<body>
<div class="row">
    <img src="{{ asset('upload/image/header.png') }}" width="700" class="img img-thumbnail img-responsive">
</div>
<div style="margin-top: -20px;">
    <h4 style="text-align: center; font-size: 11px;">LAPORAN PERKEMBANGAN HARGA SEMBAKO DAN BAHAN BANGUNAN - DI
        KABUPATEN LOMBOK UTARA</h4>
</div>
<br>
<div style="margin-top: -20px;">
    <h4 style="text-align: center;font-size: 11px;">BULAN : {{date_indo(date('Y-m'), 'FF YYYY')}}</h4>
</div>
<table id="example1" class="display table table-bordered table-sm" cellspacing="0" width="100%">
    <thead>
    <tr class="text-center">
        <th style="font-size: 11px;" rowspan="3" width="2%">No</th>
        <th style="font-size: 11px;" rowspan="3" width="30%">Nama Komoditi</th>
    </tr>
    <tr class="text-center">
        <th style="font-size: 11px;" colspan="2" width="30%">Rata-rata Harga Pendataan</th>
        <th style="font-size: 11px;" colspan="2" width="30%">Asal Barang</th>
    </tr>
    <tr class="text-center">
        <th style="font-size: 11px;" width="10%">Minggu lalu (Rp)</th>
        <th style="font-size: 11px;" width="10%">Minggu ini (Rp)</th>
        <th style="font-size: 11px;" width="10%">Lokal (%)</th>
        <th style="font-size: 11px;" width="10%">Luar (%)</th>
    </tr>
    </thead>
    <tbody>
    <?php $i = 1; ?>
    @foreach($produk as $key => $value)
        <tr>
            <td style="font-size: 11px;" class="text-center">{{$i}}</td>
            <td style="font-size: 11px;"><strong>{{ str_replace('-', '', $value->nama_produk) }}</strong></td>
            <td style="font-size: 11px;">
                {{price_format($value->avg_minggu_lalu)}}
            </td>
            <td style="font-size: 11px;">
                {{price_format($value->avg_minggu_ini)}}
            </td>
            <td style="font-size: 11px;">{{$value->lokal}}</td>
            <td style="font-size: 11px;">{{$value->luar}}</td>
        </tr>
            <?php $i++; ?>
    @endforeach
    </tbody>
</table>
<p style="font-size: 11px; text-align: right; margin-right:40px;">Tanjung, {{date_indo(date('Y-m-d'))}}</p>
<p style="font-size: 11px; text-align: right; margin-right:10px;padding-top:-15px;">Kepala Dinas Koperasi dan UKM,</p>
<p style="font-size: 11px; text-align: right; margin-right:15px;padding-top:-15px;">Perindustrian dan Perdagangan</p>
<p style="font-size: 11px; text-align: right; margin-right:20px;padding-top:-15px;">Kabupaten Lombok Utara,</p>
<br><br>
<p style="font-size: 11px; text-align: right; margin-right:25px;text-decoration: underline;"><strong>H. Haris Nurdin, S.Sos</strong></p>
<p style="font-size: 11px; text-align: right; margin-right:20px;padding-top:-15px;">NIP. 197408212000031003</p>
</body>
</html>
