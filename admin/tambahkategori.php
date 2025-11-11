<div class="container">
	<div class="row mx-3 me-3">
		<div class="col-md-8 col-sm-9">
			<h2> Tambah Kategori Produk </h2>
			<form method="post" enctype="multipart/form-data">
				<div class="form-group">
					<label> Nama Kategori </label>
					<input type="text" class="form-control" name="nama_kategori">
				</div>
				<button class="btn btn-primary mt-2 mb-3" name="submit"> Submit </button>
			</form>
		</div>
	</div>
</div>

<?php
if (isset($_POST['submit']))
{
	$koneksi->query("INSERT INTO kategori_produk(nama_kategori) VALUES('$_POST[nama_kategori]')");
	
	echo "<script>alert('Data Kategori Berhasil Ditambahkan');</script>";
	echo "<meta http-equiv='refresh' content='1;url=index.php?halaman=kategori'>";
}
?>
