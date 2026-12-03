<?php
require 'config.php';
cek_login();
include 'sidebar.php';

date_default_timezone_set('Asia/Jakarta');

// === FILTER TANGGAL ===
$tgl_awal = $_GET['tgl_awal'] ?? date('Y-m-01');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');
$filter_apotek = $_GET['filter_apotek'] ?? 'semua';
$filter_status = $_GET['filter_status'] ?? 'semua';

// Konversi format jika dari tampilan d/m/Y
if (preg_match('#^(\d{2})/(\d{2})/(\d{4})$#', $tgl_awal, $m)) {
    $tgl_awal = "$m[3]-$m[2]-$m[1]";
}
if (preg_match('#^(\d{2})/(\d{2})/(\d{4})$#', $tgl_akhir, $m)) {
    $tgl_akhir = "$m[3]-$m[2]-$m[1]";
}

$tgl_awal_aman = mysqli_real_escape_string($koneksi, $tgl_awal);
$tgl_akhir_aman = mysqli_real_escape_string($koneksi, $tgl_akhir);

// === KETERANGAN FILTER ===
$ket_apotek = $filter_apotek === 'semua' ? 'SEMUA APOTEK' : htmlspecialchars($filter_apotek);
$daftar_status = [
    'dikirim_ke_apotek' => '📤 Dikirim ke Apotek',
    'diproses_apotek' => '🔄 Sedang Diproses',
    'siap_diambil' => '✅ Siap Diambil',
    'sudah_diambil' => '✅ Sudah Diambil',
    'dibatalkan' => '❌ Dibatalkan'
];
$ket_status = $filter_status === 'semua' ? 'SEMUA STATUS' : ($daftar_status[$filter_status] ?? strtoupper(str_replace('_', ' ', $filter_status)));

// === BUAT KUERI WHERE ===
$where = "DATE(po.waktu_kirim_apotek) BETWEEN '$tgl_awal_aman' AND '$tgl_akhir_aman'";
if ($filter_apotek !== 'semua') {
    $where .= " AND po.nama_pasien = '" . mysqli_real_escape_string($koneksi, $filter_apotek) . "'";
}
if ($filter_status !== 'semua') {
    $where .= " AND po.status_pemesanan = '" . mysqli_real_escape_string($koneksi, $filter_status) . "'";
}

// === AMBIL DATA LAPORAN ===
$sql = "
    SELECT po.*, u.nama_lengkap AS nama_pengguna 
    FROM pemesanan_obat po
    LEFT JOIN pengguna u 
      ON po.dikirim_oleh COLLATE utf8mb4_unicode_ci = u.nama_lengkap COLLATE utf8mb4_unicode_ci
    WHERE $where
    ORDER BY po.waktu_kirim_apotek DESC
";
$riwayat = mysqli_query($koneksi, $sql);

// === HITUNG RINGKASAN ===
$total_semua = 0;
$terkirim_apotek = 0;
$terkirim_tujuan = 0;
$gagal_apotek = 0;
$gagal_tujuan = 0;
$jumlah_data = mysqli_num_rows($riwayat);

// Reset pointer untuk baca ulang
mysqli_data_seek($riwayat, 0);
while ($r = mysqli_fetch_assoc($riwayat)) {
    $total_semua++;
    if ($r['notif_ke_apotek'] === 'ya') {
        $terkirim_apotek++;
    } else {
        $gagal_apotek++;
    }
    if ($r['notif_ke_pasien'] === 'ya') {
        $terkirim_tujuan++;
    } else {
        $gagal_tujuan++;
    }
}
mysqli_data_seek($riwayat, 0);

