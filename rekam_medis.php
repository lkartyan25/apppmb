<?php
date_default_timezone_set('Asia/Jakarta');
require 'config.php';
cek_login();
include 'sidebar.php';
include 'header_tanpacari.php';

// === AMBIL ID PASIEN ===
$id_pasien = $_GET['id'] ?? 0;
if (!$id_pasien) {
    echo "<script>alert('⚠️ Pasien tidak ditemukan!'); history.back();</script>";
    exit;
}
$id_aman = mysqli_real_escape_string($koneksi, $id_pasien);

// === AMBIL DATA UTAMA PASIEN ===
$pasien = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT pasien.*, kecamatan.nama_kecamatan 
    FROM pasien 
    LEFT JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id 
    WHERE pasien.id = '$id_aman'
"));
if (!$pasien) {
    echo "<script>alert('⚠️ Data pasien tidak ditemukan!'); history.back();</script>";
    exit;
}

// === FUNGSI HITUNG UMUR ===
function hitung_umur($tgl_lahir){
    if(empty($tgl_lahir) || $tgl_lahir == '0000-00-00') return '-';
    $lahir = new DateTime($tgl_lahir);
    $sekarang = new DateTime();
    $diff = $sekarang->diff($lahir);
    return $diff->y . ' Thn ' . $diff->m . ' Bln';
}
$umur = hitung_umur($pasien['tgl_lahir'] ?? '');

// === AMBIL SEMUA RIWAYAT ===
$riwayat = [];

