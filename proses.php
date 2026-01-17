<?php
include 'koneksi.php'; 
session_start();

// 1. SET TIMEZONE KE WIB
date_default_timezone_set('Asia/Jakarta');

// Aktifkan error reporting hanya untuk debugging jika diperlukan
// Jika sudah lancar, bisa diubah ke 0 kembali
error_reporting(E_ALL);
header('Content-Type: application/json');

if (isset($_POST['nama_pemesan'])) {
    $nama_pemesan = $_POST['nama_pemesan'];
    $no_hp        = $_SESSION['no_hp'] ?? '0812345678'; 
    $total_bayar  = (int)$_POST['total_bayar'];
    $detail_json  = $_POST['detail_pesanan_json'];
    $tanggal      = date('Y-m-d H:i:s'); 
    
    // Decode detail pesanan
    $items = json_decode($detail_json, true);

    // --- MULAI TRANSAKSI DATABASE ---
    $koneksi->begin_transaction();

    try {
        // Sinkronisasi zona waktu MySQL
        $koneksi->query("SET time_zone = '+07:00'");

        // 1. Simpan ke database lokal
        $sql = "INSERT INTO pesanan (nama_pemesan, no_hp, tanggal, total_bayar, status_bayar, detail_pesanan) VALUES (?, ?, ?, ?, 'Menunggu Pembayaran', ?)";
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param("sssis", $nama_pemesan, $no_hp, $tanggal, $total_bayar, $detail_json);
        
        if (!$stmt->execute()) {
            throw new Exception("Gagal menyimpan data pesanan ke database.");
        }

        $db_id = $koneksi->insert_id;

        // 2. LOGIKA KURANGI STOK
        foreach ($_SESSION['keranjang'] as $id_produk => $item) {
            $jumlah_beli = (int)$item['jumlah'];

            // Lock row untuk mencegah race condition (FOR UPDATE)
            $ambil_stok = $koneksi->query("SELECT stok FROM produk WHERE id = '$id_produk' FOR UPDATE");
            $data_stok = $ambil_stok->fetch_assoc();

            if (!$data_stok || $data_stok['stok'] < $jumlah_beli) {
                throw new Exception("Maaf, stok untuk " . $item['nama'] . " tidak mencukupi.");
            }

            $update_stok = $koneksi->query("UPDATE produk SET stok = stok - $jumlah_beli WHERE id = '$id_produk'");
            if (!$update_stok) {
                throw new Exception("Gagal memperbarui stok produk.");
            }
        }

        // 3. Kredensial Midtrans (PASTIKAN SERVER KEY INI VALID UNTUK PRODUCTION)
        $server_key = trim('Mid-server-JeV5Qo3SBTLVWxZmYxQNIOM_');
        $url = "https://app.midtrans.com/snap/v1/transactions";

        $payload = [
            'transaction_details' => [
                'order_id' => 'MID-PROD-' . $db_id . '-' . time(),
                'gross_amount' => $total_bayar,
            ],
            'customer_details' => [
                'first_name' => $nama_pemesan,
                'phone' => $no_hp,
            ]
        ];

        // 4. Request ke Midtrans via CURL (DENGAN PERBAIKAN TIMEOUT & SSL)
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json',
            'Authorization: Basic ' . base64_encode($server_key . ':')
        ]);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        
        // PERBAIKAN UTAMA: Mengatasi lelet di localhost
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Abaikan verifikasi SSL sementara
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);    // Batas waktu koneksi 10 detik
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);           // Batas waktu respon 20 detik

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if (curl_errno($ch)) {
            throw new Exception("Koneksi ke Midtrans Gagal: " . curl_error($ch));
        }
        
        $data_res = json_decode($response, true);
        curl_close($ch);

        if ($http_code == 201 && isset($data_res['token'])) {
            // JIKA SEMUA BERHASIL
            $koneksi->commit(); 
            unset($_SESSION['keranjang']);
            echo json_encode([
                'success' => true,
                'token' => $data_res['token'],
                'order_id' => $db_id
            ]);
        } else {
            $msg = $data_res['error_messages'][0] ?? 'Respon Midtrans tidak valid.';
            throw new Exception("Midtrans Error: " . $msg);
        }

    } catch (Exception $e) {
        $koneksi->rollback(); 
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
    
    exit();
}
?>