<div class="container">
    <h2 class="py-1 mx-3 me-3"> Data Pembayaran Boarding </h2>
    <?php
    if (isset($_GET['id'])) {
        $id_layanan = $_GET['id'];

    // Query untuk mengambil data layanan berdasarkan id_layanan
        $ambil = $koneksi->query("SELECT * FROM pembayaran_boarding WHERE id_layanan='$id_layanan'");

    // Memeriksa apakah data berhasil diambil dari database
        if ($ambil && $ambil->num_rows > 0) {
            $detailbrd= $ambil->fetch_assoc();

        // Menampilkan data layanan (hanya untuk keperluan debug)
        // echo "<pre>";
        // print_r($detailbrd);
        // echo "</pre>";
        } else {
            echo "Data layanan tidak ditemukan.";
        }
    } else {
        echo "ID layanan tidak ditemukan dalam URL.";
    }
    ?>

    <div class="row mx-3 me-3">
        <div class="col-md-6">
            <table class="table table-responsive">
                <tr>
                    <th>Nama</th>
                    <td><?php echo $detailbrd['nama'] ?></td>
                </tr>
                <tr>
                    <th>Jumlah</th>
                    <td>Rp <?php echo number_format($detailbrd['jumlah']) ?></td>
                </tr>
                <tr>
                    <th>Tanggal</th>
                    <td><?php echo date("d F Y", strtotime($detailbrd["tanggal"])); ?></td>
                </tr> 
            </table>

            <form method="POST">
                <div class="col-md-6 form-group">
                    <label>Status Boarding</label>
                    <select class="form-select" name="status">
                        <option value="">Pilih Status</option>
                        <option value="Lunas">Lunas</option>
                        <option value="Masa Boarding">Masa Boarding</option>
                        <option value="Selesai">Selesai</option>
                        <option value="Batal">Batal</option>
                    </select>
                </div>
                <button class="btn btn-primary m-3" name="proses">Submit</button>
                <a href="index.php?halaman=tambahpengembalian&id=<?php echo $detailbrd['id_bayar_boarding'] ?>" class="btn btn-success ms-2">Pengembalian</a>
            </form>
        </div>
        <div class="col-md-5">
            <img src="../bukti_pembayaran/<?php echo $detailbrd['bukti']; ?>" alt="Bukti Pembayaran Boarding" class="img-responsive" style="max-height: 450px;">
        </div>
    </div>
</div>

<?php
if (isset($_POST["proses"]))
{
  $status = $_POST["status"];
  $koneksi->query("UPDATE services SET status_boarding='$status'
   WHERE id_layanan='$id_layanan'");

  echo "<script>alert('Data Boarding Telah Diupdate');</script>";
  echo "<script>location='index.php?halaman=pelayanan';</script>";
}
?>