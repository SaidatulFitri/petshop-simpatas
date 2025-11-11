<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pembelian</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>

<div class="container mt-5">
    <h2 class="mb-4">Detail Pembelian</h2>

    <?php
    $ambil = $koneksi->query("SELECT * FROM pembelian JOIN pelanggan ON pembelian.id_pelanggan=pelanggan.id_pelanggan WHERE pembelian.id_pembelian='$_GET[id]'");
    $detail = $ambil->fetch_assoc();
    ?>

    <div class="row border mb-4">
        <div class="col-md-4">
            <h3>Pembelian</h3>
            <p>
                Tanggal: <?php echo $detail['tanggal_pembelian']; ?> <br>
                Total: Rp <?php echo number_format($detail['total_pembelian']); ?> <br>
                Status: <?php echo $detail["status_pembelian"]; ?>
            </p>
        </div>
        <div class="col-md-4">
            <h3>Pelanggan</h3>
            <strong><?php echo $detail['nama_pelanggan']; ?></strong> <br>
            <p>
                <?php echo $detail['telepon_pelanggan']; ?> <br>
                <?php echo $detail['email_pelanggan']; ?>
            </p>
        </div>
        <div class="col-md-4">
            <h3>Pengiriman</h3>
            <strong>Alamat: <?php echo $detail['tipe'];?> <?php echo $detail['distrik'];?> <?php echo $detail['provinsi'];?></strong><br>
            Ongkir: Rp <?php echo number_format($detail['ongkir']); ?> <br>
            Ekspedisi: <?php echo $detail["ekspedisi"];?> <?php echo $detail["paket"];?> <?php echo $detail["estimasi"];?> <br>
            Alamat: <?php echo $detail['alamat_pengiriman']; ?>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr class="text-center">
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php $nomor=1; ?>
                <?php $ambil=$koneksi->query("SELECT * FROM pembelian_produk JOIN produk ON pembelian_produk.id_produk=produk.id_produk WHERE pembelian_produk.id_pembelian='$_GET[id]'"); ?>
                <?php while($pecah = $ambil->fetch_assoc()){ ?>
                <tr>
                    <td><?php echo $nomor; ?></td>
                    <td><?php echo $pecah['nama_produk']; ?></td>
                    <td>Rp <?php echo number_format($pecah['harga_produk']); ?></td>
                    <td><?php echo $pecah['jumlah']; ?></td>
                    <td>
                        Rp <?php echo number_format($pecah['harga_produk']*$pecah['jumlah']); ?>
                    </td>
                </tr>
                <?php $nomor++; ?>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
