<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title> Admin | Petshop Simpatas </title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
    <link rel="stylesheet" href="../assets/fonts/fontawesome-all.min.css">
    <link rel="stylesheet" href="../assets/css/Hero-Carousel-images.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.css">
    <link rel="stylesheet" href="../assets/css/Navbar-With-Button-icons.css">
    <link rel="stylesheet" href="../assets/css/Pricing-Centered-badges.css">

    <!-- script jquery -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    
    <!-- script bootstrap -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">

    <!-- link rel data tables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    <!-- script data tables dan bootstrap JS -->
    <script defer src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script defer src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<body>

<div class="container mt-2">
	<h2 class="mx-3"> Data Pembelian </h2>

	<div class="table-responsive">
		<table class="table table-bordered mx-3" id="tblpembelian">
			<thead>
				<tr class="text-center">
					<th> No </th>
					<th> Nama Pelanggan </th>
					<th> Tanggal </th>
					<th> Status Pembelian </th>
					<th> Total </th>
					<th> Aksi </th>
				</tr>
			</thead>
			<tbody>
				<?php $nomor=1; ?>
				<?php $ambil=$koneksi->query("SELECT * FROM pembelian JOIN pelanggan ON pembelian.id_pelanggan=pelanggan.id_pelanggan ORDER BY pembelian.tanggal_pembelian DESC"); ?>
				<?php while($pecah = $ambil->fetch_assoc()){ ?>
					<tr>
						<td> <?php echo $nomor; ?></td>
						<td> <?php echo $pecah['nama_pelanggan']; ?></td>
						<td> <?php echo date("d F Y",strtotime($pecah["tanggal_pembelian"])) ?></td>
						<td> <?php echo $pecah['status_pembelian']; ?></td>
						<td> Rp <?php echo number_format($pecah['total_pembelian']) ?></td>
						<td>
							<a href="index.php?halaman=detail&id=<?php echo $pecah['id_pembelian']; ?>" class="btn btn-info mt-2" data-bs-toggle="tooltip" title="Info Pembelian"> <i class="fas fa-info-circle"></i></a>

							<?php if ($pecah['status_pembelian']!=="Pending"): ?>
								<a href="index.php?halaman=pembayaran&id=<?php echo $pecah['id_pembelian'] ?>" class="btn btn-success mt-2" data-bs-toggle="tooltip" title="Info Pembayaran"><i class="fas fa-money-bill"></i></a>
							<?php endif ?>
						</td>
					</tr>
					<?php $nomor++; ?>
				<?php } ?>
			</tbody>
		</table>
	</div>
</div>

<script type="text/javascript">
 $(function () {
    $("#tblpembelian").dataTable();
  });
   </script>

    <script src="../assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="../assets/js/aos.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.js"></script>
    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>