<?php
// Hanya perlu memanggil session_start() jika sesi belum dimulai
if (!isset($_SESSION)) {
    session_start();
}

// Hapus session admin jika ada
if (isset($_SESSION["admin"])) {
    unset($_SESSION["admin"]);
}

// Redirect ke halaman lain atau tampilkan pesan logout berhasil
	echo "<script>alert('Anda Telah Logout');</script>";
	echo "<script>location='index.php';</script>";
exit();
?>
