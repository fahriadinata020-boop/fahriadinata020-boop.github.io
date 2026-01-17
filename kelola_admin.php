<?php
// Proteksi fail
if (!isset($_SESSION['admin_login'])) { exit("Akses Ditolak"); }

// PROSES TAMBAH ADMIN
if (isset($_POST['simpan_admin'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $user = mysqli_real_escape_string($koneksi, $_POST['username']);
    $pass = mysqli_real_escape_string($koneksi, $_POST['password']);
    $hp   = mysqli_real_escape_string($koneksi, $_POST['no_hp']);

    $cek = $koneksi->query("SELECT * FROM user WHERE username='$user'");
    if ($cek->num_rows > 0) {
        echo "<script>alert('Error: Username sudah digunakan!');</script>";
    } else {
        $koneksi->query("INSERT INTO user (username, password, nama_lengkap, no_hp, level) 
                         VALUES ('$user', '$pass', '$nama', '$hp', 'admin')");
        echo "<script>alert('Admin Baru Berhasil Ditambahkan!'); location='dashboard_admin.php?page=admin_list';</script>";
    }
}

// PROSES HAPUS ADMIN
if (isset($_GET['hapus'])) {
    $id_h = $_GET['hapus'];
    $koneksi->query("DELETE FROM user WHERE id_user = '$id_h' AND level = 'admin'");
    echo "<script>alert('Admin Berhasil Dihapus!'); location='dashboard_admin.php?page=admin_list';</script>";
}
?>

<style>
    .table-admin thead th { background: #f8fafc; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px; padding: 15px; color: #64748b; border: none; }
    .table-admin tbody td { padding: 15px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }
    .btn-add { background: var(--primary); color: white; border-radius: 12px; padding: 10px 20px; font-weight: 600; border: none; }
    .avatar-circle { width: 40px; height: 40px; background: #e6fffa; color: #059669; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-weight: 800; margin-right: 15px; }
</style>

<div class="d-flex justify-content-between align-items-center mb-4 fade-in">
    <div>
        <h4 class="fw-800 mb-0">Manajemen Administrator</h4>
        <p class="text-muted small mb-0">Kelola hak akses dan akun pengelola sistem</p>
    </div>
    <button class="btn btn-add shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahAdmin">
        <i class="bi bi-person-plus-fill me-2"></i>Tambah Admin
    </button>
</div>

<div class="content-card border-0 shadow-sm fade-in">
    <div class="table-responsive">
        <table class="table table-admin">
            <thead>
                <tr>
                    <th>Admin</th>
                    <th>Username</th>
                    <th>Kontak</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $ambil = $koneksi->query("SELECT * FROM user WHERE level = 'admin' ORDER BY id_user DESC");
                while ($admin = $ambil->fetch_assoc()):
                ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar-circle"><?= substr($admin['nama_lengkap'], 0, 1) ?></div>
                            <div class="fw-700 text-dark"><?= htmlspecialchars($admin['nama_lengkap']) ?></div>
                        </div>
                    </td>
                    <td><code class="px-2 py-1 bg-light rounded text-primary fw-bold">@<?= $admin['username'] ?></code></td>
                    <td><?= $admin['no_hp'] ?></td>
                    <td class="text-center">
                        <?php if($admin['username'] !== $_SESSION['username']): ?>
                            <a href="dashboard_admin.php?page=admin_list&hapus=<?= $admin['id_user'] ?>" 
                               class="btn btn-outline-danger btn-sm rounded-pill px-3"
                               onclick="return confirm('Hapus admin ini?')">
                                <i class="bi bi-trash3"></i>
                            </a>
                        <?php else: ?>
                            <span class="badge bg-light text-muted fw-normal">Anda (Aktif)</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalTambahAdmin" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-800 mb-0">Daftarkan Admin Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-700 text-muted">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-700 text-muted">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-700 text-muted">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-700 text-muted">Nomor WhatsApp</label>
                        <input type="text" name="no_hp" class="form-control" placeholder="628..." required>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4 text-end">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan_admin" class="btn btn-primary rounded-pill px-4" style="background: var(--primary);">Simpan Admin</button>
                </div>
            </form>
        </div>
    </div>
</div>