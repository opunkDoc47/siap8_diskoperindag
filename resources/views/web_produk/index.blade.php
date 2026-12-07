<!-- ======= Hero Section ======= -->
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
<section id="hero">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 order-1 order-lg-2 hero-img" data-aos="zoom-out" data-aos-delay="300">
        <div class="kotak">
          <div class="row">

            <div class="col-md-12">
              <h1 class="text-center"><?php echo $title ?> Produk</h1>
              <hr>
            </div>
              

           <?php  
            if($produk) {
             ?>
            <table id="example1" class="display table table-bordered table-sm" cellspacing="0" width="100%">
        <thead>
          <tr class="text-center">
            <th rowspan="3" width="2%">No</th>
            <th rowspan="3" width="30%">Jenis Komoditi</th>
            <th rowspan="3" width="5%">Satuan</th>
            <th colspan="4" width="60%">Lokasi Pendataan : {{$lokasi->nama_kategori_produk}}, {{date_indo($bulan->tanggal_post)}}</th>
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
        <?php $i=1; ?>
        @foreach($produk as $key => $value)
          @if(count($value->detail_sub) > 1)
            <tr>
              <td class="text-center">{{ $i }}</td>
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
                <?php $persentase = ($pro_detail->harga_minggu_ini - $pro_detail->harga_minggu_lalu) / $pro_detail->harga_minggu_lalu * 100;?>
                {{str_replace('-','',number_format($persentase,2))}}
              </td>
            </tr>
            @endforeach
            <?php $i++; ?>
          @else
            <tr>
              <td class="text-center">{{$i}}</td>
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
                <?php $persentase = ($value->detail_sub[0]->harga_minggu_ini - $value->detail_sub[0]->harga_minggu_lalu) / $value->detail_sub[0]->harga_minggu_lalu * 100;?>
                {{str_replace('-','',number_format($persentase,2))}}
              </td>
            </tr>
            <?php $i++; ?>
          @endif
        @endforeach
        </tbody>
      </table>
          <?php }else{ ?>
          <div class="col-md-12">
            <p class="alert alert-info">Produk tidak ditemukan. Gunakan kata kunci pencarian yang berbeda.</p>
          </div>
          <?php } ?>
          <div class="col-md-12">
            <hr>
          </div>
            <div class="col-md-12">
              
            </div>
      </div>
    </div>
  </div>
</div>
</div>
</section><!-- End Hero -->
