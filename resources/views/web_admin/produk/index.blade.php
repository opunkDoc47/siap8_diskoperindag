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
<form action="{{ asset('backend/produk') }}" method="get" accept-charset="utf-8">
<div class="row">
  <div class="col-md-6">
  </div>
  <div class="col-md-6 text-right">
    <a href="{{ route('pro.cetak', ['id' => $id_produk_param]) }}" class="btn btn-sm btn-info ">
    <i class="fa fa-print"></i> Cetak</a>
    <!-- <a href="{{ asset('backend/produk/tambah') }}" class="btn btn-sm btn-success ">
    <i class="fa fa-plus"></i> Tambah Baru</a>   -->
  </div>
</div>

<!-- <div class="clearfix"><hr></div> -->

  <!-- {{ csrf_field() }} -->
<div class="row">
  <div class="col-md-8">
    <div class="btn-group">

         <?php if(isset($pagin)) { echo $pagin; } ?>

        </div>
      </div>
    </div>
    <!-- <div class="clearfix"><hr></div> -->
    <div class="table-responsive mailbox-messages">
      <table id="example1" class="display table table-bordered table-sm" cellspacing="0" width="100%">
        <thead>
          <tr class="text-center">
            <th rowspan="3" width="2%">No</th>
            <th rowspan="3" width="30%">Jenis Komoditi</th>
            <th rowspan="3" width="5%">Satuan</th>
            <th colspan="4" width="60%">Lokasi Pendataan :
              @foreach($kategori_produk as $val)
                @if($val->id_kategori_produk == $id_produk_param)
                  {{$val->nama_kategori_produk}}
                @endif
              @endforeach
            </th>
            <th class="text-center" rowspan="3" width="5%">Aksi</th>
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
              <td>
                <div class="btn-group">
                  <a class="btn btn-info btn-sm" href="{{ asset('backend/produk/detail/'.$value->id_produk) }}"><i class="fa fa-eye"></i></a>
                  <a href="{{ asset('backend/produk/edit/'.$value->id_produk) }}" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>
                  <a href="{{ asset('backend/produk/delete/'.$value->id_produk) }}" class="btn btn-danger btn-sm delete-link"><i class="fa fa-trash"></i></a>
                </div>
              </td>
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
                    <?php $persentase = ($pro_detail->harga_minggu_ini - $pro_detail->harga_minggu_lalu) / $pro_detail->harga_minggu_lalu * 100;?>
                    {{str_replace('-','',number_format($persentase,2))}}
                  @endif
                @endif
              </td>
              <td>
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
                @if($value->detail_sub[0]->harga_minggu_lalu == 0)
                0
                @else
                  @if($value->detail_sub[0]->harga_minggu_lalu != 0)
                  <?php $persentase = ($value->detail_sub[0]->harga_minggu_ini - $value->detail_sub[0]->harga_minggu_lalu) / $value->detail_sub[0]->harga_minggu_lalu * 100;?>
                  {{str_replace('-','',number_format($persentase,2))}}
                  @endif
                @endif
              </td>
              <td>
                <div class="btn-group">

                <a class="btn btn-info btn-sm" href="{{ asset('backend/produk/detail/'.$value->id_produk) }}"><i class="fa fa-eye"></i></a>


                <a href="{{ asset('backend/produk/edit/'.$value->id_produk) }}"
                  class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>

                  <a href="{{ asset('backend/produk/delete/'.$value->id_produk) }}" class="btn btn-danger btn-sm delete-link"><i class="fa fa-trash"></i></a>
                </div>
              </td>
            </tr>
            <?php $i++; ?>
          @endif
        @endforeach
        </tbody>
      </table>
    </div>

    </form>

    <div class="clearfix"><hr></div>
    <div class="pull-right"><?php if(isset($pagin)) { echo $pagin; } ?></div>
