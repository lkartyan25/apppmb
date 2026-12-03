<?php
require 'config.php';
cek_login();
include 'sidebar.php';
include 'header.php';

// === PROSES TAMBAH / UBAH PENGGUNA ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    $nama = trim($_POST['nama_lengkap'] ?? '');
    $user = trim($_POST['username'] ?? '');
    $pass = trim($_POST['password_baru'] ?? '');
    $id   = intval($_POST['id_pengguna'] ?? 0);

    $pesan = '';
    if (strlen($nama) < 3) {
        $pesan = '<div class="alert alert-danger">❌ Nama lengkap minimal 3 karakter!</div>';
    } elseif (strlen($user) < 4 || strlen($user) > 20) {
        $pesan = '<div class="alert alert-danger">❌ Username harus 4–20 karakter!</div>';
    }

    if (empty($pesan)) {
        if ($aksi === 'tambah') {
            $cek = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM pengguna WHERE username = '$user'"));
            if ($cek > 0) {
                $pesan = '<div class="alert alert-warning">⚠️ Username sudah digunakan!</div>';
            } else {
                $pass_hash = !empty($pass) ? password_hash($pass, PASSWORD_DEFAULT) : password_hash('1234', PASSWORD_DEFAULT);
                mysqli_query($koneksi, "INSERT INTO pengguna (nama_lengkap, username, password) VALUES ('$nama', '$user', '$pass_hash')");
                echo "<script>alert('✅ Pengguna berhasil ditambahkan!'); location.href='setting_user.php';</script>";
                exit;
            }
        } elseif ($aksi === 'edit' && $id > 0) {
            $sql_pass = !empty($pass) ? ", password = '" . password_hash($pass, PASSWORD_DEFAULT) . "'" : '';
            mysqli_query($koneksi, "UPDATE pengguna SET nama_lengkap = '$nama', username = '$user' $sql_pass WHERE id = '$id'");
            echo "<script>alert('✅ Pengguna berhasil diperbarui!'); location.href='setting_user.php';</script>";
            exit;
        }
    }
}

// === PROSES HAPUS ===
if (isset($_GET['hapus'])) {
    $id_hapus = intval($_GET['hapus']);
    if ($_SESSION['id_pengguna'] != $id_hapus) {
        mysqli_query($koneksi, "DELETE FROM pengguna WHERE id = '$id_hapus'");
        echo "<script>alert('✅ Pengguna berhasil dihapus!'); location.href='setting_user.php';</script>";
    } else {
        echo "<script>alert('⚠️ Tidak dapat menghapus akun yang sedang digunakan!'); history.back();</script>";
    }
    exit;
}

// === AMBIL DATA UNTUK EDIT ===
$edit = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $edit = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM pengguna WHERE id = '$edit_id'"));
}

// === AMBIL SEMUA DAFTAR PENGGUNA ===
$daftar = mysqli_query($koneksi, "SELECT * FROM pengguna ORDER BY nama_lengkap ASC");
?>

<style>
/* ✅ JARAK HALAMAN — DEKAT SIDEBAR & TIDAK TERLALU LEBAR */
.container {
    max-width: 95%; /* Lebar maksimal 95% layar → tidak terlalu lebar */
    margin-left: 0 !important;
    padding-left: 0 !important;
}

/* ✅ KARD — JARAK KIRI DEKAT SIDEBAR, KANAN PAS */
.card {
    margin-center: 1 !important;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    border: none;
}

.card-header {
    font-weight: 1000;
    border-radius: 10px 10px 0 0 !important;
}

/* ✅ FORM & TABEL — JARAK RAPI */
.form-control {
    border-radius: 8px;
}

.btn {
    border-radius: 8px;
}

.table th, .table td {
    vertical-align: middle;
}
</style>

<div class="container mt-3">
    <!-- === KARD FORM === -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><?= $edit ? '✏️ Ubah Pengguna' : '➕ Tambah Pengguna Baru' ?></h5>
        </div>
        <div class="card-body">
            <?php if (isset($pesan)) echo $pesan ?? ''; ?>
            <form method="POST">
                <input type="hidden" name="aksi" value="<?= $edit ? 'edit' : 'tambah' ?>">
                <input type="hidden" name="id_pengguna" value="<?= $edit['id'] ?? 0 ?>">

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" 
                               placeholder="Masukkan nama lengkap" required
                               value="<?= htmlspecialchars($edit['nama_lengkap'] ?? '') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Username (4–20)</label>
                        <input type="text" name="username" class="form-control" 
                               placeholder="Masukkan username" required
                               value="<?= htmlspecialchars($edit['username'] ?? '') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Password (min. 4)</label>
                        <input type="password" name="password_baru" class="form-control" 
                               placeholder="<?= $edit ? 'Kosongkan jika tidak diubah' : 'Masukkan password' ?>">
                    </div>
                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary w-100">💾 Simpan</button>
                        <?php if ($edit): ?>
                        <a href="setting_user.php" class="btn btn-secondary w-100">↩️ Batal</a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- === KARD DAFTAR PENGGUNA === -->
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">📋 Daftar Pengguna Terdaftar</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-sm table-striped table-hover mb-0">
                    <thead class="table-secondary">
                        <tr>
                            <th width="5%" style="text-align: center;">No</th>
                            <th width="35%">Nama Lengkap</th>
                            <th width="30%">Username</th>
                            <th width="30%" style="text-align: center;">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($daftar)): ?>
                        <tr>
                            <td style="text-align: center;"><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td style="text-align: center;">
                                <a href="setting_user.php?edit=<?= $row['id'] ?>" class="btn btn-sm btn-warning text-dark">✏️ Edit</a>
                                <?php if ($row['id'] != $_SESSION['id_pengguna']): ?>
                                <a href="setting_user.php?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Yakin ingin menghapus pengguna ini?')">🗑️ Hapus</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>