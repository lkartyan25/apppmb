<?php 
require 'config.php'; 
cek_login();
include 'sidebar.php';
include 'header_tanpacari.php';

// === CEK OTOMATIS APAKAH KOLOM HPL ADA ===
$cek_hpl = mysqli_query($koneksi, "SHOW COLUMNS FROM anc LIKE 'hpl'");
$ada_hpl = (mysqli_num_rows($cek_hpl) > 0);
$kolom_hpl = $ada_hpl ? "anc.hpl," : "'' AS hpl,";

// === CEK OTOMATIS NAMA KOLOM BIAYA ===
$cek_biaya = mysqli_query($koneksi, "SHOW COLUMNS FROM anc WHERE Field IN ('biaya_periksa','biaya')");
$nama_kolom_biaya = 'biaya_periksa';
if (mysqli_num_rows($cek_biaya) === 1) {
    $r = mysqli_fetch_assoc($cek_biaya);
    $nama_kolom_biaya = $r['Field'];
}

// === AMBIL DATA PEMERIKSAAN ANC ===
$data_anc = mysqli_query($koneksi, "
    SELECT 
        pasien.id AS id_pasien,
        pasien.no_rm,
        pasien.no_ktp,
        pasien.nama_lengkap AS nama_pasien,
        pasien.nama_suami,
        pasien.jenis_kelamin,
        pasien.tgl_lahir,
        TIMESTAMPDIFF(YEAR, pasien.tgl_lahir, CURDATE()) AS umur,
        pasien.alamat,
        kecamatan.nama_kecamatan,
        anc.id AS id_pemeriksaan,
        anc.tgl_periksa,
        anc.usia_kehamilan,
        anc.tekanan_darah,
        anc.berat_badan,
        anc.tb,
        anc.hpht,
        $kolom_hpl
        anc.lila,
        anc.djj,
        anc.tinggi_pundus AS tfu,
        anc.gpa,
        anc.hb,
        anc.letak_janin,
        anc.keluhan,
        anc.saran,
        anc.$nama_kolom_biaya AS biaya_periksa
    FROM anc
    JOIN pasien ON anc.id_pasien = pasien.id
    JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id
    ORDER BY anc.tgl_periksa DESC, anc.id DESC
");

function ubah_jk($nilai){
    $n = strtolower(trim((string)$nilai));
    if ($n === 'l' || $n === 'laki-laki' || $n === 'lk') return 'L';
    if ($n === 'p' || $n === 'perempuan' || $n === 'pr') return 'P';
    return '-';
}
?>
<div class="card">
<div class="card-header d-flex justify-content-between align-items-center">
    <span>🤰 Daftar Riwayat Pemeriksaan ANC</span>
    <a href="export_excel_anc.php" class="btn btn-success btn-sm">📁 Ekspor ke Excel</a>
</div>
<div class="card-body">
<div class="table-responsive">
<table class="table table-bordered table-sm table-striped table-hover">
<thead class="table-dark">
<tr>
    <th>No</th>
    <th>No RM</th>
    <th class="nik-lebar">NIK</th>
    <th class="nama-lebar">Nama Pasien</th>
    <th class="nama-lebar">Nama Suami</th>
    <th>JK</th>
    <th>Tgl Lahir</th>
    <th>Umur</th>
    <th>Tgl Periksa</th>
    <th>UK</th>
    <th>TD</th>
    <th>BB</th>
    <th>TB</th>
    <th>HPHT</th>
    <?php if ($ada_hpl): ?><th>HPL</th><?php endif; ?>
    <th>LILA</th>
    <th>DJJ</th>
    <th>TFU</th>
    <th>G/P/A</th>
    <th>HB</th>
    <th>Biaya</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>
<?php
$no = 1;
while ($d = mysqli_fetch_assoc($data_anc)):
    $biaya_raw = trim((string)($d['biaya_periksa'] ?? ''));
    $biaya_raw = preg_replace('/[^0-9.]/', '', $biaya_raw);
    $biaya = is_numeric($biaya_raw) ? (float)$biaya_raw : 0;

    $jk_tampil = ubah_jk($d['jenis_kelamin'] ?? '');

    $link_edit = "edit_pemeriksaan_anc.php?id_pemeriksaan=" . $d['id_pemeriksaan'];
    $link_cetak = "cetak_laporan_anc.php?id=" . $d['id_pemeriksaan'];
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($d['no_rm']) ?></td>
    <td class="nik-lebar" style="text-align: left;">
        <?php
        $no_ktp = trim((string)$d['no_ktp']);
        echo $no_ktp !== '' ? htmlspecialchars($no_ktp) : '-';
        ?>
    </td>
    <td class="nama-lebar fw-medium"><?= htmlspecialchars($d['nama_pasien']) ?></td>
    <td class="nama-lebar"><?= htmlspecialchars($d['nama_suami'] ?? '-') ?></td>
    <td class="fw-bold text-primary"><?= $jk_tampil ?></td>
    <td><?= !empty($d['tgl_lahir']) ? date('d-m-Y', strtotime($d['tgl_lahir'])) : '-' ?></td>
    <td><?= $d['umur'] ?> Thn</td>
    <td><?= !empty($d['tgl_periksa']) ? date('d-m-Y', strtotime($d['tgl_periksa'])) : '-' ?></td>
    <td><?= htmlspecialchars($d['usia_kehamilan'] ?? '-') ?></td>
    <td><?= htmlspecialchars($d['tekanan_darah'] ?? '-') ?></td>
    <td><?= htmlspecialchars($d['berat_badan'] ?? '-') ?></td>
    <td><?= htmlspecialchars($d['tb'] ?? '-') ?></td>
    <td><?= !empty($d['hpht']) ? date('d-m-Y', strtotime($d['hpht'])) : '-' ?></td>
    <?php if ($ada_hpl): ?>
    <td><?= !empty($d['hpl']) ? date('d-m-Y', strtotime($d['hpl'])) : '-' ?></td>
    <?php endif; ?>
    <td><?= htmlspecialchars($d['lila'] ?? '-') ?></td>
    <td><?= htmlspecialchars($d['djj'] ?? '-') ?></td>
    <td><?= htmlspecialchars($d['tfu'] ?? '-') ?></td>
    <td><?= htmlspecialchars($d['gpa'] ?? '-') ?></td>
    <td><?= htmlspecialchars($d['hb'] ?? '-') ?></td>
    <td class="fw-bold text-success">
        <?php if ($biaya > 0): ?>
            Rp <?= number_format($biaya, 0, ',', '.') ?>
        <?php else: ?>
            -
        <?php endif; ?>
    </td>
    <td>
        <a href="<?= $link_edit ?>" class="btn btn-sm btn-success text-white me-1" title="Ubah Data Pemeriksaan">✏️</a>
        <a href="<?= $link_cetak ?>" target="_blank" class="btn btn-sm btn-primary" title="Cetak Laporan">🖨️</a>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>
</div>

<style>
.table {
    width: 100% !important;
    font-size: 0.75rem;
    table-layout: auto;
}
.table th, .table td {
    padding: 0.25rem 0.35rem;
    vertical-align: middle;
    text-align: center;
    white-space: nowrap;
}
.table tbody tr:hover {
    background-color: #e3f2fd !important;
}
.table th.nama-lebar,
.table td.nama-lebar {
    width: 13% !important;
    min-width: 110px;
    text-align: left;
    white-space: normal;
}
.table th.nik-lebar,
.table td.nik-lebar {
    width: 12% !important;
    min-width: 120px;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>