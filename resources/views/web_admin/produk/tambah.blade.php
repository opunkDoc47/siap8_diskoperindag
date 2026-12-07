<!-- <p class="text-right">
	<a href="{{ asset('backend/produk') }}" class="btn btn-success btn-sm">
		<i class="fa fa-backward"></i> Kembali
	</a>
</p>
<hr> -->
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ asset('backend/produk/tambah_proses') }}" method="post" enctype="multipart/form-data" accept-charset="utf-8">
{{ csrf_field() }}

<!-- <div class="form-group row">
	<label class="col-sm-3 control-label text-right">Lokasi &amp; Status Produk</label>
	<div class="col-sm-3">
		<select name="id_kategori_produk" class="form-control">
			<?php foreach($kategori_produk as $kategori_produk) { ?>
				<option value="<?php echo $kategori_produk->id_kategori_produk ?>"><?php echo $kategori_produk->nama_kategori_produk ?></option>
			<?php } ?>
		</select>
	</div>
	<div class="col-sm-3">
		<select name="status_produk" class="form-control">
			<option value="Publish">Publikasikan</option>
			<option value="Draft">Simpan sebagai draft</option>
		</select>
	</div>
</div> -->

<div class="form-group row">
	<label class="col-sm-3 control-label text-right">Tanggal <span class="text-danger">*</span></label>
	<div class="col-sm-6">
		<input type="text" name="tanggal" class="form-control tanggal" placeholder="Tanggal">
		<small class="text-gray">Tanggal</small>
	</div>
</div>

<div class="form-group row">
	<label class="col-sm-3 control-label text-right">Nama Produk <span class="text-danger">*</span></label>
	<div class="col-sm-6">
		<input type="text" name="nama_produk" class="form-control" placeholder="Nama Produk" required value="{{ old('nama_produk') }}">
		<small class="text-gray">Setiap awal kata gunakan huruf capital. Misal: <strong>Beras</strong></small>
	</div>
	<div class="col-sm-2">
		<button type="button" id="addSub" name="tambah" class="btn btn-success btn-sm"><i class="fa fa-plus"></i> Tambah Sub</button>
	</div>
</div>

<div class="form-group row" id="formsubPro">

</div>

<div class="form-group row tanpa-sub">
	<label class="col-sm-3 control-label text-right">Harga Produk <span class="text-danger">*</span></label>
	<div class="col-sm-6">
		<input type="number" name="harga_produk" class="form-control" placeholder="Harga produk">
		<small class="text-gray">Harga produk</small>
	</div>
</div>

<div class="form-group row">
	<label class="col-sm-3 control-label text-right">Satuan <span class="text-danger">*</span></label>
	<div class="col-sm-6">
		<input type="text" name="satuan" class="form-control" placeholder="Satuan" value="{{ old('satuan') }}">
		<small class="text-gray">Misal: Buah, Bungkus. Pak, Kilogram, Gram</small>
	</div>
</div>

<div class="form-group row">
	<label class="col-sm-3 control-label text-right"></label>
	<div class="col-sm-9">
		<div class="form-group btn-group pull-right">
			<button type="submit" name="submit" class="btn btn-success "><i class="fa fa-save"></i> Simpan Data</button>
			<input type="reset" name="reset" class="btn btn-info " value="Reset">
		</div>
	</div>
</div>
</form>

<script>
$(document).ready(function(){
	var check = $('#addSub');
	if (!check.length) return;
	var count = 1;

	check.on('click', function(){
		$('#formsubPro').append(
			'<div class="row col-sm-12">'+
				'<div class="no row" hidden></div>'+
				'<label class="col-sm-3 control-label text-right">Sub Produk '+count+'<span class="text-danger">*</span></label>'+
				'<div class="col-sm-3">'+
					'<input type="text" name="nama_sub_produk['+$('.no').length+']" class="form-control" placeholder="Nama Sub Produk">'+
					'<small class="text-gray">Nama Sub</small>'+
				'</div>'+
				'<div class="col-sm-3">'+
					'<input type="number" name="harga_sub['+$('.no').length+']" class="form-control" placeholder="Harga Sub">'+
					'<small class="text-gray">Harga Sub Produk</small>'+
				'</div>'+
			'</div>'+
			'<hr>'
		);
		count++;

		$('.tanpa-sub').hide();
	});

});
</script>
