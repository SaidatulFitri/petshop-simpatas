<?php
session_start();
include 'include/koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title> User Login | Petshop Simpatas </title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/fonts/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/css/aos.min.css">
    <link rel="stylesheet" href="assets/css/Hero-Carousel-images.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.css">
    <link rel="stylesheet" href="assets/css/Navbar-With-Button-icons.css">
    <link rel="stylesheet" href="assets/css/Pricing-Centered-badges.css">
</head>

<body>
    <?php include 'include/navbar.php'; ?>

    <section class="text-body position-relative py-4 py-xl-5" style="margin-top: 14px;">
        <div class="container">
            <div class="row" style="margin-top: 50px;">
                <div class="col-md-5" style="margin-left: 16px;"><img src="assets/img/puss-hello.png" width="358" height="388" style="margin-left: 64px;"></div>
                <div class="col-md-5" style="padding-left: 30px;margin-left: 30px;">
                    <div class="p-5" style="margin-right: -29px;padding-left: 77px;padding-top: 23px;margin-top: -27px;padding-right: 34px;margin-left: 14px;">
                        <div class="text-center">
                            <h4 class="text-dark fw-normal mb-4">Hi, Welcome back..</h4>
                        </div>
                        <form role="form" method="post">
                            <div class="mb-3"><input class="form-control form-control-user" type="email" id="exampleInputEmail" aria-describedby="emailHelp" placeholder="Enter Email Address" name="email"></div>
                            <div class="mb-3"><input class="form-control form-control-user" type="password" id="exampleInputPassword" placeholder="Enter Password" name="password"></div>
                            <div class="mb-3">
                                <div class="custom-control custom-checkbox small">
                                    <div class="form-check"><input class="form-check-input custom-control-input" type="checkbox" id="formCheck-1"><label class="form-check-label custom-control-label" for="formCheck-1">Remember Me</label></div>
                                </div>
                            </div>

                            <button class="btn btn-primary d-block btn-user w-100" type="submit" name="login">Login</button>
                            <hr>
                        </form>

                        <p> Belum Punya Akun ? </p>
                        <div class="text-center"><a class="small" href="register.php">Create an Account!</a></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="row d-flex justify-content-center">
                <div class="col-md-9 col-lg-12 col-xl-10">
                    <div class="card shadow-lg o-hidden border-0 my-5">
                        <div class="card-body p-0">
                            <div class="row">
                                <div class="col-lg-6 d-none d-lg-flex">
                                    <div class="flex-grow-1 bg-login-image" style="background-image: url(&quot;../img/puss-hello.png&quot;);"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php

// jika ada tombol login -> tombol login ditekan
        if (isset($_POST['login'])){
            $email = $_POST["email"];
            $password = $_POST["password"];

    // lakukan query ngecek akun pada tabel pelanggan di db menggunakan prepared statement
            $ambil = $koneksi->prepare("SELECT * FROM pelanggan WHERE email_pelanggan=?");
            $ambil->bind_param("s", $email);
            $ambil->execute();
            $hasil = $ambil->get_result();

    // menghitung akun yang terambil
            $akunyangcocok = $hasil->num_rows;

    // jika ada akun yang cocok, verifikasi password
            if ($akunyangcocok == 1)
            {
                $akun = $hasil->fetch_assoc();

        // verifikasi password dengan password_verify
                if (password_verify($password, $akun['password_pelanggan']))
                {
            // Anda sukses login
            // simpan di session pelanggan
                    $_SESSION["pelanggan"] = $akun;
                    echo "<div class='alert alert-info'> Login Sukses </div>";

            // Set session keranjang, jika sudah belanja
                    if (isset($_SESSION["keranjang"]) OR !empty($_SESSION["keranjang"]))
                    {
                        echo "<script>console.log('Session keranjang telah diset');</script>";
                    }
                    // Redirect ke halaman index
            echo "<meta http-equiv='refresh' content='1;url=index.php'>";

                }
                else
                {
        // Anda gagal login
                    echo "<script>alert('Anda Gagal Login, periksa akun Anda');</script>";
                    echo "<script>location='login.php';</script>";
                } 
            }
        }
        ?>

    </section>

    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/js/aos.min.js"></script>
    <script src="assets/js/bs-init.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.js"></script>
    <script src="assets/js/Lightbox-Gallery-No-Gutters.js"></script>
</body>
</html>