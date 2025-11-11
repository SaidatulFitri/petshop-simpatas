<?php
session_start();
include 'include/koneksi.php';

// jika tidak ada session pelanggan(blm login), maka dilarikan ke login.php
if (!isset($_SESSION["pelanggan"]))
{
	echo "<script>alert('Silahkan Login Terlebih Dahulu');</script>";
	echo "<script>location='login.php';</script>";
}

?>

<!-- interface -->
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
	<title> Checkout | Petshop Simpatas </title>
	<link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/fonts/simple-line-icons.min.css">
	<link rel="stylesheet" href="assets/css/aos.min.css">
	<link rel="stylesheet" href="assets/css/animate.min.css">
	<link rel="stylesheet" href="assets/css/Hero-Carousel-images.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.css">
	<link rel="stylesheet" href="assets/css/Navbar-With-Button-icons.css">
	<link rel="stylesheet" href="assets/css/Pricing-Centered-badges.css">
	<link rel="stylesheet" href="assets/fonts/fontawesome-all.min.css">
	<script src="assets/js/jquery.min.js"></script>
</head>

<body>
	<?php include 'include/navbar.php'; ?>

	<section class="konten py-5 my-4">
		<div class="container">
			<div class="row justify-content-center ms-3 me-3">
				<div class="col-lg-10 col-md-10">
					<h1 class="text-center"> Keranjang Belanja </h1>
					<hr>
					<div class="table-responsive ">
					<?php if (isset($_SESSION["keranjang"]) && !empty($_SESSION["keranjang"])) : ?>
						<table class="table table-bordered">
							<thead class="text-center">
								<tr>
									<th> No. </th>
									<th> Produk </th>
									<th> Gambar </th>
									<th> Harga </th>
									<th> Jumlah </th>
									<th> Subtotal </th>
								</tr>
							</thead>
							<tbody>
								<?php $nomor=1; ?>
								<?php $totalberat=0; ?>
								<?php $totalbelanja = 0; ?>
								<?php foreach ($_SESSION["keranjang"] as $id_produk => $jumlah): ?>
									<!-- menampilkan produk yg sedang diperulangkan berdasarkan id_produk -->

									<?php
									$ambil = $koneksi->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
									$pecah = $ambil->fetch_assoc();
									$subtotal = $pecah["harga_produk"]*$jumlah;
				// subberat diperoleh dari berat produk x jumlah
									$subberat = $pecah["berat_produk"] * $jumlah;
				// totalberat
									$totalberat+=$subberat;
