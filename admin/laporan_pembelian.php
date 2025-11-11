<?php
$semuadata=array();
$tgl_mulai="-";
$tgl_selesai="-";
$status = "";
if (isset($_POST["kirim"]))
{
	$tgl_mulai = $_POST["tglm"];
	$tgl_selesai = $_POST['tgls'];
	$status = $_POST['status'];
	$ambil = $koneksi->query("SELECT * FROM pembelian pm LEFT JOIN pelanggan pl on 
		pm.id_pelanggan=pl.id_pelanggan WHERE status_pembelian='$status' AND tanggal_pembelian BETWEEN '$tgl_mulai' AND '$tgl_selesai'");
	while($pecah = $ambil->fetch_assoc())
	{
		$semuadata[]=$pecah;
	}

	// echo "<pre>";
	// print_r($semuadata);
	// echo "</pre>";
}
?>

<div class="container">
	<div class="row mx-2 me-2">
		<div class="col-md-11">
<h2> Laporan Pembelian Tgl <?php echo $tgl_mulai ?> s/d <?php echo $tgl_selesai ?></h2>
<hr>

<form method="post">
	<div class="row">
		<div class="col-md-3">
			<div class="form-group">
				<label> Tanggal Mulai </label>
				<input type="date" class="form-control" name="tglm" value="<?php echo $tgl_mulai ?>">
			</div>
		</div>
		<div class="col-md-3">
			<div class="form-group">
				<label> Tanggal Selesai </label>
				<input type="date" class="form-control" name="tgls" value="<?php echo $tgl_selesai ?>">
			</div>
		</div>
		<div class="col-md-3">
			<div class="form-group">
				<label> Status </label>
				<select class="form-select" name="status">
					<option value=""> Pilih Status </option>
					<option value="Pending"  <?php echo $status=="Pending"?"selected":""; ?> > Pending </option>
					<option value="Pembayaran Terkirim"  <?php echo $status=="Pembayaran Terkirim"?"selected":""; ?> > Pembayaran Terkirim </option>
					<option value="Barang Dikirim"  <?php echo $status=="Barang Dikirim"?"selected":""; ?> > Barang Dikirim </option>
					<option value="Barang Sudah Sampai"  <?php echo $status=="Barang Sudah Sampai"?"selected":""; ?> > Barang Sudah Sampai </option>
					<option value="Dibatalkan"  <?php echo $status=="Dibatalkan"?"selected":"Dibatalkan"; ?> > Dibatalkan </option>
				</select>
			</div>
		</div>
		<div class="col-md-2">
			<br>
			<button class="btn btn-primary" name="kirim"> Lihat </button>
		</div>
	</div>
</form>

<div class="table table-responsive">
<table class="table table-bordered mt-4">
	<thead>
		<tr class="text-center">
			<th> No. </th>
			<th> Pelanggan </th>
			<th> Tanggal </th>
			<th> Jumlah </th>
			<th> Status </th>
		</tr>
	</thead>
	<tbody>
		<?php $total=0; ?>
		<?php foreach ($semuadata as $key => $value): ?>
		<?php $total+=$value['total_pembelian'] ?>
		<tr>
			<td><?php echo $key+1; ?></td>
			<td><?php echo $value["nama_pelanggan"] ?></td>
			<td><?php echo date("d F Y",strtotime($value["tanggal_pembelian"])) ?></td>
			<td>Rp <?php echo number_format($value["total_pembelian"]) ?></td>
			<td><?php echo $value["status_pembelian"] ?></td>
		</tr>
		<?php endforeach ?>
	</tbody>
	<tfoot>
		<tr>
			<th colspan="3" class="text-center"> Total </th>
			<th colspan="2" class="text-center"> Rp <?php echo number_format($total) ?></th>
		</tr>
	</tfoot>
</table>
</div>
<a href="download_laporan.php?tglm=<?php echo $tgl_mulai ?>&tgls=<?php echo $tgl_selesai ?>&status=<?php echo $status ?>"> Download PDF </a>
		</div>
	</div>
</div>