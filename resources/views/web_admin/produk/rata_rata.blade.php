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
.table-responsive {
  overflow-x: visible;
}
</style>
<form action="{{ asset('backend/produk') }}" method="get" accept-charset="utf-8">
<div class="row">
  <div class="col-md-6">
  </div>
  <div class="col-md-6 text-right">
    <a href="{{ route('pro.cetak.rata') }}" class="btn btn-sm btn-info ">
    <i class="fa fa-print"></i> Cetak</a>
  </div>
</div>
</form>
<div class="row">
  <div class="col-md-8">
    <div class="btn-group">

         <?php if(isset($pagin)) { echo $pagin; } ?>

        </div>
      </div>
    </div>
    <div class="mailbox-messages">
      <table id="example1" class="display table table-bordered table-sm" cellspacing="0" width="100%">
        <thead>
          <tr class="text-center">
            <th rowspan="3" width="2%">No</th>
            <th rowspan="3" width="30%">Nama Komoditi</th>
          </tr>
          <tr class="text-center">
            <th colspan="2" width="30%">Rata-rata Harga Pendataan</th>
            <th colspan="2" width="30%">Asal Barang</th>
            <th rowspan="3" width="5%">Aksi</th>
          </tr>
          <tr class="text-center">
            <th width="10%">Minggu lalu (Rp)</th>
            <th width="10%">Minggu ini (Rp)</th>
            <th width="10%">Lokal (%)</th>
            <th width="10%">Luar (%)</th>
          </tr>
        </thead>
        <tbody>
        <?php $i=1; ?>
        @foreach($produk as $key => $value)
            <tr>
              <td class="text-center">{{$i}}</td>
              <td><strong>{{ str_replace('-', '', $value->nama_produk) }}</strong></td>
              <td>
                  {{price_format($value->avg_minggu_lalu)}}
              </td>
              <td>
                  {{price_format($value->avg_minggu_ini)}}
              </td>
              <td>{{$value->lokal}}</td>
              <td>{{$value->luar}}</td>
              <td>
                <div class="btn-group">
                  <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editrata<?php echo $value->id_pro_rata ?>">
                  <i class="fa fa-edit"></i>
                </button>
              </div>
            @include('web_admin/produk/edit_rata')
              </td>
            </tr>
            <?php $i++; ?>
        @endforeach
        </tbody>
      </table>
    </div>

<div class="pull-right"><?php if(isset($pagin)) { echo $pagin; } ?></div>
