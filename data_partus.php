<?php 
require 'config.php';
cek_login();
include 'sidebar.php';
include 'header_tanpacari.php';

// === PROSES HAPUS DATA ===
if (isset($_GET['hapus'])) {
    $id_hapus = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM partus WHERE id = '$id_hapus'");
    echo "<script>alert('✅ Data berhasil dihapus!'); location='data_partus.php';</script>";
    exit;
}

// === AMBIL DATA: GABUNGKAN TABEL partus + pasien + kecamatan ===
$dt = mysqli_query($koneksi,"
    SELECT 
        pasien.id AS id_pasien,
        pasien.no_rm,
        pasien.nama_lengkap,
        pasien.nama_suami,
        pasien.tgl_lahir,
        pasien.alamat,
        pasien.tekanan_darah,
        kecamatan.nama_kecamatan,
        partus.id AS id_partus,
        partus.tgl_persalinan,
        partus.kondisi_ibu,
        partus.kondisi_bayi,
        partus.cara_persalinan,
        partus.berat_bayi,
        partus.jk_bayi,
        partus.tekanan_darah AS td_partus
    FROM partus
    LEFT JOIN pasien ON partus.id_pasien = pasien.id
    LEFT JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id
    ORDER BY partus.tgl_persalinan DESC, partus.id DESC
");
?> 
<!DOCTYPE html>
<html>
<head>
<title>Data Pasien Partus</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.kecamatan-sumowono { background-color: #e3f2fd !important; color: #0d47a1 !important; font-weight: 500; }
.kecamatan-bandungan { background-color: #e8f5e9 !important; color: #2e7d32 !important; font-weight: 500; }
.kecamatan-ambarawa { background-color: #fff3e0 !important; color: #e65100 !important; font-weight: 500; }
.table { width: 100%; margin-bottom: 0; }
.table th, .table td { 
    padding: 0.5rem 0.4rem; 
    font-size: 0.82rem; 
    vertical-align: middle; 
    line-height: 1.5;
}
.table th { white-space: nowrap; background-color: #212529; color: #fff; }
.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
.table td {
    white-space: normal;
    word-wrap: break-word;
}
.btn-sm { padding: 0.15rem 0.4rem; font-size: 0.75rem; }
/* Link nama pasien */
.link-nama { color: #0d6efd; text-decoration: underline; font-weight: 500; }
.link-nama:hover { color: #0a58ca; }
/* Lebar kolom diatur agar seimbang & muat */
.table th:nth-child(1)  { width: 4%; min-width: 40px; }   /* No */
.table th:nth-child(2)  { width: 7%; min-width: 70px; }   /* No.RM */
.table th:nth-child(3)  { width: 11%; min-width: 110px; } /* Nama Ibu */
.table th:nth-child(4)  { width: 11%; min-width: 100px; } /* Nama Suami */
.table th:nth-child(5)  { width: 7%; min-width: 75px; }   /* Tgl Lahir */
.table th:nth-child(6)  { width: 5%; min-width: 50px; }   /* Umur */
.table th:nth-child(7)  { width: 8%; min-width: 85px; }   /* Tgl Bersalin */
.table th:nth-child(8)  { width: 5%; min-width: 55px; }  /* TD */
.table th:nth-child(9)  { width: 12%; min-width: 120px; } /* Kondisi Ibu */
.table th:nth-child(10) { width: 12%; min-width: 120px; } /* Kondisi Bayi */
.table th:nth-child(11) { width: 13%; min-width: 140px; } /* Alamat */
.table th:nth-child(12) { width: 8%; min-width: 90px; }   /* Kecamatan */
.table th:nth-child(13) { width: 10%; min-width: 110px; } /* Aksi */
.card { border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.06); }
.navbar { box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
</style>
</head>
<body>
<nav class="navbar navbar-dark bg-primary py-2 mb-3">
<div class="container d-flex justify-content-between align-items-center">
<h5 class="navbar-brand mb-0">📋 DATA PASIEN PARTUS</h5>
<div>
<a href="index.php" class="btn btn-light btn-sm me-1">← Kembali</a>
<a href="logout.php" class="btn btn-light btn-sm">Keluar</a>
</div>
</div>
</nav>

<div class="container-fluid px-3">
<div class="card">
<div class="card-body p-2">
<div class="table-responsive">
<table class="table table-bordered table-sm table-striped mb-0">
<thead>
<tr>
<th class="text-center">No</th>
<th class="text-center">No.RM</th>
<th>Nama Ibu</th>
<th>Nama Suami</th>
<th class="text-center">Tgl Lahir</th>
<th class="text-center">Umur</th>
<th class="text-center">Tgl Bersalin</th>
<th class="text-center">TD</th>
<th>Kondisi Ibu</th>
<th>Kondisi Bayi</th>
<th>Alamat Lengkap</th>
<th class="text-center">Kecamatan</th>
<th class="text-center">Aksi</th>
</tr>
</thead>
<tbody>
<?php 
$no = 1; 
while($d = mysqli_fetch_assoc($dt)) { 
    // === HITUNG UMUR ===
    $umur = 0;
    if (!empty($d['tgl_lahir'])) {
        $umur = date_diff(date_create($d['tgl_lahir']), date_create('now'))->y;
    }

    // === WARNA KECAMATAN ===
    $kelas_warna = '';
    $nama_kec = strtolower(trim($d['nama_kecamatan'] ?? ''));
    if ($nama_kec === 'sumowono') $kelas_warna = 'kecamatan-sumowono';
    elseif ($nama_kec === 'bandungan') $kelas_warna = 'kecamatan-bandungan';
    elseif ($nama_kec === 'ambarawa') $kelas_warna = 'kecamatan-ambarawa';

    // === TANGGAL PERSALINAN ===
    $tgl_bersalin = !empty($d['tgl_persalinan']) ? date('d/m/Y', strtotime($d['tgl_persalinan'])) : '-';

    // === TEKANAN DARAH ===
    $td = !empty($d['td_partus']) ? $d['td_partus'] : (!empty($d['tekanan_darah']) ? $d['tekanan_darah'] : '-');

    // === KONDISI ===
    $kondisi_ibu = !empty($d['kondisi_ibu']) ? mb_substr($d['kondisi_ibu'], 0, 45) : '-';
    if (mb_strlen($d['kondisi_ibu'] ?? '') > 45) $kondisi_ibu .= '...';
    
    $kondisi_bayi = !empty($d['kondisi_bayi']) ? mb_substr($d['kondisi_bayi'], 0, 45) : '-';
    if (mb_strlen($d['kondisi_bayi'] ?? '') > 45) $kondisi_bayi .= '...';

    // === ALAMAT LENGKAP + KECAMATAN ===
    $alamat_lengkap = trim(($d['alamat'] ?? '') . ($d['nama_kecamatan'] ? ", Kec. " . $d['nama_kecamatan'] : '')) ?: '-';
    $alamat_tampil = mb_substr($alamat_lengkap, 0, 50);
    if (mb_strlen($alamat_lengkap) > 50) $alamat_tampil .= '...';

    // === NAMA SUAMI ===
    $nama_suami = $d['nama_suami'] ?? '-';
?>
<tr>
<td class="text-center fw-medium"><?= $no++ ?></td>
<td class="text-center fw-bold"><?= htmlspecialchars($d['no_rm']) ?></td>
<td>
    <a href="rekam_medis_partus.php?id=<?= $d['id_pasien'] ?>" class="link-nama">
        <strong><?= htmlspecialchars($d['nama_lengkap']) ?></strong>
    </a>
</td>
<td><?= htmlspecialchars($nama_suami) ?></td>
<td class="text-center"><?= !empty($d['tgl_lahir']) ? date('d/m/Y', strtotime($d['tgl_lahir'])) : '-' ?></td>
<td class="text-center"><?= $umur ?> thn</td>
<td class="text-center"><?= $tgl_bersalin ?></td>
<td class="text-center fw-medium"><?= htmlspecialchars($td) ?></td>
<td><?= htmlspecialchars($kondisi_ibu) ?></td>
<td><?= htmlspecialchars($kondisi_bayi) ?></td>
<td><?= htmlspecialchars($alamat_tampil) ?></td>
<td class="text-center <?= $kelas_warna ?>"><?= htmlspecialchars($d['nama_kecamatan'] ?? '-') ?></td>
<td class="text-center">
<a href="partus.php?id=<?= $d['id_pasien'] ?>" class="btn btn-sm btn-primary mb-1">✏️ Ubah</a>
<a href="data_partus.php?hapus=<?= $d['id_partus'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('⚠️ Yakin ingin menghapus data ini?')">🗑️ Hapus</a>
</td>
</tr>
<?php } ?>
<?php if (mysqli_num_rows($dt) == 0): ?>
<tr>
<td colspan="13" class="text-center text-muted py-4">Belum ada data persalinan.</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>
</div>
</div>
</div>
</body>
</html>