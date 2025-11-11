<?php
session_start();
include 'include/koneksi.php';

// jika tidak ada session pelanggan (belum login)
if (!isset($_SESSION["pelanggan"]) OR empty($_SESSION["pelanggan"]))
{
    echo "<script>alert('Silahkan Login Terlebih Dahulu');</script>";
    echo "<script>location='login.php';</script>";
    exit();
}

// Ambil ID pelanggan dari session yang sudah login
$id_pelanggan = $_SESSION["pelanggan"]["id_pelanggan"];

// Selanjutnya, Anda bisa mengambil data pelanggan berdasarkan $id_pelanggan
$ambil = $koneksi->query("SELECT * FROM pelanggan WHERE id_pelanggan='$id_pelanggan'");
$pecah = $ambil->fetch_assoc();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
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
</head>
<body>

    <?php include 'include/navbar.php'; ?>

    <div class="container mt-5 pt-5">
        <h2 class="text-center">Settings User</h2>
        <div class="row justify-content-center align-items-center ms-3 me-3">
            <div class="col-md-7 col-sm-12 ms-3 me-3">
                <!-- Bagian form untuk mengubah data pelanggan -->
                <form method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Nama Pelanggan</label>
                        <input type="text" name="nama" class="form-control" value="<?php echo $pecah['nama_pelanggan']; ?>">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo $pecah['email_pelanggan']; ?>">
                    </div>
                    <!-- Tidak menampilkan password saat mengubah data -->
                    <div class="form-group">
                        <label>Password Baru</label>
                        <input type="password" name="new_password" class="form-control" placeholder="Masukkan password baru">
                    </div>
                    <div class="form-group">
                        <label>Telepon Pelanggan</label>
                        <input type="number" name="telepon" class="form-control" value="<?php echo $pecah['telepon_pelanggan']; ?>">
                    </div>
                    <div class="form-group">
                        <label>Alamat Pelanggan</label>
                        <textarea class="form-control" name="alamat" rows="3"><?php echo $pecah['alamat_pelanggan']; ?></textarea>
                    </div>
                    <button class="btn btn-primary mt-3 mb-5" name="ubah">Ubah</button>
                </form>

                <!-- Bagian script untuk menyimpan perubahan data -->
                <?php
                if (isset($_POST['ubah'])) {
    // Mendapatkan nilai input dari form
                    $nama = $_POST['nama'];
                    $email = $_POST['email'];
                    $telepon = $_POST['telepon'];
                    $alamat = $_POST['alamat'];

    // Validasi password baru
                    $new_password = $_POST['new_password'];
                    if (!empty($new_password)) {
        // Hash password baru sebelum menyimpan ke database
                        $password = password_hash($new_password, PASSWORD_DEFAULT);
                    } else {
        // Jika password tidak diubah, gunakan password lama yang sudah di-hash
                        $password = $pecah['password_pelanggan'];
                    }

    // Kode untuk melakukan update data ke database sesuai dengan nilai yang diubah
                    $koneksi->query("UPDATE pelanggan SET nama_pelanggan='$nama', email_pelanggan='$email', password_pelanggan='$password', telepon_pelanggan='$telepon', alamat_pelanggan='$alamat' WHERE id_pelanggan='$id_pelanggan'");
                    echo "<script>alert('Data User Telah Diubah');</script>";
                    echo "<script>location='settings.php';</script>";
                }
                ?>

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


