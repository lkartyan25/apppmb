<?php 
date_default_timezone_set('Asia/Jakarta');
require 'config.php'; 
cek_login();
include 'sidebar.php';
include 'header_tanpacari.php';

// === PROSES PENCARIAN ===
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$where = "WHERE 1=1";
if(!empty($cari)){
    $cari_aman = mysqli_real_escape_string($koneksi, $cari);
    $where .= " AND (
        pasien.no_rm LIKE '%$cari_aman%' 
        OR pasien.nama_lengkap LIKE '%$cari_aman%' 
        OR pasien.nama_suami LIKE '%$cari_aman%'
        OR kecamatan.nama_kecamatan LIKE '%$cari_aman%'
    )";
}

// === AMBIL DATA — DIURUTKAN TERAKHIR PERIKSA PALING ATAS ===
$sql = "SELECT 
            pasien.id,
            pasien.no_rm,
            pasien.nama_lengkap,
            pasien.nama_suami,
            pasien.tgl_lahir,
            pasien.alamat,
            pasien.id_kecamatan,
            kecamatan.nama_kecamatan,
            COUNT(pemeriksaan_umum.id) AS jumlah_kunjungan,
            MAX(pemeriksaan_umum.tgl_periksa) AS terakhir_periksa
        FROM pasien 
        LEFT JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id
        LEFT JOIN pemeriksaan_umum ON pasien.id = pemeriksaan_umum.id_pasien
        $where
        GROUP BY pasien.id
        -- 🔴 DIURUTKAN: Yang terakhir periksa di paling atas, lalu No. RM
        ORDER BY 
            CASE WHEN terakhir_periksa IS NULL THEN 1 ELSE 0 END ASC,
            terakhir_periksa DESC,
            pasien.no_rm DESC";

$pasien = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Pasien Umum</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.judul-halaman {
    font-size: 1.6rem; font-weight: 700; color: #0d6efd;
    text-align: center; padding: 12px 0; margin-bottom: 20px;
    border-bottom: 4px solid #0d6efd;
}
.table th { background: #0d6efd; color: white; border: none; white-space: nowrap; }
.table td { vertical-align: middle; }
.badge { font-size: 0.8rem; }
.btn-sm { padding: 0.25rem 0.4rem; font-size: 0.75rem; }
</style>
</head>
<body>
<div class="container-fluid px-2 py-0">
<h2 class="judul-halaman">📋 DATA PASIEN — PELAYANAN UMUM</h2>

<!-- FORM PENCARIAN -->
<div class="card mb-3">
<div class="card-body py-2">
<form method="GET" class="row g-2 align-items-center">
    <div class="col-md-10">
        <input type="text" name="cari" class="form-control" placeholder="🔍 Cari No. RM / Nama / Kecamatan..." value="<?=htmlspecialchars($cari)?>">
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-primary w-100">Cari</button>
    </div>
</form>
</div>
</div>

<!-- TABEL DATA -->
<div class="card">
<div class="card-body p-0">
<div class="table-responsive">
<table class="table table-bordered table-sm table-hover mb-0">
<thead>
    <tr>
        <th width="50" class="text-center">No</th>
        <th width="90" class="text-center">No. RM</th>
        <th>Nama Pasien</th>
        <th>Nama Suami/Ortu</th>
        <th width="100" class="text-center">Tgl Lahir</th>
        <th>Alamat</th>
        <th width="110" class="text-center">Jml Periksa</th>
        <th width="110" class="text-center">Terakhir</th>
        <th width="200" class="text-center">Aksi</th>
    </tr>
</thead>
<tbody>
<?php 
$no = 1;
while ($d = mysqli_fetch_assoc($pasien)):
    // Hitung umur
    $umur = '-';
    if (!empty($d['tgl_lahir'])) {
        $lahir = new DateTime($d['tgl_lahir']);
        $umur = (new DateTime())->diff($lahir)->y . ' thn';
    }
    // Alamat lengkap
    $alamat_lengkap = trim(($d['alamat'] ?? '') . ($d['nama_kecamatan'] ? ', Kec. '.$d['nama_kecamatan'] : '')) ?: '-';
?>
    <tr>
        <td class="text-center"><?= $no++ ?></td>
        <td class="text-center"><?= htmlspecialchars($d['no_rm']) ?></td>
        <td><?= htmlspecialchars($d['nama_lengkap']) ?></td>
        <td><?= htmlspecialchars($d['nama_suami'] ?? '-') ?></td>
        <td class="text-center small">
            <?= !empty($d['tgl_lahir']) ? date('d/m/Y', strtotime($d['tgl_lahir'])) : '-' ?><br>
            <small class="text-muted"><?= $umur ?></small>
        </td>
        <td class="small"><?= htmlspecialchars($alamat_lengkap) ?></td>
        <td class="text-center">
            <span class="badge bg-primary"><?= $d['jumlah_kunjungan'] ?? 0 ?> kali</span>
        </td>
        <td class="text-center small">
            <?php if (!empty($d['terakhir_periksa'])): ?>
                <span class="text-success fw-bold"><?= date('d/m/Y', strtotime($d['terakhir_periksa'])) ?></span>
            <?php else: ?>
                <span class="text-muted">Belum</span>
            <?php endif; ?>
        </td>
        <td class="text-center">
            <a href="pemeriksaan_umum.php?id=<?= $d['id'] ?>&jenis=Umum" class="btn btn-sm btn-success">➕ Tambah</a>
            <a href="rekam_medis_umum.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-primary ms-1">📋 Riwayat</a>
        </td>
    </tr>
<?php endwhile; ?>
<?php if(mysqli_num_rows($pasien) === 0): ?>
    <tr>
        <td colspan="9" class="text-center text-muted py-4">
            ⚠️ Data pasien tidak ditemukan.
        </td>
    </tr>
<?php endif; ?>
</tbody>
</table>
</div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>