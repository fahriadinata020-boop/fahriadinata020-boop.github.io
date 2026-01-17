<?php
include 'koneksi.php';

if (isset($_POST['register'])) {
    $username = $koneksi->real_escape_string($_POST['username']);
    $password = $koneksi->real_escape_string($_POST['password']);
    $nama = $koneksi->real_escape_string($_POST['nama_lengkap']);
    $no_hp_raw = $koneksi->real_escape_string($_POST['no_hp']);
    $alamat = $koneksi->real_escape_string($_POST['alamat']);

    // Normalisasi nomor HP ke format 62
    $no_hp_wa = "62" . ltrim($no_hp_raw, '0');

    // Cek apakah username sudah ada
    $cek_user = $koneksi->query("SELECT * FROM user WHERE username='$username'");
    if($cek_user->num_rows > 0) {
        $error = "Username sudah digunakan, silakan pilih yang lain.";
    } else {
        // Query Simpan ke Database
        $query = "INSERT INTO user (username, password, nama_lengkap, no_hp, alamat, level) 
                  VALUES ('$username', '$password', '$nama', '$no_hp_wa', '$alamat', 'pelanggan')";
        
        if($koneksi->query($query)) {
            
            // --- INTEGRASI API FONNTE DENGAN TOKEN ANDA ---
            $token = "o72ZJgyjzkNUDspJwxVE"; 
            $pesan_wa = "Halo *$nama*!\n\nSelamat, pendaftaran di *Miedhohir* berhasil. 🎉\n\n"
                      . "*Detail Akun:*\n"
                      . "• Username: $username\n"
                      . "• No. WA: +$no_hp_wa\n\n"
                      . "Silakan login untuk memesan mie premium kami!";

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://api.fonnte.com/send',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => array(
                    'target' => $no_hp_wa,
                    'message' => $pesan_wa,
                    'delay' => '2',
                ),
                CURLOPT_HTTPHEADER => array(
                    "Authorization: $token"
                ),
            ));

            $response = curl_exec($curl);
            curl_close($curl);
            
            $result = json_decode($response, true);
            
            // Cek Status Pengiriman
            if (isset($result['status']) && $result['status'] == true) {
                echo "<script>alert('Pendaftaran Berhasil! Detail login telah dikirim ke WA.'); location='login_pelanggan.php';</script>";
            } else {
                // Memberitahu jika WA gagal (misal: Device Belum Scan QR/Disconnected)
                $alasan = isset($result['reason']) ? $result['reason'] : "Perangkat Disconnected";
                echo "<script>alert('Akun terdaftar, namun WA gagal dikirim. Alasan: $alasan'); location='login_pelanggan.php';</script>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Miedhohir | Premium Fresh Noodles</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --brand-green: #064e3b; --brand-accent: #10b981; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: linear-gradient(rgba(6, 78, 59, 0.85), rgba(6, 78, 59, 0.95)), url('https://images.unsplash.com/photo-1612929633738-8fe44f7ec841?auto=format&fit=crop&q=80&w=1920'); background-size: cover; background-attachment: fixed; min-height: 100vh; display: flex; align-items: center; padding: 40px 0; }
        .reg-card { background: rgba(255, 255, 255, 0.95); border-radius: 30px; box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3); overflow: hidden; }
        .reg-header { background: var(--brand-green); padding: 40px 30px; text-align: center; color: white; }
        .btn-reg { background: var(--brand-green); color: white; padding: 14px; border-radius: 15px; font-weight: 700; border: none; width: 100%; }
        .form-control { border-radius: 15px; padding: 12px 18px; background: #f8fafc; }
        .input-group-text { background: #f8fafc; border-radius: 15px 0 0 15px; color: #94a3b8; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8">
                <div class="card reg-card border-0">
                    <div class="reg-header">
                        <h3 class="fw-800">Daftar Akun</h3>
                        <p class="small opacity-75 mb-0">Detail login akan dikirim otomatis via WhatsApp</p>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <?php if(isset($error)): ?><div class="alert alert-danger small"><?php echo $error; ?></div><?php endif; ?>
                        <form method="POST">
                            <div class="row g-3">
                                <div class="col-md-6"><label class="form-label small fw-bold">USERNAME</label><input type="text" name="username" class="form-control" required></div>
                                <div class="col-md-6"><label class="form-label small fw-bold">PASSWORD</label><input type="password" name="password" class="form-control" required></div>
                                <div class="col-12"><label class="form-label small fw-bold">NAMA LENGKAP</label><input type="text" name="nama_lengkap" class="form-control" required></div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold">NOMOR WHATSAPP</label>
                                    <div class="input-group">
                                        <span class="input-group-text">+62</span>
                                        <input type="tel" name="no_hp" class="form-control" placeholder="812345678" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                                    </div>
                                </div>
                                <div class="col-12"><label class="form-label small fw-bold">ALAMAT</label><textarea name="alamat" rows="2" class="form-control" required></textarea></div>
                            </div>
                            <button type="submit" name="register" class="btn btn-reg mt-4">BUAT AKUN SEKARANG</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>