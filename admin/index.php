<?php
session_start();
    //koneksi ke database
include '../include/koneksi.php';

if(!isset($_SESSION['admin']))
{
    echo "<script>alert('Anda Harus Login');</script>";
    echo "<script>location='login.php';</script>";
    header('location:login.php');
    exit();
}
?>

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
    


    <style>
        body {
            overflow-x: hidden;
            max-width: 100%;
        }

/* Atau untuk elemen-elemen spesifik */
.container {
    max-width: 100%;
    overflow-x: hidden;
}

</style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-4 col-sm-12 col-lg-2 text-bg-light sticky-top">
                <nav class="navbar navbar-light navbar-expand-lg shadow py-3">
                    <div class="container-fluid">
                        <a class="navbar-brand d-flex align-items-center" href="index.php">
                            <h5>
                                <i class="fas fa-store ms-3"></i>
                                Pet Simpatas
                            </h5>
                        </a>
                        <button class="navbar-toggler me-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                    </div>
                </nav>

                <div class="navbar-collapse sticky-top" id="navbarCollapse">
                    <ul class="navbar-nav flex-column ms-3">
                        <li class="nav-item"><a href="index.php" class="nav-link active"><i class="fas fa-home"></i> Home </a></li>
                        <li class="nav-item nav-item-hover"><a href="index.php?halaman=kategori" class="nav-link active"><i class="fas fa-clipboard-list me-2"></i> Kategori Produk </a></li>
                        <li class="nav-item"><span></span><a href="index.php?halaman=produk" class="nav-link active"><i class="fas fa-cube"></i> Produk </a></li>
                        <li class="nav-item"><span></span><a href="index.php?halaman=pembelian" class="nav-link active"><i class="fas fa-shopping-bag"></i> Pembelian </a></li>
                        <li class="nav-item"><span></span><a href="index.php?halaman=laporan_pembelian" class="nav-link active"><i class="fas fa-file"></i> Laporan Pembelian </a></li>
                        <li class="nav-item"><span></span><a href="index.php?halaman=boarding" class="nav-link active"><i class="fas fa-clipboard-list"></i> Paket Boarding </a></li>
                        <li class="nav-item"><span></span><a href="index.php?halaman=pelayanan" class="nav-link active"><i class="fas fa-cat"></i> Pelayanan </a></li>
                        <li class="nav-item"><span></span><a href="index.php?halaman=pengembalian" class="nav-link active"><i class="fas fa-paw"></i> Pengembalian </a></li>
                        <li class="nav-item"><span></span><a href="index.php?halaman=laporan_boarding" class="nav-link active"><i class="fas fa-file"></i> Laporan Boarding </a></li>
                        <li class="nav-item"><span></span><a href="index.php?halaman=pelanggan" class="nav-link active"><i class="fas fa-user-friends"></i> Pelanggan </a></li>
                        <li class="nav-item"><span></span><a href="index.php?halaman=profile" class="nav-link active"><i class="fas fa-cogs"></i> Settings </a></li>
                        <li class="nav-item"><span></span><a href="index.php?halaman=logout" class="nav-link active"><i class="fas fa-sign-out-alt"></i> Logout </a></li>
                    </ul>
                </div>
            </div>

            <div class="col-md-8 col-lg-10 content">
                <nav class="navbar navbar-light navbar-expand bg-white shadow mb-3 topbar static-top">
                    <div class="container-fluid">
                        <ul class="navbar-nav flex-nowrap ms-auto">
                            <li class="nav-item dropdown d-sm-none no-arrow"><a class="dropdown-toggle nav-link" aria-expanded="false" data-bs-toggle="dropdown" href="index.php"><i class="fas fa-search"></i></a>
                            </li>

                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" data-bs-display="static" aria-haspopup="true" aria-expanded="false">
                                    <span class="d-none d-lg-inline me-2 text-gray-250 small"><?php echo $_SESSION['admin']['nama_lengkap']; ?></span><img class="border rounded-circle img-profile" src="../assets/img/ava1.jpg" width="20%">
                                </a>
                                <div class="dropdown-menu shadow dropdown-menu-end animated--grow-in" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="index.php?halaman=profile"><i class="fas fa-user fa-sm fa-fw me-2 text-gray-400"></i>&nbsp;Profile</a>
                                    <a class="dropdown-item" href="index.php?halaman=profile"><i class="fas fa-cogs fa-sm fa-fw me-2 text-gray-400"></i>&nbsp;Settings</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="index.php?halaman=logout"><i class="fas fa-sign-out-alt fa-sm fa-fw me-2 text-gray-400"></i>&nbsp;Logout</a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
                <div id="content">
                    <div class="container-fluid">
                        <?php
                        if(isset($_GET['halaman']))
                        {
                            if ($_GET['halaman']=="produk")
                            {
                                include 'produk.php';
                            }
                            elseif ($_GET['halaman']=="pembelian")
                            {
                                include 'pembelian.php';
                            }
                            elseif ($_GET['halaman']=="pelanggan")
                            {
                                include 'pelanggan.php';
                            }
                            elseif ($_GET['halaman']=="detail")
                            {
                                include 'detail.php';
                            }
                            elseif ($_GET['halaman']=="tambahproduk")
                            {
                                include 'tambahproduk.php';
                            }
                            elseif ($_GET['halaman']=="hapusproduk")
                            {
                                include 'hapusproduk.php';
                            }
                            elseif ($_GET['halaman']=="ubahproduk")
                            {
                                include 'ubahproduk.php';
                            }
                            elseif ($_GET['halaman']=="tambahpelanggan")
                            {
                                include 'tambahpelanggan.php';
                            }
                            elseif ($_GET['halaman']=="hapuspelanggan")
                            {
                                include 'hapuspelanggan.php';
                            }
                            elseif ($_GET['halaman']=="ubahpelanggan")
                            {
                                include 'ubahpelanggan.php';
                            }
                            elseif ($_GET['halaman']=="boarding") {
                                include 'boarding.php';
                            }
                            elseif ($_GET['halaman']=="tambahboarding"){
                                include 'tambahboarding.php';
                            }
                            elseif ($_GET['halaman']=="ubahboarding") {
                                include 'ubahboarding.php';
                            }
                            elseif ($_GET['halaman']=="hapusboarding") {
                                include 'hapusboarding.php';
                            }
                            elseif ($_GET['halaman']=="pelayanan") {
                                include 'pelayanan.php';
                            }
                            elseif ($_GET['halaman']=="detailboarding") {
                                include 'detailboarding.php';
                            }
                            elseif ($_GET['halaman']=="tambahlayanan") {
                                include 'tambahlayanan.php';
                            }
                            elseif ($_GET['halaman']=="ubahlayanan"){
                                include 'ubahlayanan.php';
                            }
                            elseif ($_GET['halaman']=="hapuslayanan") {
                                include 'hapuslayanan.php';
                            }
                            elseif ($_GET['halaman']=="pembayaranboarding")
                            {
                                include 'pembayaranboarding.php';
                                // halaman pembayaran boarding
                            }
                            elseif ($_GET['halaman']=="laporan_boarding")
                            {
                                include 'laporan_boarding.php';
                            }
                            elseif ($_GET['halaman']=="pembayaran")
                            {
                                include 'pembayaran.php';
                                // halaman pembayaran produk
                            }
                            elseif ($_GET['halaman']=="laporan_pembelian")
                            {
                                include 'laporan_pembelian.php';
                            }
                            elseif ($_GET['halaman']=="kategori")
                            {
                                include 'kategori.php';
                            }
                            elseif ($_GET['halaman']=="tambahkategori")
                            {
                                include 'tambahkategori.php';
                            }
                            elseif ($_GET['halaman']=="ubahkategori")
                            {
                                include 'ubahkategori.php';
                            }
                            elseif ($_GET['halaman']=="hapuskategori")
                            {
                                include 'hapuskategori.php';
                            }
                            elseif ($_GET['halaman']=="detailproduk")
                            {
                                include 'detailproduk.php';
                            }
                            elseif ($_GET['halaman']=="hapusfotoproduk") {
                                include 'hapusfotoproduk.php';
                            }
                            elseif ($_GET['halaman']=="pengembalian") {
                                include 'pengembalian.php';
                            }
                            elseif ($_GET['halaman']=="tambahpengembalian") {
                                include 'tambahpengembalian.php';
                            }
                            elseif ($_GET['halaman']=="hapuspengembalian") {
                                include 'hapuspengembalian.php';
                            }
                            elseif ($_GET['halaman']=="profile") {
                                include 'profile.php';
                            }
                            elseif ($_GET['halaman']=="search") {
                                include 'search.php';
                            }
                            elseif ($_GET['halaman']=="logout")
                            {
                                include 'logout.php';
                            }

                        }
                        else
                        {
                            include 'home.php';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- custom js -->
    <script defer src="../assets/js/script.js"></script>
    <script src="../assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="../assets/js/aos.min.js"></script>
    <!-- <script src="../assets/js/bs-init.js"></script> -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.js"></script>
    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- <script src="../assets/js/Lightbox-Gallery-No-Gutters.js"></script> -->


</body>
</html>