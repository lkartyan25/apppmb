<?php
require 'config.php';
cek_login();
include 'sidebar.php';


// === FILTER TANGGAL & JENIS ===
$tgl_awal = $_GET['tgl_awal'] ?? date('Y-m-01');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');
$jenis_filter = $_GET['jenis'] ?? 'semua';

if (preg_match('#^(\d{2})/(\d{2})/(\d{4})$#', $tgl_awal, $m)) {
    $tgl_awal = "$m[3]-$m[2]-$m[1]";
}
if (preg_match('#^(\d{2})/(\d{2})/(\d{4})$#', $tgl_akhir, $m)) {
    $tgl_akhir = "$m[3]-$m[2]-$m[1]";
}

$ta = mysqli_real_escape_string($koneksi, $tgl_awal);
$tb = mysqli_real_escape_string($koneksi, $tgl_akhir);

// === GABUNGKAN SEMUA TABEL ===
$sql = "
SELECT * FROM (
    -- PEMERIKSAAN UMUM
    SELECT 
        DATE(pu.tgl_periksa) AS tanggal,
        'Umum' AS jenis,
        p.no_rm,
        p.nama_lengkap AS nama_pasien,
        pu.biaya_periksa AS nominal
    FROM pemeriksaan_umum pu
    LEFT JOIN pasien p ON pu.id_pasien = p.id
    WHERE DATE(pu.tgl_periksa) BETWEEN '$ta' AND '$tb'
    " . ($jenis_filter === 'semua' || $jenis_filter === 'Umum' ? '' : "AND 1=0") . "

    UNION ALL

    -- ANC
    SELECT 
        DATE(a.tgl_periksa) AS tanggal,
        'ANC' AS jenis,
        p.no_rm,
        p.nama_lengkap AS nama_pasien,
        a.biaya_periksa AS nominal
    FROM anc a
    LEFT JOIN pasien p ON a.id_pasien = p.id
    WHERE DATE(a.tgl_periksa) BETWEEN '$ta' AND '$tb'
    " . ($jenis_filter === 'semua' || $jenis_filter === 'ANC' ? '' : "AND 1=0") . "

    UNION ALL

    -- ANAK
    SELECT 
        DATE(pa.tgl_periksa) AS tanggal,
        'Anak' AS jenis,
        p.no_rm,
        p.nama_lengkap AS nama_pasien,
        pa.biaya_periksa AS nominal
    FROM periksa_anak pa
    LEFT JOIN pasien p ON pa.id_pasien = p.id
    WHERE DATE(pa.tgl_periksa) BETWEEN '$ta' AND '$tb'
    " . ($jenis_filter === 'semua' || $jenis_filter === 'Anak' ? '' : "AND 1=0") . "

    UNION ALL

    -- KB
    SELECT 
        DATE(k.tgl_kunjungan) AS tanggal,
        'KB' AS jenis,
        p.no_rm,
        p.nama_lengkap AS nama_pasien,
        k.biaya_periksa AS nominal
    FROM kb k
    LEFT JOIN pasien p ON k.id_pasien = p.id
    WHERE DATE(k.tgl_kunjungan) BETWEEN '$ta' AND '$tb'
    " . ($jenis_filter === 'semua' || $jenis_filter === 'KB' ? '' : "AND 1=0") . "

    UNION ALL

    -- IMUNISASI
    SELECT 
        DATE(i.tgl_periksa) AS tanggal,
        'Imunisasi' AS jenis,
        p.no_rm,
        p.nama_lengkap AS nama_pasien,
        i.biaya_periksa AS nominal
    FROM imunisasi i
    LEFT JOIN pasien p ON i.id_pasien = p.id
    WHERE DATE(i.tgl_periksa) BETWEEN '$ta' AND '$tb'
    " . ($jenis_filter === 'semua' || $jenis_filter === 'Imunisasi' ? '' : "AND 1=0") . "
) AS semua_data
ORDER BY tanggal DESC, jenis ASC
";

$result = mysqli_query($koneksi, $sql);
if (!$result) {
    die("<div class='alert alert-danger m-3'>⚠️ Error: " . mysqli_error($koneksi) . "</div>");
}

$semua = [];
while ($row = mysqli_fetch_assoc($result)) {
    $semua[] = $row;
}

// === RINGKASAN PER HARI ===
$rekap_perhari = [];
$total_semua = 0;
foreach ($semua as $s) {
    $tgl = $s['tanggal'];
    if (!isset($rekap_perhari[$tgl])) {
        $rekap_perhari[$tgl] = ['jumlah' => 0, 'pendapatan' => 0];
    }
    $rekap_perhari[$tgl]['jumlah']++;
    $rekap_perhari[$tgl]['pendapatan'] += $s['nominal'] ?? 0;
    $total_semua += $s['nominal'] ?? 0;
}

