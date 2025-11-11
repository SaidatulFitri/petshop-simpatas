<?php
session_start();
    //koneksi ke database
include 'include/koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=yes">
    <title> Petshop Simpatas </title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/fonts/simple-line-icons.min.css">
    <link rel="stylesheet" href="assets/css/aos.min.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/Hero-Carousel-images.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.css">
    <link rel="stylesheet" href="assets/css/Navbar-With-Button-icons.css">
    <link rel="stylesheet" href="assets/css/Pricing-Centered-badges.css">
    <link rel="stylesheet" href="assets/fonts/fontawesome-all.min.css">
<style>
    body {
    overflow-x: hidden;
}
</style>
</head>

<body>
    <?php include 'include/navbar.php'; ?>
    <div class="container-fluid">
        <div class="img-responsive" style="height: 600px; background-image: url('assets/img/cat-banner3.jpg'); background-position: center; background-size: cover; background-repeat: no-repeat; display: flex; align-items: center; justify-content: center;">
            <div class="container">
                <div class="row d-md-flex align-items-md-center h-100" style="margin-bottom: 35px; padding-bottom: 27px; padding-top: 45px; margin-top: 0px;">
                    <div class="col-md-6 text-center text-md-start d-flex d-sm-flex d-md-flex justify-content-center align-items-center justify-content-md-start align-items-md-center justify-content-xl-center" style="padding-bottom: 70px; padding-right: 0px; padding-left: 0px; padding-top: 0px; margin-right: 59px;">
                        <div style="max-width: 350px;">
                            <h1 class="display-2 text-uppercase fw-bold pt-5">Simpatas</h1>
                            <h4 class="text-uppercase fw-bold"><span style="color: rgb(255, 255, 255);">Make your Pets happy</span></h4>
                            <p class="fw-light my-3">Hello,
                                <?php
                                if (isset($_SESSION['pelanggan']) && isset($_SESSION['pelanggan']['nama_pelanggan'])) {
                                    echo "<h5> Welcome ".$_SESSION['pelanggan']['nama_pelanggan']."</h5>";
                                } else {
                                    echo "<h5>Welcome User</h5>";
                                }
                                ?>
                            Welcome to Petshop Simpatas.... melayani jasa kebutuhan hewan peliharaan Anda</p>
                            <button class="btn btn-outline-primary btn-lg" type="button">Learn More</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <h1 class="display-2 fw-semibold text-center text-primary shadow-sm py-3" style="padding-top: 0px;padding-bottom: 7px;margin-top: 15px;">SERVICES</h1>
    <div class="container-fluid py-4 py-xl-5" style="padding-top: 2px;margin-top: -55px;">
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

<!-- Start Konten Produk -->
<section class="konten">
        <?php
    // Tentukan halaman saat ini
        $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    // Jika halaman saat ini kurang dari 1, set ke 1
        $currentPage = max(1, $currentPage);
    // Jumlah produk per halaman
    $produkPerHalaman = 8; // Anda dapat menyesuaikan ini sesuai preferensi Anda
    // Hitung OFFSET untuk query SQL
    $offset = ($currentPage - 1) * $produkPerHalaman;
    // Ambil produk dengan LIMIT dan OFFSET
    $query = "SELECT * FROM produk LIMIT $produkPerHalaman OFFSET $offset";
    $ambil = $koneksi->query($query);
    ?>

    <div class="container text-center mt-4">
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

                // Tampilkan tombol previous jika tidak di halaman pertama
                echo "<li class='page-item'><a class='page-link' href='?page=" . ($currentPage - 1) . "'> Previous </a></li>";

                // Tampilkan tautan pagination
                for ($i = max(1, $currentPage - 1); $i <= min($currentPage + 1, $totalHalaman); $i++) {
                    $kelasAktif = ($i == $currentPage) ? 'active' : '';
                    echo "<li class='page-item $kelasAktif'><a class='page-link' href='?page=$i'>$i</a></li>";
                }

                // Tampilkan tombol Next jika tidak di halaman terakhir
                if ($currentPage < $totalHalaman) {
                    echo "<li class='page-item'><a class='page-link' href='?page=" . ($currentPage + 1) . "'> Next </a></li>";
                } else {
                    // Jika di halaman terakhir, tambahkan atribut disabled
                    echo "<li class='page-item disabled'><span class='page-link'> Next </span></li>";
                }
                ?>
            </ul>
        </div>
    </div>
