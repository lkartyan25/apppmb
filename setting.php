<?php
require 'config.php';
cek_login();
include 'sidebar.php';
include 'header_tanpacari.php';

// === AMBIL ID PENGGUNA YANG SEDANG LOGIN — DIPERBAIKI ===
$id_user = $_SESSION['login'] ?? 0;

if (!$id_user) {
    echo "<script>alert('⚠️ Silakan login terlebih dahulu!'); location.href='login.php';</script>";
    exit;
}

$pengguna = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM pengguna WHERE id = '$id_user'"));
if (!$pengguna) {
    echo "<script>alert('⚠️ Data pengguna tidak ditemukan!'); location='login.php';</script>";
    exit;
}

// === TENTUKAN HAK AKSES ===
$level_mentah = $pengguna['level'] ?? '';
$level = strtolower(trim($level_mentah));
$is_admin = ($level === 'administrator' || $level === 'admin');

// === SEMUA PENGGUNA ===
$semua_user = mysqli_query($koneksi, "SELECT * FROM pengguna ORDER BY nama_lengkap ASC");

// === PROSES TAMBAH / UBAH ===
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    $target_id = isset($_POST['target_id']) ? (int)$_POST['target_id'] : 0;
    $nama = trim($_POST['nama_lengkap'] ?? '');
    $user = trim($_POST['username'] ?? '');
    $pass_baru = trim($_POST['password_baru'] ?? '');
    $pass_ulang = trim($_POST['password_ulang'] ?? '');
    $level_baru = $_POST['level'] ?? 'Pengguna';

    if (strlen($nama) < 3) {
        $pesan = '<div class="alert alert-danger alert-sm">❌ Nama lengkap min. 3 karakter!</div>';
    } elseif (strlen($user) < 4 || strlen($user) > 20) {
        $pesan = '<div class="alert alert-danger alert-sm">❌ Username 4–20 karakter!</div>';
    } elseif (!empty($pass_baru)) {
        if (strlen($pass_baru) < 4) {
            $pesan = '<div class="alert alert-danger alert-sm">❌ Password baru min. 4 karakter!</div>';
        } elseif ($pass_baru !== $pass_ulang) {
            $pesan = '<div class="alert alert-danger alert-sm">❌ Ulangi password tidak cocok!</div>';
        }
    }

    if (!$is_admin) {
        $pesan = '<div class="alert alert-danger alert-sm">❌ Hanya Administrator yang dapat menambah atau mengubah pengguna!</div>';
    }

    if (empty($pesan)) {
        $sql_pass = '';
        if (!empty($pass_baru)) {
            $pass_aman = mysqli_real_escape_string($koneksi, $pass_baru);
            $sql_pass = ", password = '$pass_aman'";
        }

        if ($aksi === 'tambah') {
            $cek_user = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id FROM pengguna WHERE username = '$user'"));
            if ($cek_user) {
                $pesan = '<div class="alert alert-danger alert-sm">❌ Username sudah digunakan!</div>';
            } else {
                $pass_aman = mysqli_real_escape_string($koneksi, $pass_baru);
                mysqli_query($koneksi, "INSERT INTO pengguna (nama_lengkap, username, password, level) 
                    VALUES ('$nama', '$user', '$pass_aman', '$level_baru')");
                echo "<script>alert('✅ Pengguna berhasil ditambahkan!'); location.href='setting.php';</script>";
                exit;
            }
        } elseif ($aksi === 'ubah' && $target_id > 0) {
            $cek_user = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id FROM pengguna WHERE username = '$user' AND id != $target_id"));
            if ($cek_user) {
                $pesan = '<div class="alert alert-danger alert-sm">❌ Username sudah digunakan oleh pengguna lain!</div>';
            } else {
                mysqli_query($koneksi, "UPDATE pengguna SET nama_lengkap = '$nama', username = '$user', level = '$level_baru' $sql_pass WHERE id = $target_id");
                echo "<script>alert('✅ Pengguna berhasil diubah!'); location.href='setting.php';</script>";
                exit;
            }
        }
    }
}
?>
<style>
.container-fluid {
    padding: 20px 25px;
}
.row {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}
.col-kiri {
    flex: 0 0 40%;
    max-width: 40%;
}
.col-kanan {
    flex: 0 0 calc(60% - 20px);
    max-width: 60%;
}
.card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    margin-bottom: 16px;
    overflow: hidden;
}
.card-header {
    padding: 10px 16px;
    font-weight: 600;
    font-size: 0.9rem;
    border: none;
    color: #fff;
}
.card-body {
    padding: 18px 20px;
    background-color: #fff;
}
.form-label {
    font-weight: 500;
    color: #374151;
    margin-bottom: 5px;
    font-size: 0.85rem;
}
.form-control, .form-select {
    border-radius: 6px;
    border: 1px solid #d1d5db;
    padding: 8px 12px;
    font-size: 0.85rem;
    width: 100%;
}
.form-control:focus, .form-select:focus {
    border-color: #4f46e5;
    box-shadow: 0 0 0 2px rgba(79,70,229,0.1);
    outline: none;
}
.mb-3 { margin-bottom: 16px !important; }
.table {
    margin: 0;
    font-size: 0.82rem;
    width: 100%;
}
.table th, .table td {
    padding: 10px 12px;
    vertical-align: middle;
    border: 1px solid #e5e7eb;
}
.table th {
    background: #f1f5f9;
    font-weight: 600;
    white-space: nowrap;
}
.badge {
    font-size: 0.75rem;
    padding: 4px 8px;
}
.btn {
    border-radius: 6px;
    padding: 8px 18px;
    font-weight: 500;
    font-size: 0.85rem;
}
.btn-sm {
    padding: 4px 10px;
    font-size: 0.78rem;
}
.btn-primary {
    background: linear-gradient(90deg, #4f46e5, #6366f1);
    border: none;
    color: #fff;
}
.btn-outline-secondary {
    border-color: #9ca3af;
    color: #4b5563;
}
.btn-outline-secondary:hover {
    background-color: #f3f4f6;
}
.info-box {
    background: linear-gradient(135deg, #f0fdf4, #dcfce7);
    border-left: 3px solid #16a34a;
    border-radius: 6px;
    padding: 12px 16px;
    color: #166534;
    font-size: 0.9rem;
    margin-bottom: 16px;
}
.info-box-admin {
    background: linear-gradient(135deg, #fef2f2, #fee2e2);
    border-left-color: #dc2626;
    color: #991b1b;
}
.info-box-locked {
    background: linear-gradient(135deg, #fef3c7, #fef9c3);
    border-left-color: #f59e0b;
    color: #92400e;
}
.alert-sm {
    padding: 8px 12px;
    font-size: 0.85rem;
    border-radius: 6px;
    margin-bottom: 16px;
}
@media (max-width: 992px) {
    .col-kiri, .col-kanan {
        flex: 0 0 100%;
        max-width: 100%;
    }
}
</style>

<div class="container-fluid">
    <h5 class="fw-bold text-dark mb-3">⚙️ Pengaturan Pengguna</h5>
    
    <div class="row">
        <!-- === KIRI: FORM TAMBAH / UBAH === -->
        <div class="col-kiri">
            <div class="info-box <?= $is_admin ? 'info-box-admin' : 'info-box-locked' ?>">
                <div class="d-flex align-items-center gap-2">
                    <span class="fs-6"><?= $is_admin ? '🛡️' : '🔒' ?></span>
                    <div>
                        <strong><?= htmlspecialchars($pengguna['nama_lengkap'] ?? 'Pengguna') ?></strong>
                        <span class="text-muted ms-1">(@<?= htmlspecialchars($pengguna['username'] ?? '') ?>)</span>
                        <span class="badge <?= $is_admin ? 'bg-danger' : 'bg-secondary' ?> ms-1">
                            <?= $is_admin ? 'Administrator — Bisa Mengelola' : 'Pengguna — Hanya Melihat' ?>
                        </span>
                    </div>
                </div>
            </div>

            <?php if (!$is_admin): ?>
            <div class="alert alert-warning alert-sm">
                ⚠️ Hanya <strong>Administrator</strong> yang dapat menambah atau mengubah data pengguna.
            </div>
            <?php endif; ?>

            <form method="POST" id="formPengguna" <?= !$is_admin ? 'style="opacity:0.6;pointer-events:none;"' : '' ?>>
                <?= $pesan ?? '' ?>

                <input type="hidden" name="aksi" id="inputAksi" value="tambah">
                <input type="hidden" name="target_id" id="inputTarget" value="0">

                <div class="card">
                    <div class="card-header <?= $is_admin ? 'bg-primary' : 'bg-secondary' ?>" id="judulForm">
                        ➕ Tambah Pengguna Baru
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" required placeholder="Masukkan nama lengkap">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required placeholder="4–20 karakter">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Hak Akses</label>
                            <select name="level" class="form-select">
                                <option value="Pengguna">Pengguna Biasa</option>
                                <option value="Administrator">Administrator</option>
                            </select>
                        </div>
                        <hr style="margin: 16px 0; border: none; border-top: 1px solid #e5e7eb;">
                        <div class="mb-3">
                            <label class="form-label">Password 
                                <small class="text-muted" id="ketPassword">(kosongkan jika tidak diubah)</small>
                            </label>
                            <input type="password" name="password_baru" class="form-control" placeholder="Minimal 4 karakter">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Ulangi Password</label>
                            <input type="password" name="password_ulang" class="form-control" placeholder="Ketik ulang password">
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-3">
                    <button type="button" class="btn btn-outline-secondary" id="btnReset" style="display:none;">
                        ← Batal
                    </button>
                    <button type="submit" class="btn <?= $is_admin ? 'btn-primary' : 'btn-secondary' ?>">
                        💾 Simpan
                    </button>
                </div>
            </form>
        </div>

        <!-- === KANAN: DAFTAR SEMUA PENGGUNA === -->
        <div class="col-kanan">
            <div class="card">
                <div class="card-header bg-success">
                    👥 Daftar Semua Pengguna
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th width="8%" class="text-center">No</th>
                                    <th width="28%">Nama Lengkap</th>
                                    <th width="22%">Username</th>
                                    <th width="18%" class="text-center">Hak Akses</th>
                                    <th width="14%" class="text-center">Status</th>
                                    <th width="10%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1; 
                                while ($u = mysqli_fetch_assoc($semua_user)): 
                                    $u_level = trim($u['level'] ?? 'Pengguna');
                                    $u_is_admin = (strtolower($u_level) === 'administrator' || strtolower($u_level) === 'admin');
                                    // ✅ DIPERBAIKI: Bandingkan ID secara langsung
                                    $sedang_login = ((int)($u['id'] ?? 0) === (int)$id_user);
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($u['nama_lengkap'] ?? '-') ?></td>
                                    <td>@<?= htmlspecialchars($u['username'] ?? '-') ?></td>
                                    <td class="text-center">
                                        <span class="badge <?= $u_is_admin ? 'bg-danger' : 'bg-success' ?>">
                                            <?= $u_is_admin ? 'Administrator' : 'Pengguna Biasa' ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <?= $sedang_login 
                                            ? '<span class="badge bg-primary">Sedang Login</span>' 
                                            : '<span class="badge bg-secondary">Terdaftar</span>' ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($is_admin && !$sedang_login): ?>
                                                <button type="button" class="btn btn-sm btn-outline-primary" 
                                                    onclick="isiFormUbah(<?= $u['id'] ?>, '<?= htmlspecialchars($u['nama_lengkap'], ENT_QUOTES) ?>', '<?= htmlspecialchars($u['username'], ENT_QUOTES) ?>', '<?= $u_level ?>')">
                                                    Ubah
                                                </button>
                                        <?php else: ?>
                                            <span class="text-muted small">—</span>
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
    </div>
</div>

<script>
function isiFormUbah(id, nama, user, level) {
    document.getElementById('judulForm').innerHTML = '✏️ Ubah Data Pengguna';
    document.getElementById('inputAksi').value = 'ubah';
    document.getElementById('inputTarget').value = id;
    document.getElementById('ketPassword').style.display = 'inline';
    
    document.querySelector('[name="nama_lengkap"]').value = nama;
    document.querySelector('[name="username"]').value = user;
    document.querySelector('[name="level"]').value = level;
    document.querySelector('[name="password_baru"]').value = '';
    document.querySelector('[name="password_ulang"]').value = '';
    
    document.getElementById('btnReset').style.display = 'inline';
    document.getElementById('formPengguna').scrollIntoView({behavior:'smooth'});
}

document.getElementById('btnReset').addEventListener('click', function(){
    document.getElementById('judulForm').innerHTML = '➕ Tambah Pengguna Baru';
    document.getElementById('inputAksi').value = 'tambah';
    document.getElementById('inputTarget').value = 0;
    document.getElementById('btnReset').style.display = 'none';
    
    document.querySelector('[name="nama_lengkap"]').value = '';
    document.querySelector('[name="username"]').value = '';
    document.querySelector('[name="level"]').value = 'Pengguna';
    document.querySelector('[name="password_baru"]').value = '';
    document.querySelector('[name="password_ulang"]').value = '';
});
</script>