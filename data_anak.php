<?php
require 'config.php';
cek_login();
include 'sidebar.php';
include 'header2.php';

// === PROSES PENCARIAN ===
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$where = "WHERE pa.id IS NOT NULL"; // HANYA yang sudah ada pemeriksaan anak
if (!empty($cari)) {
    $cari_aman = mysqli_real_escape_string($koneksi, $cari);
    $where .= " AND (
        pasien.no_rm LIKE '%$cari_aman%' 
        OR pasien.nama_lengkap LIKE '%$cari_aman%' 
        OR pasien.nama_suami LIKE '%$cari_aman%'
        OR kecamatan.nama_kecamatan LIKE '%$cari_aman%'
    )";
}

// === AMBIL DATA: DIURUTKAN DARI YANG PALING BARU DIPERIKSA DI ATAS ===
$data = mysqli_query($koneksi, "
    SELECT 
        pasien.id,
        pasien.no_rm,
        pasien.nama_lengkap,
        pasien.nama_suami,
        pasien.alamat,
        pasien.no_hp,
        pasien.jenis_kelamin,
        pasien.tgl_lahir,
        TIMESTAMPDIFF(YEAR, pasien.tgl_lahir, CURDATE()) AS umur,
        SUM(pa.biaya_periksa) AS total_biaya,
        MAX(pa.tgl_periksa) AS tgl_terbaru
    FROM pasien
    LEFT JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id
    INNER JOIN periksa_anak pa ON pasien.id = pa.id_pasien
    $where
    GROUP BY pasien.id
    ORDER BY tgl_terbaru DESC
");
?>
<style>
.card { border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.08); }
.card-header { background: linear-gradient(135deg, #54e27f, #157347); color:black; font-weight:700; }
.table { font-size:0.62rem; margin-bottom:0; }
.table th { white-space: nowrap; }
.table td { vertical-align: middle; }
.link-nama { color: #5388d6; text-decoration: underline; font-weight: 500; }
.link-nama:hover { color: #0a58ca; }
</style>
<div class="container-fluid px-1 py-0">
<div class="card">
<div class="card-header d-flex justify-content-between align-items-center">
<span>📋 Daftar Pasien — Data Anak (Terbaru di Atas)</span>
<form method="GET" class="d-flex">
<input type="text" name="cari" class="form-control form-control-sm me-2" 
placeholder="Cari No.RM / Nama / Kecamatan..." value="<?= htmlspecialchars($cari) ?>">
<button type="submit" class="btn btn-sm btn-light">🔍 Cari</button>
<?php if (!empty($cari)): ?>
<a href="data_anak.php" class="btn btn-sm btn-secondary ms-1">Reset</a>
<?php endif; ?>
</form>
</div>
<div class="card-body p-0">
<?php if (mysqli_num_rows($data) > 0): ?>
<div class="table-responsive">
<table class="table table-bordered table-sm table-striped table-hover mb-0">
<thead class="table-dark">
<tr>
<th width="80" class="text-center">No. RM</th>
<th>Nama Anak</th>
<th>Nama Orang Tua</th>
<th width="95" class="text-center">Tgl Lahir</th>
<th width="55" class="text-center">Umur</th>
<th width="50" class="text-center">JK</th>
<th>Alamat</th>
<th width="110" class="text-center">No. HP</th>
<th width="120" class="text-center">Total Biaya</th>
<th width="90" class="text-center">Aksi</th>
</tr>
</thead>
<tbody>
<?php while ($d = mysqli_fetch_assoc($data)): ?>
<tr>
<td class="text-center fw-bold"><?= $d['no_rm'] ?></td>
<td>
<a href="anak.php?id=<?= $d['id'] ?>" class="link-nama">
<strong><?= htmlspecialchars($d['nama_lengkap']) ?></strong>
</a>
</td>
<td><?= !empty($d['nama_suami']) ? htmlspecialchars($d['nama_suami']) : '-' ?></td>
<td class="text-center">
<?= !empty($d['tgl_lahir']) ? date('d/m/Y', strtotime($d['tgl_lahir'])) : '-' ?>
</td>
<td class="text-center"><?= $d['umur'] ?> thn</td>
<td class="text-center fw-bold">
<?= $d['jenis_kelamin'] === 'Laki-laki' ? 'L' : ($d['jenis_kelamin'] === 'Perempuan' ? 'P' : '-') ?>
</td>
<td><?= !empty($d['alamat']) ? htmlspecialchars($d['alamat']) : '-' ?></td>
<td class="text-center"><?= !empty($d['no_hp']) ? $d['no_hp'] : '-' ?></td>
<td class="text-center fw-bold text-success">
<?= !empty($d['total_biaya']) ? 'Rp ' . number_format($d['total_biaya'], 0, ',', '.') : '-' ?>
</td>
<td class="text-center">
<a href="anak.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-primary">Buka</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
<?php else: ?>
<p class="text-center text-muted py-4">
<?php if (!empty($cari)): ?>
⚠️ Tidak ditemukan data dengan kata kunci: <strong><?= htmlspecialchars($cari) ?></strong>
<?php else: ?>
Belum ada pasien yang diperiksa di Data Anak.<br>
Buka halaman <strong>Anak</strong> dari pasien yang ingin diperiksa terlebih dahulu.
<?php endif; ?>
</p>
<?php endif; ?>
</div>
</div>
</div>