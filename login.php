<?php
include 'koneksi.php';
session_start();

if (isset($_POST['login'])) {
    $username = $koneksi->real_escape_string($_POST['username']);
    $password = $koneksi->real_escape_string($_POST['password']);

    $query = "SELECT * FROM user WHERE username='$username' AND password='$password'";
    $result = $koneksi->query($query);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama'] = $user['nama_lengkap'];
        $_SESSION['level'] = $user['level'];

        if ($user['level'] == 'admin') {
            $_SESSION['admin_login'] = true;
            echo "<script>alert('Login Berhasil sebagai Admin'); location='dashboard_admin.php';</script>";
        } 
        // TAMBAHAN LOGIKA KURIR
        elseif ($user['level'] == 'kurir') {
            $_SESSION['kurir_login'] = true;
            echo "<script>alert('Login Berhasil! Selamat Bertugas Kurir.'); location='dashboard_ekspedisi.php';</script>";
        } 
        else {
            $_SESSION['pelanggan_login'] = true;
            $_SESSION['no_hp'] = $user['no_hp'];
            $_SESSION['alamat'] = $user['alamat'];
            echo "<script>alert('Login Berhasil!'); location='index.php';</script>";
        }
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Miedhohir Premium</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --primary: #064e3b; --accent: #10b981; --bg-light: #fdfdfd; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f4f7f5; color: #2d3436; overflow-x: hidden; }
        .login-container { max-width: 450px; margin: 80px auto; background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); padding: 40px; border-radius: 30px; border: 1px solid rgba(255,255,255,0.5); box-shadow: 0 20px 40px rgba(0,0,0,0.05); }
        .btn-login { background: var(--primary); color: white; border-radius: 15px; padding: 12px; font-weight: 700; border: none; transition: 0.3s; }
        .btn-login:hover { background: var(--accent); transform: translateY(-2px); color: white; }
        .input-group-text { background: #f8f9fa; border-right: none; border-radius: 12px 0 0 12px; color: var(--primary); }
        .form-control { border-left: none; border-radius: 0 12px 12px 0; padding: 12px; }
        .form-control:focus { box-shadow: none; border-color: #dee2e6; }
        .register-link { color: var(--primary); text-decoration: none; font-weight: 700; transition: 0.3s; }
        .register-link:hover { color: var(--accent); }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="text-center mb-5">
            <h2 class="fw-800">Selamat Datang</h2>
            <p class="text-muted">Silakan masuk ke akun Anda</p>
        </div>

        <?php if(isset($error)): ?>
            <div class="alert alert-danger py-2 small border-0 shadow-sm mb-4" style="border-radius: 12px;">
                <i class="bi bi-exclamation-circle me-2"></i><?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-4">
                <label class="form-label small fw-600">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-600">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-shield-lock-fill"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" name="login" class="btn btn-login w-100 mb-4">
                Masuk ke Akun <i class="bi bi-arrow-right-short ms-1"></i>
            </button>
        </form>

        <div class="text-center">
            <p class="small text-muted mb-0">Belum bergabung dengan kami?</p>
            <a href="register.php" class="register-link small">Buat akun baru sekarang</a>
        </div>
    </div>
</body>
</html>