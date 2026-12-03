<?php 
date_default_timezone_set('Asia/Jakarta');
require 'config.php'; 
cek_login();
include 'sidebar.php';
include 'header_tanpacari.php';

// === AMBIL ID PASIEN DARI DAFTAR ===
$id = $_GET['id'] ?? 0;
$jenis = $_GET['jenis'] ?? 'Umum';

if(!$id){
    echo "<script>alert('⚠️ Pilih pasien dulu!');location='data_umum.php';</script>";
    exit;
}

// === AMBIL DATA IDENTITAS PASIEN (hanya dibaca, TIDAK DIUBAH) ===
$pasien = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM pasien WHERE id='$id'"));
if(!$pasien){
    echo "<script>alert('⚠️ Data pasien tidak ditemukan!');location='data_umum.php';</script>";
    exit;
}

// === PROSES SIMPAN = TAMBAH KUNJUNGAN BARU ===
if(isset($_POST['simpan'])){
    $id_pasien  = $id; // ✅ Hubungkan ke pasien lewat ID
    $keluhan    = mysqli_real_escape_string($koneksi, trim($_POST['keluhan'] ?? ''));
    $diagnosa   = mysqli_real_escape_string($koneksi, trim($_POST['diagnosa'] ?? ''));
    $obat       = mysqli_real_escape_string($koneksi, trim($_POST['obat'] ?? ''));
    $biaya      = mysqli_real_escape_string($koneksi, trim($_POST['biaya_periksa'] ?? 0));
    $uang_bayar = mysqli_real_escape_string($koneksi, trim($_POST['uang_bayar'] ?? 0));
    $tgl_baru   = date('Y-m-d');
    $jam_baru   = date('H:i:s');
    $uang_kembalian = $uang_bayar - $biaya;

    // ✅ SIMPAN KE TABEL PEMERIKSAAN — TIDAK ADA DUPLIKASI NO.RM
    mysqli_query($koneksi, "INSERT INTO pemeriksaan (
        id_pasien, jenis_periksa, keluhan, diagnosa, obat, 
        biaya_periksa, uang_bayar, tgl_periksa, jam_datang
    ) VALUES (
        '$id_pasien', '$jenis', '$keluhan', '$diagnosa', '$obat',
        '$biaya', '$uang_bayar', '$tgl_baru', '$jam_baru'
    )");

    echo "<script>
        alert('✅ Kunjungan Baru Tersimpan!\\nKembalian: Rp ".number_format($uang_kembalian,0,',','.')."');
        location='data_umum.php';
    </script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Kunjungan — <?=$jenis?></title>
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

<!-- DATA PASIEN: HANYA TAMPIL, TIDAK PERNAH DIUBAH -->
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>📋 Identitas Pasien</span>
        <span class="badge bg-primary">🕐 Jam Datang: <?= date('H:i') ?></span>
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
                <input type="text" class="form-control" value="<?=date('d-m-Y')?>" readonly>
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
                <input type="text" class="form-control" value="<?=htmlspecialchars($pasien['umur'] ?? '-')?> Tahun" readonly>
            </div>
            <div class="col-md-12">
                <label class="form-label">Alamat</label>
                <?php 
                $kec = $pasien['id_kecamatan'] ?? '';
                $nama_kec = '';
                if ($kec == '1') $nama_kec = 'Bandungan';
                elseif ($kec == '2') $nama_kec = 'Sumowono';
                elseif ($kec == '3') $nama_kec = 'Ambarawa';
                $alamat = trim(($pasien['alamat'] ?? '') . ($nama_kec ? ", $nama_kec" : '')) ?: '-';
                ?>
                <input type="text" class="form-control" value="<?=htmlspecialchars($alamat)?>" readonly>
            </div>
        </div>
    </div>
</div>

<!-- FORM KUNJUNGAN BARU -->
<div class="card">
    <div class="card-header">📝 Catatan Kunjungan Baru</div>
    <div class="card-body">
        <form method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Keluhan Pasien</label>
                    <textarea name="keluhan" class="form-control" rows="3" required placeholder="Tuliskan keluhan saat ini..."></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Diagnosa</label>
                    <textarea name="diagnosa" class="form-control" rows="3" required placeholder="Hasil diagnosa..."></textarea>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Obat & Tindakan</label>
                    <textarea name="obat" class="form-control" rows="3" required placeholder="Obat yang diberikan..."></textarea>
                </div>
                <hr class="mt-3 mb-2">
                <h5 class="text-primary">💰 Pembayaran</h5>
                <div class="col-md-4">
                    <label class="form-label">Biaya Pemeriksaan (Rp)</label>
                    <input type="number" name="biaya_periksa" id="biaya" class="form-control" min="0" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Uang Dibayarkan (Rp)</label>
                    <input type="number" name="uang_bayar" id="bayar" class="form-control" min="0" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Uang Kembalian (Rp)</label>
                    <input type="text" id="kembali" class="form-control bg-light" readonly>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" name="simpan" class="btn btn-primary">✅ Simpan Kunjungan Baru</button>
                <a href="data_umum.php" class="btn btn-secondary ms-2">⬅ Kembali</a>
            </div>
        </form>
    </div>
</div>

</div>

<script>
const biaya = document.getElementById('biaya');
const bayar = document.getElementById('bayar');
const kembali = document.getElementById('kembali');
function hitungKembali(){
    let b = parseInt(biaya.value)||0, byr = parseInt(bayar.value)||0, hasil = byr-b;
    kembali.value = hasil.toLocaleString('id-ID');
    kembali.className = hasil<0 ? 'form-control bg-danger text-white' : hasil===0 ? 'form-control bg-info text-white' : 'form-control bg-light';
}
biaya.addEventListener('input', hitungKembali);
bayar.addEventListener('input', hitungKembali);
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>