<?php
session_start();
include 'include/koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
	<title> Nota Boarding | Petshop Simpatas </title>
	<link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/fonts/simple-line-icons.min.css">
	<link rel="stylesheet" href="assets/css/aos.min.css">
	<link rel="stylesheet" href="assets/css/animate.min.css">
	<link rel="stylesheet" href="assets/css/Hero-Carousel-images.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.css">
	<link rel="stylesheet" href="assets/css/Navbar-With-Button-icons.css">
	<link rel="stylesheet" href="assets/css/Pricing-Centered-badges.css">
	<link rel="stylesheet" href="assets/fonts/fontawesome-all.min.css">

</head>

<body>

	<?php include 'include/navbar.php'; ?>
	<div class="container-fluid pt-5 justify-content-center">
		<h2 class="mt-5 text-center"> Detail Boarding </h2>
		<?php
		$ambil = $koneksi->query("SELECT * FROM services JOIN pelanggan ON services.id_pelanggan=pelanggan.id_pelanggan WHERE services.id_layanan='$_GET[id]'");
		$detail = $ambil->fetch_assoc();
		// echo "<pre>";
		// print_r($detail); 
		// echo "</pre>"; 
		?>               


		<!-- LOGIKA KEAMANAN NOTA -->
		<!-- Jika pelanggan yg beli tidak sama dengan pelanggan yg login, maka dilarikan ke historyboarding.php karena dia tidak berhak melihat nota orang lain -->
		<!-- Pelanggan yg beli harus pelanggan yg login -->

		<?php
	// mendapatkan id_pelanggan yang beli
		$idpelangganbeli = $detail["id_pelanggan"];

	// mendapatkan id_pelanggan yang login
		$idpelangganlogin = $_SESSION["pelanggan"]["id_pelanggan"];

		if ($idpelangganbeli !== $idpelangganlogin)
		{
			echo "<script>alert('Nota Boarding Tidak Dapat Diakses');</script>";
			echo "<script>location='historyboarding.php';</script>";
			exit();
		}
		?>

		<?php $subtotal = $detail['harga']*$detail['jumlah_kucing']*$detail['durasi']; ?>
		<div class="container justify-content-center">
		<div class="row">
			<div class="col-md-5 col-sm-12 me-3 ms-3">
				<table class="table table-responsive">
					<tr>
						<th> Nama </th>
						<td><?php echo $detail['nama']; ?></td>
					</tr>
					<tr>
						<th> Alamat </th>
						<td><?php echo $detail['alamat']; ?></td>
					</tr>
					<tr>
						<th> Telp </th>
						<td> <?php echo $detail['telp']; ?></td>
					</tr>
					<tr>
						<th> Tgl Pesan </th>
						<td><?php echo date("d F Y",strtotime($detail["tgl_pesan"])); ?></td>
					</tr>
					<tr>
						<th> Tgl Selesai </th>
						<td><?php echo date("d F Y",strtotime($detail["tgl_selesai"])); ?></td>
					</tr>
					<tr>
						<th> Jenis Boarding </th>
						<td><?php echo $detail['jenis_boarding']; ?></td>
					</tr>
					<tr>
						<th> Jumlah Kucing </th>
						<td><?php echo $detail['jumlah_kucing']; ?></td>
					</tr>
					<tr>
						<th> Harga </th>
						<td> Rp <?php echo number_format($detail['harga']); ?> </td>
					</tr>
					<tr>
						<th> Durasi</th>
						<td><?php echo $detail['durasi']; ?> /hari </td>
					</tr>
					<tr>
						<th> Total </th>
						<td class="fw-bold">Rp <?php echo number_format($subtotal); ?></td>
					</tr>

				</table>
			</div>
			<div class="col-md-6 col-sm-12 mx-auto">
				<img src="gambar_kucing/<?php echo $detail['foto_kucing']; ?>" width
				="200" alt="Foto Kucing" class="img-responsive ms-3 me-3">
				<div class="col-md-6 col-sm-12 mt-2">
					<div class="alert alert-info ms-3 me-3 mx-auto">
						<p>
							Silahkan Anda melakukan pembayaran Rp <?php echo number_format($subtotal); ?> melalui : <br>
							<strong> Rek Bank BNI 071 915 1422 an Saidahtul Fitri </strong> <br>
						</p>
						<p> Upload bukti transfer dengan klik input pembayaran sebagai konfirmasi ke admin kami. Terima kasih :) </p>
					</div>
				</div>
			</div>
		</div>
	</div>

	</body>
<script src="assets/bootstrap/js/bootstrap.min.js"></script>
<script src="assets/js/aos.min.js"></script>
<script src="assets/js/bs-init.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.js"></script>
<script src="assets/js/Lightbox-Gallery-No-Gutters.js"></script>
</body>

</html>