<?php
require 'config.php';
cek_login();
include 'sidebar.php';
include 'header_tanpacari.php';

// === AMBIL ID PASIEN DARI LINK ===
$id = intval($_GET['id'] ?? 0);
if(!$id){
    echo "<script>alert('⚠️ Pasien tidak ditemukan!'); history.back();</script>";
    exit;
}

$id_aman = mysqli_real_escape_string($koneksi, $id);

// === AMBIL DATA — SESUAI KOLOM ASLI TABEL ANC ===
$ambil = mysqli_query($koneksi, "
    SELECT 
        pasien.*,
        kecamatan.nama_kecamatan,
        anc.hpht,
        anc.hpl,
        anc.usia_kehamilan,
        anc.gpa
    FROM pasien
    LEFT JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id
    LEFT JOIN anc ON anc.id_pasien = pasien.id
    WHERE pasien.id = '$id_aman'
    ORDER BY anc.id DESC
    LIMIT 1
");
$d = mysqli_fetch_assoc($ambil);

if(!$d){
    echo "<script>alert('⚠️ Data pasien tidak ditemukan!'); history.back();</script>";
    exit;
}

// === HITUNG UMUR ===
$umur = '... TAHUN';
if (!empty($d['tgl_lahir'])) {
    $lahir = strtotime($d['tgl_lahir']);
    $umur = (date('Y') - date('Y', $lahir)) . ' TAHUN';
}

// === PISAHKAN ALAMAT, RT/RW, DESA ===
$alamat_lengkap = $d['alamat'] ?? '';
$rt_rw = '..../....';
$desa = '........................';
if (!empty($alamat_lengkap)) {
    if (preg_match('/(?:rt\s*)?(\d{1,2})\s*[\/]\s*(\d{1,2})/i', $alamat_lengkap, $cocok)) {
        $rt_rw = str_pad($cocok[1], 2, '0', STR_PAD_LEFT) . '/' . str_pad($cocok[2], 2, '0', STR_PAD_LEFT);
    }
    $desa = trim(preg_replace('/\s*(?:rt|rw)\s*\d+\s*[\/-]\s*\d+\s*,?/i', '', $alamat_lengkap));
}

$nama_kec = $d['nama_kecamatan'] ?? '.........................';
$kabupaten = 'SEMARANG';
$provinsi = 'JAWA TENGAH';

// === DATA KEHAMILAN ===
$usia_minggu = !empty($d['usia_kehamilan']) ? $d['usia_kehamilan'] : '.......';
$gpa = !empty($d['gpa']) ? $d['gpa'] : '...'; // Format langsung dari kolom gpa
$hpht = !empty($d['hpht']) ? date('d-m-Y', strtotime($d['hpht'])) : '................................';
$hpl = !empty($d['hpl']) ? date('d-m-Y', strtotime($d['hpl'])) : '................................';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SURAT KETERANGAN HAMIL - <?= htmlspecialchars($d['nama_lengkap']) ?></title>
<style>
@page { size: A4; margin: 1.5cm 2cm; }
* { box-sizing: border-box; margin: 0; padding: 0; }
body { 
    font-family: 'Arial', sans-serif; 
    font-size: 13pt; 
    line-height: 1.8; 
    padding: 30px 40px;
    background: #fff;
}
.kop-surat { 
    text-align: center; 
    margin-bottom: 20px; 
    padding-bottom: 10px;
}
.kop-surat .nama-pmb { 
    font-size: 14pt; 
    font-weight: bold; 
    text-transform: uppercase; 
    letter-spacing: 1px;
}
.kop-surat .alamat-pmb { font-size: 11pt; }
.kop-surat .sipb { font-size: 11pt; margin-top: 3px; }
.garis-pemisah { 
    border-bottom: 2px solid #000; 
    margin: 8px auto 15px auto; 
    width: 350px; 
}
.judul { 
    text-align: center; 
    font-size: 14pt; 
    font-weight: bold; 
    text-decoration: underline;
    margin: 20px 0 30px 0;
    text-transform: uppercase;
}
.isi { font-size: 13pt; line-height: 2; }
.baris { display: flex; margin: 4px 0; align-items: baseline; }
.label { width: 140px; display: inline-block; }
.titik-dua { width: 15px; text-align: center; display: inline-block; }
.keterangan { 
    flex: 1; 
    border-bottom: 1px dotted #000; 
    padding: 0 5px; 
    min-height: 26px; 
}
.tanda-tangan { margin-top: 60px; text-align: right; }
.nama-ttd { text-decoration: underline; font-weight: bold; margin-top: 40px; }
.btn-cetak { text-align: center; margin: 20px 0; }
button { 
    padding: 10px 30px; 
    font-size: 13pt; 
    cursor: pointer; 
    background: #28a745; 
    color: #fff; 
    border: none; 
    border-radius: 6px; 
}
button:hover { background: #218838; }
@media print {
    .btn-cetak { display: none; }
    body { padding: 0; font-size: 13pt; }
    .keterangan { border-bottom: 1px solid #999; }
}
</style>
</head>
<body>
<div class="btn-cetak">
<button onclick="window.print()">🖨️ CETAK SURAT KETERANGAN HAMIL</button>
</div>

<!-- === KOP SURAT === -->
<div class="kop-surat">
    <div class="nama-pmb">PMB SITI SHOFI'AH</div>
    <div class="alamat-pmb">Dsn. Ngonto Candi Rt 05/02 Kec. Bandungan Kab. Semarang</div>
    <div class="alamat-pmb">Hp: 085 640268282 / 0857 4016 5000</div>
    <div class="sipb">No. SIPB: 08 / 33 / 22 / BD-P / 01 / 251 / 2022</div>
    <div class="garis-pemisah"></div>
</div>

<!-- === JUDUL === -->
<div class="judul">SURAT KETERANGAN HAMIL</div>

<!-- === ISI SURAT === -->
<div class="isi">
Yang bertandatangan di bawah ini, menerangkan dengan sesungguhnya bahwa :<br><br>

<div class="baris">
    <span class="label">Nama</span><span class="titik-dua">:</span>
    <span class="keterangan"><?= htmlspecialchars($d['nama_lengkap']) ?></span>
</div>
<div class="baris">
    <span class="label">Umur</span><span class="titik-dua">:</span>
    <span class="keterangan"><?= $umur ?></span>
</div>
<div class="baris">
    <span class="label">Pekerjaan</span><span class="titik-dua">:</span>
    <span class="keterangan"><?= !empty($d['pekerjaan']) ? htmlspecialchars($d['pekerjaan']) : '.................................' ?></span>
</div>
<div class="baris">
    <span class="label">Alamat</span><span class="titik-dua">:</span>
    <span class="keterangan"><?= htmlspecialchars($desa) ?></span>
</div>
<div class="baris">
    <span class="label">&nbsp;&nbsp;RT/RW</span><span class="titik-dua">:</span>
    <span class="keterangan"><?= $rt_rw ?> &nbsp;&nbsp; Desa: <?= htmlspecialchars($desa) ?></span>
</div>
<div class="baris">
    <span class="label">Kecamatan</span><span class="titik-dua">:</span>
    <span class="keterangan"><?= htmlspecialchars($nama_kec) ?>, &nbsp;&nbsp; Kabupaten: <?= $kabupaten ?></span>
</div>
<div class="baris">
    <span class="label">Provinsi</span><span class="titik-dua">:</span>
    <span class="keterangan"><?= $provinsi ?></span>
</div>

<br>
Menurut pemeriksaan yang bersangkutan dalam keadaan Hamil <strong><?= $usia_minggu ?></strong> minggu, <?= $gpa ?><br><br>

Dengan HPHT : <span style="border-bottom:1px dotted #000; padding:0 100px;">&nbsp;<?= $hpht ?>&nbsp;</span> 
&nbsp;&nbsp;&nbsp;HPL : <span style="border-bottom:1px dotted #000; padding:0 100px;">&nbsp;<?= $hpl ?>&nbsp;</span>

<br><br><br>
Demikian Surat Keterangan ini untuk digunakan sebagaimana mestinya.

<!-- === TEMPAT TANGGAL & TANDA TANGAN === -->
<div class="tanda-tangan">
    Candi, .................... 20.... &nbsp;&nbsp;&nbsp;&nbsp; Bidan Yang Memeriksa<br>
    <br><br><br><br>
    <div class="nama-ttd">( Siti Shofi'ah S.S.T.Keb, bdn )</div>
</div>

</div>
</body>
</html>