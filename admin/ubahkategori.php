<div class="container">
    <div class="row mx-3 me-3">
        <div class="col-md-5">
            <h2> Kategori Produk </h2>
            <?php
            $ambil=$koneksi->query("SELECT * FROM kategori_produk WHERE id_kategori='$_GET[id]'");
            $pecah=$ambil->fetch_assoc();

// echo "<pre>";
// print_r($pecah);
// echo "</pre>";

            ?>

            <form method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label> Nama Kategori </label>
                    <input type="text" name="nama_kategori" class="form-control" value="<?php echo $pecah['nama_kategori']; ?>">
                </div>
                <button class="btn btn-primary mt-3" name="ubah"> Ubah </button>
            </form>
        </div>
    </div>
</div>
<?php
if (isset($_POST['ubah'])) {
    // Mendapatkan nilai input dari form
    $nama_kategori = $_POST['nama_kategori'];


    // Kode untuk melakukan update data ke database sesuai dengan nilai yang diubah
    $koneksi->query("UPDATE kategori_produk SET nama_kategori='$nama_kategori' WHERE id_kategori='$_GET[id]'");

    echo "<script>alert('Data Kategori Telah Diubah');</script>";
    echo "<script>location='index.php?halaman=kategori';</script>";
}
?>





