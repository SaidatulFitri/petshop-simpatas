<?php
session_start();
include 'include/koneksi.php';

// // periksa apakah session pelanggan sudah terdaftar
// if (!isset($_SESSION['pelanggan']) || empty($_SESSION['pelanggan'])) {
// 	// Jika tidak, arahkan pengguna ke halaman login atau ke halaman lain yang sesuai
// 	header("Location: login.php");
// 	exit();
// }

// // Periksa apakah nilai $_GET['id'] telah diteruskan dengan benar
// if (!isset($_GET['id']) || empty($_GET['id'])) {
//   // Jika tidak, arahkan pengguna kembali ke halaman history atau halaman lain yang sesuai
// 	echo "<script>alert('Parameter id pembelian tidak valid');</script>";
// 	echo "<script>location='history.php';</script>";
// 	exit();
// }

// $id_pelanggan_beli = $_GET['id'];

// // Lanjutkan dengan query untuk mendapatkan detail pembelian setelah memastikan bahwa session dan parameter id valid
// $ambil = $koneksi->query("SELECT * FROM pembelian JOIN pelanggan ON pembelian.id_pelanggan=pelanggan.id_pelanggan WHERE pembelian.id_pembelian='$_GET[id]'");
// if ($ambil->num_rows == 0) {
// 	echo "<script>alert('Data Pembelian Tidak Ditemukan');</script>";
// 	echo "<script>location='history.php';</script>";
// 	exit();
// }

// $detail = $ambil->fetch_assoc();

// // Mendapatkan id_pelanggan yang login
// $idpelangganbeli = $detail["id_pelanggan"];
// $idpelangganlogin = $_SESSION["pelanggan"]["id_pelanggan"];

// // Periksa apakah pelanggan yang login sama dengan yang melakukan pembelian
// if ($idpelangganlogin !== $detail["id_pelanggan"]) {
// 	echo "<script>alert('Anda tidak dapat mengakses nota pembelian ini.');</script>";
// 	echo "<script>location='history.php';</script>";
// 	exit();
// }
?>


<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
	<title> Nota Pembelian | Petshop Simpatas </title>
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
	<div class="container py-5 my-4 justify-content-center">
		<h2 class="pt-3 ms-3"> Detail Pembelian </h2>
		<?php
		$ambil = $koneksi->query("SELECT * FROM pembelian JOIN pelanggan ON pembelian.id_pelanggan=pelanggan.id_pelanggan WHERE pembelian.id_pembelian='$_GET[id]'");
		$detail = $ambil->fetch_assoc();
		?>

<!-- LOGIKA KEAMANAN NOTA -->
<!-- Jika pelanggan yg beli tidak sama dengan pelanggan yg login, maka dilarikan ke riwayat.php karena dia tidak berhak melihat nota orang lain -->
<!-- Pelanggan yg beli harus pelanggan yg login -->

	<?php
	// mendapatkan id_pelanggan yang beli
	$idpelangganbeli = $detail["id_pelanggan"];

	// mendapatkan id_pelanggan yang login
	$idpelangganlogin = $_SESSION["pelanggan"]["id_pelanggan"];

	if ($idpelangganbeli !== $idpelangganlogin)
	{
		echo "<script>alert('Nota tidak dapat diakses');</script>";
		echo "<script>location='history.php';</script>";
		exit();
	}
	?>	

		<div class="row border bg-light">
			<div class="col-md-3 col-sm-12 ms-4">
				<h4> Pembelian </h4>
				<strong> No. Pembelian : <?php echo $detail['id_pembelian']; ?></strong><br>
				Tanggal : <?php echo date("d F Y",strtotime($detail["tanggal_pembelian"])); ?> <br>
				Total : Rp <?php echo number_format($detail['total_pembelian']); ?>
			</div>
			<div class="col-md-3 col-sm-12 ms-4">
				<h4> Pelanggan </h4>
				<strong>Nama : <?php echo $detail['nama_pelanggan']; ?></strong> <br>
				<p>
					Telp : <?php echo $detail['telepon_pelanggan']; ?> <br>
					Email : <?php echo $detail['email_pelanggan']; ?>
				</p>
			</div>
			<div class="col-md-5 col-sm-12 ms-4">
				<h4>Pengiriman</h4>
				<strong>Alamat : <?php echo $detail['tipe'];?> <?php echo $detail['distrik'];?> <?php echo $detail['provinsi'];?></strong><br>
				Ongkir : Rp <?php echo number_format($detail['ongkir']); ?> <br>
				Ekspedisi : <?php echo $detail["ekspedisi"];?> <?php echo $detail["paket"];?> <?php echo $detail["estimasi"];?> <br>
				Alamat : <?php echo $detail['alamat_pengiriman']; ?>
			</div>
		</div>
		<div class="table-responsive mt-4 ms-3 me-3">
			<table class="table table-bordered">
				<thead>
					<tr class="text-center">
						<th> No </th>
						<th> Nama Produk </th>
						<th> Harga </th>
						<th> Berat </th>
						<th> Jumlah </th>
						<th> Subberat </th>
						<th> Subtotal </th>
					</tr>
				</thead>
				<tbody>
					<?php $nomor=1; ?>
					<?php $ambil=$koneksi->query("SELECT * FROM pembelian_produk WHERE id_pembelian='$_GET[id]'"); ?>
					<?php while($pecah = $ambil->fetch_assoc()){ ?>
						<tr>
							<td><?php echo $nomor; ?></td>
							<td><?php echo $pecah['nama']; ?></td>
							<td>Rp <?php echo number_format($pecah['harga']); ?></td>
							<td><?php echo $pecah['berat']; ?> gr </td>
							<td><?php echo $pecah['jumlah']; ?></td>
							<td><?php echo $pecah['subberat']; ?> gr </td>
							<td>Rp <?php echo number_format($pecah['subharga']); ?></td>
						</tr>
						<?php $nomor++; ?>
					<?php } ?>
				</tbody>
			</table>
		</div>
		<div class="row">
			<div class="col-md-7 col-sm-12 ms-3">
				<div class="alert alert-primary">
					<p>
						Silahkan Anda dapat melakukan pembayaran Rp <?php echo number_format($detail['total_pembelian']); ?> melalui : <br>
						<strong> Rek Bank BNI 071 915 1422 an Saidahtul Fitri </strong> <br>
					</p>
					<p> Upload bukti transfer pada input pembayaran dan konfirmasi admin kami. Terima kasih telah berbelanja :) </p>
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