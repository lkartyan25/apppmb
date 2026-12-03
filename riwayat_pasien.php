<?php
require 'config.php';
cek_login();
include 'sidebar.php';
include 'header_tanpacari.php';

// === AMBIL ID PASIEN ===
$id_pasien = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id_pasien) {
    echo "<script>alert('⚠️ Pasien tidak ditemukan!'); location.href='index.php';</script>";
    exit;
}

// === AMBIL DATA UTAMA PASIEN ===
$pasien = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT pasien.*, kecamatan.nama_kecamatan 
    FROM pasien 
    LEFT JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id 
    WHERE pasien.id = '$id_pasien'
"));
if (!$pasien) {
    echo "<script>alert('⚠️ Data pasien tidak ditemukan!'); location.href='index.php';</script>";
    exit;
}

// === HITUNG UMUR ===
function hitung_umur($tgl_lahir){
    if(empty($tgl_lahir) || $tgl_lahir == '0000-00-00') return '-';
    $lahir = new DateTime($tgl_lahir);
    $sekarang = new DateTime();
    $diff = $sekarang->diff($lahir);
    return $diff->y . ' thn ' . $diff->m . ' bln';
}
$umur = hitung_umur($pasien['tgl_lahir'] ?? '');

// === AMBIL RIWAYAT PERIKSA — GABUNGKAN SEMUA SUMBER ===
$riwayat = [];

