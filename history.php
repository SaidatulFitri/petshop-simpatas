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
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title> History Belanja | Petshop Simpatas </title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/fonts/simple-line-icons.min.css">
    <link rel="stylesheet" href="assets/css/aos.min.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/Hero-Carousel-images.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.css">
    <link rel="stylesheet" href="assets/css/Navbar-With-Button-icons.css">
    <link rel="stylesheet" href="assets/css/Pricing-Centered-badges.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" crossorigin="anonymous">

</head>

<body>
    <?php include 'include/navbar.php'; ?>
    <br><br><br><br>
    <section class="riwayat">
      <div class="container">
        <div class="row">
            <div class="col-md-11 col-sm-11">
              <h3 class="text-center mb-4">Riwayat Belanja <?php echo $_SESSION["pelanggan"]["nama_pelanggan"] ?></h3>

              <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr class="text-center">
                            <th>No.</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $nomor=1;
                    // mendapatkan id_pelanggan yang login dari session
                        $id_pelanggan = $_SESSION["pelanggan"]["id_pelanggan"];

                        $ambil = $koneksi->query("SELECT * FROM pembelian WHERE id_pelanggan='$id_pelanggan' ORDER BY tanggal_pembelian DESC");
                        while($pecah = $ambil->fetch_assoc()){
                            ?>
                            <tr>
                                <td><?php echo $nomor; ?></td>
                                <td><?php echo date("d F Y", strtotime($pecah['tanggal_pembelian'])); ?></td>

                                <td>
                                    <?php echo $pecah["status_pembelian"] ?>
                                    <br>
                                    <?php if (!empty($pecah['resi_pengiriman'])): ?>
                                        Resi : <?php echo $pecah['resi_pengiriman']; ?>
                                    <?php endif ?>
                                </td>
                                <td>Rp <?php echo number_format($pecah["total_pembelian"]) ?></td>
                                <td class="text-center">
                                    <a href="nota.php?id=<?php echo $pecah["id_pembelian"] ?>" class="btn btn-info mt-2"> Nota </a>

                                    <?php if ($pecah['status_pembelian']=="Pending"): ?>
                                        <a href="payment.php?id=<?php echo $pecah["id_pembelian"]; ?>" class="btn btn-success mt-2"> Input Pembayaran </a>
                                    <?php else: ?>
                                        <a href="viewpayment.php?id=<?php echo $pecah["id_pembelian"]; ?>" class="btn btn-warning mt-2">
                                            Info Pembayaran
                                        </a>
                                    <?php endif ?>
                                </td>
                            </tr>
                            <?php $nomor++; ?>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</section>

<script src="assets/bootstrap/js/bootstrap.min.js"></script>
<script src="assets/js/aos.min.js"></script>
<script src="assets/js/bs-init.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.js"></script>
<script src="assets/js/Lightbox-Gallery-No-Gutters.js"></script>
</body>
</html>
