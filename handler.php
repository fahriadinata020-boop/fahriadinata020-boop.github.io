<?php
include 'koneksi.php';
$json = file_get_contents('php://input');
$data = json_decode($json, true);

$order_id = $data['order_id'];
$status = $data['transaction_status'];

if ($status == 'settlement' || $status == 'capture') {
    $koneksi->query("UPDATE pesanan SET status_bayar = 'Sudah Bayar' WHERE id_pesanan = '$order_id'");
} elseif ($status == 'expire' || $status == 'cancel') {
    $koneksi->query("UPDATE pesanan SET status_bayar = 'Dibatalkan' WHERE id_pesanan = '$order_id'");
}