// 1. Dari tabel pemeriksaan / anc / partus / dll — sesuaikan dengan struktur DB Anda
// === Riwayat ANC ===
$q_anc = mysqli_query($koneksi, "
    SELECT 
        'ANC' AS jenis,
        tgl_periksa AS tanggal,
        keluhan,
        catatan,
        tekanan_darah,
        biaya_periksa AS biaya
    FROM anc 
    WHERE id_pasien = '$id_pasien'
    ORDER BY tgl_periksa DESC
");
while ($r = mysqli_fetch_assoc($q_anc)) $riwayat[] = $r;

// === Riwayat UMUM / Pemeriksaan ===
$q_umum = mysqli_query($koneksi, "
    SELECT 
        'Umum' AS jenis,
        tgl_periksa AS tanggal,
        keluhan,
        catatan,
        tekanan_darah,
        biaya_periksa AS biaya
    FROM pemeriksaan 
    WHERE id_pasien = '$id_pasien'
    ORDER BY tgl_periksa DESC
");
while ($r = mysqli_fetch_assoc($q_umum)) $riwayat[] = $r;

// === Riwayat PARTUS ===
$q_partus = mysqli_query($koneksi, "
    SELECT 
        'Partus' AS jenis,
        tgl_persalinan AS tanggal,
        CONCAT('Cara: ', cara_persalinan, ' — Ibu: ', kondisi_ibu, ' — Bayi: ', kondisi_bayi) AS keluhan,
        catatan,
        '-' AS tekanan_darah,
        biaya_periksa AS biaya
    FROM partus 
    WHERE id_pasien = '$id_pasien'
    ORDER BY tgl_persalinan DESC
");
while ($r = mysqli_fetch_assoc($q_partus)) $riwayat[] = $r;

// === Riwayat IMUNISASI ===
$q_imun = mysqli_query($koneksi, "
    SELECT 
        'Imunisasi' AS jenis,
        tgl_periksa AS tanggal,
        imunisasi AS keluhan,
        catatan,
        '-' AS tekanan_darah,
        biaya AS biaya
    FROM imunisasi 
    WHERE id_pasien = '$id_pasien'
    ORDER BY tgl_periksa DESC
");
while ($r = mysqli_fetch_assoc($q_imun)) $riwayat[] = $r;

// === Urutkan semua berdasarkan tanggal terbaru ===
usort($riwayat, function($a, $b){
    return strtotime($b['tanggal']) - strtotime($a['tanggal']);
});
?>
<style>
.container-fluid { padding: 20px 25px; }
/* === KARTU IDENTITAS === */
.kartu-identitas {
    background: linear-gradient(135deg, #1e1b4b, #4f46e5);
    border-radius: 12px;
    padding: 22px 28px;
    color: #fff;
    margin-bottom: 24px;
    box-shadow: 0 4px 14px rgba(79,70,229,0.2);
}
.kartu-identitas h5 {
    font-weight: 700;
    margin-bottom: 16px;
    border-bottom: 1px solid rgba(255,255,255,0.2);
    padding-bottom: 10px;
}
.grid-info {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 12px 24px;
}
.baris-info {
    display: flex;
    flex-direction: column;
}
.label-info {
    font-size: 0.78rem;
    color: #c7d2fe;
}
.isi-info {
    font-weight: 600;
    font-size: 0.92rem;
}
/* === TABEL RIWAYAT === */
.card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.06);
    overflow: hidden;
}
.card-header {
    background: linear-gradient(90deg, #16a34a, #22c55e);
    color: #fff;
    padding: 12px 18px;
    font-weight: 600;
}
.table { margin: 0; font-size: 0.83rem; }
.table th {
    background: #f0fdf4;
    color: #166534;
    border: none;
    padding: 10px 8px;
    font-weight: 600;
}
.table td {
    padding: 10px 8px;
    border-bottom: 1px solid #dcfce7;
    vertical-align: middle;
}
.table tr:hover { background: #f0fdf4; }
.badge {
    font-size: 0.75rem;
    padding: 4px 8px;
    border-radius: 20px;
}
.badge-anc { background: #dbeafe; color: #1e40af; }
.badge-umum { background: #f3e8ff; color: #7c3aed; }
.badge-partus { background: #fee2e2; color: #dc2626; }
.badge-imun { background: #fef9c3; color: #a16207; }
.kosong { padding: 30px; color: #64748b; font-style: italic; text-align: center; }
.btn-kembali {
    display: inline-block;
    margin-bottom: 16px;
    color: #4f46e5;
    text-decoration: none;
    font-weight: 500;
}
.btn-kembali:hover { text-decoration: underline; }
</style>

<div class="container-fluid">
    <a href="index.php" class="btn-kembali">← Kembali ke Daftar Pasien</a>

    <!-- === KARTU IDENTITAS PASIEN === -->
    <div class="kartu-identitas">
        <h5>📂 Data Pasien — <?= htmlspecialchars($pasien['nama_lengkap']) ?></h5>
        <div class="grid-info">
            <div class="baris-info">
                <span class="label-info">Nomor RM</span>
                <span class="isi-info"><?= htmlspecialchars($pasien['no_rm']) ?></span>
            </div>
            <div class="baris-info">
                <span class="label-info">Nama Lengkap</span>
                <span class="isi-info"><?= htmlspecialchars($pasien['nama_lengkap']) ?></span>
            </div>
            <div class="baris-info">
                <span class="label-info">Nama Suami</span>
                <span class="isi-info"><?= htmlspecialchars($pasien['nama_suami'] ?? '-') ?></span>
            </div>
            <div class="baris-info">
                <span class="label-info">Umur / Tgl Lahir</span>
                <span class="isi-info">
                    <?= $umur ?> / 
                    <?= !empty($pasien['tgl_lahir']) ? date('d/m/Y', strtotime($pasien['tgl_lahir'])) : '-' ?>
                </span>
            </div>
            <div class="baris-info">
                <span class="label-info">Jenis Kelamin</span>
                <span class="isi-info"><?= $pasien['jenis_kelamin'] ?? '-' ?></span>
            </div>
            <div class="baris-info">
                <span class="label-info">No. KTP</span>
                <span class="isi-info"><?= htmlspecialchars($pasien['no_ktp'] ?? '-') ?></span>
            </div>
            <div class="baris-info" style="grid-column: span 2;">
                <span class="label-info">Alamat</span>
                <span class="isi-info">
                    <?= htmlspecialchars(trim(($pasien['alamat'] ?? '') . ($pasien['nama_kecamatan'] ? ", Kec. " . $pasien['nama_kecamatan'] : '')) ?: '-') ?>
                </span>
            </div>
            <div class="baris-info">
                <span class="label-info">Tanggal Daftar</span>
                <span class="isi-info">
                    <?= !empty($pasien['tgl_daftar']) ? date('d/m/Y', strtotime($pasien['tgl_daftar'])) : '-' ?>
                </span>
            </div>
        </div>
    </div>

    <!-- === TABEL RIWAYAT PERIKSA === -->
    <div class="card">
        <div class="card-header">📋 Riwayat Pemeriksaan</div>
        <div class="card-body p-0">
            <table class="table">
                <thead>
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="10%">Tanggal</th>
                        <th width="10%">Jenis</th>
                        <th width="15%">Keluhan / Keterangan</th>
                        <th width="25%">Catatan Pemeriksaan</th>
                        <th width="12%" class="text-center">Tekanan Darah</th>
                        <th width="13%" class="text-end">Biaya</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($riwayat) > 0): ?>
                        <?php 
                        $no = 1;
                        foreach ($riwayat as $r):
                            $tgl = !empty($r['tanggal']) ? date('d/m/Y', strtotime($r['tanggal'])) : '-';
                            $jenis = $r['jenis'] ?? '-';
                            $kelas_badge = [
                                'ANC' => 'badge-anc',
                                'Umum' => 'badge-umum',
                                'Partus' => 'badge-partus',
                                'Imunisasi' => 'badge-imun'
                            ][$jenis] ?? '';
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><?= $tgl ?></td>
                            <td><span class="badge <?= $kelas_badge ?>"><?= $jenis ?></span></td>
                            <td><?= htmlspecialchars($r['keluhan'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($r['catatan'] ?? '-') ?></td>
                            <td class="text-center"><?= htmlspecialchars($r['tekanan_darah'] ?? '-') ?></td>
                            <td class="text-end">
                                <?= !empty($r['biaya']) ? 'Rp ' . number_format($r['biaya'], 0, ',', '.') : '-' ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="kosong">📭 Belum ada riwayat pemeriksaan untuk pasien ini</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>