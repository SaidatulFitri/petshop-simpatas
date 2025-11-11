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
    <title> History Boarding | Petshop Simpatas </title>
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
    <br><br><br><br>
    <!-- <pre> <?php // print_r($_SESSION) ?></pre> -->
    <section class="riwayat">
      <div class="container">
        <div class="row">
            <div class="col-md-11 col-sm-11">
              <h3 class="text-center mb-2"> Riwayat Boarding <?php echo $_SESSION["pelanggan"]["nama_pelanggan"] ?></h3>

              <div class="table-responsive">
                <table class="table table-bordered mt-4">
                    <thead>
                        <tr class="text-center">
                            <th> No. </th>
                            <th> Nama </th>
                            <th> Tgl Pesan </th>
                            <th> Tgl Boarding  </th>
                            <th> Jenis Layanan </th>
                            <th> Total </th>
                            <th> Status </th>
                            <th> Gambar </th>
                            <th> Opsi </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $nomor=1; 
        // mendptkan id pelanggan yg login dari session
                        $id_pelanggan = $_SESSION["pelanggan"]["id_pelanggan"];
                        $ambil = $koneksi->query("SELECT * FROM services WHERE id_pelanggan='$id_pelanggan'");
                        while($pecah = $ambil->fetch_assoc()){
                            $subtotal = $pecah['harga']*$pecah['jumlah_kucing']*$pecah['durasi']; ?>
                            <tr>
                                <td> <?php echo $nomor; ?></td>
                                <td> <?php echo $pecah['nama']; ?></td>
                                <td> <?php echo date("d F Y",strtotime($pecah["tgl_pesan"])); ?></td>
                                <td> <?php echo date("d F Y",strtotime($pecah["tgl_selesai"])); ?></td>
                                <td> <?php echo $pecah['jenis_boarding']; ?></td>
                                <td> Rp <?php echo number_format($subtotal); ?></td>
                                <td><?php echo $pecah['status_boarding']; ?></td>
                                <td>
                                    <img src="gambar_kucing/<?php echo $pecah['foto_kucing']; ?>" width
                                    ="150" alt="Foto Kucing" class="img-responsive">
                                </td>
                                <td>
                                    <a href="notaboarding.php?id=<?php echo $pecah["id_layanan"] ?>" class="btn btn-info mt-2"> Nota </a>

                                    <?php if ($pecah['status_boarding']=="Boarding"): ?>
                                        <a href="pembayaranboarding.php?id=<?php echo $pecah['id_layanan']; ?>" class="btn btn-success mt-2"> Input Pembayaran </a>
                                    <?php else: ?>
                                        <a href="viewpaymentboarding.php?id=<?php echo $pecah["id_layanan"]; ?>" class="btn btn-warning mt-2"> Lihat Pembayaran </a>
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

    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/js/aos.min.js"></script>
    <script src="assets/js/bs-init.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.js"></script>
    <script src="assets/js/Lightbox-Gallery-No-Gutters.js"></script>
</body>
</html>