<?php
include 'koneksi.php';
session_start();

// PROTEKSI HALAMAN: Hanya admin/kurir yang bisa masuk
if (!isset($_SESSION['level']) || ($_SESSION['level'] != 'kurir' && $_SESSION['level'] != 'admin')) {
    echo "<script>alert('Akses Ditolak! Silakan login kembali.'); location='login.php';</script>";
    exit();
}

// Proses Update Status & Kirim WA Otomatis
if (isset($_POST['update_ekspedisi'])) {
    $id = $_POST['id_pesanan'];
    $status_baru = $_POST['status_baru'];
    
    // 1. Update status pengiriman di database
    $koneksi->query("UPDATE pesanan SET status_pengiriman = '$status_baru' WHERE id_pesanan = $id");

    // 2. Ambil data terbaru untuk kirim WA
    $ambil = $koneksi->query("SELECT * FROM pesanan WHERE id_pesanan = $id");
    $data = $ambil->fetch_assoc();
    $no_hp = $data['no_hp'];
    $nama = $data['nama_pemesan'];

    $token = "o72ZJgyjzkNUDspJwxVE";
    
    // 3. Logika Pesan WA Berdasarkan Status
    if ($status_baru == 'Barang Dikirim') {
        $pesan = "Halo *$nama*, paket Anda #MDH-$id sedang *DALAM PERJALANAN* oleh kurir J&T. Mohon ditunggu ya! 🚚";
    } elseif ($status_baru == 'Barang Diterima') {
        $pesan = "Halo *$nama*, paket Anda #MDH-$id telah *DITERIMA*. Terima kasih sudah berbelanja di Miedhohir! 🍜✅";
    } else {
        $pesan = "Halo *$nama*, paket Anda #MDH-$id sedang *DISIAPKAN* oleh tim kami. ✨";
    }

    // 4. Eksekusi Pengiriman WA via Fonnte
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://api.fonnte.com/send',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => array('target' => $no_hp, 'message' => $pesan),
        CURLOPT_HTTPHEADER => array("Authorization: $token"),
    ));
    curl_exec($curl);
    curl_close($curl);

    echo "<script>alert('Status Berhasil Diperbarui & Notifikasi WA Terkirim!'); location='dashboard_ekspedisi.php';</script>";
}

