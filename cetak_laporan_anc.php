<?php
require 'config.php';
cek_login();
date_default_timezone_set('Asia/Jakarta');

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi,"
    SELECT 
        pasien.id AS id_pasien,
        pasien.no_rm, 
        pasien.no_ktp,
        pasien.nama_lengkap, 
        pasien.nama_suami, 
        pasien.tgl_lahir, 
        TIMESTAMPDIFF(YEAR,pasien.tgl_lahir,CURDATE()) AS umur, 
        pasien.alamat, 
        kecamatan.nama_kecamatan,
        anc.tgl_periksa, 
        anc.usia_kehamilan, 
        anc.tekanan_darah, 
        anc.berat_badan, 
        anc.tb, 
        anc.hpht,
        anc.hpl,
        anc.lila, 
        anc.djj, 
        anc.tinggi_pundus AS tfu,  -- ✅ DISESUAIKAN
        anc.gpa, 
        anc.hb, 
        anc.tinggi_pundus, 
        anc.letak_janin, 
        anc.keluhan, 
        anc.saran
    FROM anc
    JOIN pasien ON anc.id_pasien=pasien.id
    JOIN kecamatan ON pasien.id_kecamatan=kecamatan.id
    WHERE anc.id='$id'
"));

// === AMBIL SEMUA RIWAYAT PERIKSAAN PASIEN INI UNTUK GRAFIK ===
$id_pasien = $data['id_pasien'] ?? 0;
$riwayat = mysqli_query($koneksi, "
    SELECT usia_kehamilan, berat_badan, tinggi_pundus, tgl_periksa 
    FROM anc 
    WHERE id_pasien='$id_pasien' 
    AND usia_kehamilan IS NOT NULL AND usia_kehamilan != ''
    ORDER BY usia_kehamilan ASC
");

$label_uk = [];
$data_bb = [];
$data_tfu = [];
while($rw = mysqli_fetch_assoc($riwayat)){
    $uk = intval($rw['usia_kehamilan']);
    if($uk > 0){
        $label_uk[] = $uk . ' Mg';
        $data_bb[] = floatval($rw['berat_badan'] ?? 0);
        $data_tfu[] = floatval($rw['tinggi_pundus'] ?? 0); // ✅ Pakai nama kolom yang benar
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Pemeriksaan ANC</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>
<style>
body {padding:40px; font-family:Arial, sans-serif;}
.judul {text-align:center; margin-bottom:30px;}
.judul h4 {margin:0; font-weight:bold;}
.table {width:100%; border-collapse:collapse; margin-bottom:15px;}
.table th, .table td {border:1px solid #333; padding:8px 10px;}
.table th {background:#f2f2f2; text-align:left;}
.table td {vertical-align:middle;}
.grafik-container {margin-top:30px; padding:15px; border:1px solid #ddd; border-radius:8px; background:#fafafa;}
.grafik-container h5 {text-align:center; margin-bottom:15px; font-weight:bold;}
.chart-wrap {position:relative; height:300px; width:100%;}
@media print {
.btn {display:none !important;}
body {padding:10px;}
.grafik-container {border:1px solid #999; background:#fff;}
.no-print {display:none !important;}
}
</style>
</head>
<body>
<div class="judul">
<h4>PMB SITI SHOFIAH</h4>
<h4>LAPORAN HASIL PEMERIKSAAN ANC</h4>
<p>No. Rekam Medis: <?=$data['no_rm']?> | <strong>NIK: </strong><?=!empty($data['no_ktp']) ? $data['no_ktp'] : '-'?> | Tanggal Periksa: <?=date('d-m-Y', strtotime($data['tgl_periksa']))?></p>
</div>

<h5>Data Identitas Pasien :</h5>
<table class="table">
<tr>
<th width="20%">Nama Lengkap</th>
<td width="30%"><?=$data['nama_lengkap']?> Ny.</td>
<th width="20%">Nama Suami</th>
<td width="30%"><?=$data['nama_suami']?> Tn.</td>
</tr>
<tr>
<th>NIK</th>
<td><?=!empty($data['no_ktp']) ? $data['no_ktp'] : '-'?></td>
<th>Tanggal Lahir</th>
<td><?=date('d-m-Y', strtotime($data['tgl_lahir']))?></td>
</tr>
<tr>
<th>Umur</th>
<td><?=$data['umur']?> Tahun</td>
<th>Alamat</th>
<td colspan="2"><?=$data['alamat']?>, Kec. <?=$data['nama_kecamatan']?></td>
</tr>
<?php if(!empty($data['hpht'])): ?>
<tr>
<th>HPHT</th>
<td><?=date('d-m-Y', strtotime($data['hpht']))?></td>
<th>HPL</th>
<td><?=!empty($data['hpl']) ? date('d-m-Y', strtotime($data['hpl'])) : '-'?></td>
</tr>
<?php endif; ?>
</table>

<h5>Hasil Pemeriksaan :</h5>
<table class="table">
<tr>
<th>Usia Kehamilan</th>
<td><?=$data['usia_kehamilan']?></td>
<th>Tekanan Darah</th>
<td><?=$data['tekanan_darah']?></td>
<th>Berat Badan</th>
<td><?=$data['berat_badan']?> kg</td>
</tr>
<tr>
<th>Tinggi Badan</th>
<td><?=$data['tb']?> cm</td>
<th>LILA</th>
<td><?=$data['lila']?> cm</td>
<th>DJJ</th>
<td><?=$data['djj']?> kali/menit</td>
</tr>
<tr>
<th>TFU / Tinggi Fundus</th>
<td><?=$data['tfu'] ?? '-'?> cm</td>
<th>G.P.A</th>
<td><?=$data['gpa']?></td>
<th>Hb</th>
<td><?=$data['hb']?> g/dL</td>
</tr>
<tr>
<th>Letak Janin</th>
<td colspan="5"><?=$data['letak_janin'] ?? '-'?></td>
</tr>
<tr>
<th>Keluhan / Kondisi</th>
<td colspan="5"><?=$data['keluhan'] ?? '-'?></td>
</tr>
<tr>
<th>Saran</th>
<td colspan="5"><?=$data['saran'] ?? '-'?></td>
</tr>
</table>

<!-- ✅ GRAFIK PERKEMBANGAN KEHAMILAN -->
<?php if(!empty($label_uk)): ?>
<div class="grafik-container">
<h5>📊 GRAFIK PERKEMBANGAN KEHAMILAN</h5>
<div class="chart-wrap">
<canvas id="grafikPerkembangan"></canvas>
</div>
</div>
<?php endif; ?>

<div class="mt-5 text-end">
<p>Dicetak pada: <span id="waktu-cetak"><?=date('d-m-Y H:i')?></span> WIB</p>
<button onclick="window.print()" class="btn btn-primary mt-2 no-print">🖨️ Klik untuk Cetak</button>
<br><br>
<a href="data_anc.php" class="btn btn-secondary no-print">Tutup Halaman</a>
</div>

<script>
const labelUK = <?=json_encode($label_uk)?>;
const dataBB = <?=json_encode($data_bb)?>;
const dataTFU = <?=json_encode($data_tfu)?>;

if(document.getElementById('grafikPerkembangan') && labelUK.length > 0){
new Chart(document.getElementById('grafikPerkembangan'), {
type: 'line',
data: {
labels: labelUK,
datasets: [
    {
        label: 'Berat Badan (kg)',
        data: dataBB,
        borderColor: '#0d6efd',
        backgroundColor: 'rgba(13,110,253,0.1)',
        fill: true,
        tension: 0.3,
        yAxisID: 'y'
    },
    {
        label: 'Tinggi Fundus / TFU (cm)',
        data: dataTFU,
        borderColor: '#198754',
        backgroundColor: 'rgba(25,135,84,0.1)',
        fill: true,
        tension: 0.3,
        yAxisID: 'y1'
    }
]
},
options: {
responsive: true,
maintainAspectRatio: false,
interaction: { mode: 'index' },
scales: {
    y: {
        type: 'linear',
        display: true,
        position: 'left',
        title: { display: true, text: 'Berat Badan (kg)', color: '#0d6efd' }
    },
    y1: {
        type: 'linear',
        display: true,
        position: 'right',
        title: { display: true, text: 'TFU / Tinggi Fundus (cm)', color: '#198754' },
        grid: { drawOnChartArea: false }
    },
    x: { title: { display: true, text: 'Usia Kehamilan' } }
},
plugins: {
    legend: { position: 'top' },
    title: { display: true, text: 'Perkembangan Berat Badan & Tinggi Fundus' }
}
}
});
}

document.querySelector('.btn-primary').addEventListener('click', function(){
const sekarang = new Date();
const tgl = sekarang.getDate().toString().padStart(2,'0') + '-' + 
    (sekarang.getMonth()+1).toString().padStart(2,'0') + '-' + 
    sekarang.getFullYear() + ' ' + 
    sekarang.getHours().toString().padStart(2,'0') + ':' + 
    sekarang.getMinutes().toString().padStart(2,'0');
document.getElementById('waktu-cetak').innerText = tgl;
});
</script>
</body>
</html>