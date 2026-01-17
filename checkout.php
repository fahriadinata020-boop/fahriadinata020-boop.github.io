<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['pelanggan_login'])) {
    echo "<script>alert('Silahkan login terlebih dahulu.'); location='login_pelanggan.php';</script>";
    exit();
}
if (empty($_SESSION['keranjang'])) { header('Location: index.php'); exit(); }

$total_bayar = 0;
foreach ($_SESSION['keranjang'] as $item) {
    $total_bayar += (int)$item['harga'] * (int)$item['jumlah']; 
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran Aman | Miedhohir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script type="text/javascript" src="https://app.midtrans.com/snap/snap.js" data-client-key="Mid-client-O_NeXjBrodPBzX9m"></script>
</head>
<body class="bg-light">
    <div class="container my-5 text-center">
        <div class="card shadow border-0 p-5 mx-auto" style="max-width: 500px; border-radius: 15px;">
            <h5 class="text-muted mb-2 text-uppercase">Total Pesanan</h5>
            <h1 class="fw-bold text-success mb-4">Rp<?= number_format($total_bayar, 0, ',', '.') ?></h1>
            
            <form id="pay-form">
                <input type="hidden" name="nama_pemesan" value="<?= $_SESSION['nama'] ?>">
                <input type="hidden" name="total_bayar" value="<?= $total_bayar ?>">
                <input type="hidden" name="detail_pesanan_json" value='<?= json_encode(array_values($_SESSION['keranjang'])) ?>'>
                <button type="submit" id="pay-button" class="btn btn-primary w-100 py-3 fw-bold fs-5 shadow">BAYAR SEKARANG</button>
            </form>
            <p class="small text-muted mt-3">Sistem Pembayaran Terenkripsi & Aman</p>
        </div>
    </div>

    <script type="text/javascript">
        document.getElementById('pay-form').onsubmit = function(e) {
            e.preventDefault();
            const btn = document.getElementById('pay-button');
            btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Menghubungkan...';

            fetch('proses.php', {
                method: 'POST',
                body: new FormData(this)
            })
            .then(response => response.json())
            .then(data => {
                if(data.token) {
                    window.snap.pay(data.token, {
                        onSuccess: function(result) { window.location.href = 'resi.php?id=' + data.order_id; },
                        onPending: function(result) { window.location.href = 'riwayat.php'; },
                        onError: function(result) { alert("Pembayaran Gagal!"); btn.disabled = false; btn.innerText = "COBA LAGI"; }
                    });
                } else {
                    alert("Error: " + data.error);
                    btn.disabled = false; btn.innerText = "BAYAR SEKARANG";
                }
            });
        };
    </script>
</body>
</html>