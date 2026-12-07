<style>
    .blue-color {
        color: blue;
    }

    .green-color {
        color: green;
    }

    .teal-color {
        color: teal;
    }

    .yellow-color {
        color: yellow;
    }

    .red-color {
        color: red;
    }

    #exTab1 .tab-content {
        color: white;
        background-color: #428bca;
        padding: 5px 15px;
    }

    #exTab2 h3 {
        color: white;
        background-color: #428bca;
        padding: 5px 15px;
    }

    /* remove border radius for the tab */

    #exTab1 .nav-pills > li > a {
        border-radius: 0;
    }

    /* change border radius for the tab , apply corners on top*/

    #exTab3 .nav-pills > li > a {
        border-radius: 4px 4px 0 0;
    }

    #exTab3 .tab-content {
        color: white;
        background-color: #428bca;
        padding: 5px 15px;
    }
</style>
<section id="hero" style="color: #fff;">
    <div class="container" style="height: 370px;">
        <div class="row">
            <div class="owl-carousel owl-theme">
                <?php foreach ($slider as $slider) { ?>
                <div class="item">
                    <div class="row">
                        <div class="col-lg-7 pt-5 pt-lg-0 order-2 order-lg-1 d-flex align-items-center">
                            <div data-aos="zoom-out" class="slideku">
                                <h3><?php echo $slider->judul_galeri ?></h3>
                                <hr>
                                <h5><?php echo $slider->isi ?></h5>
                            </div>
                        </div>
                        <div class="col-lg-5 order-1 order-lg-2 hero-img text-center" data-aos="zoom-out"
                             data-aos-delay="300">
                            <div class="slideku">
                                <p class="text-center"><img src="{{ asset('upload/image/'.$slider->gambar) }}"
                                                            class="img img-fluid animated"
                                                            alt="<?php echo $slider->judul_galeri ?>"></p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <svg class="hero-waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
         viewBox="0 24 150 28 " preserveAspectRatio="none">
        <defs>
            <path id="wave-path" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z">
        </defs>
        <g class="wave1">
            <use xlink:href="#wave-path" x="50" y="3" fill="rgba(255,255,255, .1)">
        </g>
        <g class="wave2">
            <use xlink:href="#wave-path" x="50" y="0" fill="rgba(255,255,255, .2)">
        </g>
        <g class="wave3">
            <use xlink:href="#wave-path" x="50" y="9" fill="#fff">
        </g>
    </svg>
</section><!-- End Hero --><!-- Start main -->
<main id="main">

    <!-- ======= About Section ======= -->
    <section id="about" class="about">
        <div class="container-fluid">

            <div class="row" style="">
                <div class="col-xl-4 col-lg-6 d-flex justify-content-center align-items-stretch" data-aos="fade-right">
                    <img width="250" src="{{ asset('upload/image/kadis.jpg') }}" alt="{{ $site->namaweb }}"
                         class="img img-fluid img-thumbnail">
                </div>

                <div
                    class="col-xl-8 col-lg-6 icon-boxes d-flex flex-column align-items-stretch justify-content-center py-5 px-lg-5"
                    data-aos="fade-left">
                    <h3>Selamat datang di {{ $site->namaweb }}</h3>
                    <p style="text-align: justify"><?php echo $site->deskripsi ?></p>

                </div>
            </div>

        </div>
        <hr>
    </section><!-- End About Section -->

    <section class="wrapper bg-success">
        <div class="container">
            <div class="section-title text-center" data-aos="fade-up">
                <h2>Kabupaten Lombok Utara</h2>
                <p style="font-size: 25px; color: white">Berita Terbaru</p>
            </div>
            <div class="pricing-wrapper position-relative mt-n22 mt-md-n24">

                <div class="row gy-6 mt-3 mt-md-5">
                    @foreach($berita as $key => $val)
                        <div class="col-md-6 col-lg-4 ">
                            <div class="pricing card shadow-lg text-center">
                                <div class="card-body">
                                    <p>
                                        <a href="{{ asset('berita/read/'.$val->slug_berita) }}" target="_blank"
                                           title="{{$val->judul_berita}}">
                                            <img src="{{ asset('upload/image/thumbs/'.$val->gambar) }}"
                                                 class="img img-thumbnail"
                                                 alt="{{$val->judul_berita}}">
                                        </a>
                                    </p>
                                    <h3 class="card-title">
                                        <a href="{{ asset('berita/read/'.$val->slug_berita) }}" target="_blank"
                                           title="{{$val->judul_berita}}">
                                            {{$val->judul_berita}}
                                        </a>
                                    </h3>
                                    <!--/.prices -->
                                    <p class="pt-2"></p>
                                    <p class="pt-2 text-justify"><?php echo \Illuminate\Support\Str::limit(strip_tags($val->isi), 250, $end = '...') ?></p>
                                    <a href="{{ asset('berita/read/'.$val->slug_berita) }}" target="_blank"
                                       class="btn btn-success btn-sm rounded">Selengkapnya<i
                                            class="fa fa-circle-right"></i></a>
                                </div>
                                <!--/.card-body -->
                            </div>
                            <!--/.pricing -->
                        </div>
                        <!--/column -->
                    @endforeach

                    <!--/column -->
                </div>
                <!--/.row -->
            </div>
            <div class="col-md-12">
                <hr>
                <p class="text-center">
                    <a href="{{ asset('berita') }}" class="btn btn-info"><i class="fa fa-newspaper"></i> Lihat berita
                        lainnya...</a>
                </p>

            </div>
        </div>
        </div>
        <!-- /.container -->
    </section>


    <section id="apa-itu-nitrico" class="about">
        <div class="container">
            <div class="section-title text-center" data-aos="fade-up">
                <h2>Kabupaten Lombok Utara</h2>
                <p style="font-size: 25px;">Website Terkait</p>
            </div>
            <!-- START -->
            <div class="row">
                <div class="col-md-3">
                    <a href="http://lombokutarakab.go.id/" target="_blank">
                        <img src="{{ asset('upload/image/klu.jpg') }}" width="1000"
                             class="img img-thumbnail img-responsive">
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="https://disperin.ntbprov.go.id/" target="_blank">
                        <img src="{{ asset('upload/image/industri.jpg') }}" width="1000"
                             class="img img-thumbnail img-responsive">
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="https://disdag.ntbprov.go.id/" target="_blank">
                        <img src="{{ asset('upload/image/dagang.jpg') }}" width="1000" height="200"
                             class="img img-thumbnail img-responsive">
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="http://diskop.ntbprov.go.id/" target="_blank">
                        <img src="{{ asset('upload/image/ukm.jpg') }}" width="1000" height="200"
                             class="img img-thumbnail img-responsive">
                    </a>
                </div>
                <!-- <div class="col-md-3">
                    <a href="http://siap-diskoperindag.duckdns.org/" target="_blank">
                        <div class="card border-primary shadow h-100">
                            <div class="card-body text-center py-2">
                                <img src="{{ asset('upload/image/klu-1699326413.png') }}" alt="Logo KLU" class="img img-fluid mb-3" style="max-height: 60px; object-fit: contain;">
                                <h7 class="card-title text-primary font-weight-bold mb-1">SIAP UMKM KLU</h7>
                                <p class="card-text text-muted" style="font-size: 12px;">Klik untuk membuka SIAP</p>
                            </div>
                        </div>
                    </a>
                </div> -->
            </div>
        </div>
    </section>

    <section id="contact" class="contact">
        <div class="container">

            <div class="section-title text-center" data-aos="fade-up">
                <h2>Kabupaten Lombok Utara</h2>
                <p style="font-size: 25px;">Perkembangan dan Rata-rata Harga Pasar</p>
            </div>

            <div class="col-md-12">

                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="rata-tab" data-toggle="tab" href="#rata" role="tab"
                           aria-controls="rata" aria-selected="true">harga-rata-rata</a>
                    </li>
                    @foreach($perPasar as $key => $val)
                        <li class="nav-item">
                            <a class="nav-link" id="{{$key}}-tab" data-toggle="tab" href="#{{$key}}" role="tab"
                               aria-controls="{{$key}}" aria-selected="true">{{$key}}</a>
                        </li>
                    @endforeach
                </ul>

                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="rata" role="tabpanel" aria-labelledby="rata-tab">
                        <div class="row">
                            <table id="example1" class="display table table-bordered table-sm" cellspacing="0"
                                   width="100%">
                                <thead style="background-color: lavender;">
                                <tr class="text-center">
                                    <th rowspan="3" width="2%">No</th>
                                    <th rowspan="3" width="30%">Nama Komoditi</th>
                                    <th width="10%">Minggu lalu</th>
                                    <th width="10%">Minggu ini</th>
                                    <th width="10%">Harga (Rp.)</th>
                                    <th width="10%">(%)</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $i = 1; ?>
                                @foreach($produks as $key => $value)
                                    <tr>
                                        <td>{{$key+1}}</td>
                                        <td><strong>{{ str_replace('-', '', $value->nama_produk) }}</strong></td>
                                        <td>
                                            {{price_format($value->avg_minggu_lalu)}}
                                        </td>
                                        <td>
                                            {{price_format($value->avg_minggu_ini)}}
                                        </td>
                                        <td>
                                                <?php $selisih = $value->avg_minggu_ini - $value->avg_minggu_lalu; ?>
                                            @if($selisih < 0)
                                                <i class="fa fa-arrow-down green-color"></i>
                                                {{str_replace('-','',price_format($value->avg_minggu_ini - $value->avg_minggu_lalu))}}
                                            @elseif($selisih == 0)
                                                -
                                            @else
                                                <i class="fa fa-arrow-up red-color"></i>
                                                {{price_format($value->avg_minggu_ini - $value->avg_minggu_lalu)}}
                                            @endif
                                        </td>
                                        <td>
                                                <?php
                                                $persentase = ($value->avg_minggu_lalu == 0 ? 0 : ($value->avg_minggu_ini - $value->avg_minggu_lalu) / $value->avg_minggu_lalu * 100);
                                                ?>
                                            {{str_replace('-','',number_format($persentase,2))}}
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @foreach($perPasar as $key => $val)
                        <div class="tab-pane fade" id="{{$key}}" role="tabpanel" aria-labelledby="{{$key}}-tab">
                            <table id="example1" class="display table table-bordered table-sm" cellspacing="0"
                                   width="100%">
                                <thead style="background-color: lavender;">
                                <tr class="text-center">
                                    <th rowspan="3" width="2%">No</th>
                                    <th rowspan="3" width="30%">Jenis Komoditi</th>
                                    <th rowspan="3" width="5%">Satuan</th>
                                </tr>
                                <tr class="text-center">
                                    <th colspan="2" width="30%">Harga Pendataan</th>
                                    <th colspan="2" width="30%">Perubahan Harga</th>
                                </tr>
                                <tr class="text-center">
                                    <th width="10%">Minggu lalu</th>
                                    <th width="10%">Minggu ini</th>
                                    <th width="10%">Harga (Rp.)</th>
                                    <th width="10%">(%)</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1; ?>
                                @foreach($val[0] as $key => $value)
                                    @if(count($value->detail_sub) > 1)
                                        <tr>
                                            <td>{{ $i }}</td>
                                            <td><strong>{{ $value->nama_produk }}</strong></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        @foreach($value->detail_sub as $pro_detail)
                                            <tr>
                                                <td></td>
                                                <td>- {{$pro_detail->nama_produk_detail}}</td>
                                                <td>{{$value->satuan}}</td>
                                                <td>{{price_format($pro_detail->harga_minggu_lalu)}}</td>
                                                <td>{{price_format($pro_detail->harga_minggu_ini)}}</td>
                                                <td>
                                                        <?php $selisih = $pro_detail->harga_minggu_ini - $pro_detail->harga_minggu_lalu; ?>
                                                    @if($selisih < 0)
                                                        <i class="fa fa-arrow-down green-color"></i>
                                                        {{str_replace('-','',price_format($pro_detail->harga_minggu_ini - $pro_detail->harga_minggu_lalu))}}
                                                    @elseif($selisih == 0)
                                                        -
                                                    @else
                                                        <i class="fa fa-arrow-up red-color"></i>
                                                        {{price_format($pro_detail->harga_minggu_ini - $pro_detail->harga_minggu_lalu)}}
                                                    @endif
                                                </td>
                                                <td>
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
                                            <td>{{$i}}</td>
                                            <td><strong>{{ $value->nama_produk }}</strong></td>
                                            <td>{{ $value->satuan }}</td>
                                            <td>{{ price_format($value->detail_sub[0]->harga_minggu_lalu) }}</td>
                                            <td>{{ price_format($value->detail_sub[0]->harga_minggu_ini) }}</td>
                                            <td>
                                                    <?php $selisih = $value->detail_sub[0]->harga_minggu_ini - $value->detail_sub[0]->harga_minggu_lalu; ?>
                                                @if($selisih < 0)
                                                    <i class="fa fa-arrow-down green-color"></i>
                                                    {{str_replace('-','',price_format($value->detail_sub[0]->harga_minggu_ini - $value->detail_sub[0]->harga_minggu_lalu))}}
                                                @elseif($selisih == 0)
                                                    -
                                                @else
                                                    <i class="fa fa-arrow-up red-color"></i>
                                                    {{price_format($value->detail_sub[0]->harga_minggu_ini - $value->detail_sub[0]->harga_minggu_lalu)}}
                                                @endif
                                            </td>
                                            <td>
                                                @if($value->detail_sub[0]->harga_minggu_lalu == 0)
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
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="wrapper bg-success">
        <div class="container">

            <div class="section-title text-center" data-aos="fade-up">
                <h2>Kabupaten Lombok Utara</h2>
                <p style="font-size: 25px;">Grafik Perkembangan Harga Pasar</p>
            </div>

            <div class="col-md-12">
                @foreach($dataChart as $key => $val)
                    @if(count($val) > 1)
                        <div class="row">
                            @foreach($val as $keysub => $valsub)
                                <div class="col-xl-6 col-lg-6">
                                    <!-- Area Chart -->
                                    <div class="card shadow mb-4">
                                        <div class="card-header py-3">
                                            <h6 class="m-0 font-weight-bold text-primary">{{$key}} {{$keysub}}</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="chart-area">
                                                <canvas id="myAreaChart{{$keysub}}" height="300"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <script type="text/javascript">
                                    // Set new default font family and font color to mimic Bootstrap's default styling
                                    Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
                                    Chart.defaults.global.defaultFontColor = '#858796';

                                    function number_format(number, decimals, dec_point, thousands_sep) {
                                        // *     example: number_format(1234.56, 2, ',', ' ');
                                        // *     return: '1 234,56'
                                        number = (number + '').replace(',', '').replace(' ', '');
                                        var n = !isFinite(+number) ? 0 : +number,
                                            prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
                                            sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
                                            dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
                                            s = '',
                                            toFixedFix = function (n, prec) {
                                                var k = Math.pow(10, prec);
                                                return '' + Math.round(n * k) / k;
                                            };
                                        // Fix for IE parseFloat(0.55).toFixed(0) = 0;
                                        s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
                                        if (s[0].length > 3) {
                                            s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
                                        }
                                        if ((s[1] || '').length < prec) {
                                            s[1] = s[1] || '';
                                            s[1] += new Array(prec - s[1].length + 1).join('0');
                                        }
                                        return s.join(dec);
                                    }

                                    // Area Chart Example
                                    var tanggal = <?= json_encode($valsub['tanggal']) ?>;
                                    var harga = <?= json_encode($valsub['harga']) ?>;
                                    var ctx = document.getElementById("myAreaChart{{$keysub}}");
                                    var myLineChart = new Chart(ctx, {
                                        type: 'line',
                                        data: {
                                            labels: tanggal,
                                            datasets: [{
                                                label: "Harga",
                                                lineTension: 0.3,
                                                backgroundColor: "rgba(78, 115, 223, 0.05)",
                                                borderColor: "rgba(78, 115, 223, 1)",
                                                pointRadius: 3,
                                                pointBackgroundColor: "rgba(78, 115, 223, 1)",
                                                pointBorderColor: "rgba(78, 115, 223, 1)",
                                                pointHoverRadius: 3,
                                                pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
                                                pointHoverBorderColor: "rgba(78, 115, 223, 1)",
                                                pointHitRadius: 10,
                                                pointBorderWidth: 2,
                                                data: harga,
                                            }],
                                        },
                                        options: {
                                            maintainAspectRatio: false,
                                            layout: {
                                                padding: {
                                                    left: 10,
                                                    right: 25,
                                                    top: 25,
                                                    bottom: 0
                                                }
                                            },
                                            scales: {
                                                xAxes: [{
                                                    time: {
                                                        unit: 'date'
                                                    },
                                                    gridLines: {
                                                        display: false,
                                                        drawBorder: false
                                                    },
                                                    ticks: {
                                                        maxTicksLimit: 7
                                                    }
                                                }],
                                                yAxes: [{
                                                    ticks: {
                                                        maxTicksLimit: 5,
                                                        padding: 10,
                                                        // Include a dollar sign in the ticks
                                                        callback: function (value, index, values) {
                                                            return number_format(value);
                                                        }
                                                    },
                                                    gridLines: {
                                                        color: "rgb(234, 236, 244)",
                                                        zeroLineColor: "rgb(234, 236, 244)",
                                                        drawBorder: false,
                                                        borderDash: [2],
                                                        zeroLineBorderDash: [2]
                                                    }
                                                }],
                                            },
                                            legend: {
                                                display: false
                                            },
                                            tooltips: {
                                                backgroundColor: "rgb(255,255,255)",
                                                bodyFontColor: "#858796",
                                                titleMarginBottom: 10,
                                                titleFontColor: '#6e707e',
                                                titleFontSize: 14,
                                                borderColor: '#dddfeb',
                                                borderWidth: 1,
                                                xPadding: 15,
                                                yPadding: 15,
                                                displayColors: false,
                                                intersect: false,
                                                mode: 'index',
                                                caretPadding: 10,
                                                callbacks: {
                                                    label: function (tooltipItem, chart) {
                                                        var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
                                                        return datasetLabel + ': Rp. ' + number_format(tooltipItem.yLabel);
                                                    }
                                                }
                                            }
                                        }
                                    });

                                </script>
                            @endforeach
                        </div>
                    @else
                        @foreach($val as $keysub => $valsub)
                            <div class="row">
                                <div class="col-md-12">
                                    <!-- Area Chart -->
                                    <div class="card shadow mb-4">
                                        <div class="card-header py-3">
                                            <h6 class="m-0 font-weight-bold text-primary">{{$key}}</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="chart-area">
                                                <canvas id="myAreaChart{{$key}}" height="300"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <script type="text/javascript">
                                    // Set new default font family and font color to mimic Bootstrap's default styling
                                    Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
                                    Chart.defaults.global.defaultFontColor = '#858796';

                                    function number_format(number, decimals, dec_point, thousands_sep) {
                                        // *     example: number_format(1234.56, 2, ',', ' ');
                                        // *     return: '1 234,56'
                                        number = (number + '').replace(',', '').replace(' ', '');
                                        var n = !isFinite(+number) ? 0 : +number,
                                            prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
                                            sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
                                            dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
                                            s = '',
                                            toFixedFix = function (n, prec) {
                                                var k = Math.pow(10, prec);
                                                return '' + Math.round(n * k) / k;
                                            };
                                        // Fix for IE parseFloat(0.55).toFixed(0) = 0;
                                        s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
                                        if (s[0].length > 3) {
                                            s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
                                        }
                                        if ((s[1] || '').length < prec) {
                                            s[1] = s[1] || '';
                                            s[1] += new Array(prec - s[1].length + 1).join('0');
                                        }
                                        return s.join(dec);
                                    }

                                    // Area Chart Example
                                    var tanggal = <?= json_encode($valsub['tanggal']) ?>;
                                    var harga = <?= json_encode($valsub['harga']) ?>;
                                    var ctx = document.getElementById("myAreaChart{{$key}}");
                                    var myLineChart = new Chart(ctx, {
                                        type: 'line',
                                        data: {
                                            labels: tanggal,
                                            datasets: [{
                                                label: "Harga",
                                                lineTension: 0.3,
                                                backgroundColor: "rgba(78, 115, 223, 0.05)",
                                                borderColor: "rgba(78, 115, 223, 1)",
                                                pointRadius: 3,
                                                pointBackgroundColor: "rgba(78, 115, 223, 1)",
                                                pointBorderColor: "rgba(78, 115, 223, 1)",
                                                pointHoverRadius: 3,
                                                pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
                                                pointHoverBorderColor: "rgba(78, 115, 223, 1)",
                                                pointHitRadius: 10,
                                                pointBorderWidth: 2,
                                                data: harga,
                                            }],
                                        },
                                        options: {
                                            maintainAspectRatio: false,
                                            layout: {
                                                padding: {
                                                    left: 10,
                                                    right: 25,
                                                    top: 25,
                                                    bottom: 0
                                                }
                                            },
                                            scales: {
                                                xAxes: [{
                                                    time: {
                                                        unit: 'date'
                                                    },
                                                    gridLines: {
                                                        display: false,
                                                        drawBorder: false
                                                    },
                                                    ticks: {
                                                        maxTicksLimit: 7
                                                    }
                                                }],
                                                yAxes: [{
                                                    ticks: {
                                                        maxTicksLimit: 5,
                                                        padding: 10,
                                                        // Include a dollar sign in the ticks
                                                        callback: function (value, index, values) {
                                                            return number_format(value);
                                                        }
                                                    },
                                                    gridLines: {
                                                        color: "rgb(234, 236, 244)",
                                                        zeroLineColor: "rgb(234, 236, 244)",
                                                        drawBorder: false,
                                                        borderDash: [2],
                                                        zeroLineBorderDash: [2]
                                                    }
                                                }],
                                            },
                                            legend: {
                                                display: false
                                            },
                                            tooltips: {
                                                backgroundColor: "rgb(255,255,255)",
                                                bodyFontColor: "#858796",
                                                titleMarginBottom: 10,
                                                titleFontColor: '#6e707e',
                                                titleFontSize: 14,
                                                borderColor: '#dddfeb',
                                                borderWidth: 1,
                                                xPadding: 15,
                                                yPadding: 15,
                                                displayColors: false,
                                                intersect: false,
                                                mode: 'index',
                                                caretPadding: 10,
                                                callbacks: {
                                                    label: function (tooltipItem, chart) {
                                                        var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
                                                        return datasetLabel + ': Rp. ' + number_format(tooltipItem.yLabel);
                                                    }
                                                }
                                            }
                                        }
                                    });

                                </script>
                            </div>
                        @endforeach
                    @endif
                @endforeach
            </div>
            <div class="col-md-12">
                <hr>
                <p class="text-center">
                    <a href="{{ asset('grafik') }}" class="btn btn-info"><i class="fa fa-chart-bar"></i> Lihat grafik
                        lainnya...</a>
                </p>

            </div>
        </div>
    </section>
</main>
<script>
    var owl = $('.owl-carousel');
    owl.owlCarousel({
        items: 1,
        loop: true,
        margin: 10,
        autoplay: true,
        autoplayTimeout: 5000,
        autoplayHoverPause: true
    });
    $('.play').on('click', function () {
        owl.trigger('play.owl.autoplay', [1000])
    })
    $('.stop').on('click', function () {
        owl.trigger('stop.owl.autoplay')
    })
</script>
