<?php
require 'config.php';
cek_login();

// === AMBIL ID DATA PERSALINAN DARI LINK ===
$id = $_GET['id'] ?? 0;
if(!$id){
    echo "<script>alert('⚠️ Data tidak ditemukan!');history.back();</script>";
    exit;
}

// === AMBIL DATA: partus + pasien + kecamatan ===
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

// === HITUNG UMUR ===
$umur = '-';
if (!empty($d['tgl_lahir'])) {
    $lahir = strtotime($d['tgl_lahir']);
    $umur = (date('Y') - date('Y', $lahir)) . ' Tahun';
}

// === NAMA KECAMATAN ===
$kec = $d['id_kecamatan'] ?? '';
$nama_kec = '-';
if ($kec == '1' || $kec == 1) $nama_kec = 'Bandungan';
elseif ($kec == '2' || $kec == 2) $nama_kec = 'Sumowono';
elseif ($kec == '3' || $kec == 3) $nama_kec = 'Ambarawa';

// === JENIS KELAMIN BAYI ===
$jk_bayi = trim($d['jk_bayi'] ?? '');
if ($jk_bayi == 'L' || $jk_bayi == 'Laki-laki') $jk_bayi = 'Laki-laki';
elseif ($jk_bayi == 'P' || $jk_bayi == 'Perempuan') $jk_bayi = 'Perempuan';
elseif ($jk_bayi === '') $jk_bayi = '-';

// === TANGGAL ===
$tgl_lahir = !empty($d['tgl_lahir']) ? date('d/m/Y', strtotime($d['tgl_lahir'])) : '-';
$tgl_bersalin = !empty($d['tgl_persalinan']) ? date('d/m/Y', strtotime($d['tgl_persalinan'])) : '-';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Persalinan - <?= htmlspecialchars($d['nama_lengkap'] ?? '-') ?></title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'Arial', sans-serif; font-size: 14px; line-height: 1.6; padding: 30px; background: #fff; }
.container { max-width: 700px; margin: 0 auto; }
.header { text-align: center; margin-bottom: 25px; border-bottom: 2px solid #333; padding-bottom: 15px; }
.header h2 { font-size: 20px; text-transform: uppercase; }
.header p { font-size: 13px; color: #555; }
.table-data { width: 100%; border-collapse: collapse; margin-top: 15px; }
.table-data td { padding: 8px 5px; vertical-align: top; border: none; }
.table-data td:first-child { width: 160px; font-weight: bold; }
.table-data td:nth-child(2) { width: 10px; text-align: center; }
.table-data td:nth-child(3) { text-align: left; }
.tanda-tangan { margin-top: 60px; text-align: right; padding-right: 50px; }
.btn-cetak { text-align: center; margin-bottom: 20px; }
button { padding: 10px 25px; font-size: 14px; cursor: pointer; background: #28a745; color: #fff; border: none; border-radius: 4px; }
button:hover { background: #218838; }
@media print {
    .btn-cetak { display: none; }
    body { padding: 10px; }
}
</style>
</head>
<body>

<div class="btn-cetak">
<button onclick="window.print()">🖨️ CETAK / SIMPAN PDF</button>
</div>

<div class="container">
<div class="header">
<h2>DATA PERSALINAN PASIEN</h2>
<p>PMB SITI SHOFIAH</p>
</div>

<table class="table-data">
<tr>
<td>No. Rekam Medis</td>
<td>:</td>
<td><?= htmlspecialchars($d['no_rm'] ?? '-') ?></td>
</tr>
<tr>
<td>Nama Ibu</td>
<td>:</td>
<td><?= htmlspecialchars($d['nama_lengkap'] ?? '-') ?></td>
</tr>
<tr>
<td>Nama Suami</td>
<td>:</td>
<td><?= htmlspecialchars($d['nama_suami'] ?? '-') ?></td>
</tr>
<tr>
<td>Umur</td>
<td>:</td>
<td><?= $umur ?></td>
</tr>
<tr>
<td>Tanggal Lahir Ibu</td>
<td>:</td>
<td><?= $tgl_lahir ?></td>
</tr>
<tr>
<td>Alamat</td>
<td>:</td>
<td><?= htmlspecialchars(trim(($d['alamat'] ?? '') . ($nama_kec != '-' ? ", Kec. $nama_kec" : ''))) ?: '-' ?></td>
</tr>
<tr>
<td>Tekanan Darah</td>
<td>:</td>
<td><?= htmlspecialchars($d['tekanan_darah'] ?? '-') ?></td>
</tr>
<tr>
<td>Tanggal Bersalin</td>
<td>:</td>
<td><?= $tgl_bersalin ?></td>
</tr>
<tr>
<td>Cara Persalinan</td>
<td>:</td>
<td><?= htmlspecialchars($d['cara_persalinan'] ?? '-') ?></td>
</tr>
<tr>
<td>Kondisi Ibu Pasca Lahir</td>
<td>:</td>
<td><?= htmlspecialchars($d['kondisi_ibu'] ?? '-') ?></td>
</tr>
<tr>
<td>Berat Bayi</td>
<td>:</td>
<td><?= htmlspecialchars($d['berat_bayi'] ?? '-') ?> kg</td>
</tr>
<tr>
<td>Jenis Kelamin Bayi</td>
<td>:</td>
<td><?= $jk_bayi ?></td>
</tr>
<tr>
<td>Kondisi Bayi</td>
<td>:</td>
<td><?= htmlspecialchars($d['kondisi_bayi'] ?? '-') ?></td>
</tr>
<tr>
<td>Catatan / Penanganan</td>
<td>:</td>
<td><?= htmlspecialchars($d['catatan'] ?? '-') ?></td>
</tr>
</table>

<div class="tanda-tangan">
<p>..............., <?= date('d-m-Y') ?></p>
<br><br><br>
<p>( _________________________ )</p>
<p>Penanggung Jawab</p>
</div>

</div>
</body>
</html>