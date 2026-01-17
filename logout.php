<?php
session_start();

// Hanya hapus session yang berkaitan dengan pelanggan
unset($_SESSION['pelanggan_login']);
unset($_SESSION['nama']);
unset($_SESSION['no_hp']);
unset($_SESSION['alamat']);

// Jika ingin membersihkan keranjang saat logout, aktifkan baris di bawah:
// unset($_SESSION['keranjang']);

header("Location: index.php");
exit();
?>