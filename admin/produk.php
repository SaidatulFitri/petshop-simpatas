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
<div class="container">
    <h2 class="mt-2">Halaman Produk</h2>
    <a href="index.php?halaman=tambahproduk" class="btn btn-success mb-3"><i class="fas fa-plus me-1"></i> Produk</a>
    <div class="table-responsive">
        <table class="table table-bordered table-responsive mt-3" id="tblproduk">
            <thead>
                <tr class="text-center">
                    <th>No</th>
                    <th>Kategori</th>
                    <th>Nama Produk</th>
                    <th>Harga (Rp)</th>
                    <th>Berat (Gr)</th>
                    <th>Stok</th>
                    <th>Deskripsi</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $nomor = 1;
                $ambil = $koneksi->query("SELECT * FROM produk LEFT JOIN kategori_produk ON produk.id_kategori=kategori_produk.id_kategori");
                ?>
                <?php while ($pecah = $ambil->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $nomor; ?></td>
                        <td><?php echo $pecah['nama_kategori']; ?></td>
                        <td><?php echo $pecah['nama_produk']; ?></td>
                        <td><?php echo number_format($pecah['harga_produk']); ?></td>
                        <td><?php echo $pecah['berat_produk']; ?></td>
                        <td><?php echo $pecah['stok_produk']; ?></td>
                        <td><?php echo $pecah['deskripsi_produk']; ?></td>
                        <td>
                            <img src="../gambar_produk/<?php echo $pecah['foto_produk']; ?>" width="100" alt="Produk Image">
                        </td>
                        <td class="text-center">
                            <a href="index.php?halaman=hapusproduk&id=<?php echo $pecah['id_produk']; ?>" class="btn btn-danger" data-bs-toggle="tooltip" title="Hapus Produk"><i class="fas fa-trash-alt"></i></a>
                            <a href="index.php?halaman=ubahproduk&id=<?php echo $pecah['id_produk']; ?>" class="btn btn-warning mt-1" data-bs-toggle="tooltip" title="Edit Produk"><i class="fas fa-edit"></i></a>
                            <a href="index.php?halaman=detailproduk&id=<?php echo $pecah['id_produk']; ?>" class="btn btn-info mt-1" data-bs-toggle="tooltip" title="Detail Produk"><i class="fas fa-eye"></i></a>
                        </td>
                    </tr>
                    <?php $nomor++; ?>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script type="text/javascript">
 $(function () {
    $("#tblproduk").dataTable();
  });
   </script>

    <script src="../assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="../assets/js/aos.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.js"></script>
    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>


