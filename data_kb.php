<?php
require 'config.php';
cek_login();
include 'sidebar.php';
include 'header_tanpacari.php';

// === PROSES HAPUS DATA ===
if (isset($_GET['hapus'])) {
    $id_hapus = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM kb WHERE id = '$id_hapus'");
    echo "<script>alert('✅ Data berhasil dihapus!'); location='data_kb.php';</script>";
    exit;
}

// === AMBIL DATA KB — DIPERBAIKI: biaya_periksa ===
$dt = mysqli_query($koneksi, "
    SELECT 
        pasien.no_rm,
        pasien.nama_lengkap,
        pasien.nama_suami,
        pasien.alamat,
        kb.tgl_kunjungan,
        kb.jenis_kb,
        kb.keluhan,
        kb.tindakan,
        kb.biaya_periksa AS biaya,
        kb.id AS id_kb,
        pasien.id AS id_pasien
    FROM kb
    LEFT JOIN pasien ON kb.id_pasien = pasien.id
    ORDER BY kb.tgl_kunjungan DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Data KB</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.card { border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.card-header { background: linear-gradient(135deg, #3b82f6, #1d4ed8); color: white; font-weight: 600; }
.biaya { font-weight: 700; color: #059669; }
.btn-hijau { background: #10b981; color: white; border: none; }
.btn-hijau:hover { background: #059669; color: white; }
</style>
</head>
<body>
<div class="container-fluid px-3 py-3">
<div class="card">
<div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">📋 Data Kunjungan KB</h5>
    <a href="input_kb.php" class="btn btn-light btn-sm">➕ Tambah Kunjungan KB</a>
</div>
<div class="card-body">
<div class="table-responsive">
<table class="table table-bordered table-sm table-hover">
<thead>
<tr class="table-primary">
<th width="5%">No</th>
<th width="10%">Tgl</th>
<th width="12%">No. RM</th>
<th width="18%">Nama Pasien</th>
<th width="12%">Jenis KB</th>
<th>Keluhan / Tindakan</th>
<th width="12%" class="text-end">Biaya</th>
<th width="10%" class="text-center">Aksi</th>
</tr>
</thead>
<tbody>
<?php 
$no = 1;
while ($d = mysqli_fetch_assoc($dt)):
    $biaya_tampil = ($d['biaya'] > 0) ? 'Rp ' . number_format($d['biaya'], 0, ',', '.') : '-';
?>
<tr>
<td class="text-center"><?= $no++ ?></td>
<td class="text-center"><?= date('d/m/Y', strtotime($d['tgl_kunjungan'])) ?></td>
<td><?= htmlspecialchars($d['no_rm']) ?></td>
<td><?= htmlspecialchars($d['nama_lengkap']) ?><br>
<small class="text-muted"><?= htmlspecialchars($d['nama_suami']) ?></small>
</td>
<td><?= htmlspecialchars($d['jenis_kb']) ?></td>
<td>
<small>
<strong>Keluhan:</strong> <?= htmlspecialchars($d['keluhan'] ?: '-') ?><br>
<strong>Tindakan:</strong> <?= htmlspecialchars($d['tindakan'] ?: '-') ?>
</small>
</td>
<td class="text-end biaya"><?= $biaya_tampil ?></td>
<td class="text-center">
<a href="input_kb.php?id=<?= $d['id_pasien'] ?>" class="btn btn-sm btn-hijau text-white" title="Catat Kunjungan Baru">➕</a>
<a href="data_kb.php?hapus=<?= $d['id_kb'] ?>" class="btn btn-sm btn-danger text-white" title="Hapus" onclick="return confirm('Yakin hapus?')">🗑</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>