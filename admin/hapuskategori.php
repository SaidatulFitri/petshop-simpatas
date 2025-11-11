<?php

	$ambil = $koneksi->query("SELECT * FROM kategori_produk WHERE id_kategori='$_GET[id]'");
	$pecah = $ambil->fetch_assoc();

	$koneksi->query("DELETE FROM kategori_produk WHERE id_kategori='$_GET[id]'");

	echo "<script>alert('Data Kategori Telah Terhapus');</script>";
	echo "<script>location='index.php?halaman=kategori';</script>";

?>