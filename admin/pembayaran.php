<div class="container">
	<h2 class="py-2 mx-3 me-3"> Data Pembayaran Produk </h2>

	<?php
// mendapatkan  id_pembelian dari URL
if (isset($_GET['id'])) { // Tambahkan kurung kurawal di sini
	$id_pembelian = $_GET['id'];

    // mengambil data pembayaran berdasarkan id_pembelian
	$ambil = $koneksi->query("SELECT * FROM pembayaran WHERE id_pembelian='$id_pembelian'");
	if ($ambil && $ambil->num_rows > 0) {
		$detail = $ambil->fetch_assoc();

        // echo "<pre>";
        // print_r($detail);
        // echo "</pre>";
	} else {
		echo "Data Pembelian Tidak Ditemukan.";
	}
} else {
	echo "ID Pembelian tidak ditemukan";
}
?>


<div class="row mx-3 me-3">
	<div class="col-md-6">
		<table class="table">
			<tr>
				<th> Nama </th>
				<td><?php echo $detail['nama'] ?></td>
			</tr>
			<tr>
				<th> Jumlah </th>
				<td> Rp <?php echo number_format($detail['jumlah']) ?></td>
			</tr>
			<tr>
				<th> Tanggal </th>
				<td><?php echo date ("d F Y", strtotime($detail['tanggal'])); ?></td>
			</tr>
		</table>
		<form method="POST">
			<div class="form-group col-md-6 mx-3 me-3">
				<label> No Resi Pembayaran </label>
				<input type="text" class="form-control" name="resi">
			</div>
			<div class="form-group col-md-6 mx-3 me-3">
				<label> Status </label>
				<select class="form-select" name="status">
					<option value=""> Pilih Status </option>
					<option value="Lunas"> Lunas </option>
					<option value="Barang Dikirim"> Barang Dikirim </option>
					<option value="Batal"> Batal </option>
				</select>
			</div>
			<button class="btn btn-primary mt-3 mx-3" name="proses"> Submit </button>
		</form>
	</div>
	
	<div class="col-md-6">
		<img src="../bukti_pembayaran/<?php echo $detail['bukti']; ?>" alt="Bukti Pembayaran" width="300">
	</div>
</div>


<?php
if (isset($_POST["proses"]))
{
	$resi = $_POST["resi"];
	$status = $_POST["status"];
	$koneksi->query("UPDATE pembelian SET resi_pengiriman ='$resi', status_pembelian='$status'
		WHERE id_pembelian='$id_pembelian'");

	echo "<script>alert('Data Pembelian Telah Diupdate');</script>";
	echo "<script>location='index.php?halaman=pembelian';</script>";
}
?>

</div>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
