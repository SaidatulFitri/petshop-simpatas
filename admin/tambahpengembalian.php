<?php
// inisialisasi variabel
$id_pembayaran = isset($_GET['id']) ? $_GET['id'] : null;

if (isset($id_pembayaran)) {
    $id_bayar_boarding = $id_pembayaran;

    // Query untuk mengambil data pembayaran_boarding berdasarkan id_bayar_boarding
    $ambil_pembayaran = $koneksi->query("SELECT * FROM pembayaran_boarding WHERE id_bayar_boarding='$id_bayar_boarding'");

    // Memeriksa apakah data berhasil diambil dari database
    if ($ambil_pembayaran && $ambil_pembayaran->num_rows > 0) {
        $detailbrd = $ambil_pembayaran->fetch_assoc();

        // Cetak informasi pembayaran_boarding
        // echo "Informasi Pembayaran Boarding:<br>";
        // var_dump($detailbrd);

        // Selanjutnya, gunakan $id_layanan dari pembayaran_boarding untuk mengambil data dari tabel services
        $id_layanan = $detailbrd['id_layanan'];
        $ambil_layanan = $koneksi->query("SELECT * FROM services WHERE id_layanan='$id_layanan'");

        if ($ambil_layanan && $ambil_layanan->num_rows > 0) {
            $pecah = $ambil_layanan->fetch_assoc();

            // Cetak informasi layanan (services)
            // echo "<br>Informasi Layanan (Services):<br>";
            // var_dump($pecah);
        } else {
            echo "Data layanan tidak ditemukan.";
        }
    } else {
        echo "Data pembayaran_boarding tidak ditemukan.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Pengembalian </title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h3 class="mt-2">Form Pengembalian</h3>

        <form method="post">
            <div class="form-group">
                <label>Nama</label>
                <input type="text" class="form-control" name="nama" value="<?php echo $pecah['nama']; ?>" readonly>
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea class="form-control" name="alamat" rows="2" readonly><?php echo $pecah['alamat']; ?></textarea>
            </div>
            <div class="form-group">
                <label>Total Boarding</label>
                <input type="text" class="form-control" name="subtotal" value="<?php echo number_format($pecah['subtotal']); ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="tglMasuk" class="form-label">Tanggal Selesai</label>
                <input type="date" class="form-control" id="tglMasuk" name="tglMasuk" value="<?php echo date("Y-m-d", strtotime($pecah['tgl_selesai'])); ?>">
            </div>
            <div class="mb-3">
                <label for="tglKeluar" class="form-label">Tanggal Ambil</label>
                <input type="date" class="form-control" id="tglKeluar" name="tglKeluar">
            </div>
            <button type="button" class="btn btn-danger" id="hitungDenda">Hitung Denda</button>
            <div class="mt-3">
                <label for="">Denda Rp:</label>
                <input type="number" class="form-control" id="hasilDenda" name="denda" readonly>
            </div>
            <div class="mt-3">
                <label for="">Subtotal</label>
                <?php $alltotal = isset($pecah['alltotal']) ? $pecah['alltotal'] : 0; ?>
                <input type="number" class="form-control" name="alltotal" readonly value="<?php echo number_format($alltotal); ?>">
            </div>
            <div class="mt-3">
                <label for="">Keterangan</label>
                <input type="text" class="form-control" name="keterangan">
            </div>
            <button type="submit" class="btn btn-primary mt-3" name="submit">Submit</button>
        </form>
        <script>
            document.getElementById("hitungDenda").addEventListener("click", function() {
                const tglMasuk = new Date(document.getElementById("tglMasuk").value);
                const tglKeluar = new Date(document.getElementById("tglKeluar").value);
                const dendaInput = document.getElementById("hasilDenda");

                if (tglMasuk && tglKeluar && tglMasuk <= tglKeluar) {
                    const selisihHari = Math.floor((tglKeluar - tglMasuk) / (1000 * 60 * 60 * 24));
                    const tarifPerHari = 5000;
                    const denda = selisihHari * tarifPerHari;
                dendaInput.value = denda; // Mengatur nilai input Denda Rp

                // Menghitung dan menampilkan subtotal
                const totalBoarding = <?php echo $pecah['subtotal']; ?>;
                const alltotal = totalBoarding + denda;
                document.querySelector('[name="alltotal"]').value = formatRupiah(alltotal);
            } else {
                dendaInput.value = "";
                alert("Tanggal Ambil Harus Setelah Tanggal Selesai.");
            }
        });

        // Fungsi untuk format angka ke format rupiah
            function formatRupiah(angka) {
                var number_string = angka.toString();
                var sisa = number_string.length % 3;
                var rupiah = number_string.substr(0, sisa);
                var ribuan = number_string.substr(sisa).match(/\d{3}/g);

                if (ribuan) {
                    separator = sisa ? '.' : '';
                    rupiah += separator + ribuan.join('.');
                }

                return rupiah;
            }
        </script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    </div>

    <?php
// cek jika tombol submit ditekan
    $data_boarding = [];

    if (isset($_POST['submit'])) {
    // ambil data dari $_POST
        $nama = $_POST['nama'];
        $alamat = $_POST['alamat'];
        $subtotal = $_POST['subtotal'];
        $tglMasuk = $_POST['tglMasuk'];
        $tglKeluar = $_POST['tglKeluar'];
        $denda = $_POST['denda'];
        $keterangan = $_POST['keterangan'];
        $alltotal = $_POST['alltotal'];

    // Menghilangkan tanda titik dan koma dari Format Rupiah
        $subtotal = preg_replace("/[^0-9]/","",$subtotal);
        $alltotal = preg_replace("/[^0-9]/","",$alltotal);
    
    // Set nilai default untuk $jumlah_kucing_pengembalian
    $jumlah_kucing_pengembalian = 0;

    // penambahan ke database
    if ($koneksi->query("INSERT INTO pengembalian(nama,alamat,total,tgl_selesai,tgl_ambil,denda,subtotal,keterangan)
        VALUES ('$nama','$alamat','$subtotal','$tglMasuk','$tglKeluar','$denda','$alltotal','$keterangan')")) {
        echo "Query Berhasil Dieksekusi";
} else {
    echo "Error: " . $koneksi->error;
}
    // Tambahkan stok kandang pada paket boarding
}
    ?>
</body>
</html>