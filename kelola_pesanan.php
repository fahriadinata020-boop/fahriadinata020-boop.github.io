<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include_once 'koneksi.php';

// Ambil data pesanan terbaru termasuk status pengiriman
$res = $koneksi->query("SELECT * FROM pesanan ORDER BY id_pesanan DESC");
?>

<style>
    /* Styling dasar tabel */
    .table thead th {
        background: #f8fafc;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
        padding: 15px;
        color: #64748b;
        border: none;
    }

    .table tbody td {
        padding: 18px 15px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.95rem;
    }

    /* Status Pill Premium (Status Bayar) */
    .status-pill {
        padding: 6px 14px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.75rem;
        display: inline-block;
        min-width: 110px;
    }
    
    .status-paid { background: #ecfdf5; color: #10b981; border: 1px solid #d1fae5; }
    .status-pending { background: #fffbeb; color: #f59e0b; border: 1px solid #fef3c7; }
    .status-cancel { background: #fef2f2; color: #ef4444; border: 1px solid #fee2e2; }

    /* Shipping Badge (Status Pengiriman) */
    .shipping-badge {
        font-size: 0.7rem;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 6px;
        text-transform: uppercase;
    }
    .ship-preparing { background: #f1f5f9; color: #475569; } /* Kelabu untuk disiapkan */
    .ship-moving { background: #e0f2fe; color: #0284c7; }    /* Biru untuk dikirim */
    .ship-done { background: #f0fdf4; color: #166534; }      /* Hijau untuk diterima */

    .order-id {
        color: #166534;
        background: #f0fdf4;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 0.85rem;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-800 mb-0">Riwayat Pesanan</h4>
        <p class="text-muted small mb-0">Memantau transaksi dan status logistik secara real-time</p>
    </div>
    <div class="text-end">
        <span class="badge bg-success-light text-success rounded-pill px-3 py-2 small">
            <i class="bi bi-dot fs-4 align-middle"></i> Terhubung ke Database
        </span>
    </div>
</div>

<div class="card-custom border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Total Pembayaran</th>
                    <th class="text-center">Status Transaksi</th>
                    <th class="text-center">Logistik Kurir</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($res->num_rows > 0): ?>
                    <?php while($d = $res->fetch_assoc()): 
                        // 1. Logika Status Bayar
                        $s = $d['status_bayar'];
                        if ($s == 'Sudah Bayar') {
                            $class = 'status-paid';
                            $icon = '<i class="bi bi-check-circle-fill me-1"></i>';
                        } elseif ($s == 'Dibatalkan') {
                            $class = 'status-cancel';
                            $icon = '<i class="bi bi-x-circle-fill me-1"></i>';
                        } else {
                            $class = 'status-pending';
                            $icon = '<i class="bi bi-hourglass-split me-1"></i>';
                        }

                        // 2. Logika Status Pengiriman (Dari dashboard ekspedisi)
                        $sp = $d['status_pengiriman'] ?? 'Barang Disiapkan';
                        if ($sp == 'Barang Dikirim') {
                            $ship_class = 'ship-moving';
                            $ship_icon = '<i class="bi bi-truck me-1"></i>';
                        } elseif ($sp == 'Barang Diterima') {
                            $ship_class = 'ship-done';
                            $ship_icon = '<i class="bi bi-house-check-fill me-1"></i>';
                        } else {
                            $ship_class = 'ship-preparing';
                            $ship_icon = '<i class="bi bi-box-seam me-1"></i>';
                        }
                    ?>
                    <tr>
                        <td><span class="order-id fw-800">#<?= $d['id_pesanan'] ?></span></td>
                        <td>
                            <div class="fw-600 text-dark"><?= htmlspecialchars($d['nama_pemesan']) ?></div>
                            <small class="text-muted" style="font-size: 0.75rem;">WA: <?= $d['no_hp'] ?></small>
                        </td>
                        <td>
                            <div class="fw-800 text-dark">Rp<?= number_format($d['total_bayar'], 0, ',', '.') ?></div>
                        </td>
                        <td class="text-center">
                            <span class="status-pill <?= $class ?>">
                                <?= $icon . strtoupper($s) ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="shipping-badge <?= $ship_class ?>">
                                <?= $ship_icon . $sp ?>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">Belum ada pesanan yang masuk.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>