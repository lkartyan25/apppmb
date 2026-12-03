<?php
require 'config.php';
cek_login();
include 'sidebar.php';
include 'header_tanpacari.php';

// === AMBIL ID PASIEN ===
$id_pasien = intval($_GET['id_pasien'] ?? 0);
if (!$id_pasien) {
    echo "<script>alert('⚠️ Pasien tidak ditemukan!'); location.href='laporan_anc.php';</script>";
    exit;
}

// === AMBIL DATA PASIEN ===
$pasien = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT pasien.*, kecamatan.nama_kecamatan 
    FROM pasien 
    LEFT JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id 
    WHERE pasien.id = '$id_pasien'
"));
if (!$pasien) {
    echo "<script>alert('⚠️ Data pasien tidak ditemukan!'); location.href='laporan_anc.php';</script>";
    exit;
}

// === HITUNG UMUR ===
$umur = '-';
if (!empty($pasien['tgl_lahir'])) {
    $umur = date('Y') - date('Y', strtotime($pasien['tgl_lahir']));
}

// === AMBIL SEMUA RIWAYAT ANC PASIEN INI ===
$riwayat = mysqli_query($koneksi, "
    SELECT *, DATE_FORMAT(tgl_periksa, '%d/%m/%Y') AS tgl 
    FROM anc 
    WHERE id_pasien = '$id_pasien' 
    ORDER BY tgl_periksa ASC, id ASC
");
$jumlah = mysqli_num_rows($riwayat);

// === AMBIL HPHT & HPL TERBARU ===
$hpht = '-';
$hpl = '-';
$ambil_tgl = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT hpht, hpl FROM anc 
    WHERE id_pasien = '$id_pasien' 
    ORDER BY tgl_periksa DESC, id DESC LIMIT 1
"));
if ($ambil_tgl) {
    $hpht = !empty($ambil_tgl['hpht']) ? date('d/m/Y', strtotime($ambil_tgl['hpht'])) : '-';
    $hpl  = !empty($ambil_tgl['hpl'])  ? date('d/m/Y', strtotime($ambil_tgl['hpl']))  : '-';
}

// === SIAPKAN DATA UNTUK GRAFIK ===
$label_tanggal = [];
$data_bb = [];
$data_td_sistole = [];
$data_td_diastole = [];
$data_tfu = [];
$data_hb = [];
while ($baris = mysqli_fetch_assoc($riwayat)) {
    $label_tanggal[] = "'" . ($baris['tgl'] ?? '-') . "'";
    $data_bb[] = is_numeric($baris['berat_badan'] ?? '') ? $baris['berat_badan'] : 'null';
    $td = trim($baris['tekanan_darah'] ?? '');
    if (preg_match('/(\d{2,3})\/(\d{2,3})/', $td, $m)) {
        $data_td_sistole[] = $m[1];
        $data_td_diastole[] = $m[2];
    } else {
        $data_td_sistole[] = 'null';
        $data_td_diastole[] = 'null';
    }
    $data_tfu[] = is_numeric($baris['tinggi_pundus'] ?? '') ? $baris['tinggi_pundus'] : 'null';
    $data_hb[] = is_numeric($baris['hb'] ?? '') ? $baris['hb'] : 'null';
}
$label_tanggal = implode(', ', $label_tanggal);
$data_bb = implode(', ', $data_bb);
$data_td_sistole = implode(', ', $data_td_sistole);
$data_td_diastole = implode(', ', $data_td_diastole);
$data_tfu = implode(', ', $data_tfu);
$data_hb = implode(', ', $data_hb);

// === AMBIL ULANG RIWAYAT UNTUK TABEL ===
mysqli_data_seek($riwayat, 0);

// === ✅ AMBIL NO. HP DARI TABEL PASIEN — CEK BERBAGAI NAMA KOLOM ===
$no_hp = '-';
if (!empty($pasien['no_telp'])) {
    $no_hp = $pasien['no_telp'];
} elseif (!empty($pasien['no_hp'])) {
    $no_hp = $pasien['no_hp'];
} elseif (!empty($pasien['telepon'])) {
    $no_hp = $pasien['telepon'];
}
?>

<div class="card mb-3">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">📋 RIWAYAT PEMERIKSAAN ANC</h5>
        <a href="laporan_anc.php" class="btn btn-light btn-sm">← Kembali ke Laporan</a>
    </div>
    <div class="card-body">
        <!-- === DATA PASIEN === -->
        <div class="row mb-3">
            <div class="col-md-6">
                <table class="table table-borderless table-sm">
                    <tr>
                        <th style="width: 140px; text-align: left; padding-right: 12px;">No. RM</th>
                        <td>: <?= htmlspecialchars($pasien['no_rm'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th style="width: 140px; text-align: left; padding-right: 12px;">Nama Pasien</th>
                        <td>: <?= htmlspecialchars($pasien['nama_lengkap'] ?? '-') ?> / <?= htmlspecialchars($pasien['nama_suami'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <!-- ✅ NO. HP — DIPERBAIKI AGAR PASTI MUNCUL -->
                        <th style="width: 140px; text-align: left; padding-right: 12px;">No. HP</th>
                        <td>: <?= htmlspecialchars($no_hp) ?></td>
                    </tr>
                    <tr>
                        <th style="width: 140px; text-align: left; padding-right: 12px;">Umur / Tgl Lahir</th>
                        <td>: <?= $umur ?> thn / <?= !empty($pasien['tgl_lahir']) ? date('d/m/Y', strtotime($pasien['tgl_lahir'])) : '-' ?></td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-borderless table-sm">
                    <tr>
                        <th style="width: 140px; text-align: left; padding-right: 12px;">Alamat</th>
                        <td>: <?= htmlspecialchars(trim(($pasien['alamat'] ?? '') . ($pasien['nama_kecamatan'] ? ", Kec. " . $pasien['nama_kecamatan'] : '')) ?: '-') ?></td>
                    </tr>
                    <tr>
                        <th style="width: 140px; text-align: left; padding-right: 12px;">NIK</th>
                        <td>: <?= htmlspecialchars($pasien['no_ktp'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th style="width: 140px; text-align: left; padding-right: 12px;">Jumlah Periksa</th>
                        <td>: <strong><?= $jumlah ?> kali</strong></td>
                    </tr>
                    <tr>
                        <th style="width: 140px; text-align: left; padding-right: 12px;">HPHT / HPL</th>
                        <td>: <?= $hpht ?> / <span style="color: red; font-weight: bold;"><?= $hpl ?></span></td>
                    </tr>
                </table>
            </div>
        </div>
        <hr>

        <!-- === GRAFIK PERKEMBANGAN === -->
        <?php if ($jumlah > 0): ?>
        <div class="mb-4">
            <h6 class="fw-bold text-primary">📈 GRAFIK PERKEMBANGAN <?= htmlspecialchars($pasien['nama_lengkap'] ?? '-') ?>.NY </h6>
            <div style="position: relative; height: 320px; width: 100%;">
                <canvas id="grafikPerkembangan"></canvas>
            </div>
        </div>
        <hr>
        <?php endif; ?>

        <!-- === TABEL RIWAYAT === -->
        <h6 class="fw-bold mb-1">📑 DETAIL RIWAYAT PEMERIKSAAN : <?= htmlspecialchars($pasien['nama_lengkap'] ?? '-') ?>.NY </h6>
        <div style="overflow-x: auto;">
            <table class="table table-bordered table-sm table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th style="text-align: center;">No</th>
                        <th style="text-align: center;">Tgl Periksa</th>
                        <th style="text-align: center;">HPHT / HPL</th>
                        <th style="text-align: center;">TB</th>
                        <th style="text-align: center;">BB</th>
                        <th style="text-align: center;">TD</th>
                        <th style="text-align: center;">UK</th>
                        <th style="text-align: center;">LILA</th>
                        <th style="text-align: center;">DJJ</th>
                        <th style="text-align: center;">TFU</th>
                        <th style="text-align: center;">GPA</th>
                        <th style="text-align: center;">HB</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($jumlah == 0): ?>
                    <tr>
                        <td colspan="12" style="text-align: center; padding: 12px;">⚠️ Belum ada riwayat pemeriksaan ANC</td>
                    </tr>
                    <?php else: ?>
                    <?php $no = 1; while ($d = mysqli_fetch_assoc($riwayat)): ?>
                    <tr>
                        <td style="text-align: center;"><?= $no++ ?></td>
                        <td style="text-align: center;"><?= !empty($d['tgl_periksa']) ? date('d/m/Y', strtotime($d['tgl_periksa'])) : '-' ?></td>
                        <td style="text-align: center; font-size: 0.7rem;">
                            <?= !empty($d['hpht']) ? date('d/m/y', strtotime($d['hpht'])) : '-' ?><br>
                            <span style="color: red; font-weight: bold;">
                                <?= !empty($d['hpl']) ? date('d/m/y', strtotime($d['hpl'])) : '-' ?>
                            </span>
                        </td>
                        <td style="text-align: center;"><?= htmlspecialchars($d['tb'] ?? '-') ?></td>
                        <td style="text-align: center;"><?= htmlspecialchars($d['berat_badan'] ?? '-') ?></td>
                        <td style="text-align: center;"><?= htmlspecialchars($d['tekanan_darah'] ?? '-') ?></td>
                        <td style="text-align: center;"><?= htmlspecialchars($d['usia_kehamilan'] ?? '-') ?></td>
                        <td style="text-align: center;"><?= htmlspecialchars($d['lila'] ?? '-') ?></td>
                        <td style="text-align: center;"><?= htmlspecialchars($d['djj'] ?? '-') ?></td>
                        <td style="text-align: center;"><?= htmlspecialchars($d['tinggi_pundus'] ?? '-') ?></td>
                        <td style="text-align: center;"><?= htmlspecialchars($d['gpa'] ?? '-') ?></td>
                        <td style="text-align: center;"><?= htmlspecialchars($d['hb'] ?? '-') ?></td>
                    </tr>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- === GRAFIK: Chart.js === -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>
<script>
window.onload = function() {
    const ctx = document.getElementById('grafikPerkembangan');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: [<?= $label_tanggal ?>],
            datasets: [
                {
                    label: 'Berat Badan (kg)',
                    data: [<?= $data_bb ?>],
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3,
                    yAxisID: 'y'
                },
                {
                    label: 'TD Sistole',
                    data: [<?= $data_td_sistole ?>],
                    borderColor: '#dc3545',
                    borderWidth: 2,
                    tension: 0.3,
                    yAxisID: 'y1'
                },
                {
                    label: 'TD Diastole',
                    data: [<?= $data_td_diastole ?>],
                    borderColor: '#fd7e14',
                    borderWidth: 2,
                    tension: 0.3,
                    yAxisID: 'y1'
                },
                {
                    label: 'Tinggi Fundus (cm)',
                    data: [<?= $data_tfu ?>],
                    borderColor: '#198754',
                    backgroundColor: 'rgba(25, 135, 84, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3,
                    yAxisID: 'y2'
                },
                {
                    label: 'HB (g/dL)',
                    data: [<?= $data_hb ?>],
                    borderColor: '#6f42c1',
                    borderWidth: 2,
                    tension: 0.3,
                    yAxisID: 'y3'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top', labels: { usePointStyle: true, font: { size: 11 } } },
                tooltip: { backgroundColor: '#000', padding: 10 }
            },
            scales: {
                x: {
                    ticks: { font: { size: 10 } }
                },
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: { display: true, text: 'BB (kg)' },
                    ticks: { font: { size: 10 } }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: { display: true, text: 'TD (mmHg)' },
                    grid: { drawOnChartArea: false },
                    ticks: { font: { size: 10 } }
                },
                y2: {
                    type: 'linear',
                    display: false,
                    title: { display: true, text: 'TFU (cm)' },
                    grid: { drawOnChartArea: false },
                    ticks: { font: { size: 10 } }
                },
                y3: {
                    type: 'linear',
                    display: false,
                    title: { display: true, text: 'HB (g/dL)' },
                    grid: { drawOnChartArea: false },
                    ticks: { font: { size: 10 } }
                }
            }
        }
    });
};
</script>

<style>
a { text-decoration: none; }
a:hover { text-decoration: underline !important; }
</style>