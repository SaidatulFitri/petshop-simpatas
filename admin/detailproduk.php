<h2 class="mx-3"> Detail Produk </h2>
<hr>
<?php
$id_produk = $_GET["id"];
$ambil = $koneksi->query("SELECT * FROM produk LEFT JOIN kategori_produk ON produk.id_kategori=kategori_produk.id_kategori WHERE id_produk='$id_produk'");
$detailproduk = $ambil->fetch_assoc();

$fotoproduk = array();
$ambilfoto = $koneksi->query("SELECT * FROM produk_foto WHERE id_produk='$id_produk'");
while ($tiap = $ambilfoto->fetch_assoc())
{
	$fotoproduk[] = $tiap;
}

// echo "<pre>";
// print_r($fotoproduk);
// echo "</pre>";
?>

<table class="table table-responsive mx-3">
	<tr>
		<th> Kategori </th>
		<td><?php echo $detailproduk["nama_kategori"]?></td>
	</tr>
	<tr>
		<th> Produk </th>
		<td><?php echo $detailproduk["nama_produk"]; ?></td>
	</tr>
	<tr>
		<th> Harga </th>
		<td>Rp <?php echo number_format($detailproduk["harga_produk"]); ?></td>
	</tr>
	<tr>
		<th> Berat </th>
		<td><?php echo $detailproduk["berat_produk"]; ?> gr </td>
	</tr>
	<tr>
		<th> Deskripsi </th> 
		<td><?php echo $detailproduk["deskripsi_produk"]; ?></td>
	</tr>
	<tr>
		<th> Stok </th>
		<td><?php echo $detailproduk["stok_produk"]; ?></td>
	</tr>
</table>

<div class="row">
	<?php foreach ($fotoproduk as $key => $value): ?>
	<div class="col-md-3 col-sm-11 text-center">
		<img src="../gambar_produk/<?php echo $value["nama_produk_foto"] ?>" alt="" class="img-responsive mb-3">
		<a href="index.php?halaman=hapusfotoproduk&idfoto=<?php echo $value["id_produk_foto"] ?>&idproduk=<?php echo $id_produk ?>" class="btn btn-danger btn-sm mt-3">Hapus</a>
	</div>
	<?php endforeach ?>
</div>

<br>

<form method="post" enctype="multipart/form-data">
	<div class="form-group mx-3">
		<label> File Foto </label>
		<input type="file" name="produk_foto">
	</div>
	<button class="btn btn-primary mx-3 mt-3" name="simpan" value="simpan">Save </button>
</form>

<?php
if(isset($_POST["simpan"]))
{
	$lokasifoto = $_FILES["produk_foto"]["tmp_name"];
	$namafoto = $_FILES["fotomu"]["name"];

	$namafoto = date("YmdHis").$namafoto;

	// upload
	move_uploaded_file($lokasifoto, "../gambar_produk/".$namafoto);

	$koneksi->query("INSERT INTO produk_foto (id_produk,nama_produk_foto) VALUES ('$id_produk','$namafoto')");

	echo "<script>alert('Gambar Produk Telah Tersimpan');</script>";
	echo "<script>location='index.php?halaman=detailproduk&id=$id_produk';</script>";
}
?>