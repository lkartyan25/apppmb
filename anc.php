<?php 
require 'config.php'; 
cek_login();
include 'sidebar.php';
include 'header_tanpacari.php';

// === AMBIL DATA PASIEN ===
$pasien = [];
if(isset($_GET['id']) && !empty($_GET['id'])){
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    $cek = mysqli_query($koneksi, "SELECT pasien.*, kecamatan.nama_kecamatan 
        FROM pasien LEFT JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id 
        WHERE pasien.id='$id'");
    $pasien = mysqli_fetch_assoc($cek);
}

// === CEK OTOMATIS NAMA KOLOM BIAYA ===
$cek_biaya = mysqli_query($koneksi, "SHOW COLUMNS FROM anc WHERE Field IN ('biaya_periksa','biaya')");
$nama_kolom_biaya = 'biaya_periksa';
if (mysqli_num_rows($cek_biaya) === 1) {
    $r = mysqli_fetch_assoc($cek_biaya);
    $nama_kolom_biaya = $r['Field'];
}

// === AMBIL HPHT TERAKHIR ===
$hpht_terakhir = '';
if(!empty($pasien['id'])){
    $cek_hpht = mysqli_query($koneksi, "SELECT hpht FROM anc 
        WHERE id_pasien = '{$pasien['id']}' 
        AND hpht IS NOT NULL 
        ORDER BY tgl_periksa DESC LIMIT 1");
    if($cek_hpht && mysqli_num_rows($cek_hpht) > 0){
        $row = mysqli_fetch_assoc($cek_hpht);
        if(!empty($row['hpht']) && $row['hpht'] !== '0000-00-00'){
            $hpht_terakhir = date('Y-m-d', strtotime($row['hpht']));
        }
    }
}

// === HITUNG UMUR HANYA TAHUN ===
$umur = '';
if(!empty($pasien['tgl_lahir'])){
    $tgl1 = new DateTime($pasien['tgl_lahir']);
    $tgl2 = new DateTime(date('Y-m-d'));
    $umur = $tgl2->diff($tgl1)->y;
}

// === GABUNGKAN ALAMAT + KECAMATAN ===
$alamat_lengkap = $pasien['alamat'] ?? '-';
if(!empty($pasien['nama_kecamatan'])){
    $alamat_lengkap .= ', ' . $pasien['nama_kecamatan'];
}

// === AMBIL GPA PERTAMA KALI SAJA ===
$gpa_pertama = '';
$sudah_ada_gpa = false;
if(!empty($pasien['id'])){
    $cek_gpa = mysqli_query($koneksi, "SELECT gpa FROM anc 
        WHERE id_pasien = '{$pasien['id']}' 
        AND gpa IS NOT NULL AND gpa != '' 
        ORDER BY id ASC LIMIT 1");
    if(mysqli_num_rows($cek_gpa) > 0){
        $sudah_ada_gpa = true;
        $row = mysqli_fetch_assoc($cek_gpa);
        $gpa_pertama = $row['gpa'];
    }
}

// === HITUNG USIA KANDUNGAN — HANYA MINGGU ===
$usia_kandungan_otomatis = '';
if(!empty($hpht_terakhir)){
    $tgl_hpht = new DateTime($hpht_terakhir);
    $hari_ini = new DateTime(date('Y-m-d'));
    $selisih = $tgl_hpht->diff($hari_ini);
    $usia_kandungan_otomatis = floor($selisih->days / 7) . ' Minggu';
}

// === PROSES SIMPAN ===
if(isset($_POST['simpan'])){
    $id_pasien   = mysqli_real_escape_string($koneksi, $_POST['id_pasien']);
    $tgl_periksa = $_POST['tgl_periksa'] ?? null;
    $hpht_input  = trim($_POST['hpht'] ?? '');
    
    $hpht_simpan = null;
    $hpl_simpan = null;
    $usia_kandungan_simpan = null;
    if(!empty($hpht_input)){
        $hpht_simpan = $hpht_input;
        $hpl_simpan = date('Y-m-d', strtotime("$hpht_input + 280 days"));
        $tgl_hpht_simpan = new DateTime($hpht_input);
        $tgl_periksa_obj = new DateTime($tgl_periksa);
        $selisih_simpan = $tgl_hpht_simpan->diff($tgl_periksa_obj);
        $usia_kandungan_simpan = floor($selisih_simpan->days / 7) . ' Minggu';
    }
    
    $tb            = trim($_POST['tinggi_badan'] ?? '');
    $bb            = trim($_POST['berat_badan'] ?? '');
    $td            = trim($_POST['tekanan_darah'] ?? '');
    $uk            = trim($_POST['usia_kehamilan'] ?? $usia_kandungan_simpan ?? '');
    $lila          = trim($_POST['lila'] ?? '');
    $tinggi_pundus = trim($_POST['tinggi_pundus'] ?? '');
    $djj           = trim($_POST['djj'] ?? '');
    $letak_janin   = trim($_POST['letak_janin'] ?? '');
    
    // GPA: hanya simpan jika belum ada
    $gpa = '';
    $cek_ada = mysqli_query($koneksi, "SELECT gpa FROM anc WHERE id_pasien='$id_pasien' AND gpa!='' LIMIT 1");
    if(mysqli_num_rows($cek_ada) == 0){
        $gpa = trim($_POST['gpa'] ?? '');
    } else {
        $lama = mysqli_fetch_assoc($cek_ada);
        $gpa = $lama['gpa'];
    }
    
    $hb            = trim($_POST['hb'] ?? '');
    $biaya_input   = trim($_POST['biaya'] ?? '');
    $catatan       = trim($_POST['catatan'] ?? '');
    $saran         = trim($_POST['saran'] ?? '');
    
    // Cek kolom yang ada
    $daftar_kolom = [];
    $q = mysqli_query($koneksi, "SHOW COLUMNS FROM anc");
    while($r = mysqli_fetch_assoc($q)){
        $daftar_kolom[] = $r['Field'];
    }
    
    $kolom = ['id_pasien', 'tgl_periksa'];
    $nilai = ["'$id_pasien'", "'$tgl_periksa'"];
    
    if(in_array('hpht', $daftar_kolom) && !empty($hpht_simpan))       { $kolom[] = 'hpht';             $nilai[] = "'$hpht_simpan'"; }
    if(in_array('hpl', $daftar_kolom) && !empty($hpl_simpan))           { $kolom[] = 'hpl';              $nilai[] = "'$hpl_simpan'"; }
    if(in_array('tb', $daftar_kolom) && $tb !== '')                      { $kolom[] = 'tb';               $nilai[] = "'$tb'"; }
    if(in_array('berat_badan', $daftar_kolom) && $bb !== '')             { $kolom[] = 'berat_badan';      $nilai[] = "'$bb'"; }
    if(in_array('tekanan_darah', $daftar_kolom) && $td !== '')            { $kolom[] = 'tekanan_darah';    $nilai[] = "'$td'"; }
    if(in_array('usia_kehamilan', $daftar_kolom) && $uk !== '')            { $kolom[] = 'usia_kehamilan';    $nilai[] = "'$uk'"; }
    if(in_array('lila', $daftar_kolom) && $lila !== '')                    { $kolom[] = 'lila';             $nilai[] = "'$lila'"; }
    if(in_array('tinggi_pundus', $daftar_kolom) && $tinggi_pundus !== '') { $kolom[] = 'tinggi_pundus';     $nilai[] = "'$tinggi_pundus'"; }
    if(in_array('djj', $daftar_kolom) && $djj !== '')                       { $kolom[] = 'djj';              $nilai[] = "'$djj'"; }
    if(in_array('letak_janin', $daftar_kolom) && $letak_janin !== '')       { $kolom[] = 'letak_janin';       $nilai[] = "'$letak_janin'"; }
    if(in_array('gpa', $daftar_kolom) && $gpa !== '')                       { $kolom[] = 'gpa';              $nilai[] = "'$gpa'"; }
    if(in_array('hb', $daftar_kolom) && $hb !== '')                         { $kolom[] = 'hb';               $nilai[] = "'$hb'"; }
    if(in_array('keluhan', $daftar_kolom) && $catatan !== '')               { $kolom[] = 'keluhan';          $nilai[] = "'$catatan'"; }
    if(in_array('saran', $daftar_kolom) && $saran !== '')                   { $kolom[] = 'saran';            $nilai[] = "'$saran'"; }
    if(in_array($nama_kolom_biaya, $daftar_kolom) && $biaya_input !== '')   { $kolom[] = $nama_kolom_biaya;   $nilai[] = "'$biaya_input'"; }
    
    mysqli_query($koneksi, "INSERT INTO anc (".implode(', ',$kolom).") VALUES (".implode(', ',$nilai).")");
    
    if(mysqli_error($koneksi)){
        die("<div class='alert alert-danger m-3'>❌ Error: " . mysqli_error($koneksi) . "</div>");
    }
    
    mysqli_query($koneksi, "UPDATE pasien SET jenis_periksa_baru='ANC' WHERE id='$id_pasien'");
    
    $pesan_biaya = $biaya_input !== '' ? "Biaya: Rp ".number_format($biaya_input,0,',','.') : "Biaya: -";
    $pesan_gpa = $sudah_ada_gpa ? "\\nGPA: $gpa (tetap dari pertama)" : "\\nGPA: $gpa";
    
    echo "<script>
        alert('✅ Data ANC berhasil disimpan!\\nHPL: ".($hpl_simpan??'-')."$pesan_gpa\\n$pesan_biaya');
        document.location='data_anc.php';
    </script>";
    exit;
}

$td_otomatis = $pasien['tekanan_darah'] ?? '';
?>

<style>
.card { border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.card-header { background: linear-gradient(135deg, #1b1c1e, #1b1b1c); color:white; font-weight:600; border-radius:12px 12px 0 0 !important; }
.form-label { font-weight:500; font-size:0.85rem; margin-bottom:0.2rem; }
.btn-primary { background: linear-gradient(135deg, #0d6efd, #0b5ed7); border:none; }
.form-control, .form-select { border-radius: 6px; padding: 0.4rem 0.5rem; font-size: 0.85rem; }
.row { margin-bottom: 0.4rem; }
.teks-otomatis { color:#0d6efd; font-size:0.78rem; }
input[type="date"] { padding: 0.35rem 0.4rem; }
.gpa-terkunci { background-color: #e9ecef; color: #495057; }
</style>

<div class="container-fluid px-2 py-3">
<div class="card mb-4">
<div class="card-header">📝 Input Data Pemeriksaan ANC</div>
<div class="card-body">

<?php if(!empty($pasien)): ?>
<form method="POST" id="formANC">
<input type="hidden" name="id_pasien" value="<?=$pasien['id']?>">

<!-- BARIS 1 -->
<div class="row">
<div class="col-md-4 mb-2">
<label class="form-label">No. RM</label>
<input type="text" class="form-control" value="<?=$pasien['no_rm']?>" readonly>
</div>
<div class="col-md-4 mb-2">
<label class="form-label">Nama Ibu / Suami</label>
<input type="text" class="form-control" value="<?=$pasien['nama_lengkap']?> / <?=$pasien['nama_suami']??'-'?>" readonly>
</div>
<div class="col-md-2 mb-2">
<label class="form-label">Umur</label>
<input type="text" class="form-control" value="<?=$umur?> Tahun" readonly>
</div>
<div class="col-md-2 mb-2">
<label class="form-label">Status GPA</label>
<input type="text" class="form-control <?= $sudah_ada_gpa ? 'gpa-terkunci' : '' ?>" 
value="<?= $sudah_ada_gpa ? 'Terkunci' : 'Kali Pertama' ?>" readonly>
</div>
</div>

<!-- BARIS 2 -->
<div class="row">
<div class="col-md-8 mb-2">
<label class="form-label">Alamat</label>
<input type="text" class="form-control" value="<?=$alamat_lengkap?>" readonly>
</div>
<div class="col-md-4 mb-2">
<label class="form-label">NIK</label>
<input type="text" class="form-control" value="<?=$pasien['no_ktp']??'-'?>" readonly>
</div>
</div>

<!-- BARIS 3: HPHT, HPL, TGL PERIKSA -->
<div class="row">
<div class="col-md-4 mb-2">
<label class="form-label">HPHT</label>
<input type="date" name="hpht" id="hpht" class="form-control" value="<?= $hpht_terakhir ?>" onchange="hitungSemua()">
</div>
<div class="col-md-4 mb-2">
<label class="form-label">HPL <span class="teks-otomatis">(Otomatis)</span></label>
<input type="date" name="hpl" id="hpl" class="form-control" readonly>
</div>
<div class="col-md-4 mb-2">
<label class="form-label">Tgl Periksa <span class="text-danger">*</span></label>
<input type="date" name="tgl_periksa" id="tgl_periksa" class="form-control" value="<?=date('Y-m-d')?>" required onchange="hitungUsiaKandungan()">
</div>
</div>

<!-- BARIS 4: TB, BB, USIA KANDUNGAN -->
<div class="row">
<div class="col-md-4 mb-2">
<label class="form-label">TB (cm)</label>
<input type="number" step="0.1" name="tinggi_badan" class="form-control" placeholder="150">
</div>
<div class="col-md-4 mb-2">
<label class="form-label">BB (kg)</label>
<input type="number" step="0.1" name="berat_badan" class="form-control" placeholder="56.0">
</div>
<div class="col-md-4 mb-2">
<label class="form-label">Usia Kandungan <span class="teks-otomatis">(Otomatis)</span></label>
<input type="text" name="usia_kehamilan" id="usia_kehamilan" class="form-control" value="<?= $usia_kandungan_otomatis ?>" readonly>
</div>
</div>

<!-- BARIS 5: TD, TFU, DJJ -->
<div class="row">
<div class="col-md-4 mb-2">
<label class="form-label">Tekanan Darah (TD)</label>
<input type="text" name="tekanan_darah" class="form-control" value="<?=$td_otomatis?>" placeholder="120/80">
</div>
<div class="col-md-4 mb-2">
<label class="form-label">Tinggi Fundus / TFU (cm) <span class="text-danger">*</span></label>
<input type="number" step="0.1" name="tinggi_pundus" class="form-control" placeholder="Masukkan TFU" required>
</div>
<div class="col-md-4 mb-2">
<label class="form-label">DJJ</label>
<input type="text" name="djj" class="form-control" placeholder="x kali/menit">
</div>
</div>

<!-- BARIS 6: LETAK JANIN, LILA, GPA -->
<div class="row">
<div class="col-md-4 mb-2">
<label class="form-label">Letak Janin</label>
<select name="letak_janin" class="form-select">
<option value="">-- Pilih --</option>
<option value="Kepala di bawah">Kepala di bawah</option>
<option value="Bokong di bawah">Bokong di bawah</option>
<option value="Letak melintang">Letak melintang</option>
<option value="Letak miring">Letak miring</option>
<option value="Belum teraba">Belum teraba</option>
</select>
</div>
<div class="col-md-4 mb-2">
<label class="form-label">LILA (cm)</label>
<input type="number" step="0.1" name="lila" class="form-control" placeholder="Lingkar Lengan">
</div>
<div class="col-md-4 mb-2">
<label class="form-label">G.P.A. 
<?php if(!$sudah_ada_gpa): ?>
<span class="text-success">(Isi 1× saja)</span>
<?php else: ?>
<span class="text-danger">(Terkunci)</span>
<?php endif; ?>
</label>
<input type="text" name="gpa" id="gpa" class="form-control <?= $sudah_ada_gpa ? 'gpa-terkunci' : '' ?>" 
value="<?= $sudah_ada_gpa ? htmlspecialchars($gpa_pertama) : '' ?>" 
<?= $sudah_ada_gpa ? 'readonly' : 'placeholder="Contoh: 2/1/0"' ?>>
</div>
</div>

<!-- BARIS 7: HB, CATATAN, BIAYA -->
<div class="row">
<div class="col-md-4 mb-2">
<label class="form-label">HB</label>
<input type="text" name="hb" class="form-control" placeholder="11.5">
</div>
<div class="col-md-4 mb-2">
<label class="form-label">Catatan / Keluhan</label>
<textarea name="catatan" class="form-control" rows="2" placeholder="Catatan pemeriksaan..."></textarea>
</div>
<div class="col-md-4 mb-2">
<label class="form-label">💰 Biaya Pemeriksaan (Rp)</label>
<input type="number" name="biaya" class="form-control" placeholder="0">
</div>
</div>

<!-- BARIS 8: SARAN -->
<div class="row">
<div class="col-12 mb-2">
<label class="form-label">📝 Saran / Tindak Lanjut</label>
<textarea name="saran" class="form-control" rows="2" placeholder="Saran dan anjuran..."></textarea>
</div>
</div>

<!-- TOMBOL -->
<div class="row mt-2">
<div class="col-12">
<button type="submit" name="simpan" class="btn btn-primary">💾 Simpan Data ANC</button>
<a href="data_anc.php" class="btn btn-secondary">📋 Lihat Data ANC</a>
</div>
</div>

</form>
<?php else: ?>
<div class="alert alert-info">⚠️ Silakan pilih pasien terlebih dahulu dari daftar pasien!</div>
<?php endif; ?>

</div>
</div>
</div>

<script>
function hitungSemua(){ hitungHPL(); hitungUsiaKandungan(); }
function hitungHPL(){
const hpht = document.getElementById('hpht').value;
if(hpht){
const tgl = new Date(hpht); tgl.setDate(tgl.getDate() + 280);
const y = tgl.getFullYear(), m = String(tgl.getMonth()+1).padStart(2,'0'), d = String(tgl.getDate()).padStart(2,'0');
document.getElementById('hpl').value = `${y}-${m}-${d}`;
    } else { document.getElementById('hpl').value = ''; }
}
function hitungUsiaKandungan(){
const hpht = document.getElementById('hpht').value;
const tglPeriksa = document.getElementById('tgl_periksa').value;
if(hpht && tglPeriksa){
const selisihHari = Math.floor((new Date(tglPeriksa) - new Date(hpht)) / (1000*60*60*24));
if(selisihHari >= 0){
const minggu = Math.floor(selisihHari / 7);
document.getElementById('usia_kehamilan').value = `${minggu} Minggu`;
        }
    }
}
window.onload = hitungSemua;
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>