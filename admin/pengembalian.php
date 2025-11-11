<?php
if (isset($_GET['id'])) {
    $id_bayar_boarding = $_GET['id'];

    // Query untuk mengambil data pembayaran berdasarkan id_layanan dari pembayaran_boarding
    $ambil_pembayaran = $koneksi->query("SELECT * FROM pembayaran_boarding WHERE id_bayar_boarding='$id_bayar_boarding'");

    // Memeriksa apakah data berhasil diambil dari database
    if ($ambil_pembayaran && $ambil_pembayaran->num_rows > 0) {
        $detailbrd= $ambil_pembayaran->fetch_assoc();

        // Menampilkan data layanan (hanya untuk keperluan debug)
        // echo "<pre>";
        // print_r($detailbrd);
        // echo "</pre>";

        // Selanjutnya, gunakan $id_layanan dari pembayaran_boarding untuk mengambil data dari tabel services
        $id_layanan = $detailbrd['id_layanan'];
        $ambil_layanan = $koneksi->query("SELECT * FROM services WHERE id_layanan='$id_layanan'");

        if ($ambil_layanan && $ambil_layanan->num_rows > 0) {
            $pecah = $ambil_layanan->fetch_assoc();
        } else {
            echo "Data layanan tidak ditemukan.";
        }
    } else {
        echo "Data pembayaran_boarding tidak ditemukan.";
    }
} else {
    // echo "ID layanan tidak ditemukan dalam URL.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Pengembalian </title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
    <link rel="stylesheet" href="../assets/fonts/fontawesome-all.min.css">
    <link rel="stylesheet" href="../assets/css/Hero-Carousel-images.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.css">
    <link rel="stylesheet" href="../assets/css/Navbar-With-Button-icons.css">
    <link rel="stylesheet" href="../assets/css/Pricing-Centered-badges.css">

    <!-- script jquery -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    
    <!-- script bootstrap -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">

    <!-- link rel data tables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    <!-- script data tables dan bootstrap JS -->
    <script defer src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script defer src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
</head>

<body>
    <h2 class="mx-4"> Data Pengembalian Boarding </h2>
    <div class="table table-responsive">
        <table class="table table-bordered mt-3 mx-2" id="tblpengembalian">
            <thead>
                <tr class="text-center">
                    <th> No. </th>
                    <th> Nama </th>
                    <th> Alamat </th>
                    <th> Total </th>
                    <th> Tgl Selesai </th>
                    <th> Tgl Ambil </th>
                    <th> Denda</th>
                    <th> Subtotal </th>
                    <th> Ket </th>
                    <th> Aksi </th>
                </tr>
            </thead>
            <tbody>
                <?php $nomor=1; ?>
                <?php $ambil=$koneksi->query("SELECT * FROM pengembalian ORDER BY tgl_ambil DESC, tgl_selesai DESC"); ?>
                <?php while($pecah = $ambil->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $nomor; ?></td>
                        <td><?php echo $pecah['nama']; ?></td>
                        <td><?php echo $pecah['alamat']; ?></td>
                        <td> Rp <?php echo number_format($pecah['total']); ?> </td>
                        <td><?php echo date("d F Y", strtotime($pecah['tgl_selesai'])); ?></td>
                        <td><?php echo date("d F Y", strtotime($pecah['tgl_ambil']))?></td>
                        <td> Rp <?php echo number_format($pecah['denda']); ?></td>
                        <td> Rp <?php echo number_format($pecah['subtotal']); ?></td>
                        <td><?php echo $pecah['keterangan']; ?></td>
                        <td><a href="index.php?halaman=hapuspengembalian&id=<?php echo $pecah['id_kembali']; ?>" class="btn-danger btn" data-bs-toggle="tooltip" title="Hapus Pengembalian"><i class="fas fa-trash-alt"></i></a></td>
                    </tr>

                    <?php $nomor++; ?>
                <?php } ?>  
            </tbody>
        </table>
    </div>

<script type="text/javascript">
 $(function () {
    $("#tblpengembalian").dataTable();
  });
   </script>

    <script src="../assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="../assets/js/aos.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.11.1/baguetteBox.min.js"></script>
    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>