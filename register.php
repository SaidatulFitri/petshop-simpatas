<?php include 'include/koneksi.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title> Register | Petshop Simpatas </title>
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

    <div class="container py-5 my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <h3 class="card-header text-center">Register Pelanggan</h3>
                    <div class="card-body">
                        <form method="post" onsubmit="return validateForm()">
                            <div class="mb-3 row">
                                <label class="col-sm-2 col-form-label">Nama</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="nama" required>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-2 col-form-label">Email</label>
                                <div class="col-sm-10">
                                    <input type="email" class="form-control" name="email" required>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-2 col-form-label">Password</label>
                                <div class="col-sm-10">
                                    <input type="password" class="form-control" name="password" id="password" required>
                                    <span id="passwordError" class="text-danger"></span>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-2 col-form-label">Alamat</label>
                                <div class="col-sm-10">
                                    <textarea class="form-control" rows="3" name="alamat" required></textarea>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-2 col-form-label">Telp/HP</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="telepon" required>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <div class="col-sm-10">
                                    <button class="btn btn-primary" name="daftar">Register</button>
                                </div>
                            </div>
                        </form>

                        <script>
                            function validateForm() {
                                // Ambil nilai password
                                var password = document.getElementById('password').value;

                                // Validasi panjang password
                                if (password.length < 5 || password.length > 16) {
                                    document.getElementById('passwordError').innerHTML = 'Password harus 5 sampai 16 karakter';
                                    return false; // Form tidak akan dikirim
                                }

                                // Form akan dikirim jika validasi berhasil
                                return true;
                            }
                        </script>

                        <?php
                        // jika ada tombol daftar (tombol daftar ditekan)
                        if (isset($_POST["daftar"])) {
                            // Mengambil isian nama, email, password, alamat, telepon
                            $nama = $_POST["nama"];
                            $email = $_POST["email"];
                            $password = $_POST["password"];
                            $alamat = $_POST["alamat"];
                            $telepon = $_POST["telepon"];

                            // validari panjang password
                            if (strlen($password) < 5 || strlen($password) > 16) {
                                echo "<script>alert('Password harus 5 sampai 16 karakter');</script>";
                                echo "<script>location='register.php';</script>";
                            } else {
                                $ambil = $koneksi->query("SELECT * FROM pelanggan WHERE email_pelanggan='$email'");
                                $yangcocok = $ambil->num_rows;

                                if ($yangcocok == 1) {
                                    echo "<script>alert('Pendaftaran gagal, email sudah digunakan');</script>";
                                    echo "<script>location='register.php';</script>";
                                } else {
            // Hash password sebelum disimpan
                                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Simpan ke database menggunakan hashed password
                                    $koneksi->query("INSERT INTO pelanggan(email_pelanggan,password_pelanggan,nama_pelanggan,telepon_pelanggan,alamat_pelanggan) VALUES('$email','$hashedPassword','$nama','$telepon','$alamat') ");

                                    echo "<script>alert('Pendaftaran Berhasil, Silahkan Login');</script>";
                                    echo "<script>location='login.php';</script>";
                                }
                            }
                        }
                        ?>
                    </div>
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
