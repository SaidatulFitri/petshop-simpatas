<?php
session_start();
include 'include/koneksi.php';

$id_pembelian = $_GET["id"];
$ambil = $koneksi->query("SELECT * FROM pembayaran JOIN
    pembelian ON pembayaran.id_pembelian=pembelian.id_pembelian
    WHERE pembelian.id_pembelian='$id_pembelian'");
$detbay = $ambil->fetch_assoc();

// echo "<pre>";
// print_r($detbay);
// echo "</pre>";

// jika belum ada data pembayaran
if (empty($detbay))
{
    echo "<script>alert('Belum Ada Data Pembayaran')</script>";
    echo "<script>location='history.php';</script>";
    exit();
}

// jika data pelanggan yg bayar tidak sesuai dengan yg login
// echo "<pre>";
// print_r($_SESSION);
// echo "</pre>";

if ($_SESSION["pelanggan"]['id_pelanggan']!==$detbay["id_pelanggan"])
{
    echo "<script>alert('Warning : Akses Anda terbatas');</script>";
    echo "<script>location='history.php';</script>";
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title> View Payment | Petshop Simpatas </title>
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

<div class="container py-5 my-5 mx-4">
    <h2 class="text-center"> Lihat Pembayaran </h2>
    <div class="row justify-content-center">
        <div class="col-md-6 col-sm-12 mx-4">
             <table class="table">
                 <tr>
                     <th> Nama </th>
                     <td> <?php echo $detbay["nama"] ?></td>
                 </tr>
                 <tr>
                     <th> Tanggal </th>
                     <td><?php echo date('d F Y', strtotime($detbay["tanggal"])); ?>
                     </td>
                 </tr>
                 <tr>
                     <th> Jumlah </th>
                     <td> Rp <?php echo number_format($detbay["jumlah"]) ?> </td>
                 </tr>
             </table>
        </div>
        <div class="col-md-5 col-sm-10 mx-3">
            <img src="bukti_pembayaran/<?php echo $detbay['bukti']; ?>" alt="Bukti Pembayaran Belanja" class="img-fluid" width="300">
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