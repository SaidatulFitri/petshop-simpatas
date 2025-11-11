<h2> Admin Settings </h2>
<hr>
<?php
session_start();
include '../include/koneksi.php';

// jika tidak ada session admin (belum login)
if (!isset($_SESSION["admin"]) OR empty($_SESSION["admin"]))
{
    echo "<script>alert('Silahkan Login Terlebih Dahulu');</script>";
    echo "<script>location='login.php';</script>";
    exit();
}

// Ambil ID admin dari session yang sudah login
$id_admin = $_SESSION["admin"]["id_admin"];

$ambil = $koneksi->query("SELECT * FROM admin WHERE id_admin='$id_admin'");
$pecah = $ambil->fetch_assoc();
?>

<div class="container">
    <div class="row">
        <div class="col-md-3">
            <img src="../assets/img/ava1.jpg" alt="" width="180" class="rounded-circle">
        </div>
        <div class="col-md-8 col-sm-10">
            <form method="post">     
                <div class="form-group">
                    <label> Username </label>
                    <input type="text" name="username" class="form-control" value="<?php echo $pecah['username']; ?>">
                </div>
                <div class="form-group">
                    <label> Password </label>
                    <input type="text" name="password" class="form-control" value="<?php echo $pecah['password']; ?>">
                </div>
                <div class="form-group">
                    <label> Nama Lengkap </label>
                    <input type="text" name="nama_lengkap" class="form-control" value="<?php echo $pecah['nama_lengkap']; ?>">
                </div> 
                <button class="btn btn-primary mt-3" name="ubah"> Ubah </button>
            </form>
        </div>
    </div>
</div>

<?php
// Jika tombol "Ubah" ditekan
if(isset($_POST['ubah'])) {
    // Mendapatkan nilai input dari form
    $username = $_POST['username'];
    $password = $_POST['password'];
    $nama_lengkap = $_POST['nama_lengkap'];

    // Query update data admin
    $koneksi->query("UPDATE admin SET 
                     username = '$username',
                     password = '$password',
                     nama_lengkap = '$nama_lengkap'
                     WHERE id_admin = '$id_admin'");

    // Cek apakah query berhasil dijalankan
    if ($koneksi->affected_rows > 0) {
        echo "<script>alert('Data Admin Telah Diubah');</script>";
        echo "<script>location='index.php?halaman=profile';</script>";
    } else {
        echo "<script>alert('Gagal Mengubah Data Admin');</script>";
    }
}
?>





