<?php
    session_start();
    //koneksi ke database
    include 'include/koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title> Blog | Petshop Simpatas </title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/aos.min.css">
    <link rel="stylesheet" href="assets/css/Hero-Carousel-images.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.css">
    <link rel="stylesheet" href="assets/fonts/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/css/Navbar-With-Button-icons.css">
    <link rel="stylesheet" href="assets/css/Pricing-Centered-badges.css">
</head>

<body>
<?php include 'include/navbar.php'; ?>
    <div class="container">
        <div class="row" style="margin-top: 74px;">
            <div class="col-md-2 mt-4">
                <ul class="list-group">
                    <li class="list-group-item"><span class="fs-6 fw-bold text-center text-primary">Categories</span></li>
                    <li class="list-group-item"><span> Education</span></li>
                    <li class="list-group-item"><span> Pet Care </span></li>
                </ul>
            </div>
            <div class="col-md-5 mb-4 border">
                <div class="p-4"><span class="badge rounded-pill bg-primary mb-2">Article</span>
                    <h5 class="fw-bold fs-5"> Kenali Sifat Umum Kucing Anda</h5>
                    <img src="assets/img/oren.jpeg" style="width: 100%;" class="rounded">
                    <p> Kucing pada umumnya memiliki beberapa sifat dan tingkah yang sama, loh. Hal ini didasari oleh naluri alaminya sebagai seekor kucing. Dilansir dari Pets.thenest.com, berikut beberapa sifat dan karakter umum kucing yang perlu Anda ketahui....</p>
                    <div class="d-flex"><img src="assets/img/ava1.jpg" class="rounded-circle flex-shrink-0 me-3 fit-cover" width="50" height="50" src="https://cdn.bootstrapstudio.io/placeholders/1400x800.png">
                        <div>
                            <p class="fw-bold mb-0">Admin Petshop </p>
                            <p class="text-muted mb-0">edit Rabu, 12 Juni 2023</p>
                        </div>
                    </div>
                    <a class="btn btn-outline-primary btn-lg d-block w-50 my-3 mx-auto" role="button" href="blog1.php">Read More </a>
                </div>
            </div>
            <div class="col mb-4 border">
                <div class="p-4"><span class="badge rounded-pill bg-primary mb-2">Article</span>
                    <h5 class="fw-bold fs-5"> Apa Itu Rabies dan Cara Pencegahan </h5>
                    <img src="assets/img/rabies-anjing.jpg" style="width: 100%;" class="rounded">
                    <p>Indonesia sempat digemparkan dengan berita kematian seorang anak berusia 4 tahun karena tertular penyakit rabies di Nusa Tenggara Timur. Anak ini meninggal pada hari Senin, 8 Mei 2023, setelah digigit anjing pada tanggal 24 April 2023 lalu di area wajah. Bagaimana kisa lengkapnya ? </p>
                    <div class="d-flex"><img src="assets/img/ava1.jpg" class="rounded-circle flex-shrink-0 me-3 fit-cover" width="50" height="50" src="https://cdn.bootstrapstudio.io/placeholders/1400x800.png">
                        <div>
                            <p class="fw-bold mb-0">Admin Petshop </p>
                            <p class="text-muted mb-0">edit Minggu, 09 Juni 2023</p>
                        </div>
                    </div>
                    <a class="btn btn-outline-primary btn-lg d-block w-50 my-3 mx-auto" role="button" href="blog2.php">Read More </a>
                </div>
            </div>
        </div>
    </div>


    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/js/aos.min.js"></script>
    <script src="assets/js/bs-init.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.js"></script>
    <script src="assets/js/Lightbox-Gallery-No-Gutters.js"></script>
</body>

</html>