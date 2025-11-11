        <?php
        $semuadata = array();
        $ambil = $koneksi->query("SELECT * FROM boarding");
        while($tiap = $ambil->fetch_assoc()) {
        	$semuadata[] = $tiap;
        }
echo "<pre>";
print_r($semuadata);
echo "</pre>";
        ?>

        <!DOCTYPE html>
        <html lang="en">

        <head>
        	<meta charset="UTF-8">
        	<meta name="viewport" content="width=device-width, initial-scale=1.0">
        	<title>Tambah Boarding Kucing</title>
        </head>

        <body>
        	<div class="container mt-3">
        		<div class="row mx-3 me-3">
        			<div class="col-md-8 col-sm-6">
        				<h2>Tambah Boarding Kucing</h2>
        				<form method="post" enctype="multipart/form-data">
        					<div class="form-group">
        						<label>Nama</label>
        						<input type="text" class="form-control" name="nama" required>
        					</div>
        					<div class="form-group">
        						<label>Alamat</label>
        						<textarea class="form-control" name="alamat" rows="2" required></textarea>
        					</div>
        					<div class="form-group">
        						<label>No Telp / WA</label>
        						<input type="text" class="form-control" name="telp" required>
        					</div>
        					<div class="form-group">
        						<label>Tanggal Pesan</label>
        						<input type="date" name="tgl_pesan" class="form-control" readonly value="<?php echo date('Y-m-d'); ?>" required>
        					</div>
        					<div class="form-group">
        						<label>Tanggal Selesai</label>
        						<input type="date" name="tgl_selesai" class="form-control" required>
        					</div>
        					<div class="form-group">
        						<label>Jenis Boarding</label>
        						<select name="id_boarding" class="form-select" id="jenis_boarding">
        							<option value="">Pilih Jenis Boarding</option>
        							<?php foreach ($semuadata as $key => $value): ?>
        								<option value="<?php echo $value["id_boarding"] ?>"> data-harga="<?php echo $value["harga_boarding"] ?>
        									<?php echo $value["jenis_boarding"]?>
        								</option>
        							<?php endforeach ?>
        						</select>
        					</div>
        					<div class="form-group">
        						<label>Jumlah Kucing</label>
        						<input type="number" class="form-control" name="jumlah" required>
        					</div>
        					<div class="form-group">
        						<label for="harga">Harga</label>
        						<input type="number" name="harga" class="form-control" id="harga" required>
        					</div>

        					<script>
        						document.getElementById("jenis_boarding").addEventListener("change", function() {
        							updateHarga();
        						});

        						function updateHarga() {
        							var jenis_boarding = document.getElementById("jenis_boarding");
        							var selectedOption = jenis_boarding.options[jenis_boarding.selectedIndex];

        // Mendapatkan harga dari atribut data-harga pada option terpilih
        							var harga = selectedOption.getAttribute("data-harga");

        // Menetapkan nilai harga pada input harga
        							document.getElementById("harga").value = harga;
        						}
        					</script>


        					<div class="form-group">
        						<label>Durasi Pet Boarding</label>
        						<input type="number" class="form-control" name="durasi" id="durasi" required>
        					</div>
        					<div class="form-group">
        						<label>Total</label>
        						<input type="number" class="form-control" name="subtotal" id="total" required>
        					</div>
        					<div class="form-group">
        						<label>Foto Kucing</label>
        						<input type="file" class="form-control" name="gambar_kucing" required>
        					</div>

        					<script>
    // ...

        						document.getElementById("jumlah").addEventListener("input", function() {
        							updateTotal();
        						});

        						document.getElementById("harga").addEventListener("input", function() {
        							updateTotal();
        						});

        						document.getElementById("durasi").addEventListener("input", function() {
        							updateTotal();
        						});

        						function updateTotal() {
        							var jumlah = document.getElementById("jumlah").value;
        							var harga = document.getElementById("harga").value;
        							var durasi = document.getElementById("durasi").value;

        // Menghitung total berdasarkan jumlah, harga, dan durasi
        							var total = jumlah * harga * durasi;

        // Menetapkan nilai total pada input total
        							document.getElementById("total").value = total;
        						}
        					</script>

        					<button class="btn btn-primary mt-3" name="submit">Submit</button>
        				</form>

        				<?php
        // Cek apakah tombol submit ditekan
        				if (isset($_POST['submit'])) {
            // Ambil data dari $_POST
        					$nama = $_POST['nama'];
        					$alamat = $_POST['alamat'];
        					$telp = $_POST['telp'];
        					$tgl_pesan = $_POST['tgl_pesan'];
        					$tgl_selesai = $_POST['tgl_selesai'];
        					$jenis_boarding = $_POST['id_boarding'];
        					$jumlah = $_POST['jumlah'];
        					$harga = $_POST['harga'];
        					$durasi = $_POST['durasi'];

            // Hitung subtotal
        					$subtotal = $jumlah * $harga * $durasi;

            // Upload gambar kucing
        					$fotokucing = $_FILES['gambar_kucing']['name'];
        					$lokasifoto = $_FILES['gambar_kucing']['tmp_name'];
        					move_uploaded_file($lokasifoto, "../gambar_kucing/" . $fotokucing);

            // Lakukan penambahan ke database
        					$koneksi->query("INSERT INTO services(nama,alamat,telp,tgl_pesan,tgl_selesai,jenis_boarding,jumlah_kucing,harga,durasi,subtotal,foto_kucing)
        						VALUES ('$nama','$alamat','$telp','$tgl_pesan','$tgl_selesai','$jenis_boarding','$jumlah','$harga','$durasi','$subtotal','$fotokucing')");

            // Tampilkan pesan berhasil atau redirect ke halaman lain
        					echo "<div class='alert alert-info'>Data Boarding Tersimpan</div>";
        					echo "<meta http-equiv='refresh' content='1;url=index.php?halaman=pelayanan'>";
        				}
        				?>
        			</div>
        		</div>
        	</div>
        </body>
        </html>
