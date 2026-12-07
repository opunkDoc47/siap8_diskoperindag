<p class="text-right">
	<a href="{{ asset('backend/produk') }}" class="btn btn-success btn-sm">
		<i class="fa fa-backward"></i> Kembali
	</a>
</p>
<hr>
<?php
// Validasi error

// Error upload
if(isset($error)) {
	echo '<div class="alert alert-warning">';
	echo $error;
	echo '</div>';
}

// Form open
?>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<style>
.blue-color {
color:blue;
}
.green-color {
color:green;
}
.teal-color {
color:teal;
}
.yellow-color {
color:yellow;
}
.red-color {
color:red;
}
</style>


<input type="hidden" name="id_produk" value="{{ $produk->id_produk }}">
<div class="form-group row">
	<label class="col-sm-3 control-label text-right">Lokasi &amp; Status Produk :</label>
	<div class="col-sm-4">
        <label class="control-label text-left">{{$produk->produk_kategori->nama_kategori_produk}}</label> -
        (<label class="control-label text-right">{{($produk->status_produk == 'Draft' ? 'Draft' : 'Publish')}}</label>)
	</div>
</div>

<div class="form-group row">
	<label class="col-sm-3 control-label text-right">Nama Produk :</label>
	<div class="col-sm-6">
        <label class="control-label text-left">{{$produk->nama_produk}}</label>
	</div>
</div>

@if(count($produk->detail_sub) == 1)
<div class="form-group row">
	<label class="col-sm-3 control-label text-right">Detail Produk :</label>
	<div class="col-sm-9">
        <table id="example1" class="display table table-bordered table-sm" cellspacing="0" width="100%">
            <thead>
                <tr class="text-center">
                    <th colspan="4" width="20%">Tanggal {{$produk->detail_sub[0]->tanggal_minggu_lalu}} sampai {{$produk->detail_sub[0]->tanggal_minggu_ini}}</th>
                </tr>
                <tr class="text-center">
                    <th rowspan="3" width="30%">Harga minggu lalu</th>
                    <th rowspan="3" width="30%">Harga minggu ini</th>
                    <th rowspan="3" width="20%">Perubahan Harga</th>
                    <th rowspan="3" width="20%">(%)</th>
                </tr>
            </thead>
            <tbody>
            @foreach($produk->detail_sub as $val)
                <tr class="text-center">
                    <td>
                        {{price_format($val->harga_minggu_lalu)}}
                    </td>
                    <td>
                        {{price_format($val->harga_minggu_ini)}}
                    </td>
                    <td>
                        <?php $selisih = $val->harga_minggu_ini - $val->harga_minggu_lalu; ?>
                        @if($selisih < 0)
                        <i class="fa fa-arrow-down green-color"></i>
                        {{str_replace('-','',price_format($val->harga_minggu_ini - $val->harga_minggu_lalu))}}
                        @elseif($selisih == 0)
                        -
                        @else
                        <i class="fa fa-arrow-up red-color"></i>
                        {{price_format($val->harga_minggu_ini - $val->harga_minggu_lalu)}}
                        @endif
                    </td>
                    <td>
                        <?php $persentase = ($val->harga_minggu_ini - $val->harga_minggu_lalu) / $val->harga_minggu_lalu * 100;?>
                        {{str_replace('-','',number_format($persentase,2))}}
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
	</div>
</div>
@elseif(count($produk->detail_sub) > 1)
<div class="form-group row">
	<label class="col-sm-3 control-label text-right">Sub Produk :</label>
	<div class="col-sm-9">
        <table id="example1" class="display table table-bordered table-sm" cellspacing="0" width="100%">
            <thead>
                <tr class="text-center">
                    <th colspan="5" width="20%">Tanggal {{$produk->detail_sub[0]->tanggal_minggu_lalu}} sampai {{$produk->detail_sub[0]->tanggal_minggu_ini}}</th>
                </tr>
                <tr class="text-center">
                    <th rowspan="3" width="20%">Produk</th>
                    <th rowspan="3" width="20%">Harga minggu lalu</th>
                    <th rowspan="3" width="20%">Harga minggu ini</th>
                    <th rowspan="3" width="10%">Perubahan Harga</th>
                    <th rowspan="3" width="10%">(%)</th>
                </tr>
            </thead>
            <tbody>
            @foreach($produk->detail_sub as $val)
                <tr class="text-center">
                    <td>
                        {{$val->nama_produk_detail}}
                    </td>
                    <td>
                        {{price_format($val->harga_minggu_lalu)}}
                    </td>
                    <td>
                        {{price_format($val->harga_minggu_ini)}}
                    </td>
                    <td>
                        <?php $selisih = $val->harga_minggu_ini - $val->harga_minggu_lalu; ?>
                        @if($selisih < 0)
                        <i class="fa fa-arrow-down green-color"></i>
                        {{str_replace('-','',price_format($val->harga_minggu_ini - $val->harga_minggu_lalu))}}
                        @elseif($selisih == 0)
                        -
                        @else
                        <i class="fa fa-arrow-up red-color"></i>
                        {{price_format($val->harga_minggu_ini - $val->harga_minggu_lalu)}}
                        @endif
                    </td>
                    <td>
                        <?php $persentase = ($val->harga_minggu_ini - $val->harga_minggu_lalu) / $val->harga_minggu_lalu * 100;?>
                        {{str_replace('-','',number_format($persentase,2))}}
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
	</div>
</div>
@endif

<div class="form-group row">
	<label class="col-sm-3 control-label text-right">Satuan :</label>
	<div class="col-sm-6">
        <label class="control-label text-left">{{$produk->satuan}}</label>
	</div>
</div>

<div class="form-group row">
	<label class="col-sm-3 control-label text-right">Deskripsi Produk :</label>
	<div class="col-sm-9">
		<label class="control-label text-left">{!! $produk->isi !!}</label>
	</div>
</div>
@if(count($dataChart) > 0)
<?php foreach ($dataChart as $key => $value): ?>

	<!-- Chart Row -->
	<div class="row">
	<div class="col-xl-12 col-lg-12">
	  <!-- Area Chart -->
	  <div class="card shadow mb-4">
	    <div class="card-header py-3">
	      <h6 class="m-0 font-weight-bold text-primary">{{($key == '-' ? $produk->nama_produk : $produk->nama_produk.' '.$key)}}</h6>
	    </div>
	    <div class="card-body">
	      <div class="chart-area">
	        <canvas id="myAreaChart-{{$key}}" ></canvas>
	      </div>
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
	    toFixedFix = function(n, prec) {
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
	var tanggal = <?= json_encode($value['tanggal']) ?>;
	var harga = <?= json_encode($value['harga']) ?>;
	var ctx = document.getElementById("myAreaChart-{{$key}}");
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
	          callback: function(value, index, values) {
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
	        label: function(tooltipItem, chart) {
	          var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
	          return datasetLabel + ': Rp. ' + number_format(tooltipItem.yLabel);
	        }
	      }
	    }
	  }
	});

	</script>
<?php endforeach ?>
@else
<hr>
<div class="form-group row">
	<label class="col-sm-12 control-label text-center"><strong>Grafik Statistik Akan Muncul Minggu Depan</strong></label>
</div>
@endif
