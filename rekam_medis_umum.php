<?php 
date_default_timezone_set('Asia/Jakarta');
require 'config.php'; 
cek_login();
include 'sidebar.php';
include 'header_tanpacari.php';

// === AMBIL ID PASIEN ===
$id_pasien = intval($_GET['id'] ?? 0);
if (!$id_pasien) {
    echo "<script>alert('⚠️ Pasien tidak ditemukan!');location='data_umum.php';</script>";
    exit;
}

// === AMBIL DATA IDENTITAS PASIEN ===
$pasien = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT pasien.*, kecamatan.nama_kecamatan 
    FROM pasien 
    LEFT JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id 
    WHERE pasien.id = '$id_pasien'
"));
if (!$pasien) {
    echo "<script>alert('⚠️ Data pasien tidak ditemukan!');location='data_umum.php';</script>";
    exit;
}

// === HITUNG UMUR ===
$umur = '-';
if (!empty($pasien['tgl_lahir'])) {
    $lahir = new DateTime($pasien['tgl_lahir']);
    $sekarang = new DateTime();
    $diff = $sekarang->diff($lahir);
    $umur = $diff->y . ' Tahun ' . $diff->m . ' Bulan';
}

// === AMBIL SEMUA RIWAYAT PEMERIKSAAN ===
$riwayat = mysqli_query($koneksi, "
    SELECT * FROM pemeriksaan_umum 
    WHERE id_pasien = '$id_pasien'
    ORDER BY tgl_periksa DESC, id DESC
");
$jumlah = mysqli_num_rows($riwayat);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rekam Medis — <?=htmlspecialchars($pasien['nama_lengkap'])?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.judul-halaman {
    font-size: 1.6rem; font-weight: 700; color: #0d6efd;
    text-align: center; padding: 12px 0; margin-bottom: 20px;
    border-bottom: 2px solid #0d6efd;
}
.kartu-identitas {
    background: linear-gradient(135deg, #e8fff3, #d1e7dd);
    border-left: 4px solid #abe7cb;
    border-radius: 8px;
    padding: 20px 24px;
    margin-bottom: 25px;
}
.kartu-identitas label {
    font-size: 0.9rem;
    margin-bottom: 4px !important;
}
.table th { background: #a2bce2; color: black; border: none; white-space: nowrap; }
.table td { vertical-align: middle; }
.badge { font-size: 0.85rem; }
.riwayat-kosong { color: #6c757d; font-style: italic; }
</style>
</head>
<body>
<div class="container-fluid px-3 py-3">
<h2 class="judul-halaman">📋 REKAM MEDIS — PELAYANAN UMUM</h2>

<!-- KARTU IDENTITAS PASIEN -->
<div class="kartu-identitas">
<div class="row g-3">
    <div class="col-md-4">
        <label class="fw-bold text-success mb-1 d-block">No. Rekam Medis :</label>
        <div class="fs-9 fw-bold"><?=htmlspecialchars($pasien['no_rm'])?></div>
    </div>
    <div class="col-md-4">
        <label class="fw-bold text-success mb-1 d-block">Nama Pasien :</label>
        <div class="fs-5"><?=htmlspecialchars($pasien['nama_lengkap'])?></div>
    </div>
    <div class="col-md-4">
        <label class="fw-bold text-success mb-1 d-block">Nama Suami/Orang Tua :</label>
        <div class="fs-5"><?=htmlspecialchars($pasien['nama_suami'] ?? '-')?></div>
    </div>

    <div class="col-md-4">
        <label class="fw-bold text-success mb-1 d-block">Tanggal Lahir :</label>
        <div><?=!empty($pasien['tgl_lahir']) ? date('d/m/Y', strtotime($pasien['tgl_lahir'])) : '-'?></div>
    </div>
    <div class="col-md-4">
        <label class="fw-bold text-success mb-1 d-block">Umur :</label>
        <div><?=$umur?></div>
    </div>
    <div class="col-md-4">
        <label class="fw-bold text-success mb-1 d-block">Alamat Lengkap :</label>
        <?php 
        $nama_kec = ['1'=>'Bandungan','2'=>'Sumowono','3'=>'Ambarawa'][$pasien['id_kecamatan'] ?? ''] ?? ($pasien['nama_kecamatan'] ?? '');
        $alamat_lengkap = trim(($pasien['alamat'] ?? '') . ($nama_kec ? ", Kec. $nama_kec" : '')) ?: '-';
        ?>
        <div><?=htmlspecialchars($alamat_lengkap)?></div>
    </div>

    
    <div class="col-md-4"></div>

    <div class="col-md-12 mt-2">
        <span class="badge bg-primary">Jumlah Kunjungan: <?=$jumlah?> Kali</span>
        <a href="pemeriksaan_umum.php?id=<?=$id_pasien?>&jenis=Umum" class="btn btn-success btn-sm ms-2">➕ Tambah Kunjungan Baru</a>
        <a href="data_umum.php" class="btn btn-secondary btn-sm ms-1">⬅ Kembali ke Daftar</a>
    </div>
</div>
</div>

<!-- TABEL RIWAYAT PEMERIKSAAN -->
<div class="card">
<div class="card-header" style="background-color: #abe7cb; color: #000;">
    <strong>📝 RIWAYAT PEMERIKSAAN</strong> 
</div>
<div class="card-body p-0">
<div class="table-responsive">
<table class="table table-bordered table-sm table-hover mb-0" style="font-size: 0.8rem;">
<thead>
<tr style="background-color: #abe7cb;">
<th width="45" class="text-center align-middle">No</th>
<th width="85" class="text-center align-middle">Tanggal periksa</th>
<th width="90" class="text-center align-middle">Jenis periksa</th>
<th width="80" class="text-center align-middle">T.D</th>
<th width="90" class="text-center align-middle">B.B</th>
<th class="align-middle">Keluhan</th>
<th class="align-middle">Kondisi / Diagnosa</th>
<th class="align-middle">Obat & Tindakan</th>
<th width="200" class="text-center align-middle">Saran</th>
</tr>
</thead>
<tbody>
<?php 
$no = 1;
while ($r = mysqli_fetch_assoc($riwayat)):
$td = $pasien['tekanan_darah'] ?? '-';
$bb = $pasien['berat_badan'] ?? '-';
?>
<tr>
<td class="text-center align-middle"><?=$no++?></td>
<td class="text-center align-middle">
<strong><?=!empty($r['tgl_periksa']) ? date('d/m/Y', strtotime($r['tgl_periksa'])) : '-'?></strong>
<?php if (!empty($r['jam_datang'])): ?>
<br><small class="text-muted"><?=substr($r['jam_datang'],0,5)?></small>
<?php endif; ?>
</td>
<td class="text-center align-middle">
<span class="badge bg-info text-dark" style="font-size: 0.75rem;"><?=htmlspecialchars($r['jenis_periksa'] ?? 'Umum')?></span>
</td>
<td class="text-center align-middle fw-semibold"><?=htmlspecialchars($td)?></td>
<td class="text-center align-middle fw-semibold"><?=$bb?> kg</td>
<td class="align-middle" style="max-width: 100px;"><?=htmlspecialchars(mb_substr($r['keluhan'] ?? '-', 0, 40))?><?=mb_strlen($r['keluhan'] ?? '')>40?'...':''?></td>
<td class="align-middle" style="max-width: 100px;"><?=htmlspecialchars(mb_substr($r['kondisi'] ?? '-', 0, 45))?><?=mb_strlen($r['kondisi'] ?? '')>45?'...':''?></td>
<td class="align-middle" style="max-width: 100px;"><?=htmlspecialchars(mb_substr($r['data_pemeriksaan'] ?? '-', 0, 45))?><?=mb_strlen($r['data_pemeriksaan'] ?? '')>45?'...':''?></td>
<td class="text-center align-middle" style="max-width: 160px;"><?=htmlspecialchars(mb_substr($r['saran'] ?? '-', 0, 25))?><?=mb_strlen($r['saran'] ?? '')>25?'...':''?></td>
</tr>
<?php endwhile; ?>
<?php if ($jumlah === 0): ?>
<tr>
<td colspan="9" class="text-center riwayat-kosong py-3">
📭 Belum ada riwayat pemeriksaan.<br>
Klik tombol <strong>"+ Tambah Kunjungan Baru"</strong> untuk mencatat kunjungan pertama.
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