<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include_once 'koneksi.php';

// --- LOGIKA PROSES (TAMBAH & EDIT) ---
if (isset($_POST['simpan_produk'])) {
    $id = $_POST['id_produk'];
    $nama = $koneksi->real_escape_string($_POST['nama_produk']);
    $harga = (int)$_POST['harga'];
    $stok = (int)$_POST['stok']; // Tambahan variabel stok
    $kategori = $_POST['kategori'];
    
    $nama_foto = $_POST['foto_lama']; 
    if ($_FILES['foto']['error'] == 0) {
        $ekstensi = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $nama_foto = uniqid() . "." . $ekstensi;
        move_uploaded_file($_FILES['foto']['tmp_name'], "assets/" . $nama_foto);
        if (!empty($_POST['foto_lama']) && file_exists("assets/" . $_POST['foto_lama'])) {
            unlink("assets/" . $_POST['foto_lama']);
        }
    }

    if (empty($id)) {
        // Query Tambah dengan Stok
        $koneksi->query("INSERT INTO produk (nama_produk, harga, stok, kategori, foto_produk) VALUES ('$nama', '$harga', '$stok', '$kategori', '$nama_foto')");
    } else {
        // Query Edit dengan Stok
        $koneksi->query("UPDATE produk SET nama_produk='$nama', harga='$harga', stok='$stok', kategori='$kategori', foto_produk='$nama_foto' WHERE id=$id");
    }
    echo "<script>location='dashboard_admin.php?page=produk';</script>";
}

// Logika Hapus (Jika belum ada di dashboard_admin.php)
if (isset($_GET['hapus_produk'])) {
    $id_hapus = $_GET['hapus_produk'];
    $ambil = $koneksi->query("SELECT * FROM produk WHERE id=$id_hapus");
    $data = $ambil->fetch_assoc();
    if (file_exists("assets/" . $data['foto_produk'])) {
        unlink("assets/" . $data['foto_produk']);
    }
    $koneksi->query("DELETE FROM produk WHERE id=$id_hapus");
    echo "<script>location='dashboard_admin.php?page=produk';</script>";
}

$res = $koneksi->query("SELECT * FROM produk ORDER BY id DESC");
?>

<style>
    .img-produk-table {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    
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
        padding: 15px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }

    .btn-action {
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        transition: 0.3s;
    }
    
    .modal-compact { max-width: 450px; }
    
    /* Warna khusus untuk stok tipis */
    .stok-kritis {
        color: #ef4444;
        background: #fee2e2;
        padding: 2px 8px;
        border-radius: 5px;
        font-weight: bold;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-800 mb-0">Daftar Produk</h4>
        <p class="text-muted small">Total <?= $res->num_rows ?> produk terdaftar</p>
    </div>
    <button class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" 
            data-bs-toggle="modal" data-bs-target="#modalProduk" onclick="resetForm()">
        <i class="bi bi-plus-lg me-2"></i> Tambah
    </button>
</div>

<div class="card-custom">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th class="text-center">Opsi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($p = $res->fetch_assoc()): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="assets/<?= $p['foto_produk'] ?>" class="img-produk-table me-3" onerror="this.src='assets/default.png'">
                            <span class="fw-bold"><?= htmlspecialchars($p['nama_produk']) ?></span>
                        </div>
                    </td>
                    <td><span class="badge bg-light text-dark px-3 py-2" style="border-radius:8px"><?= $p['kategori'] ?></span></td>
                    <td class="fw-800 text-primary">Rp<?= number_format($p['harga'], 0, ',', '.') ?></td>
                    <td>
                        <span class="<?= $p['stok'] <= 5 ? 'stok-kritis' : 'fw-bold' ?>">
                            <?= $p['stok'] ?> <small>Unit</small>
                        </span>
                    </td>
                    <td class="text-center">
                        <button class="btn btn-action btn-warning text-white me-1" 
                                onclick='fillEditForm(<?= json_encode($p) ?>)' 
                                data-bs-toggle="modal" data-bs-target="#modalProduk">
                            <i class="bi bi-pencil-fill"></i>
                        </button>
                        <a href="dashboard_admin.php?page=produk&hapus_produk=<?= $p['id'] ?>" 
                           class="btn btn-action btn-danger" 
                           onclick="return confirm('Hapus produk ini?')">
                            <i class="bi bi-trash3-fill"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalProduk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-compact">
        <div class="modal-content p-2 border-0" style="border-radius: 24px;">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header border-0">
                    <h5 class="fw-800" id="modalTitle">Tambah Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body pt-0">
                    <input type="hidden" name="id_produk" id="id_produk">
                    <input type="hidden" name="foto_lama" id="foto_lama">
                    
                    <div class="mb-3">
                        <label class="small fw-bold mb-2">Nama Produk</label>
                        <input type="text" name="nama_produk" id="nama_produk" class="form-control bg-light border-0 p-3" style="border-radius:12px;" required placeholder="Contoh: Mie Goreng Spesial">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label class="small fw-bold mb-2">Harga Jual</label>
                            <div class="input-group">
                                <span class="input-group-text border-0 bg-light" style="border-radius:12px 0 0 12px;">Rp</span>
                                <input type="number" name="harga" id="harga" class="form-control bg-light border-0 p-3" style="border-radius:0 12px 12px 0;" required>
                            </div>
                        </div>
                        <div class="col-md-5 mb-3">
                            <label class="small fw-bold mb-2">Stok</label>
                            <input type="number" name="stok" id="stok" class="form-control bg-light border-0 p-3" style="border-radius:12px;" required placeholder="0">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="small fw-bold mb-2">Kategori</label>
                        <select name="kategori" id="kategori" class="form-select bg-light border-0 p-3" style="border-radius:12px;">
                            <option value="Mie Jenis">Mie Jenis</option>
                            <option value="Pangsit Frozen">Pangsit Frozen</option>
                            <option value="Kulit Premium">Kulit Premium</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="small fw-bold mb-2">Upload Foto</label>
                        <input type="file" name="foto" class="form-control bg-light border-0 p-3" style="border-radius:12px;">
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" name="simpan_produk" class="btn btn-primary w-100 p-3 fw-bold" style="border-radius:15px;">SIMPAN DATA</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function resetForm() {
    document.getElementById('modalTitle').innerText = 'Tambah Produk';
    document.getElementById('id_produk').value = '';
    document.getElementById('foto_lama').value = '';
    document.getElementById('nama_produk').value = '';
    document.getElementById('harga').value = '';
    document.getElementById('stok').value = '';
}

function fillEditForm(data) {
    document.getElementById('modalTitle').innerText = 'Edit Produk';
    document.getElementById('id_produk').value = data.id;
    document.getElementById('foto_lama').value = data.foto_produk;
    document.getElementById('nama_produk').value = data.nama_produk;
    document.getElementById('harga').value = data.harga;
    document.getElementById('stok').value = data.stok;
    document.getElementById('kategori').value = data.kategori;
}
</script>