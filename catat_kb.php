<?php
require 'config.php';
cek_login();
include 'sidebar.php';
include 'header_tanpacari.php';
date_default_timezone_set('Asia/Jakarta');

// === AMBIL ID PASIEN DARI LINK ===
$id_pasien = intval($_GET['id'] ?? 0);
if (!$id_pasien) {
    echo "<script>alert('⚠️ Pilih pasien terlebih dahulu!'); location.href='data_kb.php';</script>";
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

// === PROSES SIMPAN KUNJUNGAN KB ===
if (isset($_POST['simpan_kb'])) {
    $tgl_kunjungan  = mysqli_real_escape_string($koneksi, trim($_POST['tgl_kunjungan']));
    $jenis_kb       = mysqli_real_escape_string($koneksi, trim($_POST['jenis_kb'] ?? ''));
    $keluhan        = mysqli_real_escape_string($koneksi, trim($_POST['keluhan'] ?? ''));
    $tindakan       = mysqli_real_escape_string($koneksi, trim($_POST['tindakan'] ?? ''));
    $biaya_periksa  = !empty($_POST['biaya_periksa']) ? (float)$_POST['biaya_periksa'] : 0;

    $simpan = mysqli_query($koneksi, "INSERT INTO kb 
            (id_pasien, tgl_kunjungan, jenis_kb, keluhan, tindakan, biaya_periksa)
    VALUES 
            ('$id_pasien', '$tgl_kunjungan', '$jenis_kb', '$keluhan', '$tindakan', $biaya_periksa)
    ");
    if (!$simpan) {
        die("<div class='alert alert-danger m-3'>❌ Error: " . mysqli_error($koneksi) . "</div>");
    }
    echo "<script>alert('✅ Data KB Tersimpan!'); location='data_kb.php';</script>";
    exit;
}
?>
<style>
.card { border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.card-header { background: linear-gradient(135deg, #3b82f6, #1d4ed8); color:white; font-weight:600; }
.form-label { font-weight:500; font-size:0.85rem; margin-bottom:0.2rem; }
.info-pasien { background: #eff6ff; border-left: 4px solid #3b82f6; border-radius: 8px; padding: 18px; margin-bottom: 20px; }
.label-biaya { color: #dc2626; font-weight: bold; }
</style>
<div class="container-fluid px-2 py-3">
<!-- === DATA PASIEN === -->
<div class="info-pasien">
<h5 class="mb-3">📋 Data Pasien KB</h5>
<table class="table table-borderless table-sm">
<tr>
<th width="150">No. RM / ID</th>
<td>: <strong><?= $pasien['no_rm'] ?></strong> (ID: <?= $pasien['id'] ?>)</td>
<th width="150">NIK / KTP</th>
<td>: <?= !empty($pasien['no_ktp']) ? $pasien['no_ktp'] : '-' ?></td>
</tr>
<tr>
<th>Nama Pasien</th>
<td>: <strong><?= $pasien['nama_lengkap'] ?></strong></td>
<th>Nama Suami</th>
<td>: <?= !empty($pasien['nama_suami']) ? $pasien['nama_suami'] : '-' ?></td>
</tr>
<tr>
<th>Alamat</th>
<td>: <?= !empty($pasien['alamat']) ? $pasien['alamat'] : '-' ?>
<?= !empty($pasien['nama_kecamatan']) ? ', Kec. ' . $pasien['nama_kecamatan'] : '' ?></td>
<th>No. Telepon</th>
<td>: <?= !empty($pasien['no_hp']) ? $pasien['no_hp'] : '-' ?></td>
</tr>
<tr>
<th>Tanggal Lahir</th>
<td>: <?= !empty($pasien['tgl_lahir']) ? date('d/m/Y', strtotime($pasien['tgl_lahir'])) : '-' ?></td>
<th>Umur</th>
<td>: <?= $pasien['umur'] ?> Tahun</td>
</tr>
</table>
</div>

<!-- === FORM KUNJUNGAN KB === -->
<div class="card">
<div class="card-header">➕ Catat Kunjungan KB</div>
<div class="card-body">
<form method="POST">
<div class="row g-3">
<div class="col-md-4">
<label class="form-label">Tanggal Kunjungan</label>
<input type="date" name="tgl_kunjungan" class="form-control" value="<?= date('Y-m-d') ?>" required>
</div>
<div class="col-md-4">
<label class="form-label">Jenis Kontrasepsi / KB</label>
<select name="jenis_kb" class="form-select" required>
<option value="">-- Pilih --</option>
<option value="Pil">Pil</option>
<option value="Kondom">Kondom</option>
<option value="Suntik 1 Bulan">Suntik 1 Bulan</option>
<option value="Suntik 3 Bulan">Suntik 3 Bulan</option>
<option value="Implan / Susuk">Implan / Susuk</option>
<option value="IUD / Spiral">IUD / Spiral</option>
<option value="MOW">MOW</option>
<option value="MOP">MOP</option>
<option value="Lainnya">Lainnya</option>
</select>
</div>
<div class="col-md-4">
<label class="form-label label-biaya">Biaya Periksa (Rp)</label>
<input type="number" step="1" name="biaya_periksa" class="form-control" placeholder="0">
</div>
<div class="col-md-12">
<label class="form-label">Keluhan</label>
<textarea name="keluhan" class="form-control" rows="2" placeholder="Keluhan pasien..."></textarea>
</div>
<div class="col-md-12">
<label class="form-label">Tindakan / Keterangan</label>
<textarea name="tindakan" class="form-control" rows="2" placeholder="Tindakan yang diberikan..."></textarea>
</div>
</div>
<div class="mt-3">
<button type="submit" name="simpan_kb" class="btn btn-primary">💾 Simpan KB</button>
<a href="data_kb.php" class="btn btn-secondary ms-2">Kembali ke Daftar</a>
</div>
</form>
</div>
</div>
</div>