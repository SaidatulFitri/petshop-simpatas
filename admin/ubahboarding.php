<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Paket Boarding</title>
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"> -->
</head>
<body>

    <div class="container mt-2">
        <div class="row">
            <div class="col-md-6 mx-2">
                <h2 class="mx-2">Ubah Paket Boarding</h2>

                <?php
                $ambil = $koneksi->query("SELECT * FROM boarding WHERE id_boarding='$_GET[id]'");
                $pecah = $ambil->fetch_assoc();
                ?>

                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="jenis_boarding" class="form-label">Jenis Boarding</label>
                        <input type="text" name="jenis_boarding" class="form-control" id="jenis_boarding" value="<?php echo $pecah['jenis_boarding']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="harga_boarding" class="form-label">Harga Boarding</label>
                        <input type="text" name="harga_boarding" class="form-control" id="harga_boarding" value="<?php echo $pecah['harga_boarding']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <input type="text" name="deskripsi" class="form-control" id="deskripsi" value="<?php echo $pecah['deskripsi']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="stok_kandang" class="form-label">Stok Kandang</label>
                        <input type="text" name="stok_kandang" class="form-control" id="stok_kandang" value="<?php echo $pecah['stok_kandang']; ?>" required>
                    </div>
                    <button class="btn btn-primary mb-3" name="ubah">Ubah</button>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
if (isset($_POST['ubah'])) {
    // Mendapatkan nilai input dari form
    $jenis_boarding = $_POST['jenis_boarding'];
    $harga_boarding = $_POST['harga_boarding'];
    $deskripsi = $_POST['deskripsi'];
    $stok_kandang = $_POST['stok_kandang'];

    // Kode untuk melakukan update data ke database sesuai dengan nilai yang diubah
    $koneksi->query("UPDATE boarding SET jenis_boarding='$jenis_boarding', harga_boarding='$harga_boarding', deskripsi='$deskripsi', stok_kandang='$stok_kandang' WHERE id_boarding='$_GET[id]'");

    echo "<script>alert('Data Boarding Telah Diubah');</script>";
    echo "<script>location='index.php?halaman=boarding';</script>";
}
?>