// === DAFTAR APOTEK UNTUK FILTER ===
$daftar_apotek = mysqli_query($koneksi, "
    SELECT DISTINCT nama_pasien FROM pemesanan_obat ORDER BY nama_pasien
");
?>

<style>
.card { border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 20px; }
.card-header { background: linear-gradient(135deg, #28a745, #20c997); color: white; font-weight: 600; }
.label-laporan { color: #20c997; font-weight: 600; }
.status-kirim { color: #3b82f6; font-weight: 600; }
.status-proses { color: #f59e0b; font-weight: 600; }
.status-siap { color: #10b981; font-weight: 600; }
.status-ambil { color: #7c3aed; font-weight: 600; }
.status-batal { color: #ef4444; font-weight: 600; }
.box-ringkas { border-radius: 10px; padding: 15px; text-align: center; font-weight: 600; }
.box-semuanya { background: #eef2ff; color: #4338ca; }
.box-apotek-ok { background: #d1fae5; color: #065f46; }
.box-tujuan-ok { background: #dbeafe; color: #1e40af; }
.box-gagal { background: #fee2e2; color: #b91c1c; }
.btn-cetak { background: #f59e0b; border-color: #f59e0b; color: white; }
.btn-cetak:hover { background: #d97706; border-color: #d97706; color: white; }
@media print {
    .sidebar, .no-cetak { display: none !important; }
    .card { box-shadow: none; border: 1px solid #ddd; }
    body { background: white; }
}
</style>

<div class="container-fluid px-2 py-3">
    <div class="card">
        <div class="card-header">📊 LAPORAN PENGIRIMAN PEMESANAN OBAT</div>
        <div class="card-body">
            <!-- FILTER -->
            <form method="GET" class="no-cetak mb-4">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label label-laporan">Tanggal Awal</label>
                        <input type="date" name="tgl_awal" class="form-control" value="<?= htmlspecialchars($tgl_awal) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label label-laporan">Tanggal Akhir</label>
                        <input type="date" name="tgl_akhir" class="form-control" value="<?= htmlspecialchars($tgl_akhir) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label label-laporan">Apotek Tujuan</label>
                        <select name="filter_apotek" class="form-control">
                            <option value="semua">— Semua Apotek —</option>
                            <?php while ($ap = mysqli_fetch_assoc($daftar_apotek)): ?>
                            <option value="<?= htmlspecialchars($ap['nama_pasien']) ?>" 
                                <?= ($filter_apotek === $ap['nama_pasien']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($ap['nama_pasien']) ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label label-laporan">Status</label>
                        <select name="filter_status" class="form-control">
                            <option value="semua">— Semua Status —</option>
                            <option value="dikirim_ke_apotek" <?= ($filter_status === 'dikirim_ke_apotek') ? 'selected' : '' ?>>📤 Dikirim ke Apotek</option>
                            <option value="diproses_apotek" <?= ($filter_status === 'diproses_apotek') ? 'selected' : '' ?>>🔄 Sedang Diproses</option>
                            <option value="siap_diambil" <?= ($filter_status === 'siap_diambil') ? 'selected' : '' ?>>✅ Siap Diambil</option>
                            <option value="sudah_diambil" <?= ($filter_status === 'sudah_diambil') ? 'selected' : '' ?>>✅ Sudah Diambil</option>
                            <option value="dibatalkan" <?= ($filter_status === 'dibatalkan') ? 'selected' : '' ?>>❌ Dibatalkan</option>
                        </select>
                    </div>
                    <div class="col-md-12 mt-2">
                        <button type="submit" class="btn btn-primary">🔍 Tampilkan</button>
                        <a href="laporan_pemesanan_obat.php" class="btn btn-secondary">🔄 Reset</a>
                        <button type="button" class="btn btn-cetak" onclick="window.print()">🖨️ Cetak Laporan</button>
                    </div>
                </div>
            </form>

            <!-- INFORMASI PERIODE -->
            <div class="alert alert-light mb-4">
                <strong>Periode:</strong> 
                <?= date('d/m/Y', strtotime($tgl_awal)) ?> s/d <?= date('d/m/Y', strtotime($tgl_akhir)) ?>
                &nbsp;|&nbsp; <strong>Apotek:</strong> <?= $ket_apotek ?>
                &nbsp;|&nbsp; <strong>Status:</strong> <?= $ket_status ?>
            </div>

            <!-- RINGKASAN -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="box-ringkas box-semuanya">
                        <div style="font-size: 1.8rem;"><?= $total_semua ?></div>
                        <div style="font-size: 0.9rem; opacity: 0.8;">Total Pemesanan</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="box-ringkas box-apotek-ok">
                        <div style="font-size: 1.8rem;"><?= $terkirim_apotek ?></div>
                        <div style="font-size: 0.9rem; opacity: 0.8;">✅ Apotek Terkirim</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="box-ringkas box-tujuan-ok">
                        <div style="font-size: 1.8rem;"><?= $terkirim_tujuan ?></div>
                        <div style="font-size: 0.9rem; opacity: 0.8;">✅ Tujuan Terkirim</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="box-ringkas box-gagal">
                        <div style="font-size: 1.8rem;"><?= $gagal_apotek + $gagal_tujuan ?></div>
                        <div style="font-size: 0.9rem; opacity: 0.8;">❌ Gagal Kirim</div>
                    </div>
                </div>
            </div>

            <!-- TABEL DETAIL -->
            <?php if ($jumlah_data === 0): ?>
            <p class="text-muted text-center py-4">Belum ada data pemesanan obat pada periode yang dipilih</p>
            <?php else: ?>
            <div class="table-responsive">
            <table class="table table-sm table-hover table-bordered">
                <thead class="table-light">
                    <tr>
                        <th width="160" class="text-center">Waktu Kirim</th>
                        <th>Apotek / Tujuan</th>
                        <th width="180">Daftar Obat</th>
                        <th width="130" class="text-center">Status</th>
                        <th width="80" class="text-center">Apotek</th>
                        <th width="80" class="text-center">Tujuan</th>
                        <th width="140" class="text-center">Dikirim Oleh</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($r = mysqli_fetch_assoc($riwayat)): ?>
                    <tr>
                        <td class="text-center text-muted small">
                            <?= date('d/m/Y', strtotime($r['waktu_kirim_apotek'])) ?><br>
                            <?= date('H:i:s', strtotime($r['waktu_kirim_apotek'])) ?>
                        </td>
                        <td>
                            <strong><?= htmlspecialchars($r['nama_pasien']) ?></strong><br>
                            <?php if (!empty($r['nama_tujuan'])): ?>
                            <small>→ <?= htmlspecialchars($r['nama_tujuan']) ?></small><br>
                            <?php endif; ?>
                            <small class="text-muted">
                                <?= htmlspecialchars($r['no_wa']) ?>
                                <?php if (!empty($r['no_wa_tujuan'])): ?> / <?= htmlspecialchars($r['no_wa_tujuan']) ?><?php endif; ?>
                            </small>
                        </td>
                        <td>
                            <small style="white-space:pre-line;"><?= htmlspecialchars(substr($r['daftar_obat'], 0, 80)) ?>...</small>
                        </td>
                        <td class="text-center
                            <?php
                            switch ($r['status_pemesanan']) {
                                case 'dikirim_ke_apotek':
                                    echo 'status-kirim';
                                    break;
                                case 'diproses_apotek':
                                    echo 'status-proses';
                                    break;
                                case 'siap_diambil':
                                    echo 'status-siap';
                                    break;
                                case 'sudah_diambil':
                                    echo 'status-ambil';
                                    break;
                                case 'dibatalkan':
                                    echo 'status-batal';
                                    break;
                            }
                            ?>
                        ">
                            <?php echo $daftar_status[$r['status_pemesanan']] ?? $r['status_pemesanan']; ?>
                        </td>
                        <td class="text-center">
                            <?php if ($r['notif_ke_apotek'] === 'ya'): ?>
                            <span class="text-success fw-bold">✅</span>
                            <?php else: ?>
                            <span class="text-danger fw-bold">❌</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if ($r['notif_ke_pasien'] === 'ya'): ?>
                            <span class="text-success fw-bold">✅</span>
                            <?php else: ?>
                            <span class="text-danger fw-bold">❌</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <strong><?= htmlspecialchars($r['nama_pengguna'] ?? $r['dikirim_oleh']) ?></strong>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>