<div class="container py-2">
    <?php
    // Memeriksa apakah parameter 'id' ada dalam URL
    if (isset($_GET['id'])) {
        $id_layanan = $_GET['id'];

        // Query untuk mengambil data layanan berdasarkan id_layanan
        $ambil = $koneksi->query("SELECT * FROM services WHERE id_layanan='$id_layanan'");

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
	
<h3 class="mt-3 mx-3"> Detail Boarding <?php echo $detailbrd['nama']; ?> </h3>
	<?php $subtotal = $detailbrd['harga']*$detailbrd['jumlah_kucing']*$detailbrd['durasi']; ?>
	<div class="row">
		<div class="col-md-7 col-sm-12 mx-3">
			<table class="table table-responsive">
				<tr>
					<th> No Boarding </th>
					<td> <?php echo $detailbrd['id_layanan']; ?></td>
				</tr>
				<tr>
					<th> Nama </th>
					<td><?php echo $detailbrd['nama']; ?></td>
				</tr>
				<tr>
					<th> Alamat </th>
					<td><?php echo $detailbrd['alamat']; ?></td>
				</tr>
				<tr>
					<th> Telp </th>
					<td> <?php echo $detailbrd['telp']; ?></td>
				</tr>
				<tr>
					<th> Tgl Pesan </th>
					<td><?php echo date("d F Y",strtotime($detailbrd['tgl_pesan'])); ?></td>
				</tr>
				<tr>
					<th> Tgl Selesai </th>
					<td><?php echo date("d F Y",strtotime($detailbrd['tgl_selesai'])); ?></td>
				</tr>
				<tr>
					<th> Jenis Boarding </th>
					<td><?php echo $detailbrd['jenis_boarding']; ?></td>
				</tr>
				<tr>
					<th> Jumlah Kucing </th>
					<td><?php echo $detailbrd['jumlah_kucing']; ?></td>
				</tr>
				<tr>
					<th> Harga </th>
					<td> Rp <?php echo number_format($detailbrd['harga']); ?> </td>
				</tr>
				<tr>
					<th> Durasi</th>
					<td><?php echo $detailbrd['durasi']; ?> /hari </td>
				</tr>
				<tr>
					<th> Total </th>
					<td class="fw-bold">Rp <?php echo number_format($subtotal); ?></td>
				</tr>
				<tr>
					<th> Status </th>
					<td class="fw-bold"> <?php echo $detailbrd['status_boarding']; ?></td>
				</tr>

			</table>
		</div>
		<div class="col-md-3 col-sm-12 mx-3">
			<img src="../gambar_kucing/<?php echo $detailbrd['foto_kucing']; ?>" width
			="250" alt="Foto Kucing" class="img-responsive">
			<div class="text-center mx-3 mt-3">
				<a href="index.php?halaman=hapuslayanan&id=<?php echo $detailbrd['id_layanan']; ?>" class="btn-danger btn" data-bs-toggle="tooltip" title="Hapus Layanan"><i class="fas fa-trash-alt"></i></a>
				<a href="index.php?halaman=ubahlayanan&id=<?php echo $detailbrd['id_layanan']; ?>" class="btn-warning btn" data-bs-toggle="tooltip" title="Edit Layanan"><i class="fas fa-edit"></i></a>
			</div>
		</div>
	</div>