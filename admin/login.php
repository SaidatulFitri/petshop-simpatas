<?php
session_start();
    //koneksi ke database
include '../include/koneksi.php';

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title> Admin Login | Petshop Simpatas </title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/fonts/fontawesome-all.min.css">
    <link rel="stylesheet" href="../assets/css/aos.min.css">
    <link rel="stylesheet" href="../assets/css/Hero-Carousel-images.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.css">
    <link rel="stylesheet" href="../assets/css/Navbar-With-Button-icons.css">
    <link rel="stylesheet" href="../assets/css/Pricing-Centered-badges.css">
</head>

<body>
    <!-- navbar admin section -->
    <nav class="navbar navbar-light navbar-expand-lg fixed-top text-dark bg-white shadow py-3">
      <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="#">
          <span class="bs-icon-sm bs-icon-rounded bs-icon-primary d-flex justify-content-center align-items-center me-2 bs-icon" style="background: rgb(255,255,255);">

          </span>
          <span style="transform: translate(0px);"> <i class="fas fa-store me-3"></i><strong>Petshop</strong></span>
      </a>
      <button class="navbar-toggler me-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarCollapse">
          <ul class="navbar-nav ms-auto me-3">
            <li class="nav-item ms-3"><a class="nav-link active" data-aos="zoom-in" href="index.php"><strong>Home</strong></a></li>
            <li class="nav-item ms-3"><a class="nav-link active" data-aos="zoom-in" href="../service.php" target="_parent"><strong>Services</strong></a></li>
            <li class="nav-item ms-3"><a class="nav-link active" data-aos="zoom-in" href="../product.php"><strong>Product</strong></a></li>
            <li class="nav-item ms-3"><a class="nav-link active" data-aos="zoom-in" href="../blog.php"><strong>Blog</strong></a></li>
            <li class="nav-item ms-3"><a class="nav-link active" data-aos="zoom-in" href="../about.php"><strong>About</strong></a></li>
        </div>
    </div>
</nav>

<div class="container py-5 my-5">
    <div class="row justify-content-center">
        <div class="col-md-5 col-sm-11 text-center">
            <img src="../assets/img/puss-hello.png" class="img-fluid">
        </div>
        <div class="col-md-5 col-sm-10">
            <div class="text-center">
                <h4 class="text-dark mb-4">Welcome Back, Admin!</h4>
            </div>
            <form role="form" method="post">
                <div class="mx-3 mb-3"><input class="form-control form-control-user" type="email" id="exampleInputEmail" aria-describedby="emailHelp" placeholder="Enter Email Address" name="user"></div>
                <div class="mx-3 mb-3"><input class="form-control form-control-user" type="password" id="exampleInputPassword" placeholder="Enter Password" name="pass"></div>
                <button class="btn btn-primary d-block btn-user w-40 mx-3 mb-3" type="submit" name="login">Login</button>
                <hr>
            </form>

            <?php
            if(isset($_POST['login']))
            {
                $ambil = $koneksi->query("SELECT * FROM admin WHERE username='$_POST[user]' AND password='$_POST[pass]'");
                $yangcocok = $ambil->num_rows;
                if ($yangcocok==1)
                {
                    $_SESSION['admin']=$ambil->fetch_assoc();
                    echo "<div class='alert alert-info mx-3'> Login Sukses </div>";
                    echo "<meta http-equiv='refresh' content='1;url=index.php'>";
                }
                else
                {
                    echo "<div class='alert alert-danger mx-3'> Login Gagal </div>";
                    echo "<meta http-equiv='refresh' content='1;url=login.php'>";
                }
            }

            ?>
        </div>
    </div>
</div>

<script src="../assets/bootstrap/js/bootstrap.min.js"></script>
<script src="../assets/js/aos.min.js"></script>
<script src="../assets/js/bs-init.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.js"></script>
<script src="../assets/js/Lightbox-Gallery-No-Gutters.js"></script>
</body>

</html>