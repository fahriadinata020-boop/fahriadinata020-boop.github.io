<?php
include 'koneksi.php';
session_start();

// 1. Cek apakah pelanggan sudah login
if (!isset($_SESSION['pelanggan_login']) || $_SESSION['pelanggan_login'] !== true) {
    header("Location: login_pelanggan.php");
    exit();
}

// 2. Ambil data user
// Catatan: Pastikan saat login, $_SESSION['username'] sudah diset.
$username = $_SESSION['username'] ?? ''; 
$query_user = $koneksi->query("SELECT * FROM user WHERE username = '$username'");
$user = $query_user->fetch_assoc();
$id_user = $user['id_user'];

// 3. Logika Update Data
if (isset($_POST['update_profil'])) {
    $nama = $koneksi->real_escape_string($_POST['nama_lengkap']);
    $no_hp = $koneksi->real_escape_string($_POST['no_hp']);
    $alamat = $koneksi->real_escape_string($_POST['alamat']);
    $password_baru = $koneksi->real_escape_string($_POST['password']);

    // Update query dasar
    $sql = "UPDATE user SET nama_lengkap='$nama', no_hp='$no_hp', alamat='$alamat'";
    
    // Jika password diisi, tambahkan ke query
    if (!empty($password_baru)) {
        $sql .= ", password='$password_baru'";
    }

    $sql .= " WHERE id_user='$id_user'";
    
    if ($koneksi->query($sql)) {
        // Update session nama agar di navbar langsung berubah
        $_SESSION['nama'] = $nama;
        
        // ALERT DAN REDIRECT KE DASHBOARD (index.php)
        echo "<script>
                alert('Profil berhasil diperbarui!');
                window.location.href='index.php';
              </script>";
        exit();
    } else {
        echo "<script>alert('Gagal memperbarui profil.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setting Profil | Miedhohir</title>
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Urbanist', sans-serif; background-color: #f8fafc; color: #1e293b; }
        .card-profil { border: none; border-radius: 30px; box-shadow: 0 20px 50px rgba(0,0,0,0.05); overflow: hidden; }
        .bg-gradient-brand { background: linear-gradient(135deg, #064e3b, #065f46); padding: 40px; color: white; }
        .form-control { border-radius: 12px; padding: 12px 15px; border: 1px solid #e2e8f0; background-color: #f1f5f9; }
        .form-control:focus { background-color: #fff; box-shadow: 0 0 0 4px rgba(6, 78, 59, 0.1); border-color: #064e3b; }
        .btn-save { background-color: #064e3b; color: white; border-radius: 15px; padding: 15px; font-weight: 700; border: none; transition: 0.3s; }
        .btn-save:hover { background-color: #053f30; transform: translateY(-2px); color: white; }
        .fw-800 { font-weight: 800; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <a href="index.php" class="text-decoration-none text-dark small fw-bold mb-3 d-inline-block">
                <i class="bi bi-arrow-left me-1"></i> KEMBALI KE DASHBOARD
            </a>

            <div class="card card-profil">
                <div class="bg-gradient-brand text-center">
                    <div class="mb-3">
                        <i class="bi bi-person-circle display-4"></i>
                    </div>
                    <h3 class="fw-800 mb-1">Pengaturan Profil</h3>
                    <p class="opacity-75 mb-0">Kelola informasi akun Anda</p>
                </div>
                
                <form action="" method="POST" class="p-4 p-md-5 bg-white">
                    <div class="mb-3">
                        <label class="form-label small fw-800 text-muted text-uppercase">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($user['nama_lengkap']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-800 text-muted text-uppercase">Nomor WhatsApp</label>
                        <div class="input-group">
                            <span class="input-group-text border-0 bg-light">62</span>
                            <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($user['no_hp']); ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-800 text-success text-uppercase"><i class="bi bi-truck me-1"></i> Alamat Pengiriman</label>
                        <textarea name="alamat" class="form-control" rows="3" required><?= htmlspecialchars($user['alamat']); ?></textarea>
                    </div>

                    <hr class="my-4 opacity-50">

                    <div class="mb-4">
                        <label class="form-label small fw-800 text-muted text-uppercase">Ganti Password (Kosongkan jika tidak diubah)</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••">
                    </div>

                    <button type="submit" name="update_profil" class="btn btn-save w-100 shadow-sm">
                        SIMPAN PERUBAHAN <i class="bi bi-check2-circle ms-2"></i>
                    </button>
                </form>
            </div>
            <p class="text-center text-muted small mt-4">© 2026 Miedhohir Premium Noodle</p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>