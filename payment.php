<?php
session_start();
include 'include/koneksi.php';

// jika tidak ada session pelanggan (blm login)
if (!isset($_SESSION["pelanggan"]) OR empty($_SESSION["pelanggan"]))
{
    echo "<script>alert('Silahkan Login Terlebih Dahulu');</script>";
    echo "<script>location='login.php';</script>";
    exit();
}

// mendapatkan id_pembelian dari URL
    $idpem = $_GET["id"];
    $ambil = $koneksi->query("SELECT * FROM pembelian WHERE id_pembelian='$idpem'");
    $detpem = $ambil->fetch_assoc();

// mendapatkan id_pelanggan yang beli
    $id_pelanggan_beli = $detpem["id_pelanggan"];
// mendapatkan id_pelanggan yang login
    $id_pelanggan_login = $_SESSION["pelanggan"]["id_pelanggan"];

    if ($id_pelanggan_beli !== $id_pelanggan_login)
    {
        echo "<script>alert('Tidak Dapat Diakses');</script>";
        echo "<script>location='history.php';</script>";
        exit();
    }
        // echo "<pre>";
        // print_r($detpem);
        // echo "</pre>";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title> Payment | Petshop Simpatas </title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/fonts/simple-line-icons.min.css">
    <link rel="stylesheet" href="assets/css/aos.min.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/Hero-Carousel-images.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.css">
    <link rel="stylesheet" href="assets/css/Navbar-With-Button-icons.css">
    <link rel="stylesheet" href="assets/css/Pricing-Centered-badges.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha384-Vk+gKpFl5v3xNlpwQ/iLyz/Zw8pRSWuVt21JO9L/J7k+IkB1m4W69PjRS81ojQfw" crossorigin="anonymous">

</head>

<body>
<?php include 'include/navbar.php'; ?>

<div class="container justify-content-center py-5 my-5">
    <div class="row">
        <div class="col-md-3 col-lg-4 col-sm-12 mx-3">
            <div class="card text-bg-success mb-3">
                <div class="card-header fw-bold">Bank Partner</div>
                <div class="card-body">
                    <h5 class="card-title">BNI : 00-000-0000</h5>
                    <p class="card-text">an Petshop Simpatas</p>
                </div>
            </div>
        </div>

        <div class="col-md-7 col-lg-7 col-sm-12 mx-3">
            <h2>Konfirmasi Pembayaran Produk</h2>
            <p>Silakan Kirim Bukti Pembayaran Anda Disini</p>
            <div class="alert alert-info">Total Tagihan Anda: <strong>Rp <?php echo number_format($detpem["total_pembelian"]) ?></strong></div>

            <form method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Penyetor</label>
                    <input type="text" class="form-control" name="nama" readonly value="<?php echo $_SESSION["pelanggan"]["nama_pelanggan"] ?>">
                </div>
                <div class="form-group">
                    <label>Jumlah</label>
                    <input type="number" class="form-control" name="jumlah" readonly value="<?php echo $detpem['total_pembelian'] ?>">
                </div>
                <div class="form-group">
                    <label>Foto Bukti</label>
                    <input type="file" class="form-control" name="bukti">
                    <p class="text-danger">*Foto bukti harus JPG maksimal 2MB</p>
                </div>
                <button class="btn btn-primary mx-3" name="kirim">Submit</button>
            </form>
        </div>
    </div>
</div>


<?php
// jika ada tombol kirim
    if (isset($_POST["kirim"]))
    {
        // upload dulu foto bukti
        $namabukti = $_FILES["bukti"]["name"];
        $lokasibukti = $_FILES["bukti"]["tmp_name"];
        $namafiks = date('YmdHis').$namabukti;
        move_uploaded_file($lokasibukti, "bukti_pembayaran/" . $namabukti);

        $nama = $_POST["nama"];
        $jumlah = $_POST["jumlah"];
        $tanggal = date("Y-m-d");

        // simpan pembayaran ke database
        $koneksi->query("INSERT INTO pembayaran(id_pembelian,nama,jumlah,tanggal,bukti) VALUES ('$idpem','$nama','$jumlah','$tanggal','$namabukti')");

        // update data pembeli dari pembelian menjadi pembayaran terkirim
        $koneksi->query("UPDATE pembelian SET status_pembelian='Pembayaran Terkirim' WHERE id_pembelian='$idpem'");
        echo "<script>alert('Terima Kasih Telah Mengirimkan Bukti Pembayaran');</script>";
        echo "<script>location='history.php';</script>";
    }
?>

<script src="assets/bootstrap/js/bootstrap.min.js"></script>
<script src="assets/js/aos.min.js"></script>
<script src="assets/js/bs-init.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.js"></script>
<script src="assets/js/Lightbox-Gallery-No-Gutters.js"></script>
</body>
</html>