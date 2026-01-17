<?php
include 'koneksi.php';
session_start();

if (!isset($_GET['id'])) { header("Location: index.php"); exit(); }
$id = (int)$_GET['id'];

// 1. Ambil data pesanan
$query = $koneksi->query("SELECT * FROM pesanan WHERE id_pesanan = $id");
$data = $query->fetch_assoc();

if (!$data) { die("Pesanan tidak ditemukan!"); }

// 2. LOGIKA KIRIM WA (Hanya dikirim jika status baru saja berubah menjadi Sudah Bayar)
if ($data['status_bayar'] !== 'Sudah Bayar') {
    // Update status di database lokal
    $koneksi->query("UPDATE pesanan SET status_bayar = 'Sudah Bayar' WHERE id_pesanan = $id");
    
    // --- INTEGRASI API FONNTE ---
    $token = "o72ZJgyjzkNUDspJwxVE"; 
    $no_hp_wa = $data['no_hp']; 
    $nama_pembeli = $data['nama_pemesan'];
    $total = number_format($data['total_bayar'], 0, ',', '.');

    $pesan_wa = "Halo *$nama_pembeli*!\n\nPembayaran untuk pesanan *#$id* sebesar *Rp$total* telah berhasil kami terima. ✅\n\nPesanan Anda akan segera kami proses. Terima kasih!";

    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://api.fonnte.com/send',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => array(
            'target' => $no_hp_wa,
            'message' => $pesan_wa,
        ),
        CURLOPT_HTTPHEADER => array("Authorization: $token"),
    ));
    curl_exec($curl);
    curl_close($curl);
    // --- END API ---

    $data['status_bayar'] = 'Sudah Bayar';
}

$items = json_decode($data['detail_pesanan'], true) ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resi #<?= $id ?> | Miedhohir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f8fafc; font-family: sans-serif; }
        .receipt-card { max-width: 450px; margin: 40px auto; background: #fff; border-radius: 24px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); padding: 30px; }
        .status-pill { padding: 12px; border-radius: 12px; font-weight: 800; text-align: center; margin-bottom: 25px; background: #dcfce7; color: #166534; }
    </style>
</head>
<body>
    <div class="receipt-card">
        <div class="text-center mb-4">
            <h3 class="fw-bold m-0 text-success">MIEDHOHIR</h3>
            <p class="text-muted small">Struk Pembayaran Resmi</p>
        </div>

        <div class="status-pill">
            <i class="bi bi-check-circle-fill me-2"></i>PEMBAYARAN BERHASIL
        </div>

        <div class="row small mb-2">
            <div class="col-6 text-muted">No. Pesanan</div>
            <div class="col-6 text-end fw-bold">#<?= $id ?></div>
            <div class="col-6 text-muted">Pelanggan</div>
            <div class="col-6 text-end fw-bold"><?= htmlspecialchars($data['nama_pemesan']) ?></div>
        </div>

        <hr style="border-top: 2px dashed #e2e8f0;">

        <?php foreach ($items as $it): ?>
            <div class="d-flex justify-content-between small mb-2">
                <span><?= htmlspecialchars($it['nama'] ?? 'Item') ?> (x<?= $it['jumlah'] ?>)</span>
                <span class="fw-bold">Rp<?= number_format(($it['harga'] ?? 0) * $it['jumlah'], 0, ',', '.') ?></span>
            </div>
        <?php endforeach; ?>

        <hr style="border-top: 2px dashed #e2e8f0;">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <span class="fw-bold fs-5">TOTAL</span>
            <span class="fw-bold fs-4 text-success">Rp<?= number_format($data['total_bayar'], 0, ',', '.') ?></span>
        </div>

        <div class="d-grid gap-2 d-print-none">
            <button onclick="window.print()" class="btn btn-success fw-bold py-2">Cetak Struk</button>
            <a href="index.php" class="btn btn-outline-secondary fw-bold py-2">Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>