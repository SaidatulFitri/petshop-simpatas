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

<div class="container-fluid mt-2">
    <h2 class="me-3"> Data Pelanggan </h2>
    <a href="index.php?halaman=tambahpelanggan" class="btn btn-success mx-3 me-3 mb-3"><i class="fas fa-plus me-1"></i> Pelanggan </a>

    <div class="table-responsive mx-3 me-3">
        <table class="table table-bordered mt-4 mx-3 me-3" id="tblpelanggan">
            <thead>
                <tr class="text-center">
                    <th> No </th>
                    <th> Nama Pelanggan </th>
                    <th> Email </th>
                    <th> Telepon </th>
                    <th> Alamat </th>
                    <th> Aksi </th>
                </tr>
            </thead>
            <tbody>
                <?php $nomor=1; ?>
                <?php $ambil=$koneksi->query("SELECT * FROM pelanggan"); ?>
                <?php while($pecah = $ambil->fetch_assoc()){ ?>
                    <tr>
                        <td><?php echo $nomor; ?></td>
                        <td><?php echo $pecah['nama_pelanggan']; ?></td>
                        <td><?php echo $pecah['email_pelanggan']; ?></td>
                        <td><?php echo $pecah['telepon_pelanggan']; ?> </td>
                        <td><?php echo $pecah['alamat_pelanggan']?></td>
                        <td>
                            <a href="index.php?halaman=hapuspelanggan&id=<?php echo $pecah['id_pelanggan']; ?>" class="btn btn-danger mt-2" data-bs-toggle="tooltip" title="Hapus Pelanggan"><i class="fas fa-trash-alt"></i></a>
                            <a href="index.php?halaman=ubahpelanggan&id=<?php echo $pecah['id_pelanggan']; ?>" class="btn-warning btn mt-2" data-bs-toggle="tooltip" title="Edit Pelanggan"><i class="fas fa-edit"></i></a>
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
    $("#tblpelanggan").dataTable();
  });
   </script>

    <script src="../assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="../assets/js/aos.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.js"></script>
    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>