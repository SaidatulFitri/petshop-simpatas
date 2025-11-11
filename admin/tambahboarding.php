<div class="container">
	<div class="row mx-3 me-3">
		<div class="col-md-8 col-sm-8">
			<h2> Tambah Kategori Boarding </h2>
			<form method="post" enctype="multipart/form-data">
				<div class="form-group">
					<label> Jenis Boarding</label>
					<input type="text" class="form-control" name="jenis_boarding">
				</div>
				<div class="form-group">
					<label> Harga Boarding</label>
					<input type="text" class="form-control" name="harga_boarding">
				</div>
				<div class="form-group">
					<label> Deskripsi </label>
					<input type="text" class="form-control" name="deskripsi">
				</div>
				<button class="btn btn-primary mt-3 mb-3" name="submit"> Submit </button>
			</form>
		</div>
	</div>
</div>

<?php
if (isset($_POST['submit']))
{
	$koneksi->query("INSERT INTO boarding(jenis_boarding, harga_boarding, deskripsi) VALUES('$_POST[jenis_boarding]','$_POST[harga_boarding]','$_POST[deskripsi]')");
	
	echo "<script>alert('Data Jenis Boarding Berhasil Ditambahkan');</script>";
	echo "<meta http-equiv='refresh' content='1;url=index.php?halaman=boarding'>";
}
?>
