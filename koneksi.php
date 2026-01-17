<?php
$host     = "localhost"; // Ganti jika host Anda berbeda
$user     = "root";     // Ganti dengan username database Anda
$password = "";         // Ganti dengan password database Anda
$database = "miedhohir"; // Ganti dengan nama database Anda

$koneksi = new mysqli($host, $user, $password, $database);

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
// echo "Koneksi berhasil!"; // Opsional: Hapus setelah pengujian
?>