// QUERY AMBIL DATA
$ambil_pesanan = $koneksi->query("SELECT p.*, u.alamat AS alamat_cadangan 
    FROM pesanan p 
    LEFT JOIN user u ON p.nama_pemesan = u.nama_lengkap 
    WHERE p.status_bayar = 'Sudah Bayar' 
    ORDER BY p.id_pesanan DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Command Center | J&T Miedzohir Express</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --jnt-red: #e60012; --jnt-dark: #212529; --jnt-gray: #f8f9fa; }
        body { background-color: #f0f2f5; font-family: 'Inter', 'Segoe UI', sans-serif; }
        .navbar-jnt { background: linear-gradient(135deg, var(--jnt-red) 0%, #b3000e 100%); color: white; padding: 0.8rem 1rem; border-bottom: 4px solid #ffcc00; }
        .card-express { border: none; border-radius: 15px; overflow: hidden; transition: 0.3s; background: white; }
        .card-express:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .card-header-jnt { background: var(--jnt-gray); border-bottom: 1px solid #eee; padding: 12px 20px; }
        .resi-tag { background: #fee2e2; color: var(--jnt-red); font-weight: 800; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem; border: 1px solid #fecaca; }
        .status-badge { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; padding: 5px 10px; border-radius: 8px; }
        .bg-preparing { background-color: #fff7ed; color: #c2410c; }
        .bg-shipping { background-color: #eff6ff; color: #1d4ed8; }
        .bg-received { background-color: #f0fdf4; color: #15803d; }
        .info-label { font-size: 0.7rem; color: #94a3b8; text-transform: uppercase; font-weight: 700; margin-bottom: 2px; }
        .info-value { font-size: 0.9rem; color: #1e293b; font-weight: 600; margin-bottom: 12px; line-height: 1.4; }
        .icon-circle { width: 32px; height: 32px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--jnt-red); margin-right: 12px; }
        .btn-update-jnt { background: var(--jnt-red); color: white; border: none; font-weight: 700; border-radius: 8px; }
        .logout-link { color: white; text-decoration: none; font-weight: 600; font-size: 0.9rem; padding: 5px 15px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.4); transition: 0.3s; }
        .logout-link:hover { background: white; color: var(--jnt-red); }
    </style>
</head>
<body>

<nav class="navbar-jnt shadow-sm sticky-top">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <i class="bi bi-box-seam-fill fs-3 me-2 text-warning"></i>
            <div>
                <h5 class="m-0 fw-bold">J&T MIEDZOHIR</h5>
                <small class="opacity-75" style="font-size: 0.7rem;">Kurir: <?= $_SESSION['nama'] ?></small>
            </div>
        </div>
        
        <div class="d-flex align-items-center gap-3">
            <div class="d-none d-md-block text-end me-2">
                <small class="d-block opacity-75" style="font-size: 0.65rem;">Sesi Aktif</small>
                <span class="fw-bold" style="font-size: 0.85rem;"><?= date('H:i') ?> WIB</span>
            </div>
            <a href="logout.php" class="logout-link" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </a>
        </div>
    </div>
</nav>

<div class="container my-4">
    <div class="row g-4">
        <?php while($row = $ambil_pesanan->fetch_assoc()): 
            $status = $row['status_pengiriman'] ?? 'Barang Disiapkan';
            $badge_class = ($status == 'Barang Dikirim') ? 'bg-shipping' : (($status == 'Barang Diterima') ? 'bg-received' : 'bg-preparing');
            $alamat_fix = !empty($row['alamat']) ? $row['alamat'] : $row['alamat_cadangan'];
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="card card-express shadow-sm h-100">
                <div class="card-header-jnt d-flex justify-content-between align-items-center">
                    <span class="resi-tag">#MDH-<?= $row['id_pesanan'] ?></span>
                    <span class="status-badge <?= $badge_class ?>"><?= $status ?></span>
                </div>
                
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="icon-circle"><i class="bi bi-person-badge"></i></div>
                        <div>
                            <div class="info-label">Customer / Penerima</div>
                            <div class="info-value"><?= htmlspecialchars($row['nama_pemesan']) ?></div>
                        </div>
                    </div>

                    <div class="d-flex align-items-start">
                        <div class="icon-circle"><i class="bi bi-geo-alt"></i></div>
                        <div>
                            <div class="info-label">Alamat Pengiriman</div>
                            <div class="info-value">
                                <?php if ($alamat_fix): ?>
                                    <?= htmlspecialchars($alamat_fix) ?>
                                <?php else: ?>
                                    <span class="text-danger small italic">Alamat tidak ditemukan (Profil User Kosong)</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-6 border-end">
                            <div class="info-label">Layanan</div>
                            <div class="info-value text-danger">
                                <i class="bi bi-lightning-charge-fill"></i> J&T Express
                            </div>
                        </div>
                        <div class="col-6 ps-3">
                            <div class="info-label">WhatsApp</div>
                            <div class="info-value"><?= $row['no_hp'] ?></div>
                        </div>
                    </div>

                    <hr class="my-3 opacity-50">

                    <form method="POST">
                        <input type="hidden" name="id_pesanan" value="<?= $row['id_pesanan'] ?>">
                        <div class="input-group">
                            <select name="status_baru" class="form-select form-select-sm shadow-none">
                                <option value="Barang Disiapkan" <?= $status == 'Barang Disiapkan' ? 'selected' : '' ?>>Disiapkan</option>
                                <option value="Barang Dikirim" <?= $status == 'Barang Dikirim' ? 'selected' : '' ?>>Dikirim</option>
                                <option value="Barang Diterima" <?= $status == 'Barang Diterima' ? 'selected' : '' ?>>Diterima</option>
                            </select>
                            <button type="submit" name="update_ekspedisi" class="btn btn-sm btn-update-jnt px-3">UPDATE</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<footer class="text-center py-4 text-muted small">
    &copy; <?= date('Y') ?> Miedzohir Express System.
</footer>

</body>
</html>