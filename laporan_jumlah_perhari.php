<?php
require 'config.php';
cek_login();
include 'sidebar.php';
include 'header_tanpacari.php';

// === FILTER TANGGAL ===
$tgl_awal = $_GET['tgl_awal'] ?? date('Y-m-01');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');
$tgl_a = mysqli_real_escape_string($koneksi, $tgl_awal);
$tgl_b = mysqli_real_escape_string($koneksi, $tgl_akhir);

// === FUNGSI AMBIL DATA — SEMUA PAKAI kolom biaya_periksa ===
function ambil_data($koneksi, $tgl1, $tgl2, $jenis){
    $ta = mysqli_real_escape_string($koneksi, $tgl1);
    $tb = mysqli_real_escape_string($koneksi, $tgl2);
    $jumlah = 0;
    $total_biaya = 0;

    switch ($jenis) {
        case 'umum':
            $q = "SELECT 
                    COUNT(DISTINCT id) AS jumlah,
                    SUM(biaya_periksa) AS total_biaya
                  FROM pasien 
                  WHERE jenis_periksa_baru = 'Umum'
                  AND DATE(tgl_daftar) BETWEEN '$ta' AND '$tb'";
            break;

        case 'anc':
            $q = "SELECT 
                    COUNT(DISTINCT id) AS jumlah,
                    SUM(biaya_periksa) AS total_biaya
                  FROM anc 
                  WHERE DATE(tgl_periksa) BETWEEN '$ta' AND '$tb'";
            break;

        case 'anak':
            $q = "SELECT 
                    COUNT(DISTINCT id) AS jumlah,
                    SUM(biaya_periksa) AS total_biaya
                  FROM anak 
                  WHERE DATE(tgl_periksa) BETWEEN '$ta' AND '$tb'";
            break;

        case 'kb':
            $q = "SELECT 
                    COUNT(DISTINCT id) AS jumlah,
                    SUM(biaya_periksa) AS total_biaya
                  FROM kb 
                  WHERE DATE(tgl_periksa) BETWEEN '$ta' AND '$tb'";
            break;

        case 'partus':
            $q = "SELECT 
                    COUNT(DISTINCT id) AS jumlah,
                    SUM(biaya_periksa) AS total_biaya
                  FROM partus 
                  WHERE DATE(tgl_persalinan) BETWEEN '$ta' AND '$tb'";
            break;

        case 'imunisasi':
            $q = "SELECT 
                    COUNT(DISTINCT id) AS jumlah,
                    SUM(biaya_periksa) AS total_biaya
                  FROM imunisasi 
                  WHERE DATE(tgl_periksa) BETWEEN '$ta' AND '$tb'";
            break;

        default:
            return ['jumlah' => 0, 'total_biaya' => 0];
    }

    $r = mysqli_query($koneksi, $q);
    if ($r && mysqli_num_rows($r) > 0) {
        $d = mysqli_fetch_assoc($r);
        $jumlah = (int)($d['jumlah'] ?? 0);
        $total_biaya = (float)($d['total_biaya'] ?? 0);
    }
    return ['jumlah' => $jumlah, 'total_biaya' => $total_biaya];
}

// === AMBIL SEMUA DATA ===
$umum      = ambil_data($koneksi, $tgl_awal, $tgl_akhir, 'umum');
$anc       = ambil_data($koneksi, $tgl_awal, $tgl_akhir, 'anc');
$anak      = ambil_data($koneksi, $tgl_awal, $tgl_akhir, 'anak');
$kb        = ambil_data($koneksi, $tgl_awal, $tgl_akhir, 'kb');
$partus    = ambil_data($koneksi, $tgl_awal, $tgl_akhir, 'partus');
$imunisasi = ambil_data($koneksi, $tgl_awal, $tgl_akhir, 'imunisasi');

