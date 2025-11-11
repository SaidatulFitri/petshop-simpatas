<?php

	$ambil = $koneksi->query("SELECT * FROM services WHERE id_layanan='$_GET[id]'");
	$pecah = $ambil->fetch_assoc();

	$koneksi->query("DELETE FROM services WHERE id_layanan='$_GET[id]'");

	echo "<script>alert('Data Layanan Telah Terhapus');</script>";
	echo "<script>location='index.php?halaman=pelayanan';</script>";

?>