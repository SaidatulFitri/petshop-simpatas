<div class="container">
	<div class="row mx-3 me-3">
		<div class="col-md-6">
			
			<h2> Ubah Produk </h2>
			<?php
			$ambil=$koneksi->query("SELECT * FROM produk WHERE id_produk='$_GET[id]'");
			$pecah=$ambil->fetch_assoc();

	// echo  "<pre>";
	// print_r($pecah);
	// echo "</pre>";
			?>

			<?php
			$datakategori = array();

			$ambil = $koneksi->query("SELECT * FROM kategori_produk");
			while ($tiap = $ambil->fetch_assoc())
			{
				$datakategori[] = $tiap;
			}

// echo "<pre>";
// print_r($datakategori);
// echo "</pre>";
			?>

			<form method="post" enctype="multipart/form-data">
				<div class="form-group">
					<label> Kategori Produk </label>
					<select class="form-select" name="id_kategori">
						<option value=""> Pilih Kategori </option>
						<?php foreach ($datakategori as $key => $value): ?>
							<option value="<?php echo $value["id_kategori"] ?>" <?php if($pecah["id_kategori"]==$value["id_kategori"]){ echo "selected"; } ?> >
								<?php echo $value["nama_kategori"] ?>

							</option>
						<?php endforeach ?>
					</select>
				</div>
				<div class="form-group">
					<label> Nama Produk </label>
					<input type="text" name="nama" class="form-control" value="<?php echo $pecah['nama_produk']; ?>">
				</div>
				<div class="form-group">
					<label> Harga Rp </label>
					<input type="number" name="harga" class="form-control" value="<?php echo $pecah['harga_produk']; ?>">
				</div>
				<div class="form-group">
					<label> Berat (gr) </label>
					<input type="number" name="berat" class="form-control" value="<?php echo $pecah['berat_produk']; ?>">
				</div>
				<div class="form-group">
					<label> Jumlah Stok </label>
					<input type="number" name="stok" class="form-control" value="<?php echo $pecah['stok_produk']; ?>">
				</div>
				<div class="form-group">
					<img src="../gambar_produk/<?php echo $pecah['foto_produk'] ?>" width="200">
				</div>
				<div class="form-group">
					<label> Ubah Gambar </label>
					<input type="file" name="foto" class="form-control">
				</div>
				<div class="form-group">
					<label> Deskripsi </label>
					<textarea name="deskripsi" class="form-control my-3" rows="6">
						<?php echo $pecah['deskripsi_produk']; ?>
					</textarea>
				</div>
				<button class="btn btn-primary mb-3" name="ubah"> Ubah </button>
			</form>
		</div>
	</div>
</div>

<?php
if (isset($_POST['ubah']))
{
	$namafoto=$_FILES['foto']['name'];
	$lokasifoto = $_FILES['foto']['tmp_name'];
		// jika foto dirubah
	if (!empty($lokasifoto))
	{
		move_uploaded_file($lokasifoto, "../gambar_produk/$namafoto");

		$koneksi->query("UPDATE produk SET nama_produk='$_POST[nama]',harga_produk='$_POST[harga]',berat_produk='$_POST[berat]',stok_produk='$_POST[stok]',id_kategori='$_POST[id_kategori]',foto_produk='$namafoto',deskripsi_produk='$_POST[deskripsi]' WHERE id_produk='$_GET[id]'");
	}
	else
	{
		$koneksi->query("UPDATE produk SET nama_produk='$_POST[nama]',harga_produk='$_POST[harga]',berat_produk='$_POST[berat]',stok_produk='$_POST[stok]',id_kategori='$_POST[id_kategori]',deskripsi_produk='$_POST[deskripsi]' WHERE id_produk='$_GET[id]'");
	}
	echo "<script>alert('Data Produk Telah Diubah');</script>";
	echo "<script>location='index.php?halaman=produk';</script>";
}	
?>