</section>
<!-- End Konten Produk -->

    <!-- awal halaman blog -->
    <h1 class="display-2 fw-semibold text-center text-primary shadow-sm py-3">BLOGS</h1>
    <div class="container">
        <div class="row">
            <div class="col-md-5 offset-md-1 border">
                <div class="p-4">
                    <span class="badge rounded-pill bg-primary mb-2">Article</span>
                    <h5 class="fw-bold fs-5">Kenali Sifat Umum Kucing Anda</h5>
                    <img src="assets/img/oren.jpeg" class="img-fluid rounded" style="width: 80%;" alt="Kenali Sifat Umum Kucing Anda">
                    <p>Kucing pada umumnya memiliki beberapa sifat dan tingkah yang sama, loh. Hal ini didasari oleh naluri alaminya sebagai seekor kucing. Dilansir dari Pets.thenest.com, berikut beberapa sifat dan karakter umum kucing yang perlu Anda ketahui....</p>
                    <div class="d-flex">
                        <img src="assets/img/ava1.jpg" class="rounded-circle flex-shrink-0 me-3 fit-cover" width="50" height="50" alt="Admin Petshop">
                        <div>
                            <p class="fw-bold mb-0">Admin Petshop </p>
                            <p class="text-muted mb-0">edit Rabu, 12 Juni 2023</p>
                        </div>
                    </div>
                    <a class="btn btn-outline-primary btn-lg d-block w-100 my-3 mx-auto" role="button" href="blog1.php">Read More </a>
                </div>
            </div>

            <div class="col-md-5 border">
                <div class="p-4">
                    <span class="badge rounded-pill bg-primary mb-2">Article</span>
                    <h5 class="fw-bold fs-5">Apa Itu Rabies dan Cara Pencegahan</h5>
                    <img src="assets/img/rabies-anjing.jpg" class="img-fluid rounded" style="width: 70%;" alt="Apa Itu Rabies dan Cara Pencegahan">
                    <p>Indonesia sempat digemparkan dengan berita kematian seorang anak berusia 4 tahun karena tertular penyakit rabies di Nusa Tenggara Timur. Anak ini meninggal pada hari Senin, 8 Mei 2023, setelah digigit anjing pada tanggal 24 April 2023 lalu di area wajah. Bagaimana kisah lengkapnya?</p>
                    <div class="d-flex">
                        <img src="assets/img/ava1.jpg" class="rounded-circle flex-shrink-0 me-3 fit-cover" width="50" height="50" alt="Admin Petshop">
                        <div>
                            <p class="fw-bold mb-0">Admin Petshop </p>
                            <p class="text-muted mb-0">edit Minggu, 09 Juni 2023</p>
                        </div>
                    </div>
                    <a class="btn btn-outline-primary btn-lg d-block w-100 my-3 mx-auto" role="button" href="blog2.php">Read More </a>
                </div>
            </div>
        </div>
    </div>
    <!-- akhir halaman blog -->  

    <!-- halaman about us -->
    <section class="position-relative py-5">
        <div class="d-md-none">
            <iframe allowfullscreen="" frameborder="0" src="https://cdn.bootstrapstudio.io/placeholders/map.html" width="100%" height="100%"></iframe>
        </div>
        <div class="d-none d-md-block position-absolute top-0 start-0 w-100 h-100">
            <h3 class="display-3 fw-semibold text-center text-primary shadow-sm py-3" style="margin-right: -24px;padding-left: 0px;margin-left: -13px;margin-top: 41px;">ABOUT US</h3>
        </div>
        <div class="position-relative mx-2 my-5 m-md-5"></div>
    </section>

    <section class="position-relative py-4 py-xl-5">
        <div class="container">
            <div class="row ms-2">
                <div class="col-md-6 mb-4 mb-md-0">
                    <h2 class="fw-semibold fs-1">About Us</h2>
                    <p class="lead fs-6 mb-0"><span style="color: rgb(0, 0, 0);"> Petshop Simpatas merupakan store yang berlokasi di Jalan Simpang Piranha Atas dan telah berdiri sejak tahun 2023. </p>
                        <p class="lead fs-6 mt-3"><span style="color: rgb(0, 0, 0);"> Diharapkan dengan adanya petshop ini menjadi tempat yang dapat menyediakan jasa maupun kebutuhan hewan peliharaan Anda. </p>
                        </div>
                        <div class="col-md-6">
                            <h2 class="fw-semibold fs-1">Our Team</h2>
                            <p class="lead fs-6 mb-0"><span style="color: rgb(0, 0, 0);">Dapatkan layanan kami pet feeding, pet boarding, for your information serta delivery order produk </p>
                            <img src="assets/img/wabyme.jpeg" width="150" alt="">
                            </div>
                        </div>
                        <div class="row justify-content-end mt-4 ms-2">
                            <div class="col-md-6">
                                <h2 class="fw-semibold fs-1">Follow Us</h2>
                                <ul class="social-icons lead fs-6 mb-0">
                                    <li>Instagram<a href="#" target="_blank"><i class="fas fa-instagram"></i></a></li>
                                    <li> Whatsapp <a href="#" target="_blank"><i class="fas fa-whatsapp"></i></a></li>
                                </ul>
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

