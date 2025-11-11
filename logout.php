<?php
// Hanya perlu memanggil session_start() jika sesi belum dimulai
if (!isset($_SESSION)) {
    session_start();
}

// Hapus session pelanggan jika ada
if (isset($_SESSION["pelanggan"])) {
    unset($_SESSION["pelanggan"]);
}

// Redirect ke halaman lain atau tampilkan pesan logout berhasil
	echo "<script>alert('Anda Telah Logout');</script>";
	echo "<script>location='index.php';</script>";
exit();
?>