// === DATA GRAFIK 1: KUNJUNGAN PER HARI (30 HARI) ===
$grafik_harian = [];
for ($i = 29; $i >= 0; $i--) {
    $tgl = date('Y-m-d', strtotime("-$i days"));
    $tgl_tampil = date('d/m', strtotime($tgl));
    $jumlah = isset($rekap_perhari[$tgl]) ? $rekap_perhari[$tgl]['jumlah'] : 0;
    $grafik_harian[] = ['label' => $tgl_tampil, 'jumlah' => $jumlah];
}

// === DATA GRAFIK 2: KUNJUNGAN PER KATEGORI (30 HARI) ===
$grafik_kategori = [
    'Umum'      => ['jumlah' => 0, 'warna' => '#28a745', 'teks' => '#fff'],
    'ANC'       => ['jumlah' => 0, 'warna' => '#0d6efd', 'teks' => '#fff'],
    'KB'        => ['jumlah' => 0, 'warna' => '#fd7e14', 'teks' => '#fff'],
    'Anak'      => ['jumlah' => 0, 'warna' => '#6f42c1', 'teks' => '#fff'],
    'Imunisasi' => ['jumlah' => 0, 'warna' => '#d63384', 'teks' => '#fff'],
];

$batas_30hari = date('Y-m-d', strtotime('-29 days'));
foreach ($semua as $s) {
    if ($s['tanggal'] >= $batas_30hari && isset($grafik_kategori[$s['jenis']])) {
        $grafik_kategori[$s['jenis']]['jumlah']++;
    }
}

// === FUNGSI WARNA BADGE ===
function warna_badge($jenis, $grafik_kategori) {
    return $grafik_kategori[$jenis]['warna'] ?? '#6c757d';
}

