<?php
session_start();

// Pastikan keranjang sudah diinisialisasi
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

$action = $_GET['action'] ?? '';

if ($action === 'tambah' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_produk    = (int)$_POST['id_produk'];
    $nama_produk  = $_POST['nama_produk'];
    $harga_produk = (int)$_POST['harga_produk'];
    $jumlah       = (int)$_POST['jumlah'];

    if ($jumlah > 0) {
        if (isset($_SESSION['keranjang'][$id_produk])) {
            // Update jumlah jika produk sudah ada
            $_SESSION['keranjang'][$id_produk]['jumlah'] += $jumlah;
        } else {
            // Tambah produk baru
            $_SESSION['keranjang'][$id_produk] = [
                'id_menu' => $id_produk,
                'nama'    => $nama_produk,
                'harga'   => $harga_produk,
                'jumlah'  => $jumlah
            ];
        }
    }
    header('Location: index.php');
    exit;

} elseif ($action === 'hapus' && isset($_GET['id'])) {
    $id_produk_hapus = (int)$_GET['id'];
    
    // Hapus item dari keranjang
    if (isset($_SESSION['keranjang'][$id_produk_hapus])) {
        unset($_SESSION['keranjang'][$id_produk_hapus]);
    }
    header('Location: keranjang.php');
    exit;

} else {
    // Aksi tidak valid atau akses langsung
    header('Location: index.php');
    exit;
}
?>