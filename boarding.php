<?php
session_start();
include 'include/koneksi.php';


// Memastikan bahwa parameter id ada dalam URL
if (isset($_GET['id'])) {
    $id_boarding = $_GET['id'];

    // Query untuk mengambil data boarding berdasarkan id_boarding
    $ambil = $koneksi->query("SELECT * FROM boarding WHERE id_boarding='$id_boarding'");
    
    // Memeriksa apakah data berhasil diambil dari database
    if ($ambil && $ambil->num_rows > 0) {
        $boarding = $ambil->fetch_assoc();

        // Menampilkan data boarding (hanya untuk keperluan debug)
        // echo "<pre>";
        // print_r($boarding);
        // echo "</pre>";
    } else {
        echo "Data boarding tidak ditemukan";
        exit;
    }
} else {
    echo "ID boarding tidak ditemukan dalam URL.";
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title> Boarding | Petshop Simpatas </title>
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

    <div class="container-fluid pt-5 mt-5 mb-md-0 d-flex justify-content-center align-content-center ">
      <div class="row ms-4 me-3">
        <div class="col-md-4">
            <div class="card text-bg-info mb-3 mb-md-4" style="max-width: 25rem;">
              <div class="card-header fw-bold"> Info Stok Kandang </div>
              <div class="card-body">
                <h5 class="card-title">Kucing :</h5>
                <?php
                if ($boarding["stok_kandang"] > 0) {
                    echo "<p class='card-text'>{$boarding["stok_kandang"]} kandang</p>";
                } else {
                    echo "<p class='card-text'>Maaf, paket boarding ini telah penuh.</p>";
                }
                ?>
            </div>
        </div>

        <div class="card text-bg-success mb-3 mb-md-4" style="max-width: 25rem; align-content: justify-content-center;">
          <div class="card-header fw-bold"> Bank Partner </div>
          <div class="card-body">
            <h5 class="card-title"> BNI : 071 915 1422 </h5>
            <p class="card-text">an Saidahtul Fitri </p>
        </div>
    </div>

    <div class="card border-danger mb-3 mb-md-4" style="max-width: 25rem;">
      <div class="card-header fw-bold">Informasi Pet Boarding </div>
      <div class="card-body">
        <ul>
            <li> Pastikan kondisi kucing sehat saat akan dititipkan</li>
            <li> Penitipan sesuai dengan pengisian form, apabila pengambilan melebihi jam 12.00 di hari H akan dikenai denda Rp 5000 /jam</li>
            <li> Lengkapi alamat untuk memudahkan penjemputan, dapat dilengkapi pada pengaturan akun (bagi paket tertentu)</li>
        </ul>
    </div>
</div>

</div>

<div class="col-md-8 col-sm-12">
    <div class="card">
      <h3 class="card-header">Form Layanan Boarding</h3>
  </div>
  <!-- <pre> <?php // print_r($_SESSION['pelanggan']) ?></pre> -->
  <?php
    // Memeriksa apakah pengguna sudah login
  if (isset($_SESSION["pelanggan"]) && $_SESSION["pelanggan"] !== null) {
    ?>
    <div class="container-fluid ms-2 me-3">
      <form method="post" enctype="multipart/form-data">

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const inputTanggalPesan = document.querySelector('input[name="tgl_pesan"]');
    const inputTanggalSelesai = document.querySelector('input[name="tgl_selesai"]');
    const inputDurasi = document.querySelector('input[name="durasi"]');

    // Tambahkan event listener untuk menghitung durasi saat input tanggal berubah
    inputTanggalPesan.addEventListener("change", updateDurasi);
    inputTanggalSelesai.addEventListener("change", updateDurasi);

    // Fungsi untuk menghitung durasi dan mengisi nilai input durasi
    function updateDurasi() {
      const tanggalPesan = new Date(inputTanggalPesan.value);
      const tanggalSelesai = new Date(inputTanggalSelesai.value);

      if (tanggalPesan && tanggalSelesai && tanggalPesan <= tanggalSelesai) {
        const selisihHari = Math.floor((tanggalSelesai - tanggalPesan) / (1000 * 60 * 60 * 24));
        inputDurasi.value = selisihHari;
      } else {
        inputDurasi.value = "";
        alert("Tanggal Selesai harus setelah Tanggal Pesan.");
      }
    }
  });
