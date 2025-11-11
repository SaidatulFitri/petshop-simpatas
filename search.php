<?php include 'include/koneksi.php'; ?>
<?php
$keyword = $_GET["keyword"];

$semuadata = array();
$ambil = $koneksi->query("SELECT * FROM produk WHERE nama_produk LIKE '%$keyword%'
    OR deskripsi_produk LIKE '%$keyword'");
while ($pecah = $ambil->fetch_assoc())
{
    $semuadata[]=$pecah;
}

// echo "<pre>";
// print_r($semuadata);
// echo "</pre>";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title> Search | Petshop Simpatas </title>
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

<div class="container py-5 my-5">
    <h3 class="ms-3"> Hasil Pencarian : <?php echo $keyword ?></h3>
    <?php if(empty($semuadata)): ?>
        <div class="alert alert-danger"> Produk <strong><?php echo$keyword ?></strong> tidak ditemukan </div>
    <?php endif ?>

    <div class="row text-center">

        <?php foreach ($semuadata as $key => $value): ?>

        <div class="col-md-3">
            <div class="img-thumbnail img-fluid">
                <img src="gambar_produk/<?php echo $value["foto_produk"] ?>" alt="" alt="img-responsive">
                <div class="caption">
                    <h5><?php echo $value["nama_produk"] ?></h5>
                    <h6>Rp <?php echo number_format($value['harga_produk']) ?></h6>
                    <a href="beli.php?id=<?php echo $value['id_produk']; ?>" class="btn btn-primary"> Beli </a>
                    <a href="detail.php?id=<?php echo $value["id_produk"]; ?>" class="btn btn-outline-dark"> Detail </a>
                </div>
            </div>
        </div>
        <?php endforeach ?>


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