<?php
session_start();

// echo "<pre>";
// print_r($_SESSION["keranjang"]);
// echo "</pre>";

include 'include/koneksi.php';

if (empty($_SESSION["keranjang"]) OR !isset($_SESSION["keranjang"]))
{
	echo "<script>alert('Keranjang Masih Kosong, Silahkan Belanja Dulu');</script>";
	echo "<script>location='product.php';</script>";
}

?>

<!-- interface tampil data di keranjang  -->
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
	<title> Keranjang | Petshop Simpatas </title>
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

	<section class="konten py-5 my-5">
		<div class="container">
			<h1 class="text-center"> Keranjang Belanja </h1>
			<hr>
			<div class="table-responsive ms-2">
				<table class="table table-bordered">
					<thead class="text-center">
						<tr>
							<th> No. </th>
							<th> Produk </th>
							<th> Harga </th>
							<th> Jumlah </th>
							<th> Subtotal </th>
							<th> Aksi </th>
						</tr>
					</thead>
					<tbody>
						<?php $nomor=1; ?>	
						<?php foreach ($_SESSION["keranjang"] as $id_produk => $jumlah): ?>
							<!-- menampilkan produk yg sedang diperulangkan berdasarkan id_produk -->

							<?php
							$ambil = $koneksi->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
							$pecah = $ambil->fetch_assoc();
							$subtotal = $pecah['harga_produk']*$jumlah;
							?>
							<tr>
								<td><?php echo $nomor; ?></td>
								<td><?php echo $pecah['nama_produk']; ?></td>
								<td>Rp <?php echo number_format($pecah['harga_produk']); ?></td>
								<td><?php echo $jumlah; ?></td>
								<td>Rp <?php echo number_format($subtotal); ?></td>
								<td>
									<a href="hapuskeranjang.php?id=<?php echo $id_produk ?>" class="btn btn-danger btn-xs"> Hapus </a>
								</td>

							</tr>
							<?php $nomor++; ?>
						<?php endforeach ?>
					</tbody>
				</table>
			</div>
			<a href="product.php" class="btn btn-outline-dark mb-3 ms-3"> Lanjutkan Belanja</a>
			<a href="checkout.php" class="btn btn-success mb-3"> Checkout </a>
		</div>
	</section>

	<script src="assets/bootstrap/js/bootstrap.min.js"></script>
	<script src="assets/js/aos.min.js"></script>
	<script src="assets/js/bs-init.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.js"></script>
	<script src="assets/js/Lightbox-Gallery-No-Gutters.js"></script>
</body>

</html>
</body>