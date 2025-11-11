<?php
include '../include/koneksi.php';

$keywords = isset($_GET["keyword"]) ? $_GET["keyword"] : "";
$semuadata = array();

// Buat array yang berisi informasi kolom untuk setiap tabel
$informasi_tabel = array(
    'boarding' => array('jenis_boarding','deskripsi'),
    'pelanggan' => array('nama_pelanggan'),
    'pembayaran' => array('nama','tanggal'),
    'pembayaran_boarding' => array('nama','tanggal'),
    'pembelian_produk' => array('nama'),
    'pengembalian' => array('nama','tgl_selesai'),
    'produk' => array('nama_produk','deskripsi_produk'),
    'services' => array('nama','tgl_pesan')
);

// Loop melalui setiap tabel untuk mencari data
foreach ($informasi_tabel as $tabel => $kolom) {
    $kolom_string = implode(', ', $kolom);
    $query = "SELECT $kolom_string FROM $tabel WHERE CONCAT_WS(' ', $kolom_string) LIKE '%$keywords%'";
    $result = $koneksi->query($query);

    while ($pecah = $result->fetch_assoc()) {
        $semuadata[$tabel][] = $pecah;
    }
}

// echo "<pre>";
// print_r($semuadata);
// echo "</pre>";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Admin | Petshop Simpatas</title>
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"> -->
</head>
<body>

<div class="container mt-5">
    <?php foreach ($semuadata as $tabel => $dataTabel): ?>
        <?php if (!empty($dataTabel)): ?>
            <h3 class="mb-4">Hasil Pencarian <?php echo ucfirst($tabel); ?>:</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-responsive">
                    <thead class="text-center">
                        <tr>
                            <?php foreach ($informasi_tabel[$tabel] as $kolom): ?>
                                <th><?php echo ucfirst($kolom); ?></th>
                            <?php endforeach; ?>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dataTabel as $pecah): ?>
                            <tr>
                                <?php foreach ($informasi_tabel[$tabel] as $kolom): ?>
                                    <td><?php echo isset($pecah[$kolom]) ? $pecah[$kolom] : ''; ?></td>
                                <?php endforeach; ?>
                                <td class="text-center">
                                    <?php
                                    // Tambahkan aksi sesuai kebutuhan Anda
                                    $id_produk = isset($pecah['id_produk']) ? $pecah['id_produk'] : '';
                                    $tautan_produk = "detail_produk.php?id={$id_produk}&keywords={$keywords}";
                                    ?>
                                    <a href="<?php echo $tautan_produk; ?>" class="btn btn-info" data-bs-toggle="tooltip" title="Detail Produk">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-danger">
                Maaf, data pada tabel <?php echo ucfirst($tabel); ?> dengan kata kunci <strong><?php echo $keyword ?></strong> tidak ditemukan.
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->
</body>
</html>