// === FUNGSI FORMAT RUPIAH ===
function rupiah($angka) {
    return 'Rp. ' . number_format($angka ?? 0, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Laporan Kedatangan & Pendapatan Harian</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
.card { border-radius: 12px; box-shadow: 0 2px 0px rgba(0,0,0,0.08); }
.judul-laporan { background: linear-gradient(135deg, #28a745, #20c997); color: white; border-radius: 12px 12px 0 0; padding: 14px 20px; font-weight: 600; }
.table th { background: #f8f9fa; font-size: 0.85rem; }
.table td { font-size: 0.85rem; }
.total-row { background: #eef2ff; font-weight: bold; }
.grafik-box { 
background: #fff; 
border: 1px solid #e2e8f0; 
border-radius: 10px; 
padding: 15px 20px; 
margin-bottom: 25px;
height: 220px;
}
.badge-kategori {
font-weight: 500;
padding: 0.35em 0.65em;
border-radius: 6px;
}
</style>
</head>
<body>
<div class="container-fluid px-3 py-3">
<div class="card mb-4">
<div class="judul-laporan">📈 Laporan Kedatangan Pasien & Pendapatan Per Hari</div>
<div class="card-body">

<!-- === FILTER TANGGAL & JENIS === -->
<form method="GET" class="row g-3 mb-4">
<div class="col-md-3">
<label class="form-label fw-bold">Dari Tanggal</label>
<input type="date" name="tgl_awal" class="form-control" value="<?= date('Y-m-d', strtotime($tgl_awal)) ?>">
</div>
<div class="col-md-3">
<label class="form-label fw-bold">Sampai Tanggal</label>
<input type="date" name="tgl_akhir" class="form-control" value="<?= date('Y-m-d', strtotime($tgl_akhir)) ?>">
</div>
<div class="col-md-3">
<label class="form-label fw-bold">Jenis Pelayanan</label>
<select name="jenis" class="form-select">
<option value="semua" <?= $jenis_filter === 'semua' ? 'selected' : '' ?>>— Semua Kategori —</option>
<option value="Umum" <?= $jenis_filter === 'Umum' ? 'selected' : '' ?>>Pemeriksaan Umum</option>
<option value="ANC" <?= $jenis_filter === 'ANC' ? 'selected' : '' ?>>ANC</option>
<option value="Anak" <?= $jenis_filter === 'Anak' ? 'selected' : '' ?>>Anak</option>
<option value="KB" <?= $jenis_filter === 'KB' ? 'selected' : '' ?>>KB</option>
<option value="Imunisasi" <?= $jenis_filter === 'Imunisasi' ? 'selected' : '' ?>>Imunisasi</option>
</select>
</div>
<div class="col-md-3 d-flex align-items-end">
<button type="submit" class="btn btn-success w-100">👁 Tampilkan</button>
</div>
</form>

<!-- === DUA GRAFIK BERDAMPINGAN === -->
<div class="row mb-4">
    <!-- GRAFIK KIRI: PER HARI -->
    <div class="col-md-7">
        <div class="grafik-box">
            <h6 class="mb-2 fw-bold text-success">📊 Kunjungan Pasien Per Hari (30 Hari Terakhir)</h6>
            <canvas id="grafikPerHari" height="130"></canvas>
        </div>
    </div>
    <!-- GRAFIK KANAN: PER KATEGORI -->
    <div class="col-md-5">
        <div class="grafik-box">
            <h6 class="mb-2 fw-bold text-primary">📊 Kunjungan Per Kategori (30 Hari)</h6>
            <canvas id="grafikKategori" height="130"></canvas>
        </div>
    </div>
</div>

<!-- === RINGKASAN PER HARI === -->
<h6 class="mb-3 fw-bold text-success">📋 Rekapitulasi Per Hari</h6>
<div class="table-responsive mb-4">
<table class="table table-bordered table-sm">
<thead>
<tr class="table-success">
<th>Tanggal</th>
<th class="text-center">Jumlah Kunjungan</th>
<th class="text-end">Total Pendapatan</th>
</tr>
</thead>
<tbody>
<?php if (!empty($rekap_perhari)): ?>
<?php foreach ($rekap_perhari as $tgl => $r): ?>
<tr>
<td><?= date('d/m/Y', strtotime($tgl)) ?></td>
<td class="text-center"><?= $r['jumlah'] ?></td>
<td class="text-end"><?= rupiah($r['pendapatan']) ?></td>
</tr>
<?php endforeach; ?>
<tr class="total-row">
<td><strong>GRAND TOTAL</strong></td>
<td class="text-center"><strong><?= count($semua) ?></strong></td>
<td class="text-end"><strong><?= rupiah($total_semua) ?></strong></td>
</tr>
<?php else: ?>
<tr>
<td colspan="3" class="text-center text-muted py-3">
⚠️ Belum ada data pada rentang tanggal ini<br>
<small class="text-muted">Pilih tanggal atau jenis lain yang memiliki data</small>
</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>

<!-- === DAFTAR LENGKAP DENGAN WARNA BADGE === -->
<h6 class="mb-3 fw-bold text-primary">📝 Daftar Lengkap Kunjungan</h6>
<div class="table-responsive">
<table class="table table-bordered table-sm table-hover">
<thead>
<tr>
<th>No</th>
<th>Tanggal</th>
<th>Jenis</th>
<th>No. RM</th>
<th>Nama Pasien</th>
<th class="text-end">Biaya</th>
</tr>
</thead>
<tbody>
<?php if (!empty($semua)): ?>
<?php $no = 1; foreach ($semua as $s): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= !empty($s['tanggal']) ? date('d/m/Y', strtotime($s['tanggal'])) : '-' ?></td>
<td>
    <span class="badge-kategori" style="background-color: <?= warna_badge($s['jenis'], $grafik_kategori) ?>; color: #fff;">
        <?= htmlspecialchars($s['jenis']) ?>
    </span>
</td>
<td><?= htmlspecialchars($s['no_rm'] ?? '-') ?></td>
<td><?= htmlspecialchars($s['nama_pasien'] ?? '-') ?></td>
<td class="text-end"><?= rupiah($s['nominal'] ?? 0) ?></td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr>
<td colspan="6" class="text-center text-muted py-3">— Tidak ada data —</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>

</div>
</div>
</div>

<!-- === SCRIPT GRAFIK 1: PER HARI === -->
<script>
const labelHari = <?= json_encode(array_column($grafik_harian, 'label')) ?>;
const dataHari = <?= json_encode(array_column($grafik_harian, 'jumlah')) ?>;

new Chart(document.getElementById('grafikPerHari'), {
    type: 'line',
    data: {
        labels: labelHari,
        datasets: [{
            label: 'Jumlah Kunjungan',
            data: dataHari,
            borderColor: '#28a745',
            backgroundColor: 'rgba(40, 167, 69, 0.15)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#28a745',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 3
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1, maxTicksLimit: 4 },
                suggestedMax: 3,
                grid: { color: '#f1f5f9' }
            },
            x: { grid: { display: false }, ticks: { maxRotation: 45, minRotation: 0, font: { size: 9 } } }
        },
        plugins: { legend: { display: false } }
    }
});
</script>

<!-- === SCRIPT GRAFIK 2: PER KATEGORI === -->
<script>
const namaKat = <?= json_encode(array_keys($grafik_kategori)) ?>;
const dataKat = <?= json_encode(array_column($grafik_kategori, 'jumlah')) ?>;
const warnaKat = <?= json_encode(array_column($grafik_kategori, 'warna')) ?>;

new Chart(document.getElementById('grafikKategori'), {
    type: 'bar',
    data: {
        labels: namaKat,
        datasets: [{
            label: 'Jumlah Kunjungan',
            data: dataKat,
            backgroundColor: warnaKat,
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f1f5f9' } },
            x: { grid: { display: false } }
        },
        plugins: { legend: { display: false } }
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>