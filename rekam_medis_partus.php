<?php 
require 'config.php';
cek_login();
include 'sidebar.php';
include 'header_tanpacari.php';

// === AMBIL ID PASIEN ===
$id_pasien = intval($_GET['id'] ?? 0);
if (!$id_pasien) {
    echo "<script>alert('⚠️ Pasien tidak ditemukan!'); location='data_partus.php';</script>";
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
    echo "<script>alert('⚠️ Data pasien tidak ditemukan!'); location='data_partus.php';</script>";
    exit;
}

// === HITUNG UMUR ===
$umur = '-';
if (!empty($pasien['tgl_lahir'])) {
    $tgl1 = new DateTime($pasien['tgl_lahir']);
    $tgl2 = new DateTime(date('Y-m-d'));
    $umur = $tgl2->diff($tgl1)->y . ' tahun';
}

// === GABUNGKAN ALAMAT ===
$alamat_lengkap = trim(($pasien['alamat'] ?? '') . ($pasien['nama_kecamatan'] ? ", Kec. " . $pasien['nama_kecamatan'] : '')) ?: '-';

// === ✅ AMBIL GPA DARI TABEL ANC ===
$gpa_nilai = '-';
$huruf_g = 0;
$cek_anc = mysqli_query($koneksi, "SELECT gpa FROM anc WHERE id_pasien = '$id_aman' ORDER BY id ASC LIMIT 1");
if ($cek_anc && mysqli_num_rows($cek_anc) > 0) {
    $data_anc = mysqli_fetch_assoc($cek_anc);
    $gpa_nilai = trim($data_anc['gpa'] ?? '-');
    // Ambil angka dari bagian G (contoh: "2/1/0" → G = 2)
    $bagian = explode('/', preg_replace('/[^0-9\/]/', '', $gpa_nilai));
    $huruf_g = intval(trim($bagian[0] ?? 0));
}

