<?php
require 'config.php';
cek_login();
include 'sidebar.php';
include 'header_tanpacari.php';
date_default_timezone_set('Asia/Jakarta');

// === AMBIL ID PASIEN DARI LINK ===
$id_pasien = intval($_GET['id'] ?? 0);
if (!$id_pasien) {
    echo "<script>alert('⚠️ Pilih pasien terlebih dahulu!'); location.href='data_anak.php';</script>";
    exit;
}

// === AMBIL DATA PASIEN ===
$pasien = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT 
        pasien.id,
        pasien.no_rm,
        pasien.nama_lengkap,
        pasien.nama_suami,
        pasien.alamat,
        pasien.no_ktp,
        pasien.no_hp,
        kecamatan.nama_kecamatan,
        pasien.jenis_kelamin,
        pasien.tgl_lahir,
        TIMESTAMPDIFF(YEAR, pasien.tgl_lahir, CURDATE()) AS umur
    FROM pasien 
    LEFT JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id 
    WHERE pasien.id = '$id_pasien'
"));
if (!$pasien) {
    echo "<script>alert('⚠️ Data pasien tidak ditemukan!'); history.back();</script>";
    exit;
}

// === AMBIL DATA IMUNISASI ===
$imunisasi = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT * FROM imunisasi WHERE id_pasien = '$id_pasien' LIMIT 1
"));

// === DAFTAR NAMA VAKSIN ===
$nama_vaksin = [
    'hbo' => 'HB0',
    'bcg' => 'BCG',
    'pol_1' => 'Polio 1',
    'dpt_hb_hib_1' => 'DPT-HB-Hib 1',
    'pol_2' => 'Polio 2',
    'rv_1' => 'RV 1',
    'pcv_1' => 'PCV 1',
    'dpt_hb_hib_2' => 'DPT-HB-Hib 2',
    'pol_3' => 'Polio 3',
    'pol_4' => 'Polio 4',
    'ipv_1' => 'IPV 1',
    'campak' => 'Campak',
    'ipv_2' => 'IPV 2',
    'pcv_3' => 'PCV 3',
    'dpt_hb_hib_3' => 'DPT-HB-Hib 3',
    'dpt_hb_hib_lanjut' => 'DPT-HB-Hib Lanjut',
    'campak_lanjut' => 'Campak Lanjut'
];