// 1. Dari tabel pemeriksaan
$q_pemeriksaan = mysqli_query($koneksi, "
    SELECT 
        id,
        tgl_periksa AS tanggal,
        jenis_periksa AS jenis,
        keluhan,
        diagnosa,
        obat,
        biaya_periksa AS biaya
    FROM pemeriksaan 
    WHERE id_pasien = '$id_aman'
    ORDER BY tgl_periksa DESC, id DESC
");
while ($r = mysqli_fetch_assoc($q_pemeriksaan)) $riwayat[] = $r;

// 2. Dari tabel ANC — DIPERBAIKI: biaya_periksa AS biaya
$q_anc = mysqli_query($koneksi, "
    SELECT 
        id,
        tgl_periksa AS tanggal,
        'ANC' AS jenis,
        keluhan,
        saran,
        CONCAT(
            'TB: ', IFNULL(tb, '-'), ' cm | ',
            'BB: ', IFNULL(berat_badan, '-'), ' kg | ',
            'Tekanan: ', IFNULL(tekanan_darah, '-'), ' mmHg | ',
            'HB: ', IFNULL(hb, '-'), ' g/dL<br>',
            'HPHT: ', IFNULL(hpht, '-'), ' | ',
            'HPL: ', IFNULL(hpl, '-'), ' | ',
            'TFU: ', IFNULL(tfu, '-'), ' cm | ',
            'G: ', IFNULL(gpa, '-')
        ) AS pemeriksaan,
        biaya_periksa AS biaya
    FROM anc 
    WHERE id_pasien = '$id_aman'
    ORDER BY tgl_periksa DESC, id DESC
");
while ($r = mysqli_fetch_assoc($q_anc)) $riwayat[] = $r;

// 3. Dari tabel Partus
$q_partus = mysqli_query($koneksi, "
    SELECT 
        id,
        tgl_persalinan AS tanggal,
        'Partus' AS jenis,
        CONCAT('Cara: ', cara_persalinan, '<br>Ibu: ', kondisi_ibu) AS keluhan,
        CONCAT(
            'Bayi: ', kondisi_bayi, '<br>',
            'Berat: ', IFNULL(berat_bayi, '-'), ' kg | ',
            'JK: ', IFNULL(jk_bayi, '-')
        ) AS saran,
        IFNULL(catatan, '-') AS pemeriksaan,
        '-' AS biaya
    FROM partus 
    WHERE id_pasien = '$id_aman'
    ORDER BY tgl_persalinan DESC, id DESC
");
while ($r = mysqli_fetch_assoc($q_partus)) $riwayat[] = $r;

// Urutkan berdasarkan tanggal terbaru
usort($riwayat, function($a, $b){
    return strtotime($b['tanggal']) - strtotime($a['tanggal']);
});
?>
<style>
* { box-sizing: border-box; }
body { font-size: 0.9rem; }
.card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(79, 70, 229, 0.1);
    overflow: hidden;
    margin-bottom: 1.5rem;
}
.card-header {
    background: linear-gradient(90deg, #1e1b4b 0%, #312e81 40%, #4f46e5 100%) !important;
    color: #fff !important;
    padding: 14px 22px !important;
    font-weight: 600;
    font-size: 1.1rem;
    border: none;
}
.card-body {
    background: linear-gradient(180deg, #f5f7ff 0%, #ffffff 100%);
    padding: 22px !important;
}
.info-table {
    width: 100%;
    max-width: 750px;
    margin-bottom: 15px;
}
.info-table td {
    padding: 8px 12px;
    vertical-align: top;
    border-bottom: 1px solid #e5e7eb;
}
.info-table td:first-child {
    width: 140px;
    font-weight: 600;
    color: #374151;
}
.info-table td:nth-child(2):before { 
    content: ':'; 
    margin-right: 10px; 
    color: #6b7280; 
}
.table-responsive {
    overflow-x: auto;
    border-radius: 8px;
}
table.riwayat {
    width: 100%;
    min-width: 900px;
    border-collapse: collapse;
    font-size: 0.85rem;
}
table.riwayat th {
    background: linear-gradient(90deg, #1e1b4b 0%, #0c0c14 100%) !important;
    color: #fff !important;
    padding: 12px 8px;
    text-align: center;
    font-weight: 600;
    border: none;
    white-space: nowrap;
}
table.riwayat td {
    padding: 12px 10px;
    border-bottom: 1px solid #e5e7eb;
    vertical-align: top;
    line-height: 1.6;
}
table.riwayat tr:nth-child(even) {
    background: #eff1ff;
}
table.riwayat tr:hover {
    background: #eef2ff;
}
.jenis-badge {
    display: inline-block;
    padding: 5px 14px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}
.jenis-umum { background: #e0e7ff; color: #3730a3; }
.jenis-anc { background: #dbeafe; color: #1e40af; }
.jenis-partus { background: #fee2e2; color: #dc2626; }
.jenis-imun { background: #fef9c3; color: #a16207; }
.biaya {
    font-weight: 700;
    color: #059669;
    white-space: nowrap;
}
.btn-kembali {
    background: linear-gradient(90deg, #6b7280 0%, #4b5563 100%);
    color: #fff;
    border: none;
    padding: 10px 18px;
    border-radius: 8px;
    font-weight: 500;
    text-decoration: none;
    display: inline-block;
    margin-bottom: 18px;
}
.btn-kembali:hover {
    color: #fff;
    opacity: 0.9;
}
@media print {
    .btn-kembali, .sidebar { display: none !important; }
    .card { box-shadow: none !important; border: 1px solid #ccc; }
    .card-header { background: #312e81 !important; }
}
</style>

<a href="index.php" class="btn-kembali">← Kembali ke Daftar Pasien</a>

<!-- === IDENTITAS PASIEN === -->
<div class="card">
<div class="card-header">📋 IDENTITAS PASIEN</div>
<div class="card-body">
<table class="info-table">
<tr>
<td>No. Rekam Medis</td>
<td><strong><?= htmlspecialchars($pasien['no_rm'] ?? '-') ?></strong></td>
</tr>
<tr>
<td>Nama Pasien</td>
<td><strong class="text-dark fs-6"><?= htmlspecialchars($pasien['nama_lengkap'] ?? '-') ?></strong></td>
</tr>
<tr>
<td>Nama Suami/Ortu</td>
<td><?= htmlspecialchars($pasien['nama_suami'] ?? '-') ?></td>
</tr>
<tr>
<td>NIK / KTP</td>
<td><?= htmlspecialchars($pasien['no_ktp'] ?? '-') ?></td>
</tr>
<tr>
<td>Tanggal Lahir</td>
<td><?= !empty($pasien['tgl_lahir']) ? date('d-m-Y', strtotime($pasien['tgl_lahir'])) : '-' ?></td>
</tr>
<tr>
<td>Umur Sekarang</td>
<td><strong><?= $umur ?></strong></td>
</tr>
<tr>
<td>Alamat Lengkap</td>
<td><?= htmlspecialchars(trim(($pasien['alamat'] ?? '') . ($pasien['nama_kecamatan'] ? ", Kec. " . $pasien['nama_kecamatan'] : '')) ?: '-') ?></td>
</tr>
<tr>
<td>Tanggal Daftar</td>
<td><?= !empty($pasien['tgl_daftar']) ? date('d-m-Y', strtotime($pasien['tgl_daftar'])) : '-' ?></td>
</tr>
</table>
</div>
</div>

<!-- === RIWAYAT PEMERIKSAAN === -->
<div class="card">
<div class="card-header">📑 RIWAYAT PEMERIKSAAN</div>
<div class="card-body table-responsive">
<table class="riwayat">
<thead>
<tr>
<th width="5%">No</th>
<th width="12%">Tgl Periksa</th>
<th width="10%">Jenis</th>
<th width="18%">Kondisi</th>
<th width="22%">Saran</th>
<th width="28%">Data Pemeriksaan</th>
<th width="10%">Biaya</th>
</tr>
</thead>
<tbody>
<?php 
$no = 1;
if (count($riwayat) > 0):
foreach ($riwayat as $r):
    $tgl = !empty($r['tanggal']) ? date('d-m-Y', strtotime($r['tanggal'])) : '-';
    $jenis = trim($r['jenis'] ?? 'Umum');
    $kelas_badge = 'jenis-umum';
    if ($jenis === 'ANC') $kelas_badge = 'jenis-anc';
    elseif ($jenis === 'Partus') $kelas_badge = 'jenis-partus';
    elseif ($jenis === 'Imunisasi') $kelas_badge = 'jenis-imun';
    
    $biaya = ($r['biaya'] === '-' || $r['biaya'] === null || $r['biaya'] === '' || $r['biaya'] == 0) 
                ? '-' 
                : 'Rp ' . number_format($r['biaya'], 0, ',', '.');
?>
<tr>
<td class="text-center"><?= $no++ ?></td>
<td class="text-center fw-medium"><?= $tgl ?></td>
<td class="text-center">
    <span class="jenis-badge <?= $kelas_badge ?>">
        <?= htmlspecialchars($jenis) ?>
    </span>
</td>
<td><?= htmlspecialchars($r['keluhan'] ?? '-') ?></td>
<td><?= htmlspecialchars($r['saran'] ?? $r['diagnosa'] ?? '-') ?></td>
<td><?= $r['pemeriksaan'] ?? htmlspecialchars($r['obat'] ?? '-') ?></td>
<td class="biaya text-center"><?= $biaya ?></td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr>
<td colspan="7" class="text-center py-5 text-muted">
    📭 Belum ada riwayat pemeriksaan untuk pasien ini
</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>
</div>
</html>