// echo "<pre>";
// print_r($pecah);
// echo "</pre>";

									?>
									<tr>
										<td><?php echo $nomor; ?></td>
										<td><?php echo $pecah["nama_produk"]; ?></td>
										<td><img src="gambar_produk/<?php echo $pecah['foto_produk']; ?>" width="70"></td>
										<td>Rp <?php echo number_format($pecah["harga_produk"]); ?></td>
										<td><?php echo $jumlah; ?></td>
										<td>Rp <?php echo number_format($subtotal); ?></td>

									</tr>
									<?php $nomor++; ?>
									<?php $totalbelanja+=$subtotal; ?>
								<?php endforeach ?>
							</tbody>
							<tfoot>
								<tr class="text-center bg-light">
									<th colspan="3"> Total Belanja </th>
									<th colspan="3"> Rp <?php echo number_format($totalbelanja); ?> </th>
								</tr>
							</tfoot>
						</table>
						<?php else : ?>
							<!-- Tampilkan pesan bahwa keranjang belanja kosong -->
							<p>Keranjang belanja Anda kosong, Silakan pilih produk terlebih dahulu</p>
						<?php endif; ?>
					</div>

					<form method="post">
						<div class="row mb-3">
							<p class="text-decoration-underline"> Silahkan isi data berikut dengan lengkap </p>
							<div class="col-md-4">
								<div class="form-group">
									<input type="text" readonly value="<?php echo $_SESSION["pelanggan"]['nama_pelanggan']?>" class="form-control mb-2">
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<input type="text" readonly value="<?php echo $_SESSION["pelanggan"]['telepon_pelanggan']?>" class="form-control">
								</div>
							</div>
						</div>
						<div class="form-group">
							<label> Alamat Lengkap Pengiriman</label>
							<textarea class="form-control" rows="3" name="alamat_pengiriman" readonly>
								<?php echo $_SESSION["pelanggan"]['alamat_pelanggan']?>
							</textarea>
						</div>

						<div class="row mb-2">
							<div class="col-md-3">
								<div class="form-group">
									<label> Provinsi </label>
									<select class="form-control form-select" name="nama_provinsi">

									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label> Kota/Kabupaten </label>
									<select class="form-control form-select" name="nama_distrik">

									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label> Ekspedisi</label>
									<select class="form-control form-select" name="nama_ekspedisi">

									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label> Paket </label>
									<select class="form-control form-select" name="nama_paket">

									</select>
								</div>
							</div>
						</div>

						<!-- Input Hidden -->
						<div class="row mb-3">
							<div class="col-md-3">
								<div class="form-group">
									<label for="total_berat">Total Berat</label>
									<input type="text" name="total_berat" id="total_berat" class="form-control"
									value="<?php echo $totalberat ?>" readonly>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="provinsi">Provinsi</label>
									<input type="text" name="provinsi" id="provinsi" class="form-control" readonly>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="distrik">Kota/Kabupaten</label>
									<input type="text" name="distrik" id="distrik" class="form-control" readonly>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="tipe">Tipe</label>
									<input type="text" name="tipe" id="tipe" class="form-control" readonly>
								</div>
							</div>
						</div>

						<div class="row mb-2">
							<div class="col-md-3">
								<div class="form-group">
									<label for="kodepos">Kode Pos</label>
									<input type="text" name="kodepos" id="kodepos" class="form-control" readonly>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="ekspedisi">Ekspedisi</label>
									<input type="text" name="ekspedisi" id="ekspedisi" class="form-control" readonly>
								</div>
							</div>
							<div class="col-md-2">
								<div class="form-group">
									<label for="paket">Paket</label>
									<input type="text" name="paket" id="paket" class="form-control" readonly>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="ongkir">Ongkir</label>
									<input type="text" name="ongkir" id="ongkir" class="form-control" readonly>
								</div>
							</div>
						</div>

						<div class="row mb-2">
							<div class="col-md-2">
								<div class="form-group">
									<label for="estimasi">Estimasi</label>
									<input type="text" name="estimasi" id="estimasi" class="form-control" readonly>
								</div>
							</div>
							<div class="col-md-3">
								<button class="btn btn-success mt-4 d-inline-block" name="checkout">Checkout</button>
							</div>
						</div>
						
					</form>

					<?php
					if(isset($_POST["checkout"]))
					{
						$id_pelanggan = $_SESSION["pelanggan"]["id_pelanggan"];

						$tanggal_pembelian = date("Y-m-d");
						$alamat_pengiriman = $_POST['alamat_pengiriman'];

						$totalberat = $_POST["total_berat"];
						$provinsi = $_POST["provinsi"];
						$distrik = $_POST["distrik"];
						$tipe = $_POST["tipe"];
						$kodepos = $_POST["kodepos"];
						$ekspedisi = $_POST["ekspedisi"];
						$paket = $_POST["paket"];
						$ongkir = $_POST["ongkir"];
						$estimasi = $_POST["estimasi"];


						$total_pembelian = $totalbelanja + $ongkir;

			// 1. Menyimpan data ke tabel pembelian
						$koneksi->query("INSERT INTO pembelian(id_pelanggan,tanggal_pembelian,total_pembelian,alamat_pengiriman,totalberat,provinsi,distrik,tipe,kodepos,ekspedisi,paket,ongkir,estimasi)
							VALUES ('$id_pelanggan','$tanggal_pembelian','$total_pembelian','$alamat_pengiriman','$totalberat','$provinsi','$distrik','$tipe','$kodepos','$ekspedisi','$paket','$ongkir','$estimasi')");

			// Mendapatkan id_pembelian yang barusan terjadi
						$id_pembelian_barusan = $koneksi->insert_id;

						foreach ($_SESSION["keranjang"] as $id_produk => $jumlah)
						{
				// Mendapatkan data produk berdasarkan id_produk
							$ambil=$koneksi->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
							$perproduk = $ambil->fetch_assoc();

							$nama = $perproduk['nama_produk'];
							$harga = $perproduk['harga_produk'];

							$subberat = $perproduk['berat_produk']*$jumlah;
							$berat = $perproduk['berat_produk'];
							$subharga = $perproduk['harga_produk']*$jumlah;

							$koneksi->query("INSERT INTO pembelian_produk (id_pembelian,id_produk,nama,harga,berat,subberat,subharga,jumlah)
								VALUES ('$id_pembelian_barusan','$id_produk','$nama','$harga','$berat','$subberat','$subharga','$jumlah') ");

				// skrip update stok produk
							$koneksi->query("UPDATE produk SET stok_produk = stok_produk - $jumlah WHERE id_produk='$id_produk'");
						}

			// Mengkosongkan keranjang belanja
						unset($_SESSION["keranjang"]);

			// tampilan dialihkan ke halaman nota, nota dari pembelian yang dilakukan
						echo "<script>alert('Pembelian Sukses');</script>";
						echo "<script>location='nota.php?id=$id_pembelian_barusan';</script>";
					}
					?>
				</div>
			</div>
		</div>
	</section>

	<pre><?php // print_r($_SESSION['pelanggan']) ?></pre>
	<!-- <pre><?php // print_r($_SESSION["keranjang"]) ?></pre> -->

<?php include 'include/footer.php'; ?>

	<script>

		$(document).ready(function(){
			$.ajax({
				type:'post',
				url:'dataprovinsi.php',
				success:function(hasil_provinsi)
				{
					$("select[name=nama_provinsi]").html(hasil_provinsi);
				}
			});

			$("select[name=nama_provinsi]").on("change",function(){
			// ambil id_provinsi yang dipilih (dari atribut pribadi)
				var id_provinsi_terpilih = $("option:selected",this).attr("id_provinsi");
				$.ajax({
					type:'post',
					url:'datakota.php',
					data:'id_provinsi='+id_provinsi_terpilih,
					success:function(hasil_distrik)
					{
						$("select[name=nama_distrik]").html(hasil_distrik);
					}
				});
			});

			$.ajax({
				type:'post',
				url:'dataekspedisi.php',
				success:function(hasil_ekspedisi)
				{
					$("select[name=nama_ekspedisi]").html(hasil_ekspedisi);
				}
			});

			$("select[name=nama_ekspedisi]").on("change",function(){
			// mendapatkan data ongkos kirim

			// mendapatkan ekspedisi yang dipilih
				var ekspedisi_terpilih = $("select[name=nama_ekspedisi]").val();
			// mendapatkan id_distrik yang dipilih pengguna
				var distrik_terpilih = $("option:selected","select[name=nama_distrik]").attr("id_distrik");
			// mendapatkan total_berat dari inputan
				var total_berat = $("input[name=total_berat]").val();
				$.ajax({
					type:'post',
					url:'datapaket.php',
					data:'ekspedisi='+ekspedisi_terpilih+'&distrik='+distrik_terpilih+'&berat='+total_berat,
					success:function(hasil_paket)
					{
					// console.log(hasil_paket);
						$("select[name=nama_paket]").html(hasil_paket);

					// letakkan nama ekspedisi terpilih di input ekspedisi
						$("input[name=ekspedisi]").val(ekspedisi_terpilih);
					}
				});
			});

			$("select[name=nama_distrik]").on("change",function(){
				var prov = $("option:selected",this).attr("nama_provinsi");
				var dist = $("option:selected",this).attr("nama_distrik");
				var tipe = $("option:selected",this).attr("tipe_distrik");
				var kodepos = $("option:selected",this).attr("kodepos");

				$("input[name=provinsi]").val(prov);
				$("input[name=distrik]").val(dist);
				$("input[name=tipe]").val(tipe);
				$("input[name=kodepos]").val(kodepos);		
			});

			$("select[name=nama_paket]").on("change", function(){
				var paket = $("option:selected",this).attr("paket");
				var ongkir = $("option:selected",this).attr("ongkir");
				var etd = $("option:selected",this).attr("etd");

				$("input[name=paket]").val(paket);
				$("input[name=ongkir]").val(ongkir);
				$("input[name=estimasi]").val(etd);
			})

		});

	</script>

	<script src="assets/bootstrap/js/bootstrap.min.js"></script>
	<script src="assets/js/aos.min.js"></script>
	<script src="assets/js/bs-init.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.js"></script>
	<script src="assets/js/Lightbox-Gallery-No-Gutters.js"></script>
</body>
</html>