</script>


        <div class="form-group">
            <label> Nama Pelanggan </label>
            <input type="text" class="form-control" name="nama" readonly value="<?php echo $_SESSION["pelanggan"]['nama_pelanggan'] ?>">
        </div>
        <div class="form-group">
            <label> Alamat Asal / Penjemputan </label>
            <textarea class="form-control" name="alamat" rows="2" readonly>
                <?php echo $_SESSION["pelanggan"]['alamat_pelanggan'] ?>
            </textarea>
            <p class="font-monospace">*Penjemputan hanya berlaku bagi paket tertentu dan area Malang </p>
        </div>
        <div class="form-group">
            <label> No Telp / WA </label>
            <input type="text" class="form-control" name="telp" readonly value="<?php echo $_SESSION["pelanggan"]['telepon_pelanggan'] ?>">
        </div>
        <div class="form-group">
            <label> Tanggal Pesan </label>
            <input type="date" name="tgl_pesan" class="form-control" value="<?php echo date('Y-m-d'); ?>">
        </div>
        <div class="form-group">
            <label> Tanggal Selesai </label>
            <input type="date" name="tgl_selesai" class="form-control">
        </div>
        <div class="form-group">
            <label> Jenis Boarding </label>
            <input type="text" class="form-control" name="jenis_boarding" readonly value="<?php echo $boarding["jenis_boarding"] ?>">
        </div>
        <div class="form-group">
            <label> Jumlah Kucing </label>
            <input type="number" class="form-control" name="jumlah">
        </div>
        <div class="form-group">
            <label> Harga </label>
            <input type="number" class="form-control" name="harga" readonly value="<?php echo $boarding["harga_boarding"]; ?>">
        </div>
        <div class="form-group">
            <label> Durasi Pet Boarding /hari </label>
            <input type="number" class="form-control" name="durasi">
        </div>
        <div class="form-group">
            <label> Total </label>
            <input type="number" class="form-control" name="subtotal" placeholder="Terisi otomatis" readonly>
        </div>
        <div class="form-group">
            <label> Foto Kucing </label>
            <input type="file" class="form-control" name="gambar_kucing">
        </div>
        <button class="btn btn-primary mt-3 mb-3" name="submit"> Submit </button>
    </form>
</div>


<?php
} else {
    echo "<p> Anda belum login. Silakan <a href='login.php'>login</a> terlebih dahulu.</p>";
}
?>
<?php
// Cek apakah tombol submit ditekan
if (isset($_POST['submit'])) {
    // Ambil data dari $_POST
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $telp = $_POST['telp'];
    $tgl_pesan = $_POST['tgl_pesan'];
    $tgl_selesai = $_POST['tgl_selesai'];
    $jenis_boarding = $_POST['jenis_boarding'];
    $jumlah = $_POST['jumlah'];
    $harga = $_POST['harga'];
    $durasi = $_POST['durasi'];

    // Hitung subtotal
    $subtotal = $jumlah * $harga * $durasi;

    // Upload gambar kucing
    $fotokucing = $_FILES['gambar_kucing']['name'];
    $lokasifoto = $_FILES['gambar_kucing']['tmp_name'];
    move_uploaded_file($lokasifoto, "gambar_kucing/" . $fotokucing);

// mengambil id pelanggan dari session
    $id_pelanggan = $_SESSION["pelanggan"]["id_pelanggan"];

// Lakukan penambahan ke database
    $koneksi->query("INSERT INTO services(nama,alamat,telp,tgl_pesan,tgl_selesai,jenis_boarding,jumlah_kucing,harga,durasi,subtotal,foto_kucing,id_pelanggan)
        VALUES ('$nama','$alamat','$telp','$tgl_pesan','$tgl_selesai','$jenis_boarding','$jumlah','$harga','$durasi','$subtotal','$fotokucing','$id_pelanggan')");

// Ambil informasi stok kandang dari database
    $stok_kandang_sekarang = $boarding['stok_kandang'];

// Hitung stok kandang yang tersisa setelah pelanggan memesan
    $stok_kandang_update = $stok_kandang_sekarang - $jumlah;

// Update stok kandang di database
    $koneksi->query("UPDATE boarding SET stok_kandang='$stok_kandang_update' WHERE id_boarding='$id_boarding'");

    // Tampilkan hasil dalam bentuk alert
    echo "<script>alert('Data Boarding Telah Dipesan');</script>";
    echo "<script>location='historyboarding.php';</script>";
}
?>

<script src="assets/bootstrap/js/bootstrap.min.js"></script>
<script src="assets/js/aos.min.js"></script>
<script src="assets/js/bs-init.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.js"></script>
<script src="assets/js/Lightbox-Gallery-No-Gutters.js"></script>
</body>

