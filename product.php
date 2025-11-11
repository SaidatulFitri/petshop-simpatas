<?php
session_start();
    //koneksi ke database
include 'include/koneksi.php';

    // Tentukan halaman saat ini
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;

    // Jumlah produk per halaman
    $produkPerHalaman = 8; // Anda dapat menyesuaikan ini sesuai preferensi Anda

    // Hitung OFFSET untuk query SQL
    $offset = ($currentPage - 1) * $produkPerHalaman;

    // Ambil produk dengan LIMIT dan OFFSET
    $query = "SELECT * FROM produk LIMIT $produkPerHalaman OFFSET $offset";
    $ambil = $koneksi->query($query);
    ?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
        <title>Product | Petshop Simpatas </title>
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

        <div class="container text-center mt-5 py-5">
            <div class="row">
                <div class="col">
                    <h1 class="fw-bold text-center text-primary shadow-sm py-3"> PRODUK </h1>
                    <div class="row text-center">
                        <?php while ($perproduk = $ambil->fetch_assoc()) { ?>
                            <div class="col-md-3 mb-3" data-bss-hover-animate="pulse">
                                <div class="img-thumbnail">
                                    <img src="gambar_produk/<?php echo $perproduk['foto_produk']; ?>" alt="" class="img-fluid">
                                    <div class="caption mb-2">
                                        <h6><?php echo $perproduk['nama_produk']; ?></h6>
                                        <h6>Rp <?php echo number_format($perproduk['harga_produk']); ?></h6>
                                        <a href="beli.php?id=<?php echo $perproduk['id_produk']; ?>" class="btn btn-primary"> Beli </a>
                                        <a href="detail.php?id=<?php echo $perproduk["id_produk"]; ?>" class="btn btn-outline-dark"> Detail </a>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>

                </div>

                <!-- Tautan pagination -->
                <ul class="pagination justify-content-center">
                    <?php
            // Tentukan total jumlah produk
                    $totalProduk = $koneksi->query("SELECT COUNT(*) FROM produk")->fetch_row()[0];

            // Hitung total halaman
                    $totalHalaman = ceil($totalProduk / $produkPerHalaman);

            // Tampilkan tautan pagination
                    for ($i = 1; $i <= $totalHalaman; $i++) {
                        $kelasAktif = ($i == $currentPage) ? 'active' : '';
                        echo "<li class='page-item $kelasAktif'><a class='page-link' href='?page=$i'>$i</a></li>";
                    }
                    ?>
                </ul>

            </div>
        </div>
        <script src="assets/bootstrap/js/bootstrap.min.js"></script>
        <script src="assets/js/aos.min.js"></script>
        <script src="assets/js/bs-init.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.js"></script>
        <script src="assets/js/Lightbox-Gallery-No-Gutters.js"></script>
    </body>

    </html>