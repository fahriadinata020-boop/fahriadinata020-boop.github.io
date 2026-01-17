<?php
include 'koneksi.php';
session_start();

// Jika sudah login, lempar ke index sesuai level
if (isset($_SESSION['pelanggan_login'])) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['login'])) {
    $username = $koneksi->real_escape_string($_POST['username']);
    $password = $koneksi->real_escape_string($_POST['password']);

    // Mengambil data dari tabel user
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
        } else {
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
    <title>Login Pelanggan | Miedhohir Premium</title>
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@300;500;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --brand-green: #064e3b;
            --brand-accent: #fbbf24;
        }

        body {
            font-family: 'Urbanist', sans-serif;
            background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            margin: 0;
        }

        /* Dekorasi Background Bulat */
        body::before {
            content: "";
            position: absolute;
            width: 400px;
            height: 400px;
            background: var(--brand-green);
            opacity: 0.05;
            border-radius: 50%;
            top: -100px;
            left: -100px;
        }

        .login-container {
            z-index: 10;
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 35px;
            box-shadow: 0 25px 50px -12px rgba(6, 78, 59, 0.15);
            padding: 45px;
        }

        .brand-logo {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--brand-green);
            letter-spacing: -1.5px;
            margin-bottom: 5px;
        }

        .brand-logo span { color: var(--brand-accent); }

        .form-label {
            font-weight: 700;
            font-size: 0.8rem;
            color: #475569;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .input-group {
            background: #f8fafc;
            border-radius: 18px;
            transition: all 0.3s ease;
            border: 1.5px solid #e2e8f0;
            overflow: hidden;
        }

        .input-group:focus-within {
            border-color: var(--brand-green);
            box-shadow: 0 0 0 4px rgba(6, 78, 59, 0.05);
            background: #fff;
        }

        .input-group-text {
            background: transparent;
            border: none;
            padding-left: 20px;
            color: #94a3b8;
        }

        .form-control {
            background: transparent;
            border: none;
            padding: 15px 20px 15px 10px;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .form-control:focus {
            box-shadow: none;
            background: transparent;
        }

        .btn-login {
            background: var(--brand-green);
            color: white;
            border: none;
            border-radius: 18px;
            padding: 16px;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            margin-top: 15px;
        }

        .btn-login:hover {
            background: #053f30;
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(6, 78, 59, 0.2);
            color: white;
        }

        .register-link {
            color: var(--brand-green);
            font-weight: 700;
            text-decoration: none;
            transition: 0.2s;
        }

        .register-link:hover {
            color: #166534;
            text-decoration: underline;
        }

        .fade-up {
            animation: fadeInUp 0.8s ease-out;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .back-home {
            position: absolute;
            top: 20px;
            left: 20px;
            color: var(--brand-green);
            text-decoration: none;
            font-weight: 700;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }
    </style>
</head>
<body>

<a href="index.php" class="back-home">
    <i class="bi bi-arrow-left"></i> Kembali Beranda
</a>

<div class="login-container fade-up">
    <div class="login-card">
        <div class="text-center mb-5">
            <h1 class="brand-logo">MIEDZOHIR<span>.</span></h1>
            <p class="text-muted fw-medium" style="letter-spacing: 2px; font-size: 0.75rem; text-transform: uppercase;">Premium Fresh Noodles</p>
        </div>

        <?php if(isset($error)): ?>
            <div class="alert alert-danger d-flex align-items-center border-0 rounded-4 mb-4 small" role="alert" style="background-color: #fee2e2; color: #b91c1c;">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                <div><?php echo $error; ?></div>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-4">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-circle"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autocomplete="off">
                </div>
            </div>

            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <label class="form-label">Password</label>
                </div>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-shield-lock-fill"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" name="login" class="btn btn-login w-100 mb-4">
                Masuk Sekarang <i class="bi bi-arrow-right-short ms-1"></i>
            </button>
        </form>

        <div class="text-center">
            <p class="small text-muted mb-0">Belum punya akun?</p>
            <a href="register.php" class="register-link small">Buat akun pelanggan baru</a>
        </div>
    </div>
    
    <p class="text-center mt-4 text-muted small" style="opacity: 0.6;">
        &copy; 2026 Miedhohir Group. Kedamaian dalam setiap suapan.
    </p>
</div>

</body>
</html>