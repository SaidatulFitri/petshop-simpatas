<?php
$semuadata=array();
$tgl_pesan="-";
$tgl_selesai="-";
$status = "";
if (isset($_POST["kirim"]))
{
	$tgl_pesan = $_POST["tglm"];
	$tgl_selesai = $_POST['tgls'];
	$status = $_POST['status'];
	$ambil = $koneksi->query("SELECT * FROM services pm LEFT JOIN pelanggan pl on 
		pm.id_pelanggan=pl.id_pelanggan WHERE status_boarding='$status' AND tgl_pesan BETWEEN '$tgl_pesan' AND '$tgl_selesai'");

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
			<h2> Laporan Boarding Tgl <?php echo $tgl_pesan ?> s/d <?php echo $tgl_selesai ?></h2>
			<hr>

			<form method="post">
				<div class="row">
					<div class="col-md-3">
						<div class="form-group">
							<label> Tanggal Mulai </label>
							<input type="date" class="form-control" name="tglm" value="<?php echo $tgl_pesan ?>">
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
								<option value="Boarding"  <?php echo $status=="Boarding"?"selected":""; ?> > Boarding </option>
								<option value="Belum Dibayar"  <?php echo $status=="Belum Dibayar"?"selected":""; ?> > Belum Dibayar </option>
								<option value="Proses"  <?php echo $status=="Proses"?"selected":""; ?> > Proses </option>
								<option value="Masa Boarding"  <?php echo $status=="Masa Boarding"?"selected":""; ?> > Masa Boarding </option>
								<option value="Selesai"  <?php echo $status=="Selesai"?"selected":""; ?> > Selesai </option>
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
							<th> Tgl Pesan </th>
							<th> Tgl Selesai </th>
							<th> Jumlah </th>
							<th> Status </th>
						</tr>
					</thead>
					<tbody>
						<?php $total=0; ?>
						<?php foreach ($semuadata as $key => $value): ?>
							<?php $total+=$value['subtotal'] ?>
							<tr>
								<td><?php echo $key+1; ?></td>
								<td><?php echo $value["nama"] ?></td>
								<td><?php echo date("d F Y",strtotime($value["tgl_pesan"])) ?></td>
								<td><?php echo date("d F Y",strtotime($value["tgl_selesai"])) ?></td>
								<td>Rp <?php echo number_format($value["subtotal"]) ?></td>
								<td><?php echo $value["status_boarding"] ?></td>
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
			<a href="download_laporan_boarding.php?tglm=<?php echo $tgl_pesan ?>&tgls=<?php echo $tgl_selesai ?>&status=<?php echo $status ?>"> Download PDF </a>
		</div>
	</div>
</div>