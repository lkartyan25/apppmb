<?php 
require 'config.php'; 
cek_login();
require 'sidebar.php';
require 'header_tanpacari.php';

// === AMBIL ID PASIEN ===
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if(!$id){
echo "<script>alert('⚠️ Pasien tidak ditemukan!'); location='index.php';</script>";
exit;
}
$id_aman = mysqli_real_escape_string($koneksi, $id);

// === AMBIL DATA PASIEN ===
$pasien = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT pasien.*, kecamatan.nama_kecamatan 
    FROM pasien 
    LEFT JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id 
    WHERE pasien.id='$id_aman'
"));
if(!$pasien){
echo "<script>alert('⚠️ Data Pasien tidak ditemukan!'); location='index.php';</script>";
exit;
}

// === HITUNG UMUR ===
$umur = '-';
if(!empty($pasien['tgl_lahir'])){
$tgl1 = new DateTime($pasien['tgl_lahir']);
$tgl2 = new DateTime(date('Y-m-d'));
$umur = $tgl2->diff($tgl1)->y . ' thn';
}

// === GABUNGKAN ALAMAT + KECAMATAN ===
$alamat_lengkap = $pasien['alamat'] ?? '-';
if(!empty($pasien['nama_kecamatan'])){
$alamat_lengkap .= ', Kec. ' . $pasien['nama_kecamatan'];
}

// === ✅ AMBIL GPA DARI KOLOM `gpa` ===
$gpa = '-';
$cek_anc = mysqli_query($koneksi, "SELECT gpa FROM anc WHERE id_pasien = '$id_aman' ORDER BY id DESC LIMIT 1");
if($anc = mysqli_fetch_assoc($cek_anc)){
    $gpa = trim($anc['gpa'] ?? '-');
}

// === PROSES SIMPAN ===
if(isset($_POST['simpan'])){
$id_pasien       = $id;
$tgl_persalinan  = date('Y-m-d');
$cara            = mysqli_real_escape_string($koneksi, trim($_POST['cara_persalinan'] ?? ''));
$ibu             = mysqli_real_escape_string($koneksi, trim($_POST['kondisi_ibu'] ?? ''));
$bayi            = mysqli_real_escape_string($koneksi, trim($_POST['kondisi_bayi'] ?? ''));
$bbayi           = mysqli_real_escape_string($koneksi, trim($_POST['berat_bayi'] ?? ''));
$jkbayi          = mysqli_real_escape_string($koneksi, trim($_POST['jk_bayi'] ?? ''));
$catatan         = mysqli_real_escape_string($koneksi, trim($_POST['catatan'] ?? ''));
$tekanan_darah   = mysqli_real_escape_string($koneksi, trim($_POST['tekanan_darah'] ?? ''));

mysqli_query($koneksi, "INSERT INTO partus 
        (id_pasien, tgl_persalinan, cara_persalinan, kondisi_ibu, kondisi_bayi, berat_bayi, jk_bayi, catatan, tekanan_darah)
VALUES 
        ('$id_pasien', '$tgl_persalinan', '$cara', '$ibu', '$bayi', '$bbayi', '$jkbayi', '$catatan', '$tekanan_darah')");

if(mysqli_error($koneksi)){
die("<div class='alert alert-danger m-3'>❌ Error simpan: " . mysqli_error($koneksi) . "</div>");
}

mysqli_query($koneksi, "UPDATE pasien SET 
        jenis_periksa_baru='Partus',
        keluhan='$catatan',
        tekanan_darah='$tekanan_darah'
WHERE id='$id_pasien'");

echo "<script>
        alert('✅ Data Tersimpan!\\nTD: $tekanan_darah\\nBayi: $jkbayi, $bbayi');
        location='data_partus.php';
    </script>";
exit;
}
?>
<style>
.card { border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.form-label { font-weight: 500; font-size: 0.85rem; margin-bottom: 0.2rem; }
.btn-primary { background: linear-gradient(135deg, #0d6efd, #0b5ed7); border: none; }
.form-control, .form-select { border-radius: 6px; padding: 0.4rem 0.5rem; font-size: 0.85rem; }
.form-control[readonly] { background-color: #e9ecef; font-weight: 500; }
.gpa-box { background: #fff3e0; border-radius: 6px; padding: 0.5rem 0.8rem; font-weight: 600; color: #e65100; }
</style>
<div class="container-fluid px-2 py-3">
<div class="card mb-3">
<div class="card-header bg-info text-white">📋 Data Pasien</div>
<div class="card-body">
<div class="row g-3">
<div class="col-md-3">
<label class="form-label">No. Rekam Medis</label>
<input type="text" class="form-control" value="<?=$pasien['no_rm']?>" readonly>
</div>
<div class="col-md-3">
<label class="form-label">Nama Pasien</label>
<input type="text" class="form-control" value="<?=$pasien['nama_lengkap']?>" readonly>
</div>
<div class="col-md-2">
<label class="form-label">Umur</label>
<input type="text" class="form-control" value="<?=$umur?>" readonly>
</div>
<div class="col-md-4">
<label class="form-label">Nama Suami</label>
<input type="text" class="form-control" value="<?=$pasien['nama_suami'] ?? '-'?>" readonly>
</div>
<div class="col-md-6">
<label class="form-label">Alamat</label>
<input type="text" class="form-control" value="<?=$alamat_lengkap?>" readonly>
</div>
<div class="col-md-3">
<label class="form-label fw-bold text-danger">Tekanan Darah *</label>
<input type="text" name="tekanan_darah" form="form_partus" class="form-control" placeholder="Contoh: 120/80" required>
</div>
<div class="col-md-3">
<label class="form-label">G / P / A</label>
<div class="gpa-box text-center">
    <?= htmlspecialchars($gpa) ?>
</div>
</div>
</div>
</div>
</div>

<div class="card">
<div class="card-header bg-primary text-white">📝 Catatan Persalinan</div>
<div class="card-body">
<form id="form_partus" method="POST">
<div class="row g-3">
<div class="col-md-4">
<label class="form-label">Cara Persalinan</label>
<select name="cara_persalinan" class="form-select" required>
<option value="">-- Pilih --</option>
<option>Normal</option>
<option>Caesar</option>
<option>Vakum</option>
<option>Tang</option>
</select>
</div>
<div class="col-md-4">
<label class="form-label">Berat Bayi Lahir</label>
<input type="text" name="berat_bayi" class="form-control" placeholder="Contoh: 3.2 Kg" required>
</div>
<div class="col-md-4">
<label class="form-label">Jenis Kelamin Bayi</label>
<select name="jk_bayi" class="form-select">
<option value="">-- Pilih --</option>
<option>Laki-laki</option>
<option>Perempuan</option>
</select>
</div>
<div class="col-md-6">
<label class="form-label">Kondisi Ibu Pasca Lahir</label>
<textarea name="kondisi_ibu" class="form-control" rows="2" required placeholder="Contoh: Baik, menyusui..."></textarea>
</div>
<div class="col-md-6">
<label class="form-label">Kondisi Bayi</label>
<textarea name="kondisi_bayi" class="form-control" rows="2" required placeholder="Contoh: Menangis kuat..."></textarea>
</div>
<div class="col-md-12">
<label class="form-label">Catatan / Penanganan</label>
<textarea name="catatan" class="form-control" rows="2" placeholder="Catatan tambahan..."></textarea>
</div>
</div>
<button type="submit" name="simpan" class="btn btn-primary mt-3">💾 Simpan Data</button>
<a href="data_partus.php" class="btn btn-secondary mt-3 ms-2">↩ Kembali</a>
</form>
</div>
</div>
</div>