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

<form action="{{ asset('backend/produk/edit_proses') }}" method="post" enctype="multipart/form-data" accept-charset="utf-8">
{{ csrf_field() }}
<input type="hidden" name="id_produk" value="{{ $produk->id_produk }}">
<div class="form-group row">
	<label class="col-sm-3 control-label text-right">Kategori &amp; Status Produk</label>
	<div class="col-sm-3">
		<select name="id_kategori_produk" class="form-control">
			<?php foreach($kategori_produk as $kategori_produk) { ?>
				<option value="<?php echo $kategori_produk->id_kategori_produk ?>" <?php if($kategori_produk->id_kategori_produk==$produk->id_kategori_produk) { echo 'selected'; }?>><?php echo $kategori_produk->nama_kategori_produk ?></option>
			<?php } ?>
		</select>
	</div>
	<div class="col-sm-3">
		<select name="status_produk" class="form-control">
			<option value="Publish">Publikasikan</option>
			<option value="Draft" <?php if($produk->status_produk=='Draft') { echo 'selected'; }?>>Simpan sebagai draft</option>
		</select>
	</div>
</div>

<div class="form-group row">
	<label class="col-sm-3 control-label text-right">Nama Produk <span class="text-danger">*</span></label>
	<div class="col-sm-6">
		<input type="text" name="nama_produk" class="form-control" placeholder="Nama Produk" readonly required value="{{ $produk->nama_produk }}">
		<small class="text-gray">Setiap awal kata gunakan huruf capital. Misal: <strong>Coklat Nitrico</strong></small>
	</div>
</div>

@if(count($produk->detail_sub) == 1)
	@foreach($produk->detail_sub as $subval)
	<div class="form-group row">
		<label class="col-sm-3 control-label text-right">Harga Produk <span class="text-danger">*</span></label>
		<div class="col-sm-3">
			<input type="number" name="harga_minggu_lalu" class="form-control" placeholder="Harga produk" readonly required value="{{ $subval->harga_minggu_ini }}">
			<small class="text-gray">Harga produk minggu lalu</small>
		</div>
		<div class="col-sm-3">
			<input type="number" name="harga_minggu_ini" class="form-control" placeholder="Harga produk minggu ini" required>
			<small class="text-gray">Harga produk minggu ini</small>
		</div>
	</div>
	@endforeach
@elseif(count($produk->detail_sub) > 1)
	@foreach($produk->detail_sub as $key => $subval)
		<div class="form-group row">
			<label class="col-sm-3 control-label text-right">Sub Produk {{$key+1}} <span class="text-danger">*</span></label>
			<div class="col-sm-3">
				<input type="text" name="nama_sub_produk[{{$key}}]" class="form-control" placeholder="Nama Sub Produk" require value="{{ $subval->nama_produk_detail }}">
				<small class="text-gray">Nama Sub Produk {{$key+1}}</small>
			</div>
			<div class="col-sm-3">
				<input type="number" name="harga_minggu_lalu[{{$key}}]" class="form-control" readonly placeholder="Harga sub produk" required value="{{ $subval->harga_minggu_ini }}">
				<small class="text-gray">Harga sub minggu lalu</small>
			</div>
			<div class="col-sm-3">
				<input type="number" name="harga_minggu_ini[{{$key}}]" class="form-control" placeholder="Harga minggu ini" required>
				<small class="text-gray">Harga sub minggu ini</small>
			</div>
		</div>
	@endforeach
@endif

<div class="form-group row">
	<label class="col-sm-3 control-label text-right">Satuan <span class="text-danger">*</span></label>
	<div class="col-sm-6">
		<input type="text" name="satuan" class="form-control" placeholder="Satuan" value="{{ $produk->satuan }}" readonly>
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

	$( ".tanggal-minggulalu" ).datepicker({
		inline: true,
		changeYear: true,
		changeMonth: true,
		dateFormat: "yy-mm-dd",
		yearRange: "1920:2020"
	});

	$( ".tanggal-mingguini" ).datepicker({
		inline: true,
		changeYear: true,
		changeMonth: true,
		dateFormat: "yy-mm-dd",
		yearRange: "1920:2020"
	});

});
</script>
