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

if (isset($_GET['id'])) {
    $id_layanan = $_GET['id'];

    // Query untuk mengambil data layanan berdasarkan id_layanan
    $ambil = $koneksi->query("SELECT * FROM services WHERE id_layanan='$id_layanan'");
    
    // Memeriksa apakah data berhasil diambil dari database
    if ($ambil && $ambil->num_rows > 0) {
        $detlay= $ambil->fetch_assoc();

        // Menampilkan data layanan (hanya untuk keperluan debug)
        // echo "<pre>";
        // print_r($detlay);
        // echo "</pre>";
    } else {
        echo "Data layanan tidak ditemukan.";
    }
} else {
    echo "ID layanan tidak ditemukan dalam URL.";
}

// mendapatkan id_pelanggan yang boarding
    $id_pelanggan_brd = $detlay["id_pelanggan"];
// mendapatkan id_pelanggan yang login
    $id_pelanggan_login = $_SESSION["pelanggan"]["id_pelanggan"];

    if ($id_pelanggan_login !== $id_pelanggan_brd)
    {
        echo "<script>alert('Tidak Dapat Diakses');</script>";
        echo "<script>location='historyboarding.php';</script>";
        exit();
    }

// Mengambil id layanan yang sesuai
$idbrd = $detlay["id_layanan"];

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title> Boarding Payment | Petshop Simpatas </title>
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
<div class="container py-5 my-5 ms-4 me-4">
    <div class="row justify-content-center">
        <div class="col-md-3 col-sm-12 ms-4 me-4">
            <div class="card text-bg-success mb-3">
                <div class="card-header fw-bold">Bank Partner</div>
                <div class="card-body">
                    <h5 class="card-title">BNI : 071 915 1422 </h5>
                    <p class="card-text">an Saidahtul Fitri </p>
                </div>
            </div>
        </div>

        <div class="col-md-8 col-sm-12 ms-4 me-4">
            <h2> Konfirmasi Pembayaran Boarding </h2>
            <p> Silakan Kirim Bukti Pembayaran Anda Disini </p>
            <div class="alert alert-info"> Total Boarding Anda : <strong> Rp <?php echo number_format($detlay["subtotal"]) ?></strong></div>

            <form method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Penyetor </label>
                    <input type="text" class="form-control" name="nama" readonly value="<?php echo $_SESSION["pelanggan"]['nama_pelanggan'] ?>">
                </div>
                <div class="form-group">
                    <label> Jumlah </label>
                    <input type="number" class="form-control" name="jumlah" readonly value="<?php echo $detlay["subtotal"] ?>">
                </div>     
                <div class="form-group">
                    <label> Foto Bukti </label>
                    <input type="file" class="form-control" name="bukti">
                    <p class="text-danger"> *Foto bukti harus JPG maksimal 2MB </p>
                </div>
                <button class="btn btn-primary" name="kirim"> Submit </button>
            </form>
        </div>
    </div>

<?php
// jika ditekan tombol kirim
    if (isset($_POST["kirim"]))
    {
        // upload foto bukti
        $namabukti = $_FILES["bukti"]["name"];
        $lokasibukti = $_FILES["bukti"]["tmp_name"];
        $namafiks = date("YmdHis").$namabukti;
        move_uploaded_file($lokasibukti, "bukti_pembayaran/" . $namabukti);

        $nama = $_POST["nama"];
        $jumlah = $_POST["jumlah"];
        $tanggal = date("Y-m-d");

        // simpan pembayaran ke database
        $koneksi->query("INSERT INTO pembayaran_boarding(id_layanan,nama,jumlah,tanggal,bukti) VALUES ('$idbrd','$nama','$jumlah','$tanggal','$namabukti') ");

        // update data pembeli dari services menjadi pembayaran terkirim
        $koneksi->query("UPDATE services SET status_boarding='Pembayaran Terkirim' WHERE id_layanan='$idbrd'");
        echo "<script>alert('Terima kasih telah mengirimkan bukti pembayaran');</script>";
        echo "<script>location='historyboarding.php';</script>";

    }
?>


<script src="assets/bootstrap/js/bootstrap.min.js"></script>
<script src="assets/js/aos.min.js"></script>
<script src="assets/js/bs-init.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.js"></script>
<script src="assets/js/Lightbox-Gallery-No-Gutters.js"></script>
</body>
</html>