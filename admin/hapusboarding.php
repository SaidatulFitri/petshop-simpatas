<?php

	$ambil = $koneksi->query("SELECT * FROM boarding WHERE id_boarding='$_GET[id]'");
	$pecah = $ambil->fetch_assoc();

	$koneksi->query("DELETE FROM boarding WHERE id_boarding='$_GET[id]'");

	echo "<script>alert('Data Paket Boarding Telah Terhapus');</script>";
	echo "<script>location='index.php?halaman=boarding';</script>";

?>