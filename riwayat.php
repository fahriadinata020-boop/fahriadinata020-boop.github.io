<?php
include 'koneksi.php'; 
session_start();

// Mengatur zona waktu ke Asia/Jakarta (WIB)
date_default_timezone_set('Asia/Jakarta');

// Proteksi: Jika belum login, alihkan ke login_pelanggan.php
if (!isset($_SESSION['pelanggan_login']) || $_SESSION['pelanggan_login'] !== true) {
    header("Location: login_pelanggan.php");
    exit();
}

$nama_pelanggan = $_SESSION['nama']; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan | Miedhohir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Miedhohir</a>
            <div class="navbar-nav ms-auto">
                <span class="nav-link text-white fw-bold">Halo, <?php echo htmlspecialchars($nama_pelanggan); ?></span>
                <a class="btn btn-outline-light btn-sm ms-3" href="index.php">Kembali ke Toko</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow border-0">
            <div class="card-header bg-white py-3">
                <h4 class="mb-0 fw-bold text-success"><i class="bi bi-clock-history"></i> Riwayat Pesanan Anda</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Tanggal & Waktu</th>
                                <th>Status Bayar</th>
                                <th>Status Pengiriman</th>
                                <th>Total Belanja</th>
                                <th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $query = "SELECT * FROM pesanan WHERE nama_pemesan = ? ORDER BY id_pesanan DESC";
                            $stmt = $koneksi->prepare($query);
                            $stmt->bind_param("s", $nama_pelanggan);
                            $stmt->execute();
                            $result = $stmt->get_result();

                            if ($result && $result->num_rows > 0) {
                                while ($pecah = $result->fetch_assoc()) {
                                    $status_bayar = $pecah['status_bayar'];
                                    $badge_bayar = ($status_bayar == 'Sudah Bayar') ? 'bg-success' : 'bg-warning text-dark';
                                    $waktu_wib = date('d M Y | H:i', strtotime($pecah['tanggal']));
                                    
                                    echo "<tr>";
                                    echo "<td>$no</td>";
                                    echo "<td>$waktu_wib WIB</td>";
                                    echo "<td><span class='badge $badge_bayar'>".$status_bayar."</span></td>";
                                    
                                    echo "<td>";
                                    if ($pecah['status_pengiriman'] == 'Barang Disiapkan') {
                                        echo "<span class='badge bg-warning text-dark'>📦 Barang Disiapkan</span>";
                                    } elseif ($pecah['status_pengiriman'] == 'Barang Dikirim') {
                                        echo "<span class='badge bg-info text-white'>🚚 Barang Dikirim</span>";
                                    } elseif ($pecah['status_pengiriman'] == 'Barang Diterima') {
                                        echo "<span class='badge bg-success'>✅ Barang Diterima</span>";
                                    } else {
                                        echo "<span class='badge bg-secondary'>Menunggu Proses</span>";
                                    }
                                    echo "</td>";

                                    echo "<td class='fw-bold'>Rp".number_format($pecah['total_bayar'], 0, ',', '.')."</td>";
                                    
                                    // BAGIAN OPSI DENGAN TOMBOL LACAK
                                    echo "<td>
                                            <div class='btn-group' role='group'>
                                                <a href='resi.php?id=".$pecah['id_pesanan']."' class='btn btn-info btn-sm text-white shadow-sm'>
                                                    <i class='bi bi-receipt'></i> Resi
                                                </a>
                                                <a href='lacak_pesanan.php?id=".$pecah['id_pesanan']."' class='btn btn-warning btn-sm shadow-sm'>
                                                    <i class='bi bi-geo-alt-fill'></i> Lacak
                                                </a>
                                            </div>
                                          </td>";
                                    echo "</tr>";
                                    $no++;
                                }
                            } else {
                                echo "<tr><td colspan='6' class='text-center py-4 text-muted'>Belum ada transaksi untuk nama: <b>$nama_pelanggan</b></td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>