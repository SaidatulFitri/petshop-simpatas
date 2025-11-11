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

    <h2>Data Boarding</h2>
    <a href="index.php?halaman=tambahlayanan" class="btn btn-success"><i class="fas fa-plus me-1"></i> Layanan</a>
    <div class="table-responsive mt-4">
        <table class="table table-bordered" id="tblpelayanan">
            <thead>
                <tr class="text-center">
                    <th>No.</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Tgl Pesan</th>
                    <th>Tgl Selesai</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $nomor = 1; ?>
                <?php $ambil = $koneksi->query("SELECT * FROM services JOIN pelanggan ON services.id_pelanggan=pelanggan.id_pelanggan ORDER BY tgl_pesan DESC"); ?>
                <?php while ($pecah = $ambil->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $nomor; ?></td>
                        <td><?php echo $pecah['nama']; ?></td>
                        <td><?php echo $pecah['alamat']; ?></td>
                        <td><?php echo date("d F Y", strtotime($pecah['tgl_pesan'])); ?></td>
                        <td><?php echo date("d F Y", strtotime($pecah['tgl_selesai'])); ?></td>
                        <td><?php echo $pecah['status_boarding']; ?></td>
                        <td>Rp <?php echo number_format($pecah['subtotal']); ?></td>
                        <td>
                            <div class="btn-group btn-tooltip" role="group">
                                <a href="index.php?halaman=detailboarding&id=<?php echo $pecah['id_layanan']; ?>" class="btn btn-info" data-bs-toggle="tooltip" title="Info Boarding"><i class="fas fa-info-circle"></i></a>

                                <?php if ($pecah['status_boarding'] !== "Boarding") : ?>
                                    <a href="index.php?halaman=pembayaranboarding&id=<?php echo $pecah['id_layanan'] ?>" class="btn btn-success" data-bs-toggle="tooltip" title="Info Pembayaran"><i class="fas fa-money-bill"></i></a>
                                <?php endif ?>
                            </div>
                        </td>
                    </tr>
                    <?php $nomor++; ?>
                <?php } ?>
            </tbody>
        </table>
    </div>


 <script type="text/javascript">
 $(function () {
    $("#tblpelayanan").dataTable();
  });
   </script>

    <script src="../assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="../assets/js/aos.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.js"></script>
    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>