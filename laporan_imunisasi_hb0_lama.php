<?php
require 'config.php';
cek_login();
include 'sidebar.php';

$tgl_awal = $_GET['tgl_awal'] ?? date('Y-m-01');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');

// === PROSES EKSPOR EXCEL ===
if(isset($_GET['ekspor_excel'])){
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Laporan_Daftar_Imunisasi_hbo.xls");
    header("Cache-Control: no-cache, must-revalidate");
?>
<style>table,th,td{border:1px solid #333; padding:5px; font-family:Arial; font-size:11px;}</style>
<table>
    <tr><th colspan="8">DAFTAR PASIEN IMUNISASI HB0<br>Periode: <?=date('d/m/Y',strtotime($tgl_awal))?> s.d. <?=date('d/m/Y',strtotime($tgl_akhir))?></th></tr>
    <tr style="background:#eee;">
        <th>No</th>
        <th>No RM</th>
        <th>Nama Pasien</th>
        <th>Tanggal Lahir</th>
        <th>Nama Orang Tua</th>
        <th>Jenis Kelamin</th>
        <th>Alamat</th>
        <th>Tanggal HB0</th>
    </tr>
<?php
    $q = mysqli_query($koneksi, "SELECT 
        pasien.no_rm,
        pasien.nama_lengkap,
        pasien.tgl_lahir,
        pasien.nama_suami AS nama_ortu,
        pasien.jenis_kelamin,
        CONCAT(pasien.alamat, ', ', kecamatan.nama_kecamatan) AS alamat_lengkap,
        pasien.tgl_periksa AS tanggal_hbo
    FROM imunisasi 
    JOIN pasien ON imunisasi.id_pasien = pasien.id
    LEFT JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id
    WHERE imunisasi.hbo = 'Sudah'
    ORDER BY pasien.tgl_periksa DESC, pasien.no_rm ASC");

    $no = 1;
    while($d = mysqli_fetch_assoc($q)){
        $tgl_lahir = !empty($d['tgl_lahir']) ? date('d/m/Y', strtotime($d['tgl_lahir'])) : '-';
        $tgl_hbo = !empty($d['tanggal_hbo']) ? date('d/m/Y', strtotime($d['tanggal_hbo'])) : '-';
        $jk = ucfirst(substr($d['jenis_kelamin'] ?? '-', 0, 1));
        echo "<tr>
            <td>$no</td>
            <td>{$d['no_rm']}</td>
            <td>{$d['nama_lengkap']}</td>
            <td>$tgl_lahir</td>
            <td>{$d['nama_ortu']}</td>
            <td>$jk</td>
            <td>{$d['alamat_lengkap']}</td>
            <td>$tgl_hbo</td>
        </tr>";
        $no++;
    }
?>
</table>
<?php exit; }

// === AMBIL DATA UNTUK TAMPILAN WEB ===
$daftar = [];
$q = mysqli_query($koneksi, "SELECT 
    pasien.no_rm,
    pasien.nama_lengkap,
    pasien.tgl_lahir,
    pasien.nama_suami AS nama_ortu,
    pasien.jenis_kelamin,
    CONCAT(pasien.alamat, ', ', kecamatan.nama_kecamatan) AS alamat_lengkap,
    pasien.tgl_periksa AS tanggal_hbo
FROM imunisasi 
JOIN pasien ON imunisasi.id_pasien = pasien.id
LEFT JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id
WHERE imunisasi.hbo = 'Sudah'
ORDER BY pasien.tgl_periksa DESC, pasien.no_rm ASC");

while($d = mysqli_fetch_assoc($q)){
    $daftar[] = $d;
}
?>

<style>
* { box-sizing: border-box; }
html, body { width: 100%; overflow-x: auto; }

.card-header {
    padding: 12px 16px !important;
    font-weight: 600;
    font-size: 0.95rem;
    background: linear-gradient(135deg, #0d9488, #14b8a6);
    color: white;
}
.card-body { padding: 16px !important; }
.form-label {
    font-weight: 600;
    margin-bottom: 6px !important;
    font-size: 0.9rem;
}
.form-control {
    min-height: 42px;
    font-size: 0.9rem;
}
.btn {
    font-size: 0.85rem;
    padding: 8px 12px;
    white-space: nowrap;
}

.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    border-radius: 8px;
}
table.table {
    width: 100%;
    min-width: 1000px;
    margin-bottom: 0;
    font-size: 0.82rem !important;
}
table.table th {
    padding: 9px 5px !important;
    font-size: 0.78rem !important;
    white-space: nowrap;
    text-align: center;
    vertical-align: middle;
    background-color: #0f766e !important;
    color: white !important;
}
table.table td {
    padding: 8px 5px !important;
    font-size: 0.82rem !important;
    vertical-align: middle;
}
.text-center { text-align: center !important; }
.text-start { text-align: left !important; }

@media (max-width: 767px) {
    .card-header { padding: 10px 12px !important; font-size: 0.85rem; }
    .card-body { padding: 12px !important; }
    table.table { min-width: 900px; font-size: 0.75rem !important; }
}
</style>

<div class="card mb-3 mt-2">
    <div class="card-header">📋 Daftar Pasien Imunisasi HB0</div>
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4 col-sm-6">
                <label class="form-label">Tanggal Awal</label>
                <input type="date" name="tgl_awal" value="<?=$tgl_awal?>" class="form-control" required>
            </div>
            <div class="col-md-4 col-sm-6">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" name="tgl_akhir" value="<?=$tgl_akhir?>" class="form-control" required>
            </div>
            <div class="col-md-4 col-sm-12">
                <label class="form-label d-block">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button class="btn btn-primary flex-grow-1">Tampilkan</button>
                    <button type="button" onclick="window.print()" class="btn btn-success">🖨 Cetak</button>
                    <a href="?tgl_awal=<?=$tgl_awal?>&tgl_akhir=<?=$tgl_akhir?>&ekspor_excel=1" class="btn btn-info text-white">📄 Excel</a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No RM</th>
                        <th>Nama Pasien</th>
                        <th>Tanggal Lahir</th>
                        <th>Nama Orang Tua</th>
                        <th>JK</th>
                        <th>Alamat Lengkap</th>
                        <th>Tanggal HB0</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                $no = 1;
                if(count($daftar) > 0):
                    foreach($daftar as $d):
                        $tgl_lahir = !empty($d['tgl_lahir']) ? date('d/m/Y', strtotime($d['tgl_lahir'])) : '-';
                        $tgl_hbo = !empty($d['tanggal_hbo']) ? date('d/m/Y', strtotime($d['tanggal_hbo'])) : '-';
                        $jk = $d['jenis_kelamin'] ?? '-';
                        $jk = trim(strtolower($jk));
                        if($jk === 'laki-laki' || $jk === 'l' || $jk === 'lk') $jk = 'L';
                        elseif($jk === 'perempuan' || $jk === 'p' || $jk === 'pr') $jk = 'P';
                ?>
                    <tr>
                        <td class="text-center"><?=$no++?></td>
                        <td class="text-center fw-medium"><?=$d['no_rm']?></td>
                        <td><?=$d['nama_lengkap']?></td>
                        <td class="text-center"><?=$tgl_lahir?></td>
                        <td><?=$d['nama_ortu'] ?? '-'?></td>
                        <td class="text-center fw-bold"><?=$jk?></td>
                        <td class="text-start" style="max-width: 220px;"><?=$d['alamat_lengkap'] ?? '-'?></td>
                        <td class="text-center fw-bold text-success"><?=$tgl_hbo?></td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">📭 Tidak ada data Imunisasi HB0</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>