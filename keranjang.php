<?php
session_start();

// --- LOGIKA PEMROSESAN (Tanpa file eksternal) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'update_manual') {
        $id = $_POST['id'];
        $jumlah = (int)$_POST['jumlah'];
        if ($jumlah > 0 && isset($_SESSION['keranjang'][$id])) {
            $_SESSION['keranjang'][$id]['jumlah'] = $jumlah;
        }
    }
    // Refresh halaman agar tidak mengirim ulang form saat F5
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

if (isset($_GET['action'])) {
    if ($_GET['action'] == 'hapus' && isset($_GET['id'])) {
        unset($_SESSION['keranjang'][$_GET['id']]);
    } elseif ($_GET['action'] == 'hapus_semua') {
        $_SESSION['keranjang'] = [];
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
// --- END LOGIKA ---

if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

$total_semua = 0;
$jumlah_item_keranjang = 0;
foreach ($_SESSION['keranjang'] as $item) {
    $jumlah_item_keranjang += $item['jumlah'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart | Miedhohir Premium</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root { --primary: #064e3b; --accent: #10b981; --bg-light: #fdfdfd; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f4f7f5; color: #2d3436; }
        .cart-header { background: linear-gradient(135deg, var(--primary), #0a2d24); padding: 80px 0 120px; color: white; border-radius: 0 0 50px 50px; }
        .main-content { margin-top: -80px; margin-bottom: 80px; }
        .card-custom { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.5); border-radius: 30px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); }
        .cart-item { transition: all 0.3s ease; border-bottom: 1px solid #f1f1f1; padding: 25px; }
        .cart-item:hover { background: #fcfdfc; }
        .product-box { width: 80px; height: 80px; background: #f0f4f2; border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; color: var(--primary); }
        .input-qty-manual { width: 70px !important; text-align: center; border-radius: 10px !important; font-weight: 700; border: 1.5px solid #eee; }
        .price-text { font-size: 0.85rem; color: #a0aec0; font-weight: 500; }
        .subtotal-text { font-size: 1.1rem; font-weight: 800; color: var(--primary); }
        
        .btn-checkout { background: var(--primary); color: white; border: none; padding: 18px; border-radius: 20px; font-weight: 700; width: 100%; transition: 0.4s; display: block; text-align: center; text-decoration: none; }
        .btn-checkout:hover { background: var(--accent); color: white; }
        
        /* Gaya Tombol Lanjut Belanja */
        .btn-continue { 
            background: transparent; 
            color: var(--primary); 
            border: 2px solid var(--primary); 
            padding: 15px; 
            border-radius: 20px; 
            font-weight: 700; 
            width: 100%; 
            transition: 0.3s; 
            display: block; 
            text-align: center; 
            text-decoration: none; 
        }
        .btn-continue:hover { background: #f0f4f2; color: var(--primary); border-color: var(--primary); }
    </style>
</head>
<body>

    <section class="cart-header text-center">
        <div class="container">
            <h1 class="fw-800 display-5">Keranjang <span class="opacity-75">Saya</span></h1>
            <p class="opacity-50">Produk segar dipilih dengan penuh cinta</p>
        </div>
    </section>

    <div class="container main-content">
        <?php if (empty($_SESSION['keranjang'])): ?>
            <div class="card-custom p-5 text-center">
                <div class="py-5">
                    <h2 class="fw-800">Ups! Keranjang Masih Kosong</h2>
                    <a href="index.php" class="btn btn-checkout d-inline-block w-auto px-5 mt-4">Mulai Belanja</a>
                </div>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card-custom mb-4">
                        <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-800">Daftar Pesanan</h5>
                            <a href="?action=hapus_semua" class="btn btn-sm text-danger fw-bold" onclick="return confirm('Kosongkan keranjang?');">Reset</a>
                        </div>
                        <div class="cart-list">
                            <?php foreach ($_SESSION['keranjang'] as $id => $item): 
                                $subtotal = $item['harga'] * $item['jumlah'];
                                $total_semua += $subtotal;
                            ?>
                                <div class="cart-item">
                                    <div class="row align-items-center">
                                        <div class="col-3 col-md-2">
                                            <div class="product-box shadow-sm"><i class="bi bi-egg-fried"></i></div>
                                        </div>
                                        <div class="col-9 col-md-3">
                                            <h6 class="fw-800 mb-1"><?php echo $item['nama']; ?></h6>
                                            <span class="price-text">Rp<?php echo number_format($item['harga'], 0, ',', '.'); ?></span>
                                        </div>
                                        <div class="col-7 col-md-4 mt-3 mt-md-0">
                                            <form action="" method="POST" class="d-flex">
                                                <input type="hidden" name="action" value="update_manual">
                                                <input type="hidden" name="id" value="<?php echo $id; ?>">
                                                <input type="number" name="jumlah" class="form-control input-qty-manual" 
                                                       value="<?php echo $item['jumlah']; ?>" min="1" 
                                                       onchange="this.form.submit()">
                                            </form>
                                        </div>
                                        <div class="col-4 col-md-2 text-end">
                                            <div class="subtotal-text">Rp<?php echo number_format($subtotal, 0, ',', '.'); ?></div>
                                        </div>
                                        <div class="col-1 text-end">
                                            <a href="?action=hapus&id=<?php echo $id; ?>" class="text-danger" onclick="return confirm('Hapus?');">
                                                <i class="bi bi-trash-fill"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card-custom p-4">
                        <h5 class="fw-800 mb-4">Ringkasan Total</h5>
                        <div class="p-4 bg-light rounded-4 mb-4">
                            <span class="text-muted small d-block mb-1">Total Bayar</span>
                            <h2 class="fw-800 mb-0" style="color: var(--primary);">Rp<?php echo number_format($total_semua, 0, ',', '.'); ?></h2>
                        </div>
                        
                        <a href="checkout.php" class="btn btn-checkout mb-3">Checkout <i class="bi bi-arrow-right-short"></i></a>
                        
                        <a href="index.php" class="btn-continue">
                            <i class="bi bi-cart-plus me-2"></i> Lanjut Belanja
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>