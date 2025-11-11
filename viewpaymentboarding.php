<?php
session_start();
include 'include/koneksi.php';

$id_layanan = $_GET["id"]; // Mengambil ID layanan dari parameter URL

// Membuat query SQL untuk mengambil data pembayaran_boarding yang sesuai dengan ID layanan
$ambil = $koneksi->query("SELECT * FROM pembayaran_boarding LEFT JOIN services ON pembayaran_boarding.id_layanan=services.id_layanan WHERE services.id_layanan='$id_layanan'");

// Mengambil hasil query dan menyimpannya dalam bentuk array asosiatif
$detlay = $ambil->fetch_assoc();

// echo "<pre>";
// print_r($detlay);
// echo "</pre>";

// jika belum ada data pembayaran
if (empty($detlay))
{
    echo "<script>alert('Belum Ada Data Pembayaran Boarding')</script>";
    echo "<script>location='historyboarding.php';</script>";
    exit();
}

// jika data pelanggan yg bayar tidak sesuai dengan yg login
// echo "<pre>";
// print_r($_SESSION);
// echo "</pre>";

if ($_SESSION["pelanggan"]['id_pelanggan']!==$detlay["id_pelanggan"])
{
    echo "<script>alert('Warning : Akses Anda Terbatas');</script>";
    echo "<script>location='historyboarding.php';</script>";
    exit();
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title> View Payment Boarding | Petshop Simpatas </title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/fonts/simple-line-icons.min.css">
    <link rel="stylesheet" href="assets/css/aos.min.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/Hero-Carousel-images.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.css">
    <link rel="stylesheet" href="assets/css/Navbar-With-Button-icons.css">
    <link rel="stylesheet" href="assets/css/Pricing-Centered-badges.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body>
<?php include 'include/navbar.php'; ?>

<div class="container py-5 my-5 mx-3">
    <h2 class="text-center"> Lihat Pembayaran Boarding </h2>
    <div class="row">
        <div class="col-md-6 col-sm-12 mx-3">
             <table class="table">
                 <tr>
                     <th> Nama </th>
                     <td> <?php echo $detlay["nama"] ?></td>
                 </tr>
                 <tr>
                     <th> Tanggal </th>
                     <td> <?php echo date("d F Y",strtotime($detlay["tanggal"])); ?> </td>
                 </tr>
                 <tr>
                     <th> Jumlah </th>
                     <td> Rp <?php echo number_format($detlay["jumlah"]) ?> </td>
                 </tr>
             </table>
        </div>
        <div class="col-md-5 col-sm-12 mx-3">
            <img src="bukti_pembayaran/<?php echo $detlay['bukti']; ?>" alt="Bukti Pembayaran Boarding" class="img-fluid" width="350">
        </div>
    </div>
</div>


<!-- footer section -->

<script src="assets/bootstrap/js/bootstrap.min.js"></script>
<script src="assets/js/aos.min.js"></script>
<script src="assets/js/bs-init.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.js"></script>
<script src="assets/js/Lightbox-Gallery-No-Gutters.js"></script>
</body>
</html>