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
<br>
<div style="margin-top: -20px;">
    <h4 style="text-align: center; font-size: 11px;">LAPORAN PERKEMBANGAN HARGA SEMBAKO DAN BAHAN BANGUNAN - DI
        KABUPATEN LOMBOK UTARA</h4>
</div>
<div style="margin-top: -20px;">
    <h4 style="text-align: center;font-size: 11px;">MINGGU KE : {{dateToWeek($produk[0]->tanggal_post)}}
        &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; BULAN : {{date_indo($produk[0]->tanggal_post, 'FF YYYY')}}</h4>
</div>
<table id="example1" class="display table table-bordered table-sm" cellspacing="0" width="100%">
    <thead>
    <tr class="text-center">
        <th style="font-size: 11px;" rowspan="3" width="2%">No</th>
        <th style="font-size: 11px;" rowspan="3" width="30%">Jenis Komoditi</th>
        <th style="font-size: 11px;" rowspan="3" width="5%">Satuan</th>
        <th style="font-size: 11px;" colspan="4" width="60%">Lokasi Pendataan :
            @foreach($kategori_produk as $val)
                @if($val->id_kategori_produk == $id_produk_param)
                    {{$val->nama_kategori_produk}}
                @endif
            @endforeach
        </th>
    </tr>
    <tr class="text-center">
        <th style="font-size: 11px;" colspan="2" width="30%">Harga Pendataan</th>
        <th style="font-size: 11px;" colspan="2" width="30%">Perubahan Harga</th>
    </tr>
    <tr class="text-center">
        <th style="font-size: 11px;" width="10%">Minggu lalu</th>
        <th style="font-size: 11px;" width="10%">Minggu ini</th>
        <th style="font-size: 11px;" width="10%">Harga (Rp.)</th>
        <th style="font-size: 11px;" width="10%">(%)</th>
    </tr>
    </thead>
    <tbody>
    <?php $i = 1; ?>
    @foreach($produk as $key => $value)
        @if(count($value->detail_sub) > 1)
            <tr>
                <td style="font-size: 11px;" class="text-center">{{ $i }}</td>
                <td style="font-size: 11px;"><strong>{{ $value->nama_produk }}</strong></td>
                <td style="font-size: 11px;"></td>
                <td style="font-size: 11px;"></td>
                <td style="font-size: 11px;"></td>
                <td style="font-size: 11px;"></td>
                <td style="font-size: 11px;"></td>
            </tr>
            @foreach($value->detail_sub as $pro_detail)
                <tr>
                    <td style="font-size: 11px;"></td>
                    <td style="font-size: 11px;">- {{$pro_detail->nama_produk_detail}}</td>
                    <td style="font-size: 11px;">{{$value->satuan}}</td>
                    <td style="font-size: 11px;">{{price_format($pro_detail->harga_minggu_lalu)}}</td>
                    <td style="font-size: 11px;">{{price_format($pro_detail->harga_minggu_ini)}}</td>
                    <td style="font-size: 11px;">
                            <?php $selisih = $pro_detail->harga_minggu_ini - $pro_detail->harga_minggu_lalu; ?>
                        @if($selisih < 0)
                            ({{str_replace('-','',price_format($pro_detail->harga_minggu_ini - $pro_detail->harga_minggu_lalu))}}
                            )
                        @elseif($selisih == 0)
                            -
                        @else
                            {{price_format($pro_detail->harga_minggu_ini - $pro_detail->harga_minggu_lalu)}}
                        @endif
                    </td>
                    <td style="font-size: 11px;">
                        @if($pro_detail->harga_minggu_lalu == 0)
                            0
                        @else
                            @if($pro_detail->harga_minggu_lalu != 0)
                                    <?php $persentase = ($pro_detail->harga_minggu_ini - $pro_detail->harga_minggu_lalu) / $pro_detail->harga_minggu_lalu * 100; ?>
                                {{str_replace('-','',number_format($persentase,2))}}
                            @endif
                        @endif
                    </td>
                </tr>
            @endforeach
                <?php $i++; ?>
        @else
            <tr>
                <td style="font-size: 11px;" class="text-center">{{$i}}</td>
                <td style="font-size: 11px;"><strong>{{ $value->nama_produk }}</strong></td>
                <td style="font-size: 11px;">{{ $value->satuan }}</td>
                <td style="font-size: 11px;">{{ price_format($value->detail_sub[0]->harga_minggu_lalu) }}</td>
                <td style="font-size: 11px;">{{ price_format($value->detail_sub[0]->harga_minggu_ini) }}</td>
                <td style="font-size: 11px;">
                        <?php $selisih = $value->detail_sub[0]->harga_minggu_ini - $value->detail_sub[0]->harga_minggu_lalu; ?>
                    @if($selisih < 0)
                        ({{str_replace('-','',price_format($value->detail_sub[0]->harga_minggu_ini - $value->detail_sub[0]->harga_minggu_lalu))}}
                        )
                    @elseif($selisih == 0)
                        -
                    @else
                        {{price_format($value->detail_sub[0]->harga_minggu_ini - $value->detail_sub[0]->harga_minggu_lalu)}}
                    @endif
                </td>
                <td style="font-size: 11px;">
                    @if($pro_detail->harga_minggu_lalu == 0)
                        0
                    @else
                        @if($value->detail_sub[0]->harga_minggu_lalu != 0)
                                <?php $persentase = ($value->detail_sub[0]->harga_minggu_ini - $value->detail_sub[0]->harga_minggu_lalu) / $value->detail_sub[0]->harga_minggu_lalu * 100; ?>
                            {{str_replace('-','',number_format($persentase,2))}}
                        @endif
                    @endif
                </td>
            </tr>
                <?php $i++; ?>
        @endif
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
