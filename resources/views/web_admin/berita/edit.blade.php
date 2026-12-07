<p class="text-right">
  <a href="{{ asset('backend/berita') }}" class="btn btn-success btn-sm">
    <i class="fa fa-backward"></i> Kembali
  </a>
</p>
<hr>
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ asset('backend/berita/edit_proses') }}" method="post" enctype="multipart/form-data" accept-charset="utf-8">
{{ csrf_field() }}
<input type="hidden" name="id_berita" value="{{ $berita->id_berita }}">
<div class="row form-group">
  <label class="col-md-3">Judul berita/profil/layanan</label>
  <div class="col-md-6">
    <input type="text" name="judul_berita" class="form-control" placeholder="Judul berita/profil/layanan" required="required" value="<?php echo $berita->judul_berita ?>">
  </div>
</div>

<div class="row form-group">
  <label class="col-md-3">Icon berita/profil/layanan</label>
  <div class="col-md-6">
    <input type="text" name="icon" class="form-control" placeholder="Icon berita/profil/layanan" value="<?php echo $berita->icon ?>">
  </div>
</div>

<div class="row form-group">
  <label class="col-md-3">Status &amp; Tanggal Publish</label>

  <div class="col-md-2">
<select name="status_berita" class="form-control select2">
  <option value="Publish">Publikasikan</option>
  <option value="Draft" <?php if($berita->status_berita=="Draft") { echo "selected"; } ?>>Simpan sebagai draft</option>
</select>
</div>
<div class="col-md-2">
    <input type="text" name="tanggal_publish" class="form-control tanggal" placeholder="Tanggal publikasi" value="<?php if(isset($_POST['tanggal_publish'])) { echo old('tanggal_publish'); }else{ echo date('Y-m-d',strtotime($berita->tanggal_publish)); } ?>" data-date-format="dd-mm-yyyy">
  </div>
  <div class="col-md-2">
  <input type="text" name="jam_publish" class="form-control time-picker" placeholder="Jam publikasi" value="<?php if(isset($_POST['jam_publish'])) { echo old('jam_publish'); }else{ echo date('H:i:s',strtotime($berita->tanggal_publish)); } ?>">
  </div>
</div>

<div class="row form-group">
  <label class="col-md-3">Jenis &amp; Kategori Berita</label>
  <div class="col-md-3">
<select name="jenis_berita" class="form-control select2">
	<option value="Berita" <?php if($berita->jenis_berita=="Berita") { echo "selected"; } ?>>Berita</option>
	<option value="Profil"  <?php if($berita->jenis_berita=="Profil") { echo "selected"; } ?>>Profil</option>
  <option value="Bidang"  <?php if($berita->jenis_berita=="Bidang") { echo "selected"; } ?>>Bidang</option>
</select>
</div>

<div class="col-md-3">
<select name="bidang" class="form-control">
  	<option value="" <?php if($berita->bidang=="") { echo "selected"; } ?>>== Pilih Bidang ==</option>
	<option value="Perindustrian" <?php if($berita->bidang=="Perindustrian") { echo "selected"; } ?>>Perindustrian</option>
	<option value="Perdagangan"  <?php if($berita->bidang=="Perdagangan") { echo "selected"; } ?>>Perdagangan</option>
  <option value="Koperasi dan UMKM"  <?php if($berita->bidang=="Koperasi dan UMKM") { echo "selected"; } ?>>Koperasi dan UMKM</option>
</select>
</div>
</div>

<div class="row form-group">
  <label class="col-md-3">Upload gambar &amp; Urutan</label>
  <div class="col-md-3">
<input type="file" name="gambar" class="form-control" placeholder="Upload gambar">
</div>

<div class="col-md-3">
<select name="id_kategori" class="form-control select2">
	<?php foreach($kategori as $kategori) { ?>
	<option value="<?php echo $kategori->id_kategori ?>"  <?php if($berita->id_kategori==$kategori->id_kategori) { echo "selected"; } ?>>
	<?php echo $kategori->nama_kategori ?></option>
	<?php } ?>
</select>
</div>
</div>

<div class="row form-group">
  <label class="col-md-3">Keywords dan Ringkasan (untuk pencarian Google)</label>
  <div class="col-md-9">
<textarea name="keywords" class="form-control" placeholder="Keywords (untuk pencarian Google)"><?php echo $berita->keywords ?></textarea>
</div>
</div>

<div class="row form-group">
  <label class="col-md-3">Isi berita</label>
  <div class="col-md-9">
  <textarea name="isi" class="form-control konten" placeholder="Isi berita" placeholder="Isi berita"><?php echo $berita->isi ?></textarea>
  </div>
</div>

<div class="row form-group">
  <label class="col-md-3"></label>
  <div class="col-md-9">
<div class="form-group">
<button type="submit" name="submit" class="btn btn-success ">
  <i class="fa fa-save"></i> Simpan Data
</button>
<input type="reset" name="reset" class="btn btn-info " value="Reset">
</div>

</div>

</div>
