<?php session_start(); ?>
<?php include 'include/koneksi.php'; ?>
<?php
// mendapatkan id_produk dari URL
$id_produk = $_GET["id"];

// query ambil data
$ambil = $koneksi->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
$detail = $ambil->fetch_assoc();

// echo "<pre>";
// print_r($detail);
// echo "</pre>";
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
	<title> Detail Produk | Petshop Simpatas </title>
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

	<section class="content me-3 ms-3">
		<div class="container pt-5 mt-5">
			<h2 class="text-primary"> Info Detail Produk </h2>
			<div class="row pt-3">
				<div class="col-md-6">
					<img src="gambar_produk/<?php echo $detail["foto_produk"]; ?>" alt="" class="img-fluid rounded">
				</div>
				<div class="col-md-6">
					<h3><?php echo $detail["nama_produk"] ?></h3>
					<h4> Rp <?php echo number_format($detail["harga_produk"]); ?></h4>
					<hr>
					<h6> Stok produk: <?php echo $detail['stok_produk'] ?></h6>

					<p> <?php echo $detail['deskripsi_produk']; ?> </p>

					<form method="post">
						<div class="form-group">
							<div class="input-group">
								<input type="number" min="1" class="form-control" name="jumlah" max="<?php echo $detail['stok_produk'] ?>">
								<div class="input-group-append">
									<button class="btn btn-primary ms-2" name="beli"> Beli </button>
								</div>
							</div>
						</div>
					</form>

					<?php
				// jika ada tombol beli
					if (isset($_POST["beli"]))
					{
					// mendapatkan jumlah yg diinputkan
						$jumlah = $_POST["jumlah"];
					// masukkan di keranjang belanja
						$_SESSION["keranjang"][$id_produk] = $jumlah;

						echo "<script>alert('Produk Telah Masuk Ke Keranjang Belanja');</script>";
						echo "<script>location='keranjang.php';</script>";
					}
					?>

				</div>
			</div>
		</div>
	</section>



	<script src="assets/bootstrap/js/bootstrap.min.js"></script>
	<script src="assets/js/aos.min.js"></script>
	<script src="assets/js/bs-init.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.js"></script>
	<script src="assets/js/Lightbox-Gallery-No-Gutters.js"></script>
</body>
</html>