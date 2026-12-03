<?php 
date_default_timezone_set('Asia/Jakarta');
require 'config.php'; 
cek_login();
include 'sidebar.php';
include 'header_tanpacari.php';

// === AMBIL ID PASIEN ===
$id = $_GET['id'] ?? 0;
$jenis = $_GET['jenis'] ?? 'Umum';

if(!$id){
    echo "<script>alert('⚠️ Pilih pasien dulu!');location='data_umum.php';</script>";
    exit;
}

// === AMBIL DATA PASIEN ===
$pasien = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM pasien WHERE id='$id'"));
if(!$pasien){
    echo "<script>alert('⚠️ Data pasien tidak ditemukan!');location='data_umum.php';</script>";
    exit;
}
// Ambil data dari tabel pasien
$tekanan_darah_awal = $pasien['tekanan_darah'] ?? '';
$berat_badan_awal = $pasien['berat_badan'] ?? '';

// === PROSES SIMPAN KUNJUNGAN ===
if(isset($_POST['simpan'])){
    $id_pasien        = $id;
    $tgl_periksa      = mysqli_real_escape_string($koneksi, trim($_POST['tgl_periksa'] ?? date('Y-m-d')));
    $jenis_periksa    = mysqli_real_escape_string($koneksi, trim($_POST['jenis_periksa'] ?? $jenis));
    $tekanan_darah    = mysqli_real_escape_string($koneksi, trim($_POST['tekanan_darah'] ?? ''));
    $berat_badan      = mysqli_real_escape_string($koneksi, trim($_POST['berat_badan'] ?? ''));
    $keluhan          = mysqli_real_escape_string($koneksi, trim($_POST['keluhan'] ?? ''));
    $kondisi          = mysqli_real_escape_string($koneksi, trim($_POST['kondisi'] ?? ''));
    $saran            = mysqli_real_escape_string($koneksi, trim($_POST['saran'] ?? ''));
    $data_pemeriksaan = mysqli_real_escape_string($koneksi, trim($_POST['data_pemeriksaan'] ?? ''));
    $biaya_periksa    = floatval(trim($_POST['biaya_periksa'] ?? 0));
    $id_pengguna      = intval($_SESSION['id'] ?? 0);

    // === SIMPAN KUNJUNGAN — TANPA kolom baru di pemeriksaan_umum ===
    mysqli_query($koneksi, "INSERT INTO pemeriksaan_umum (
        id_pasien, tgl_periksa, jenis_periksa, keluhan, kondisi, 
        saran, data_pemeriksaan, biaya_periksa, id_pengguna
    ) VALUES (
        '$id_pasien', '$tgl_periksa', '$jenis_periksa', '$keluhan', '$kondisi',
        '$saran', '$data_pemeriksaan', '$biaya_periksa', '$id_pengguna'
    )");

    if(mysqli_error($koneksi)){
        echo "<script>alert('❌ Error: ".addslashes(mysqli_error($koneksi))."');</script>";
    } else {
        // ✅ SIMPAN KE TABEL PASIEN SAJA
        $update = [];
        if (!empty($tekanan_darah)) $update[] = "tekanan_darah = '$tekanan_darah'";
        if (!empty($berat_badan)) $update[] = "berat_badan = '$berat_badan'";
        
        if (!empty($update)) {
            mysqli_query($koneksi, "UPDATE pasien SET " . implode(', ', $update) . " WHERE id = '$id_pasien'");
        }
        
        echo "<script>
            alert('✅ Kunjungan Tersimpan!');
            location='rekam_medis_umum.php?id=$id';
        </script>";
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Kunjungan — <?=strtoupper($jenis)?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.judul-halaman {
    font-size: 1.6rem; font-weight: 700; color: #0d6efd;
    text-align: center; padding: 12px 0; margin-bottom: 20px;
    border-bottom: 2px solid #0d6efd;
}
.form-label { font-weight: 600; font-size: 0.9rem; }
.form-control { font-size: 0.9rem; min-height: 42px; }
textarea.form-control { min-height: 80px; resize: vertical; }
</style>
</head>
<body>
<div class="container mt-4">
<h2 class="judul-halaman">📋 TAMBAH KUNJUNGAN — <?=strtoupper($jenis)?></h2>

<!-- DATA PASIEN -->
<div class="card mb-3">
<div class="card-header d-flex justify-content-between align-items-center">
    <span>📋 Identitas Pasien</span>
    <span class="badge bg-primary">🕐 Tanggal: <?= date('d/m/Y') ?></span>
</div>
<div class="card-body">
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">No. Rekam Medis</label>
        <input type="text" class="form-control" value="<?=htmlspecialchars($pasien['no_rm'])?>" readonly>
    </div>
    <div class="col-md-4">
        <label class="form-label">Nama Pasien</label>
        <input type="text" class="form-control" value="<?=htmlspecialchars($pasien['nama_lengkap'])?>" readonly>
    </div>
    <div class="col-md-4">
        <label class="form-label">Tanggal Periksa</label>
        <input type="date" name="tgl_periksa" form="form-periksa" class="form-control" value="<?=date('Y-m-d')?>">
    </div>
    <div class="col-md-4">
        <label class="form-label">Jenis Kelamin</label>
        <input type="text" class="form-control" value="<?=htmlspecialchars($pasien['jenis_kelamin'] ?? '-')?>" readonly>
    </div>
    <div class="col-md-4">
        <label class="form-label">Tanggal Lahir</label>
        <input type="text" class="form-control" value="<?=!empty($pasien['tgl_lahir']) ? date('d-m-Y', strtotime($pasien['tgl_lahir'])) : '-'?>" readonly>
    </div>
    <div class="col-md-4">
        <label class="form-label">Umur</label>
        <?php
        $umur = '-';
        if (!empty($pasien['tgl_lahir'])) {
            $lahir = new DateTime($pasien['tgl_lahir']);
            $sekarang = new DateTime();
            $diff = $sekarang->diff($lahir);
            $umur = $diff->y . ' Tahun';
        }
        ?>
        <input type="text" class="form-control" value="<?=$umur?>" readonly>
    </div>
    <div class="col-md-12">
        <label class="form-label">Alamat</label>
        <?php 
        $kec = $pasien['id_kecamatan'] ?? '';
        $nama_kec = ['1'=>'Bandungan','2'=>'Sumowono','3'=>'Ambarawa'][$kec] ?? '';
        $alamat = trim(($pasien['alamat'] ?? '') . ($nama_kec ? ", Kec. ".$nama_kec : '')) ?: '-';
        ?>
        <input type="text" class="form-control" value="<?=htmlspecialchars($alamat)?>" readonly>
    </div>
</div>
</div>
</div>

<!-- FORM KUNJUNGAN BARU -->
<div class="card">
<div class="card-header">📝 Catatan Pemeriksaan</div>
<div class="card-body">
<form id="form-periksa" method="POST">
<div class="row g-3">
    <!-- ✅ Jenis | Tekanan Darah | Berat Badan -->
    <div class="col-md-4">
        <label class="form-label">Jenis Pemeriksaan</label>
        <select name="jenis_periksa" class="form-select">
            <option value="Umum" <?=$jenis==='Umum'?'selected':''?>>Umum</option>
            <option value="Anak" <?=$jenis==='Anak'?'selected':''?>>Anak</option>
            <option value="ANC" <?=$jenis==='ANC'?'selected':''?>>ANC / Ibu Hamil</option>
            <option value="KB" <?=$jenis==='KB'?'selected':''?>>KB</option>
            <option value="Lainnya">Lainnya</option>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Tekanan Darah</label>
        <input type="text" name="tekanan_darah" class="form-control" value="<?=htmlspecialchars($tekanan_darah_awal)?>" placeholder="Contoh: 120/80">
    </div>
    <div class="col-md-4">
        <label class="form-label">Berat Badan (kg)</label>
        <input type="text" name="berat_badan" class="form-control" value="<?=htmlspecialchars($berat_badan_awal)?>" placeholder="Contoh: 55.5">
    </div>

    <div class="col-md-6">
        <label class="form-label">Keluhan</label>
        <textarea name="keluhan" class="form-control" rows="3" required placeholder="Apa yang dikeluhkan..."></textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">Kondisi / Diagnosa</label>
        <textarea name="kondisi" class="form-control" rows="3" required placeholder="Hasil pemeriksaan..."></textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">Pemeriksaan / Obat</label>
        <textarea name="data_pemeriksaan" class="form-control" rows="3" required placeholder="Obat, tindakan..."></textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">Saran</label>
        <textarea name="saran" class="form-control" rows="3" placeholder="Saran dokter..."></textarea>
    </div>

    <hr class="mt-3 mb-2">
    <h5 class="text-primary">💰 Biaya</h5>
    
    <div class="col-md-6">
        <label class="form-label">Biaya Pemeriksaan (Rp)</label>
        <input type="number" name="biaya_periksa" class="form-control" min="0" required placeholder="Contoh: 75000">
    </div>
</div>

<div class="mt-4">
    <button type="submit" name="simpan" class="btn btn-primary">✅ Simpan Kunjungan</button>
    <a href="rekam_medis_umum.php?id=<?=$id?>" class="btn btn-success ms-2">📋 Lihat Riwayat</a>
    <a href="data_umum.php" class="btn btn-secondary ms-2">⬅ Kembali</a>
</div>
</form>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>