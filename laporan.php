<?php
require 'config.php';
cek_login();
include 'sidebar.php';


// === AMBIL & AMANKAN INPUT FILTER ===
$jenis = !empty($_GET['jenis']) ? mysqli_real_escape_string($koneksi, trim($_GET['jenis'])) : '';
$tgl_awal = !empty($_GET['tgl_awal']) ? mysqli_real_escape_string($koneksi, trim($_GET['tgl_awal'])) : '';
$tgl_akhir = !empty($_GET['tgl_akhir']) ? mysqli_real_escape_string($koneksi, trim($_GET['tgl_akhir'])) : '';


// === SUSUN FILTER ===
$where = "WHERE 1=1";
if(!empty($jenis)) $where .= " AND jenis_periksa_baru = '$jenis'";
if(!empty($tgl_awal)) $where .= " AND DATE(tgl_daftar) >= '$tgl_awal'";
if(!empty($tgl_akhir)) $where .= " AND DATE(tgl_daftar) <= '$tgl_akhir'";


// === AMBIL DATA LAPORAN ===
$ambil = mysqli_query($koneksi, "
    SELECT pasien.*, kecamatan.nama_kecamatan 
    FROM pasien 
    JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id
$where 
    ORDER BY pasien.tgl_daftar DESC, pasien.id DESC
");


// === CEK APAKAH QUERY BERHASIL ===
if(!$ambil){
die("<div class='alert alert-danger'>Query Error: " . mysqli_error($koneksi) . "</div>");
}


// === PROSES EKSPOR EXCEL ===
if(isset($_GET['ekspor_excel'])){
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Data_Pasien.xls");
header("Cache-Control: no-cache, must-revalidate");
?>
<style>table,th,td{border:1px solid #333; padding:5px; font-family:Arial; font-size:11px;}</style>
<table>
<tr><th colspan="10">LAPORAN DATA PASIEN</th></tr>
<tr>
<th>No</th><th>No.RM</th><th>Nama Pasien</th><th>Nama Suami</th>
<th>Tgl Lahir</th><th>Umur</th><th>Jenis Kelamin</th>
<th>Kecamatan</th><th>Tgl Periksa</th><th>Keluhan</th>
</tr>
<?php
$no=1;
while($d=mysqli_fetch_assoc($ambil)){
$tgl_lahir = !empty($d['tgl_lahir']) ? date('d-m-Y', strtotime($d['tgl_lahir'])) : '-';
$tgl_periksa = !empty($d['tgl_daftar']) ? date('d-m-Y', strtotime($d['tgl_daftar'])) : '-';
$umur = !empty($d['umur']) ? $d['umur'].' Tahun' : '-';
$jk = $d['jenis_kelamin'] ?? '-';
?>
<tr>
<td><?=$no++?></td>
<td><?=$d['no_rm']?></td>
<td><?=htmlspecialchars($d['nama_lengkap'])?></td>
<td><?=htmlspecialchars($d['nama_suami'] ?? '-')?></td>
<td><?=$tgl_lahir?></td>
<td><?=$umur?></td>
<td><?=$jk?></td>
<td><?=htmlspecialchars($d['nama_kecamatan'])?></td>
<td><?=$tgl_periksa?></td>
<td><?=htmlspecialchars($d['keluhan'] ?? '-')?></td>
</tr>
<?php } ?>
</table>
<?php exit; }
?>


<style>
.table-responsive { overflow-x: auto; border: 1px solid #dee2e6; border-radius: 6px; }
table.table { width: 100%; min-width: 1000px; margin-bottom: 0; border-collapse: collapse; }
table.table th { 
    background: #2c3e50; 
    color: white; 
    font-size: 12px; 
    padding: 8px 5px; 
    text-align: center; 
    white-space: nowrap; 
}
table.table td { 
    font-size: 11px; 
    padding: 7px 5px; 
    vertical-align: middle; 
    border-bottom: 1px solid #e5e7eb; 
}
table.table tbody tr:nth-child(even) { background-color: #f8f9fa; }

/* ✅ Efek Hover Abu-abu */
table.table tbody tr:hover { 
    background-color: #ced4da !important; 
    cursor: pointer;
    transition: background-color 0.15s ease;
}

.txt-center { text-align: center; }
.txt-left { text-align: left; }

/* ✅ Warna TEKS Kecamatan — Latar Tetap Putih */
td.kecamatan-sumowono { color: #dc3545; font-weight: 600; background-color: transparent; }
td.kecamatan-bandungan { color: #198754; font-weight: 600; background-color: transparent; }
td.kecamatan-ambarawa  { color: #ffc107; font-weight: 600; background-color: transparent; }
</style>


<div class="card mb-3">
<div class="card-header d-flex justify-content-between align-items-center">
<h5 class="mb-0">📋 Laporan Data Pasien</h5>
<div class="d-flex gap-2">
<button onclick="window.print()" class="btn btn-danger btn-sm">📄 PDF</button>
<a href="?jenis=<?=urlencode($jenis)?>&tgl_awal=<?=urlencode($tgl_awal)?>&tgl_akhir=<?=urlencode($tgl_akhir)?>&ekspor_excel=1" class="btn btn-success btn-sm">📊 Excel</a>
</div>
</div>
<div class="card-body">
<form method="GET" class="row g-3 align-items-end">
<div class="col-md-3">
<label class="form-label fw-semibold small mb-1">Jenis Periksa</label>
<select name="jenis" class="form-select form-select-sm">
<option value="">Semua</option>
<option value="Ibu Hamil" <?=($jenis=='Ibu Hamil')?'selected':''?>>Ibu Hamil</option>
<option value="Anak" <?=($jenis=='Anak')?'selected':''?>>Anak</option>
</select>
</div>
<div class="col-md-3">
<label class="form-label fw-semibold small mb-1">Tanggal Awal</label>
<input type="date" name="tgl_awal" value="<?=$tgl_awal?>" class="form-control form-control-sm">
</div>
<div class="col-md-3">
<label class="form-label fw-semibold small mb-1">Tanggal Akhir</label>
<input type="date" name="tgl_akhir" value="<?=$tgl_akhir?>" class="form-control form-control-sm">
</div>
<div class="col-md-3">
<button type="submit" class="btn btn-primary btn-sm w-100">Tampilkan</button>
</div>
</form>
</div>
</div>


<!-- HASIL LAPORAN — TABEL FLEKSIBEL -->
<div class="card">
<div class="card-header py-2">Hasil Laporan</div>
<div class="card-body p-0">
<div class="table-responsive">
<table class="table table-bordered table-sm mb-0">
<thead>
<tr>
<th>No</th>
<th>No.RM</th>
<th>Nama Pasien</th>
<th>Nama Suami / Ortu</th>
<th>Tgl Lahir</th>
<th>Umur</th>
<th>JK</th>
<th>Kecamatan</th>
<th>Tgl Periksa</th>
<th>Keluhan</th>
</tr>
</thead>
<tbody>
<?php
$no = 1;
while($data = mysqli_fetch_assoc($ambil)){
$tgl_lahir = !empty($data['tgl_lahir']) ? date('d-m-Y', strtotime($data['tgl_lahir'])) : '-';
$tgl_periksa = !empty($data['tgl_daftar']) ? date('d-m-Y', strtotime($data['tgl_daftar'])) : '-';
$umur = !empty($data['umur']) ? $data['umur'].' Thn' : '-';
$jk = $data['jenis_kelamin'] ?? '-';

// === Tentukan kelas warna teks kecamatan ===
$kec = trim($data['nama_kecamatan'] ?? '');
$kelas_warna = '';
if($kec === 'Sumowono') $kelas_warna = 'kecamatan-sumowono';
elseif($kec === 'Bandungan') $kelas_warna = 'kecamatan-bandungan';
elseif($kec === 'Ambarawa') $kelas_warna = 'kecamatan-ambarawa';
?>
<tr>
<td class="text-center" style="width:4%; font-size:10px; padding:4px 2px;"><?=$no++?></td>
<td class="text-center" style="width:7%; font-size:10px; padding:4px 2px; font-weight:600;"><?=$data['no_rm']?></td>
<td style="width:14%; font-size:10px; padding:4px 4px;"><?=htmlspecialchars($data['nama_lengkap'])?></td>
<td style="width:12%; font-size:10px; padding:4px 4px;"><?=htmlspecialchars($data['nama_suami'] ?? '-')?></td>
<td class="text-center" style="width:8%; font-size:10px; padding:4px 2px;"><?=$tgl_lahir?></td>
<td class="text-center" style="width:5%; font-size:10px; padding:4px 2px;"><?=$umur?></td>
<td class="text-center" style="width:5%; font-size:10px; padding:4px 2px;"><?=$jk?></td>
<td class="<?=$kelas_warna?>" style="width:12%; font-size:10px; padding:4px 4px;"><?=htmlspecialchars($kec)?></td>
<td class="text-center" style="width:8%; font-size:10px; padding:4px 2px;"><?=$tgl_periksa?></td>
<td style="width:23%; font-size:10px; padding:4px 4px;"><?=htmlspecialchars($data['keluhan'] ?? '-')?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</div>
</div>


<?php if($no === 1): ?>
<div class="alert alert-info text-center py-2 mt-3 small">
    Tidak ada data sesuai filter yang dipilih
</div>
<?php endif; ?>


<style media="print">
form, .card-header .btn { display: none !important; }
.card { box-shadow: none !important; border: none !important; }
.table th { background-color: #2c3e50 !important; color: white !important; -webkit-print-color-adjust: exact; }
@page { size: A4 landscape; margin: 10mm; }
</style>


</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>