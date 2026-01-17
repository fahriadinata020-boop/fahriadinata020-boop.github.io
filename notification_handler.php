<?php
include 'koneksi.php';

// Masukkan Server Key Midtrans Anda
$server_key = 'Mid-server-JeV5Qo3SBTLVWxZmYxQNIOM_';

// Ambil data laporan dari Midtrans
$json_result = file_get_contents('php://input');
$result = json_decode($json_result, true);

if ($result) {
    $order_id = $result['order_id'];
    $status_code = $result['status_code'];
    $gross_amount = $result['gross_amount'];
    $transaction_status = $result['transaction_status'];
    $input_signature = $result['signature_key'];

    // Verifikasi Keamanan (Signature Key) agar tidak bisa dimanipulasi orang lain
    $local_signature = hash("sha512", $order_id . $status_code . $gross_amount . $server_key);

    if ($input_signature === $local_signature) {
        $status_bayar = "Menunggu Pembayaran";

        // Ubah status berdasarkan laporan Midtrans
        if ($transaction_status == 'capture' || $transaction_status == 'settlement') {
            $status_bayar = 'Sudah Bayar';
        } else if ($transaction_status == 'pending') {
            $status_bayar = 'Menunggu Pembayaran';
        } else if ($transaction_status == 'deny' || $transaction_status == 'expire' || $transaction_status == 'cancel') {
            $status_bayar = 'Dibatalkan';
        }

        // UPDATE DATABASE OTOMATIS
        $koneksi->query("UPDATE pesanan SET status_bayar = '$status_bayar' WHERE id_pesanan = '$order_id'");
    }
}
?>