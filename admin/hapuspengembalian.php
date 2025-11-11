<?php

	$ambil = $koneksi->query("SELECT * FROM pengembalian WHERE id_kembali='$_GET[id]'");
	$pecah = $ambil->fetch_assoc();

	$koneksi->query("DELETE FROM pengembalian WHERE id_kembali='$_GET[id]'");

	echo "<script>alert('Data Pengembalian Telah Terhapus');</script>";
	echo "<script>location='index.php?halaman=pengembalian';</script>";
?>