// === PROSES SIMPAN PEMERIKSAAN ===
if (isset($_POST['simpan_periksa'])) {
    $tgl_periksa     = mysqli_real_escape_string($koneksi, trim($_POST['tgl_periksa']));
    $berat_badan     = !empty($_POST['berat_badan']) ? (float)$_POST['berat_badan'] : 'NULL';
    $tinggi_badan    = !empty($_POST['tinggi_badan']) ? (float)$_POST['tinggi_badan'] : 'NULL';
    $lingkar_kepala  = !empty($_POST['lingkar_kepala']) ? (float)$_POST['lingkar_kepala'] : 'NULL';
    $lingkar_lengan  = !empty($_POST['lingkar_lengan']) ? (float)$_POST['lingkar_lengan'] : 'NULL';
    $status_gizi     = mysqli_real_escape_string($koneksi, trim($_POST['status_gizi'] ?? ''));
    $keluhan         = mysqli_real_escape_string($koneksi, trim($_POST['keluhan'] ?? ''));
    $saran           = mysqli_real_escape_string($koneksi, trim($_POST['saran'] ?? ''));
    $biaya_periksa   = !empty($_POST['biaya_periksa']) ? (float)$_POST['biaya_periksa'] : 'NULL';

    // Simpan pemeriksaan
    $simpan = mysqli_query($koneksi, "INSERT INTO periksa_anak 
        (id_pasien, tgl_periksa, berat_badan, tinggi_badan, lingkar_kepala, lingkar_lengan, status_gizi, keluhan, saran, biaya_periksa)
        VALUES 
        ('$id_pasien', '$tgl_periksa', $berat_badan, $tinggi_badan, $lingkar_kepala, $lingkar_lengan, 
         '$status_gizi', '$keluhan', '$saran', $biaya_periksa)
    ");
    
    if (!$simpan) {
        die("<div class='alert alert-danger m-3'>❌ Error: " . mysqli_error($koneksi) . "</div>");
    }

    echo "<script>alert('✅ Pemeriksaan Tersimpan!'); location='anak.php?id=$id_pasien';</script>";
    exit;
}

// === AMBIL RIWAYAT PEMERIKSAAN ===
$riwayat = mysqli_query($koneksi, "
    SELECT * FROM periksa_anak 
    WHERE id_pasien = '$id_pasien' 
    ORDER BY tgl_periksa DESC
");
?>
<style>
.card { border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.card-header { background: linear-gradient(135deg, #198754, #157347); color:white; font-weight:600; }
.form-label { font-weight:500; font-size:0.85rem; margin-bottom:0.2rem; }
.table { font-size:0.85rem; }
.info-pasien { background: #f0fdf4; border-left: 4px solid #198754; border-radius: 8px; padding: 18px; margin-bottom: 20px; }
.info-pasien table { margin-bottom: 0; }
.box-imun-info { background: #f8fdf9; border: 1px solid #d1fae5; border-radius: 8px; padding: 14px; }
.teks-imun-sudah { color: #16a34a; font-weight: bold; }
.label-biaya { color: #dc2626; font-weight: bold; }
</style>
<div class="container-fluid px-2 py-3">

<!-- === DATA PASIEN === -->
<div class="info-pasien">
<h5 class="mb-3">📋 Data Lengkap Pasien</h5>
<table class="table table-borderless table-sm">
<tr>
<th width="150">No. RM / ID</th>
<td>: <strong><?= $pasien['no_rm'] ?></strong> (ID: <?= $pasien['id'] ?>)</td>
<th width="150">NIK / KTP</th>
<td>: <?= !empty($pasien['no_ktp']) ? $pasien['no_ktp'] : '-' ?></td>
</tr>
<tr>
<th>Nama Anak</th>
<td>: <strong><?= $pasien['nama_lengkap'] ?></strong></td>
<th>Nama Orang Tua</th>
<td>: <?= !empty($pasien['nama_suami']) ? $pasien['nama_suami'] : '-' ?></td>
</tr>
<tr>
<th>Alamat</th>
<td>: <?= !empty($pasien['alamat']) ? $pasien['alamat'] : '-' ?></td>
<th>Kecamatan</th>
<td>: <?= !empty($pasien['nama_kecamatan']) ? $pasien['nama_kecamatan'] : '-' ?></td>
</tr>
<tr>
<th>No. Telepon</th>
<td>: <?= !empty($pasien['no_hp']) ? $pasien['no_hp'] : '-' ?></td>
<th>Jenis Kelamin</th>
<td>: <?= !empty($pasien['jenis_kelamin']) ? $pasien['jenis_kelamin'] : '-' ?></td>
</tr>
<tr>
<th>Tanggal Lahir</th>
<td>: <?= !empty($pasien['tgl_lahir']) ? date('d/m/Y', strtotime($pasien['tgl_lahir'])) : '-' ?></td>
<th>Umur</th>
<td>: <?= $pasien['umur'] ?> Tahun</td>
</tr>
</table>
</div>

<!-- === FORM PEMERIKSAAN === -->
<div class="card mb-4">
<div class="card-header">➕ Pemeriksaan Anak</div>
<div class="card-body">
<form method="POST">
<div class="row g-3">
<div class="col-md-3">
<label class="form-label">Tanggal Periksa</label>
<input type="date" name="tgl_periksa" class="form-control" value="<?= date('Y-m-d') ?>" required>
</div>
<div class="col-md-3">
<label class="form-label">Berat Badan (kg)</label>
<input type="number" step="0.01" name="berat_badan" class="form-control" placeholder="0">
</div>
<div class="col-md-3">
<label class="form-label">Tinggi Badan (cm)</label>
<input type="number" step="0.1" name="tinggi_badan" class="form-control" placeholder="0">
</div>
<div class="col-md-3">
<label class="form-label">Lingkar Kepala (cm)</label>
<input type="number" step="0.1" name="lingkar_kepala" class="form-control" placeholder="0">
</div>
<div class="col-md-3">
<label class="form-label">Lingkar Lengan (cm)</label>
<input type="number" step="0.1" name="lingkar_lengan" class="form-control" placeholder="0">
</div>
<div class="col-md-3">
<label class="form-label">Status Gizi</label>
<select name="status_gizi" class="form-select">
<option value="">-- Pilih --</option>
<option value="Baik">Baik</option>
<option value="Kurang">Kurang</option>
<option value="Buruk">Buruk</option>
<option value="Risiko Gizi Lebih">Risiko Gizi Lebih</option>
<option value="Gizi Lebih">Gizi Lebih</option>
</select>
</div>

<!-- === RIWAYAT IMUNISASI — INFORMASI SAJA === -->
<div class="col-md-12">
<label class="form-label">Riwayat Imunisasi</label>
<div class="box-imun-info">
<?php 
$daftar_imun = [];
if ($imunisasi) {
    foreach ($nama_vaksin as $kol => $nama) {
        if (!empty($imunisasi[$kol])) {
            $daftar_imun[] = "$nama (" . date('d/m/Y', strtotime($imunisasi[$kol])) . ")";
        }
    }
}
if (!empty($daftar_imun)):
?>
<span class="teks-imun-sudah">✅ Sudah diberikan:</span>
<div class="mt-1 text-secondary"><?= implode(', ', $daftar_imun) ?></div>
<?php else: ?>
<span class="text-muted">📭 Belum ada imunisasi yang dicatat.</span>
<?php endif; ?>
</div>
</div>

<div class="col-md-12">
<label class="form-label">Keluhan</label>
<textarea name="keluhan" class="form-control" rows="2" placeholder=""></textarea>
</div>
<div class="col-md-8">
<label class="form-label">Tindakan</label>
<textarea name="saran" class="form-control" rows="2" placeholder=""></textarea>
</div>
<div class="col-md-4">
<label class="form-label label-biaya">Biaya Periksa (Rp)</label>
<input type="number" step="1" name="biaya_periksa" class="form-control" placeholder="0">
</div>
</div>
<div class="mt-3">
<button type="submit" name="simpan_periksa" class="btn btn-success">💾 Simpan Pemeriksaan</button>
<a href="data_anak.php" class="btn btn-secondary ms-2">Kembali ke Daftar</a>
</div>
</form>
</div>
</div>

<!-- === RIWAYAT PEMERIKSAAN === -->
<div class="card">
<div class="card-header">📋 Riwayat Pemeriksaan Anak</div>
<div class="card-body p-0">
<?php if (mysqli_num_rows($riwayat) > 0): ?>
<div class="table-responsive">
<table class="table table-bordered table-sm table-striped mb-0">
<thead class="table-dark">
<tr>
<th width="100" class="text-center">Tgl Periksa</th>
<th class="text-center">Berat (kg)</th>
<th class="text-center">Tinggi (cm)</th>
<th class="text-center">L. Kepala (cm)</th>
<th class="text-center">L. Lengan (cm)</th>
<th class="text-center">Status Gizi</th>
<th class="text-center">Biaya</th>
</tr>
</thead>
<tbody>
<?php while ($r = mysqli_fetch_assoc($riwayat)): ?>
<tr>
<td class="text-center"><?= date('d/m/Y', strtotime($r['tgl_periksa'])) ?></td>
<td class="text-center"><?= $r['berat_badan'] ?? '-' ?></td>
<td class="text-center"><?= $r['tinggi_badan'] ?? '-' ?></td>
<td class="text-center"><?= $r['lingkar_kepala'] ?? '-' ?></td>
<td class="text-center"><?= $r['lingkar_lengan'] ?? '-' ?></td>
<td class="text-center">
<?php 
$warna = '';
if (($r['status_gizi'] ?? '') === 'Baik') $warna = 'text-success fw-bold';
elseif (($r['status_gizi'] ?? '') === 'Kurang' || ($r['status_gizi'] ?? '') === 'Buruk') $warna = 'text-danger fw-bold';
echo "<span class='$warna'>" . ($r['status_gizi'] ?? '-') . "</span>";
?>
</td>
<td class="text-center fw-bold text-success">
<?= !empty($r['biaya_periksa']) ? 'Rp ' . number_format($r['biaya_periksa'], 0, ',', '.') : '-' ?>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
<?php else: ?>
<p class="text-center text-muted py-3">Belum ada riwayat pemeriksaan.</p>
<?php endif; ?>
</div>
</div>

</div>