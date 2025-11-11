<div class="container">
	<div class="row mx-3 me-3">
		<div class="col-md-6">
			<h2> Ubah Pelanggan </h2>
			<?php
			$ambil=$koneksi->query("SELECT * FROM pelanggan WHERE id_pelanggan='$_GET[id]'");
			$pecah=$ambil->fetch_assoc();

// echo "<pre>";
// print_r($pecah);
// echo "</pre>";

			?>

			<form method="post" enctype="multipart/form-data">
				<div class="form-group">
					<label> Nama Pelanggan </label>
					<input type="text" name="nama" class="form-control" value="<?php echo $pecah['nama_pelanggan']; ?>">
				</div>
				<div class="form-group">
					<label> Email </label>
					<input type="email" name="email" class="form-control" value="<?php echo $pecah['email_pelanggan']; ?>">
				</div>
				<div class="form-group">
					<label> Telepon Pelanggan </label>
					<input type="number" name="telepon" class="form-control" value="<?php echo $pecah['telepon_pelanggan']; ?>">
				</div>
				<div class="form-group">
					<label> Alamat Pelanggan </label>
					<textarea class="form-control" name="alamat" rows="3"><?php echo $pecah['alamat_pelanggan']; ?></textarea>
				</div>
				<button class="btn btn-primary mt-3" name="ubah"> Ubah </button>
			</form>
		</div>
	</div>
</div>

<?php
if (isset($_POST['ubah'])) {
    // Mendapatkan nilai input dari form
	$nama = $_POST['nama'];
	$email = $_POST['email'];
	$telepon = $_POST['telepon'];
	$alamat = $_POST['alamat'];

    // Kode untuk melakukan update data ke database sesuai dengan nilai yang diubah
	$koneksi->query("UPDATE pelanggan SET nama_pelanggan='$nama', email_pelanggan='$email', telepon_pelanggan='$telepon', alamat_pelanggan='$alamat' WHERE id_pelanggan='$_GET[id]'");

	echo "<script>alert('Data Pelanggan Telah Diubah');</script>";
	echo "<script>location='index.php?halaman=pelanggan';</script>";
}
?>
