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

    <h2 class="mx-3 me-3">Kategori Produk</h2>
    <a href="index.php?halaman=tambahkategori" class="btn btn-outline-primary mx-3 me-3"><i class="fas fa-plus me-1"></i> Kategori </a>

    <?php
    $semuadata = array();
    $ambil = $koneksi->query("SELECT * FROM kategori_produk");
    while ($tiap = $ambil->fetch_assoc()) {
        $semuadata[] = $tiap;
    }
    ?>

    <div class="table-responsive col-md-7 mt-3 mx-3 me-3">
        <table class="table table-bordered" id="tblkategori">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($semuadata as $key => $value) : ?>
                    <tr>
                        <td><?php echo $key + 1 ?></td>
                        <td><?php echo $value["nama_kategori"] ?></td>
                        <td>
                            <a href="index.php?halaman=ubahkategori&id=<?php echo $value['id_kategori']; ?>" class="btn btn-warning" data-bs-toggle="tooltip" title="Edit Kategori"><i class="fas fa-edit"></i></a>
                            <a href="index.php?halaman=hapuskategori&id=<?php echo $value['id_kategori']; ?>" class="btn btn-danger" data-bs-toggle="tooltip" title="Hapus Kategori"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>

<script type="text/javascript">
 $(function () {
    $("#tblkategori").dataTable();
  });
   </script>

    <script src="../assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="../assets/js/aos.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.js"></script>
    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>


