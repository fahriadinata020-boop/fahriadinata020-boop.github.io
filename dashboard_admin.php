<?php
include 'koneksi.php';
session_start();

// 1. Proteksi Admin
if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    header("Location: admin.php");
    exit();
}

// Ambil Nama Lengkap Admin yang sedang login
$admin_user = $_SESSION['username'];
$query_admin = $koneksi->query("SELECT nama_lengkap FROM user WHERE username = '$admin_user'");
$data_admin = $query_admin->fetch_assoc();
$nama_admin = $data_admin['nama_lengkap'] ?? 'Administrator';

// 2. Query Statistik (Data Dinamis)
$total_duit = $koneksi->query("SELECT SUM(total_bayar) FROM pesanan WHERE status_bayar = 'Sudah Bayar'")->fetch_row()[0] ?? 0;
$total_sukses = $koneksi->query("SELECT COUNT(*) FROM pesanan WHERE status_bayar = 'Sudah Bayar'")->fetch_row()[0] ?? 0;
$total_pending = $koneksi->query("SELECT COUNT(*) FROM pesanan WHERE status_bayar = 'Belum Bayar'")->fetch_row()[0] ?? 0;

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Miedzohir | Executive Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { 
            --primary: #064e3b; 
            --accent: #fbbf24; 
            --bg: #f4f7f6; 
            --white: #ffffff;
            --sidebar-width: 280px;
        }
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--bg); 
            color: #2d3748;
            overflow-x: hidden;
        }

        .sidebar { 
            height: 100vh; 
            background: linear-gradient(180deg, #064e3b 0%, #032b21 100%); 
            width: var(--sidebar-width); 
            position: fixed; 
            left: 0; top: 0;
            z-index: 1000;
        }
        
        .sidebar-brand { 
            padding: 45px 35px; 
            font-size: 1.8rem; 
            font-weight: 800; 
            color: var(--white);
            letter-spacing: -1.5px;
        }
        .sidebar-brand span { color: var(--accent); }
        
        .nav-link { 
            color: rgba(255,255,255,0.5); 
            padding: 16px 30px; 
            margin: 8px 20px;
            border-radius: 16px;
            display: flex; 
            align-items: center; 
            transition: all 0.3s ease;
            font-weight: 600;
            text-decoration: none;
        }
        
        .nav-link i { font-size: 1.3rem; margin-right: 15px; }

        .nav-link:hover { 
            color: var(--white);
            background: rgba(255,255,255,0.1);
            transform: translateX(5px);
        }
        
        .nav-link.active { 
            background: var(--accent);
            color: var(--primary);
            box-shadow: 0 10px 20px rgba(251, 191, 36, 0.2);
        }
        
        .main-content { 
            margin-left: var(--sidebar-width); 
            padding: 40px 50px; 
            min-height: 100vh;
        }

        .header-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            background: var(--white);
            padding: 20px 30px;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.02);
        }
        .welcome-msg h2 { font-weight: 800; color: var(--primary); margin: 0; font-size: 1.7rem; }
        .welcome-msg p { color: #718096; margin: 0; font-size: 0.9rem; }
        .header-logo img { height: 40px; }

        .card-stat {
            background: var(--white);
            border-radius: 24px;
            padding: 28px;
            display: flex;
            align-items: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            transition: all 0.3s ease;
        }
        
        .icon-shape {
            width: 60px; height: 60px;
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.6rem;
            margin-right: 20px;
        }
        .bg-1 { background: #e6fffa; color: #059669; }
        .bg-2 { background: #ebf8ff; color: #3182ce; }
        .bg-3 { background: #fffaf0; color: #dd6b20; }

        .stat-info .label { font-size: 0.85rem; font-weight: 700; color: #a0aec0; text-transform: uppercase; }
        .stat-info .value { font-size: 1.6rem; font-weight: 800; color: #1a202c; }

        .content-card {
            background: var(--white);
            border-radius: 24px;
            padding: 45px 35px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        }

        .admin-name { color: var(--accent); text-transform: capitalize; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in { animation: fadeIn 0.5s ease forwards; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">MIEDZOHIR<span>.</span></div>
    <nav class="nav flex-column">
        <a class="nav-link <?= ($page == 'dashboard') ? 'active' : '' ?>" href="dashboard_admin.php?page=dashboard">
            <i class="bi bi-grid-1x2-fill"></i> Overview
        </a>
        <a class="nav-link <?= ($page == 'pesanan') ? 'active' : '' ?>" href="dashboard_admin.php?page=pesanan">
            <i class="bi bi-receipt-cutoff"></i> Pesanan
        </a>
        <a class="nav-link <?= ($page == 'produk') ? 'active' : '' ?>" href="dashboard_admin.php?page=produk">
            <i class="bi bi-box-seam-fill"></i> Master Produk
        </a>
        <a class="nav-link <?= ($page == 'kelola_admin') ? 'active' : '' ?>" href="dashboard_admin.php?page=kelola_admin">
            <i class="bi bi-person-badge-fill"></i> Kelola Admin
        </a>
        
        <div style="margin-top: auto; padding: 30px;">
            <a href="logout.php" class="nav-link text-danger m-0 p-3" style="background: rgba(220, 53, 69, 0.1);">
                <i class="bi bi-box-arrow-left"></i> Logout System
            </a>
        </div>
    </nav>
</div>

<div class="main-content">
    
    <div class="header-wrapper">
        <div class="welcome-msg">
            <h2><?= ($page == 'dashboard') ? 'Global Analytics' : ucfirst(str_replace('_', ' ', $page)) . ' Management' ?></h2>
            <p>Sistem terpantau aman & stabil • <?= date('d M Y') ?></p>
        </div>
        <div class="header-logo">
            <img src="assets/cropped-logo-164p-copy.png" alt="Logo" onerror="this.src='https://via.placeholder.com/120x40?text=MIEDZOHIR'">
        </div>
    </div>

    <?php if ($page == 'dashboard'): ?>
        <div class="row g-4 mb-5 fade-in">
            <div class="col-md-4">
                <div class="card-stat">
                    <div class="icon-shape bg-1"><i class="bi bi-currency-dollar"></i></div>
                    <div class="stat-info">
                        <div class="label">Total Revenue</div>
                        <div class="value">Rp<?= number_format($total_duit, 0, ',', '.') ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-stat">
                    <div class="icon-shape bg-2"><i class="bi bi-bag-check-fill"></i></div>
                    <div class="stat-info">
                        <div class="label">Completed Sales</div>
                        <div class="value"><?= $total_sukses ?> <small class="fs-6 fw-normal text-muted">Trx</small></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-stat">
                    <div class="icon-shape bg-3"><i class="bi bi-clock-fill"></i></div>
                    <div class="stat-info">
                        <div class="label">Waiting Payment</div>
                        <div class="value"><?= $total_pending ?> <small class="fs-6 fw-normal text-muted">Orders</small></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="content-card text-center fade-in" style="background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%); border: 1px solid rgba(6, 78, 59, 0.05);">
            <div class="mb-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-white shadow-sm rounded-circle" style="width: 100px; height: 100px;">
                    <i class="bi bi-person-check-fill text-success" style="font-size: 3rem;"></i>
                </div>
            </div>
            <h3 class="fw-800 mb-2">Selamat Datang Kembali, <span class="admin-name"><?= htmlspecialchars($nama_admin) ?></span>!</h3>
            <p class="text-muted mx-auto mb-4" style="max-width: 600px;">
                Senang melihat Anda lagi. Panel ini memberikan kontrol penuh terhadap transaksi pelanggan dan ketersediaan menu Miedzohir. 
                Semua sistem berjalan dengan optimal.
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="dashboard_admin.php?page=pesanan" class="btn btn-primary rounded-pill px-4">Cek Pesanan Baru</a>
                <a href="dashboard_admin.php?page=produk" class="btn btn-outline-dark rounded-pill px-4">Kelola Menu</a>
            </div>
        </div>

    <?php 
    elseif ($page == 'pesanan'): include 'kelola_pesanan.php'; 
    elseif ($page == 'produk'): include 'kelola_produk.php'; 
    elseif ($page == 'kelola_admin'): include 'kelola_admin.php';
    endif; 
    ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>