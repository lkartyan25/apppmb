<?php
require 'config.php';
cek_login();

// === AMBIL ID DATA PERSALINAN ===
$id = $_GET['id'] ?? 0;
if(!$id){
    echo "<script>alert('⚠️ Data tidak ditemukan!');history.back();</script>";
    exit;
}

// === AMBIL DATA: partus + pasien ===
$ambil = mysqli_query($koneksi, "
    SELECT 
        pasien.*,
        partus.id AS id_partus,
        partus.tgl_persalinan,
        partus.cara_persalinan,
        partus.kondisi_ibu,
        partus.kondisi_bayi,
        partus.berat_bayi,
        partus.jk_bayi,
        partus.catatan
    FROM partus
    LEFT JOIN pasien ON partus.id_pasien = pasien.id
    WHERE partus.id = '$id'
");
$d = mysqli_fetch_assoc($ambil);

if(!$d){
    echo "<script>alert('⚠️ Data persalinan tidak ditemukan!');history.back();</script>";
    exit;
}

// === FORMAT DATA ===
$nama_ibu = $d['nama_lengkap'] ?? '-';
$nama_suami = $d['nama_suami'] ?? '-';
$tgl_lahir = !empty($d['tgl_lahir']) ? date('d/m/Y', strtotime($d['tgl_lahir'])) : '-';
$tgl_lahir_bayi = !empty($d['tgl_persalinan']) ? date('d/m/Y', strtotime($d['tgl_persalinan'])) : '-';
$berat_bayi = $d['berat_bayi'] ?? '-';
$jk_bayi = trim($d['jk_bayi'] ?? '');
if ($jk_bayi == 'L' || $jk_bayi == 'Laki-laki') $jk_bayi = 'LAKI-LAKI';
elseif ($jk_bayi == 'P' || $jk_bayi == 'Perempuan') $jk_bayi = 'PEREMPUAN';
else $jk_bayi = '-';

// === HITUNG UMUR IBU ===
$umur_ibu = '-';
if (!empty($d['tgl_lahir'])) {
    $lahir = strtotime($d['tgl_lahir']);
    $umur_ibu = (date('Y') - date('Y', $lahir)) . ' TAHUN';
}

// === KECAMATAN ===
$kec = $d['id_kecamatan'] ?? '';
$nama_kec = '-';
if ($kec == '1') $nama_kec = 'Bandungan';
elseif ($kec == '2') $nama_kec = 'Sumowono';
elseif ($kec == '3') $nama_kec = 'Ambarawa';
$alamat_lengkap = trim(($d['alamat'] ?? '') . ($nama_kec != '-' ? ", Kec. $nama_kec" : '')) ?: '-';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>IDENTIFIKASI BAYI - <?= $jk_bayi ?></title>
<style>
@page { size: A4 portrait; margin: 1.5cm; }
* { box-sizing: border-box; margin: 0; padding: 0; }
body { 
    font-family: 'Arial', sans-serif; 
    font-size: 13px; 
    line-height: 1.6; 
    padding: 20px;
    background: #fff;
}
.container { 
    max-width: 750px; 
    margin: 0 auto; 
    border: 2px solid #000; 
    padding: 30px;
}
.header { 
    text-align: center; 
    margin-bottom: 25px; 
    padding-bottom: 10px;
    border-bottom: 2px solid #000;
}
.header h1 { font-size: 18px; text-transform: uppercase; letter-spacing: 1px; }
.header p { font-size: 13px; margin-top: 5px; }
table { width: 100%; border-collapse: collapse; margin-top: 10px; }
table td { padding: 6px 4px; vertical-align: top; border: none; }
table td.label { width: 140px; font-weight: bold; }
table td.pemisah { width: 12px; text-align: center; }
table td.data { text-align: justify; }
.tanda-tangan { margin-top: 40px; display: flex; justify-content: space-between; }
.tanda-box { text-align: center; width: 200px; }
.tanda-box .garis { border-bottom: 1px solid #000; margin-top: 40px; margin-bottom: 5px; }
.btn-cetak { text-align: center; margin-bottom: 20px; }
button { 
    padding: 10px 25px; 
    font-size: 14px; 
    cursor: pointer; 
    background: #0d6efd; 
    color: #fff; 
    border: none; 
    border-radius: 6px; 
}
button:hover { background: #0b5ed7; }

@media print {
    .btn-cetak { display: none; }
    body { padding: 0; }
    .container { border-width: 2px; }
}
</style>
</head>
<body>

<div class="btn-cetak">
<button onclick="window.print()">🖨️ CETAK IDENTIFIKASI BAYI</button>
</div>

<div class="container">
<div class="header">
<h1>IDENTIFIKASI BAYI</h1>
<p>PMB SITI SHOFIAH</p>
</div>

<table>
<tr>
<td class="label">Nama Ibu</td>
<td class="pemisah">:</td>
<td class="data"><?= htmlspecialchars($nama_ibu) ?></td>
</tr>
<tr>
<td class="label">Nama Suami</td>
<td class="pemisah">:</td>
<td class="data"><?= htmlspecialchars($nama_suami) ?></td>
</tr>
<tr>
<td class="label">Umur Ibu</td>
<td class="pemisah">:</td>
<td class="data"><?= $umur_ibu ?></td>
</tr>
<tr>
<td class="label">Alamat</td>
<td class="pemisah">:</td>
<td class="data"><?= htmlspecialchars($alamat_lengkap) ?></td>
</tr>
<tr>
<td class="label">Hari / Tgl Lahir Bayi</td>
<td class="pemisah">:</td>
<td class="data"><?= $tgl_lahir_bayi ?></td>
</tr>
<tr>
<td class="label">Pukul Lahir</td>
<td class="pemisah">:</td>
<td class="data"><?= date('H:i') ?> WIB</td>
</tr>
<tr>
<td class="label">Jenis Kelamin Bayi</td>
<td class="pemisah">:</td>
<td class="data"><strong><?= $jk_bayi ?></strong></td>
</tr>
<tr>
<td class="label">Berat Badan Bayi</td>
<td class="pemisah">:</td>
<td class="data"><?= htmlspecialchars($berat_bayi) ?> Kg</td>
</tr>
<tr>
<td class="label">Panjang Badan Bayi</td>
<td class="pemisah">:</td>
<td class="data">-</td>
</tr>
<tr>
<td class="label">Lingkar Kepala</td>
<td class="pemisah">:</td>
<td class="data">-</td>
</tr>
<tr>
<td class="label">Cara Persalinan</td>
<td class="pemisah">:</td>
<td class="data"><?= htmlspecialchars($d['cara_persalinan'] ?? '-') ?></td>
</tr>
<tr>
<td class="label">Kondisi Bayi</td>
<td class="pemisah">:</td>
<td class="data"><?= htmlspecialchars($d['kondisi_bayi'] ?? '-') ?></td>
</tr>
</table>

<div class="tanda-tangan">
<div class="tanda-box">
<div class="garis"></div>
<p>Tanda Tangan Ibu</p>
</div>
<div class="tanda-box">
<div class="garis"></div>
<p>Tanda Tangan Penolong</p>
</div>
</div>

</div>
</body>
</html>