<div class="container">
	<div class="row mx-3 me-3">
		<div class="col-md-6">
			<h2 class="mx-3"> Ubah Layanan </h2>
			<!-- mengambil data services -->
			<?php
			if (isset($_GET['id'])) {
				$id_layanan = $_GET['id'];

    // Query untuk mengambil data layanan berdasarkan id_layanan
				$ambil = $koneksi->query("SELECT * FROM services WHERE id_layanan='$id_layanan'");

    // Memeriksa apakah data berhasil diambil dari database
				if ($ambil && $ambil->num_rows > 0) {
					$pecah= $ambil->fetch_assoc();
				} else {
					echo "Data layanan tidak ditemukan.";
				}
			} else {
				echo "ID layanan tidak ditemukan dalam URL.";
			}

        // Menampilkan data layanan (hanya untuk keperluan debug)
        // echo "<pre>";
        // print_r($pecah);
        // echo "</pre>";
			?>

			<!-- mengambil data paket boarding -->
			<?php
			$databoarding = array();
			$ambil = $koneksi->query("SELECT * FROM boarding");
			while ($tiap = $ambil->fetch_assoc())
			{
				$databoarding[] = $tiap;
			}

// echo "<pre>";
// print_r($databoarding);
// echo "</pre>";
			?>

			<form method="post" enctype="multipart/form-data">
				<div class="form-group">
					<label> Nama </label>
					<input type="text" class="form-control" name="nama" value="<?php echo $pecah['nama']; ?>">
				</div>
				<div class="form-group">
					<label> Alamat </label>
					<textarea class="form-control" name="alamat" rows="2"><?php echo $pecah['alamat']; ?></textarea>
				</div>
				<div class="form-group">
					<label> No Telp / WA </label>
					<input type="text" class="form-control" name="telp" value="<?php echo $pecah['telp']; ?>">
				</div>
				<div class="form-group">
					<label> Tanggal Pesan </label>
					<input type="date" name="tgl_pesan" class="form-control" readonly value="<?php echo date('Y-m-d'); ?>">
				</div>
				<div class="form-group">
					<label> Tanggal Selesai </label>
					<input type="date" name="tgl_selesai" class="form-control" value="<?php echo $pecah['tgl_selesai']; ?>">
				</div>
				<div class="form-group">
					<label>Jenis Boarding</label>
					<select name="id_boarding" class="form-select">
						<option value=""> Pilih Jenis Boarding </option>
						<?php foreach ($databoarding as $key => $value): ?>
							<option value="<?php echo $value["id_boarding"] ?>">
								<?php echo $value["jenis_boarding"]?> Rp
								<?php echo number_format($value["harga_boarding"])?>
							</option>
						<?php endforeach ?>
					</select>
				</div>
				<div class="form-group">
					<label> Jumlah Kucing </label>
					<input type="text" class="form-control" name="jumlah" value="<?php echo $pecah['jumlah_kucing']; ?>">
				</div>
				<div class="form-group">
					<label for="harga">Harga</label>
					<input type="text" name="harga" class="form-control" value="<?php echo number_format($pecah['harga']); ?>">
				</div>
				<div class="form-group">
					<label> Durasi Pet Boarding </label>
					<input type="number" class="form-control" name="durasi" value="<?php echo $pecah['durasi']; ?>">
				</div>
				<div class="form-group">
					<label> Total </label>
					<input type="text" class="form-control" name="subtotal" value="<?php echo number_format($pecah['subtotal']); ?>">
				</div>
				<div class="form-group mt-3">
					<img src="../gambar_kucing/<?php echo $pecah['foto_kucing'] ?>" width
					="200">
				</div>
				<div class="form-group">
					<label> Ubah Gambar </label>
					<input type="file" class="form-control" name="gambar_kucing">
				</div>

				<button class="btn btn-primary mt-3" name="ubah"> Ubah </button>
			</form>
			</div>
		</div>
	</div>

	<?php
// Periksa jika tombol "Ubah" diklik
	if (isset($_POST['ubah'])) {
   // Upload gambar kucing jika ada
		$fotokucing = $_FILES['gambar_kucing']['name'];
		$lokasifoto = $_FILES['gambar_kucing']['tmp_name'];

    // Jika ada gambar yang diunggah, simpan ke folder dan update nama file di database
		if (!empty($lokasifoto)) {
			move_uploaded_file($lokasifoto, "../gambar_kucing/$fotokucing");

			$koneksi->query("UPDATE services SET 
				nama='$_POST[nama]',
				alamat = '$_POST[alamat]',
				telp = '$_POST[telp]',
				tgl_pesan = '$_POST[tgl_pesan]',
				tgl_selesai = '$_POST[tgl_selesai]',
				jenis_layanan = '$_POST[id_boarding]',
				jumlah_kucing = '$_POST[jumlah]',
				harga = '$_POST[harga]',
				durasi = '$_POST[durasi]',
				subtotal = '$_POST[subtotal]',
				foto_kucing = '$fotokucing' 
				WHERE id_layanan = '$_GET[id]'
				");
		} else {
        // Jika tidak ada gambar yang diunggah, tidak perlu mengupdate kolom 'foto_kucing'
			$koneksi->query("UPDATE services SET 
				nama = '$_POST[nama]',
				alamat = '$_POST[alamat]',
				tgl_pesan = '$_POST[tgl_pesan]',
				tgl_selesai = '$_POST[tgl_selesai]',
				jenis_layanan = '$_POST[id_boarding]',
				jumlah_kucing = '$_POST[jumlah]',
				harga = '$_POST[harga]',
				durasi = '$_POST[durasi]',
				subtotal = '$_POST[subtotal]',
				WHERE id_layanan = '$_GET[id]'
				");
		}

	// Tampilkan pesan berhasil atau redirect ke halaman lain
		echo "<script>alert('Data Boarding Telah Diubah');</script>";
		echo "<script>location='index.php?halaman=detailboarding&id=$_GET[id]';</script>";
		echo "<script>location.reload();</script>";
	}
	?>

	<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