// === HITUNG TOTAL ===
$total_jumlah = $umum['jumlah'] + $anc['jumlah'] + $anak['jumlah'] + $kb['jumlah'] + $partus['jumlah'] + $imunisasi['jumlah'];
$total_pendapatan = $umum['total_biaya'] + $anc['total_biaya'] + $anak['total_biaya'] + $kb['total_biaya'] + $partus['total_biaya'] + $imunisasi['total_biaya'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Laporan Jumlah Pasien & Pendapatan Per Hari</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.card { border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.judul-laporan { background: linear-gradient(135deg, #4154f1, #2c3cd1); color: white; border-radius: 12px 12px 0 0; padding: 14px 20px; font-weight: 600; }
.table th { background: #f8f9fa; font-size: 0.85rem; white-space: nowrap; }
.table td { font-size: 0.85rem; }
.total-row { background: #eef2ff; font-weight: 600; }
</style>
</head>
<body>
<div class="container-fluid px-3 py-3">
<div class="card mb-4">
<div class="judul-laporan">📊 Laporan Jumlah Pasien & Pendapatan</div>
<div class="card-body">

<!-- === FILTER TANGGAL === -->
<form method="GET" class="row g-3 mb-4">
<div class="col-md-4">
<label class="form-label fw-bold">Tanggal Awal</label>
<input type="date" name="tgl_awal" class="form-control" value="<?= htmlspecialchars($tgl_awal) ?>">
</div>
<div class="col-md-4">
<label class="form-label fw-bold">Tanggal Akhir</label>
<input type="date" name="tgl_akhir" class="form-control" value="<?= htmlspecialchars($tgl_akhir) ?>">
</div>
<div class="col-md-4 d-flex align-items-end">
<button type="submit" class="btn btn-primary w-100">👁 Tampilkan</button>
</div>
</form>

<!-- === TABEL LAPORAN === -->
<div class="table-responsive">
<table class="table table-bordered table-hover">
<thead>
<tr>
<th width="200">Kategori</th>
<th class="text-center">Jumlah Pasien</th>
<th class="text-end">Pendapatan (Rp)</th>
</tr>
</thead>
<tbody>
<tr>
<td><strong>Umum</strong></td>
<td class="text-center"><?= number_format($umum['jumlah']) ?></td>
<td class="text-end"><?= number_format($umum['total_biaya'], 0, ',', '.') ?></td>
</tr>
<tr>
<td><strong>ANC</strong></td>
<td class="text-center"><?= number_format($anc['jumlah']) ?></td>
<td class="text-end"><?= number_format($anc['total_biaya'], 0, ',', '.') ?></td>
</tr>
<tr>
<td><strong>Anak</strong></td>
<td class="text-center"><?= number_format($anak['jumlah']) ?></td>
<td class="text-end"><?= number_format($anak['total_biaya'], 0, ',', '.') ?></td>
</tr>
<tr>
<td><strong>KB</strong></td>
<td class="text-center"><?= number_format($kb['jumlah']) ?></td>
<td class="text-end"><?= number_format($kb['total_biaya'], 0, ',', '.') ?></td>
</tr>
<tr>
<td><strong>Partus</strong></td>
<td class="text-center"><?= number_format($partus['jumlah']) ?></td>
<td class="text-end"><?= number_format($partus['total_biaya'], 0, ',', '.') ?></td>
</tr>
<tr>
<td><strong>Imunisasi</strong></td>
<td class="text-center"><?= number_format($imunisasi['jumlah']) ?></td>
<td class="text-end"><?= number_format($imunisasi['total_biaya'], 0, ',', '.') ?></td>
</tr>
<tr class="total-row">
<td><strong>GRAND TOTAL</strong></td>
<td class="text-center"><strong><?= number_format($total_jumlah) ?></strong></td>
<td class="text-end"><strong><?= number_format($total_pendapatan, 0, ',', '.') ?></strong></td>
</tr>
</tbody>
</table>
</div>

</div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>