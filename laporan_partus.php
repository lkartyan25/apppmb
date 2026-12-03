<?php
require 'config.php';
cek_login();
include 'sidebar.php';
include 'header_tanpacari.php';

// === FILTER TANGGAL ===
$tgl_awal = $_GET['tgl_awal'] ?? date('Y-m-01');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-t');
$tgl_awal_aman = mysqli_real_escape_string($koneksi, $tgl_awal);
$tgl_akhir_aman = mysqli_real_escape_string($koneksi, $tgl_akhir);

// === ✅ AMBIL DATA: GABUNGKAN TABEL partus + pasien ===
$sql = "SELECT 
    partus.id AS id_partus,
    partus.tgl_persalinan,
    partus.cara_persalinan,
    partus.kondisi_ibu,
    partus.kondisi_bayi,
    partus.berat_bayi,
    partus.jk_bayi,
    partus.catatan,
    pasien.id AS id_pasien,
    pasien.no_rm,
    pasien.nama_lengkap,
    pasien.nama_suami,
    pasien.tgl_lahir,
    pasien.alamat,
    pasien.id_kecamatan,
    pasien.tekanan_darah
FROM partus
LEFT JOIN pasien ON partus.id_pasien = pasien.id
WHERE DATE(partus.tgl_persalinan) BETWEEN '$tgl_awal_aman' AND '$tgl_akhir_aman'
ORDER BY partus.tgl_persalinan DESC, partus.id DESC";

$data = mysqli_query($koneksi, $sql);
$jumlah = mysqli_num_rows($data);
?>

<div class="card mb-3">
<div class="card-header bg-primary text-white">
<h5 class="mb-0">📊 Laporan Data Persalinan (Partus)</h5>
</div>
<div class="card-body">
<form method="GET" class="row g-3 align-items-end">
<div class="col-md-4">
<label class="form-label fw-semibold">Tanggal Awal</label>
<input type="date" name="tgl_awal" value="<?= $tgl_awal ?>" class="form-control">
</div>
<div class="col-md-4">
<label class="form-label fw-semibold">Tanggal Akhir</label>
<input type="date" name="tgl_akhir" value="<?= $tgl_akhir ?>" class="form-control">
</div>
<div class="col-md-4">
<button type="submit" class="btn btn-primary w-100">🔍 Tampilkan</button>
</div>
</form>
</div>
</div>

<div class="card">
<div class="card-body">
<div class="table-responsive">
<table class="table table-bordered table-sm table-striped table-hover mb-0">
<thead class="table-dark">
<tr>
<th>No</th>
<th>No RM</th>
<th>Nama Ibu</th>
<th>Umur</th>
<th>Tgl Lahir</th>
<th>Alamat</th>
<th>Kecamatan</th>
<th>Tekanan Darah</th>
<th>Cara Persalinan</th>
<th>Berat Bayi</th>
<th>JK Bayi</th>
<th>Tgl Bersalin</th>
<th style="width:90px;">Aksi</th>
</tr>
</thead>
<tbody>
<?php 
if ($jumlah == 0) {
    echo '<tr><td colspan="13" class="text-center text-muted py-4">⚠️ Tidak ada data persalinan pada periode ini</td></tr>';
} else {
    $no = 1;
    while ($d = mysqli_fetch_assoc($data)) {
        // === HITUNG UMUR ===
        $umur = '-';
        if (!empty($d['tgl_lahir'])) {
            $lahir = strtotime($d['tgl_lahir']);
            $umur = (date('Y') - date('Y', $lahir)) . ' Thn';
        }

        // === TERJEMAHKAN KODE KECAMATAN ===
        $kec = $d['id_kecamatan'] ?? '';
        $nama_kec = '-';
        if ($kec == '1' || $kec == 1) $nama_kec = 'Bandungan';
        elseif ($kec == '2' || $kec == 2) $nama_kec = 'Sumowono';
        elseif ($kec == '3' || $kec == 3) $nama_kec = 'Ambarawa';

        // === TERJEMAHKAN JENIS KELAMIN BAYI ===
        $jk_bayi = trim($d['jk_bayi'] ?? '');
        if ($jk_bayi == 'L' || $jk_bayi == 'Laki-laki') $jk_bayi = 'Laki-laki';
        elseif ($jk_bayi == 'P' || $jk_bayi == 'Perempuan') $jk_bayi = 'Perempuan';
        elseif ($jk_bayi === '') $jk_bayi = '-';

        // === TANGGAL BERSALIN DARI TABEL partus ===
        $tgl_bersalin = !empty($d['tgl_persalinan']) ? date('d/m/Y', strtotime($d['tgl_persalinan'])) : '-';
?>
<tr>
<td class="text-center"><?= $no++ ?></td>
<td class="text-center"><?= $d['no_rm'] ?? '-' ?></td>
<td><?= $d['nama_lengkap'] ?? '-' ?></td>
<td class="text-center"><?= $umur ?></td>
<td class="text-center"><?= !empty($d['tgl_lahir']) ? date('d/m/Y', strtotime($d['tgl_lahir'])) : '-' ?></td>
<td><?= $d['alamat'] ?? '-' ?></td>
<td class="text-center fw-medium"><?= $nama_kec ?></td>
<td class="text-center"><?= $d['tekanan_darah'] ?? '-' ?></td>
<td class="text-center"><?= $d['cara_persalinan'] ?? '-' ?></td>
<td class="text-center"><?= $d['berat_bayi'] ?? '-' ?></td>
<td class="text-center fw-medium"><?= $jk_bayi ?></td>
<td class="text-center"><?= $tgl_bersalin ?></td>
<td class="text-center">
<a href="surat_keterangan_hamil.php?id=<?= $d['id_partus'] ?>" target="_blank" class="btn btn-sm btn-success">🖨️ Cetak</a>
</td>
</tr>
<?php 
    }
}
?>
</tbody>
</table>
</div>
</div>
</div>

<style>
.table { font-size: 0.82rem; }
.table th, .table td { padding: 0.4rem 0.35rem; vertical-align: middle; white-space: nowrap; }
</style>
</body>
</html>