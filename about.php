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
    <title> About | Petshop Simpatas </title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/aos.min.css">
    <link rel="stylesheet" href="assets/css/Hero-Carousel-images.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.css">
    <link rel="stylesheet" href="assets/css/Navbar-With-Button-icons.css">
    <link rel="stylesheet" href="assets/css/Pricing-Centered-badges.css">
    <link rel="stylesheet" href="assets/fonts/fontawesome-all.min.css">
</head>

<body>
<?php include 'include/navbar.php'; ?>
    <h3 class="display-3 fw-semibold text-center text-primary py-3" style="margin-right: -24px;padding-left: 0px;margin-left: -13px;padding-top: 16px;margin-top: 80px;">ABOUT US</h3>
    <hr>

  <div class="container">
    <div class="row">
      <div class="col-md-6">
        <h2 class="fw-semibold fs-1">About Us</h2>
        <p class="lead fs-5 mb-0"><span style="color: rgb(0, 0, 0);"> Petshop Simpatas merupakan store yang berlokasi di Jalan Simpang Piranha Atas dan telah berdiri sejak tahun 2023. </p>
        <p class="lead fs-5 mt-3"><span style="color: rgb(0, 0, 0);"> Diharapkan dengan adanya petshop ini menjadi tempat yang dapat menyediakan jasa maupun kebutuhan hewan peliharaan Anda. </p>
      </div>
      <div class="col-md-6">
        <h2 class="fw-semibold fs-1">Our Team</h2>
        <p class="lead fs-5 mb-0"><span style="color: rgb(0, 0, 0);">Dapatkan layanan kami pet feeding, pet boarding, for your information serta delivery order produk </p>
          <img src="assets/img/wabyme.jpeg" width="150" alt="">
      </div>
    </div>
    <div class="row justify-content-end pb-5">
      <div class="col-md-6">
        <h2 class="fw-semibold fs-1">Follow Us</h2>
        <ul class="social-icons lsead fs-5 mb-0">
          <li><i class="fab fa-instagram me-2"></i>Instagram<a href="#" target="_blank"></a></li>
          <li><i class="fab fa-whatsapp me-2"></i>Whatsapp <a href="#" target="_blank"></a></li>
        </ul>
      </div>
    </div>
  </div>

    <footer class="py-3 bg-light mt-auto">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between small">
                <div class="text-muted">Copyright &copy; Petshop Simpatas 2023</div>
                <div>
                    <a href="#">Privacy Policy</a>
                    &middot;
                    <a href="#">Terms &amp; Conditions</a>
                    &middot;
                    <a href="admin/login.php" class="me-3"> Admin Petshop </a>
                </div>
            </div>
        </div>
    </footer>

<?php include 'include/footer.php'; ?>

    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/js/aos.min.js"></script>
    <script src="assets/js/bs-init.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.js"></script>
    <script src="assets/js/Lightbox-Gallery-No-Gutters.js"></script>
</body>

</html>