// === AMBIL SEMUA RIWAYAT PERSALINAN ===
$riwayat = mysqli_query($koneksi, "
    SELECT * FROM partus 
    WHERE id_pasien = '$id_aman'
    ORDER BY tgl_persalinan DESC, id DESC
");
$jumlah_partus = mysqli_num_rows($riwayat);
?>
<!DOCTYPE html>
<html>
<head>
<title>Rekam Medis Partus — <?= htmlspecialchars($pasien['nama_lengkap']) ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.kartu-atas {
    background: linear-gradient(135deg, #e3f2fd, #90caf9);
    border-left: 4px solid #1560bd;
    border-radius: 10px;
    padding: 20px 24px;
    margin-bottom: 25px;
}
.kartu-riwayat {
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 10px;
    padding: 18px 22px;
    margin-bottom: 15px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.04);
}
.judul-bagian {
    font-size: 0.95rem;
    font-weight: 600;
    color: #1565c0;
    border-bottom: 2px solid #e3f2fd;
    padding-bottom: 6px;
    margin-bottom: 15px;
}
.label {
    font-weight: 500;
    color: #495057;
    min-width: 140px;
    display: inline-block;
}
.baris-data { margin-bottom: 8px; }
.badge-info { background-color: #e3f2fd; color: #0d47a1; padding: 4px 10px; border-radius: 12px; font-weight: 500; }
.badge-success { background-color: #e8f5e9; color: #2e7d32; padding: 4px 10px; border-radius: 12px; font-weight: 500; }
.badge-warning { background-color: #fff3e0; color: #e65100; padding: 4px 10px; border-radius: 12px; font-weight: 500; }
</style>
</head>
<body>
<div class="container-fluid px-3 py-3">
<!-- === TOMBOL KEMBALI === -->
<div class="mb-3">
<a href="data_partus.php" class="btn btn-secondary btn-sm">← Kembali ke Daftar Partus</a>
</div>

<!-- === KARTU DATA PASIEN === -->
<div class="kartu-atas">
<h5 class="mb-3 fw-bold text-dark">📋 DATA PASIEN</h5>
<div class="row">
<div class="col-md-6">
<div class="baris-data"><span class="label">No. Rekam Medis</span>: <strong><?= htmlspecialchars($pasien['no_rm']) ?></strong></div>
<div class="baris-data"><span class="label">Nama Ibu</span>: <strong class="text-dark"><?= htmlspecialchars($pasien['nama_lengkap']) ?></strong></div>
<div class="baris-data"><span class="label">Nama Suami</span>: <?= htmlspecialchars($pasien['nama_suami'] ?? '-') ?></div>
<div class="baris-data"><span class="label">Umur / Tgl Lahir</span>: <?= $umur ?> / <?= !empty($pasien['tgl_lahir']) ? date('d/m/Y', strtotime($pasien['tgl_lahir'])) : '-' ?></div>
</div>
<div class="col-md-6">
<div class="baris-data"><span class="label">Alamat Lengkap</span>: <?= htmlspecialchars($alamat_lengkap) ?></div>
<div class="baris-data"><span class="label">GPA</span>: <span class="badge-warning"><?= htmlspecialchars($gpa_nilai) ?></span></div>
<div class="baris-data"><span class="label">TD Terakhir</span>: <strong class="text-danger"><?= htmlspecialchars($pasien['tekanan_darah'] ?? '-') ?></strong></div>
<div class="baris-data"><span class="label">Jumlah Persalinan</span>: <span class="badge-info"><?= $jumlah_partus ?> kali</span></div>
</div>
</div>
</div>

<!-- === RIWAYAT PERSALINAN === -->
<h5 class="mb-3 fw-bold">📝 RIWAYAT PERSALINAN</h5>
<?php if ($jumlah_partus > 0): ?>
    <?php $urut = 1; 
    while ($r = mysqli_fetch_assoc($riwayat)): 
        // Hitung urutan berdasarkan G
        $urutan_g = $huruf_g > 0 ? $huruf_g - $jumlah_partus + $urut : $urut;
    ?>
<div class="kartu-riwayat">
<div class="d-flex justify-content-between align-items-center mb-2">
<h6 class="judul-bagian mb-0">
    Persalinan ke-<?= $urutan_g ?> 
    <?= !empty($r['tgl_persalinan']) ? ' — ' . date('d/m/Y', strtotime($r['tgl_persalinan'])) : '' ?>
</h6>
<div>
<a href="partus.php?id=<?= $id_pasien ?>&edit=<?= $r['id'] ?>" class="btn btn-sm btn-outline-primary">✏️ Ubah</a>
<a href="data_partus.php?hapus=<?= $r['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('⚠️ Yakin ingin menghapus data ini?')">🗑️ Hapus</a>
</div>
</div>
<div class="row">
<div class="col-md-6">
<div class="baris-data"><span class="label">Cara Persalinan</span>: 
<?php if (!empty($r['cara_persalinan'])): ?>
<span class="badge-success"><?= htmlspecialchars($r['cara_persalinan']) ?></span>
<?php else: echo '-'; endif; ?>
</div>
<div class="baris-data"><span class="label">Tekanan Darah</span>: <strong class="text-danger"><?= htmlspecialchars($r['tekanan_darah'] ?? '-') ?></strong></div>
<div class="baris-data"><span class="label">Berat Bayi</span>: <strong><?= htmlspecialchars($r['berat_bayi'] ?? '-') ?></strong></div>
<div class="baris-data"><span class="label">Jenis Kelamin Bayi</span>: <?= htmlspecialchars($r['jk_bayi'] ?? '-') ?></div>
</div>
<div class="col-md-6">
<div class="baris-data"><span class="label">Kondisi Ibu</span>: <?= nl2br(htmlspecialchars($r['kondisi_ibu'] ?? '-')) ?></div>
<div class="baris-data mt-2"><span class="label">Kondisi Bayi</span>: <?= nl2br(htmlspecialchars($r['kondisi_bayi'] ?? '-')) ?></div>
<?php if (!empty($r['catatan'])): ?>
<div class="baris-data mt-2"><span class="label">Catatan</span>: <?= nl2br(htmlspecialchars($r['catatan'])) ?></div>
<?php endif; ?>
</div>
</div>
</div>
    <?php $urut++; endwhile; ?>
<?php else: ?>
<div class="alert alert-warning">
    ⚠️ Belum ada data persalinan untuk pasien ini.
<a href="partus.php?id=<?= $id_pasien ?>" class="alert-link ms-2">→ Tambahkan Data Persalinan</a>
</div>
<?php endif; ?>
</div>
</body>
</html>