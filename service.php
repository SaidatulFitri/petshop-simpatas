<?php
session_start();
    //koneksi ke database
include 'include/koneksi.php';

?>
<!DOCTYPE html>
<html class="text-center" lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Services | Petshop Simpatas </title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/fonts/simple-line-icons.min.css">
    <link rel="stylesheet" href="assets/css/aos.min.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/Hero-Carousel-images.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.css">
    <link rel="stylesheet" href="assets/fonts/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/css/Navbar-With-Button-icons.css">
    <link rel="stylesheet" href="assets/css/Pricing-Centered-badges.css">
<style>
    body {
        overflow-x: hidden; /* Menghilangkan scroll horizontal */
    }
    .container-fluid {
        overflow-x: hidden; /* Menghilangkan scroll horizontal pada container fluid */
    }
</style>
</head>

<body>
    <?php include 'include/navbar.php'; ?>

    <h1 class="display-2 fw-semibold text-center text-primary shadow-sm py-3" style="padding-top: 10px;padding-bottom: 24px;margin-top: 50px;">SERVICES</h1>
    <div class="container-fluid py-4 py-xl-5" style="padding-top: 2px;margin-top: -40px;">
        <section class="text-center bg-light features-icons">
            <div class="container py-3">
                <div class="row justify-content-center mx-auto">
                    <div class="col-lg-4" data-bss-hover-animate="pulse">
                        <div class="mx-auto features-icons-item mb-5 mb-lg-0 mb-lg-3">
                            <img src="assets/img/pet-feeding.jpg" class="rounded-circle img-fluid" alt="Pet Feeding">
                            <h3 class="fw-lighter"><strong><span style="color: rgba(var(--bs-primary-rgb),var(--bs-text-opacity));">Pet Feeding</span></strong><br></h3>
                            <p class="lead fs-5 mb-0"><span style="color: rgb(0, 0, 0);">Menyediakan makanan hewan peliharaan dengan kualitas dan harga yang terjangkau</span><br></p>
                        </div>
                    </div>
                    <div class="col-lg-4" data-bss-hover-animate="pulse">
                        <div class="mx-auto features-icons-item mb-5 mb-lg-0 mb-lg-3">
                            <img src="assets/img/delivery1.jpg" class="rounded-circle img-fluid" alt="Delivery Order">
                            <h3><span style="color: rgba(var(--bs-primary-rgb),var(--bs-text-opacity));">Delivery Order</span><br></h3>
                            <p class="lead fs-5 mb-0"><span style="color: rgb(0, 0, 0);">Pesan antar produk yang telah dibeli produk akan sampai sesuai alamat, COD area Malang</span><br></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="text-center bg-light justify-content-center align-content-center features-icons">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-4" data-bss-hover-animate="pulse">
                        <div class="mx-auto features-icons-item mb-5 mb-lg-0 mb-lg-3">
                            <img src="assets/img/information.jpg" class="rounded-circle img-fluid" alt="For Your Information">
                            <h3 class="fw-lighter"><strong><span style="color: rgba(var(--bs-primary-rgb),var(--bs-text-opacity));">For Your Information</span></strong><br></h3>
                            <p class="lead fs-5 mb-0"><span style="color: rgb(0, 0, 0);">Informasi pengetahuan terkait hewan peliharaan, cara merawat, cerita cerita hewan peliharaan pet lovers, dll</span><br></p>
                        </div>
                    </div>
                    <div class="col-lg-4" data-bss-hover-animate="pulse">
                        <div class="mx-auto features-icons-item mb-5 mb-lg-0 mb-lg-3">
                            <img src="assets/img/boarding.jpg" class="rounded-circle img-fluid" alt="Pet Boarding">
                            <h3>Pet Boarding</h3>
                            <p class="lead fs-5 mb-0"><span style="color: rgb(0, 0, 0);">Menjamin penjagaan dan perawatan hewan peliharaan Anda dengan baik</span><br></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>


    <!-- services pet boarding -->
    <div class="container-fluid text-center py-3 py-xl-3">
        <div class="row mb-5">
            <div class="col-md-8 col-xl-6 text-center mx-auto">
                <h1 class="fs-1 py-2 fw-semibold text-primary text-decoration-underline">PRICING PLAN</h1>
                <p class="fs-5 w-lg-50 fw-bold text-danger">PET BOARDING KUCING </p>
            </div>
        </div>
        <style>
            .card-body {
                min-height: 200px; /* Sesuaikan tinggi yang Anda inginkan di sini */
            }
        </style>
        <div class="row gy-4 gy-xl-0 row-cols-1 row-cols-md-2 row-cols-xl-3 d-flex align-items-center gutter-y" style="padding-left: 66px; padding-right: 0px; margin-right: 35px; padding-bottom: 40px;">
            <?php
            $ambil = $koneksi->query("SELECT * FROM boarding");
            while ($perboarding = $ambil->fetch_assoc()) {
                ?>
                <div class="col">
                    <div class="card mb-3" data-bss-hover-animate="pulse">
                        <div class="card-header fs-3 fw-bold text-uppercase text-success">
                            <?php echo $perboarding['jenis_boarding']; ?>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fs-4">Rp <?php echo number_format($perboarding['harga_boarding']); ?></h5>
                            <p class="card-text fs-5"><?php echo $perboarding['deskripsi']; ?></p>
                            <a class="btn btn-primary btn-lg d-block w-70" role="button" href="boarding.php?id=<?php echo $perboarding['id_boarding']; ?>">Book Now</a>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>    
    </div>


    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/js/aos.min.js"></script>
    <script src="assets/js/bs-init.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.js"></script>
    <script src="assets/js/Lightbox-Gallery-No-Gutters.js"></script>
</body>

</html>