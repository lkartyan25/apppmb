<?php
require 'config.php';
cek_login();
include 'sidebar.php';

// === DEFAULT TANGGAL ===
$tgl_awal = $_GET['tgl_awal'] ?? date('Y-m-01');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');
$id_kec_pilih = $_GET['id_kecamatan'] ?? '';

// === AMBIL DATA KECAMATAN ===
$daftar_kecamatan = mysqli_query($koneksi, "SELECT id, nama_kecamatan FROM kecamatan ORDER BY nama_kecamatan ASC");

$kondisi_kec = '';
$nama_kec_judul = 'Semua Kecamatan';
if (!empty($id_kec_pilih)) {
    $id_aman = mysqli_real_escape_string($koneksi, $id_kec_pilih);
    $kondisi_kec = "AND pasien.id_kecamatan = '$id_aman'";
    $cek_nama = mysqli_query($koneksi, "SELECT nama_kecamatan FROM kecamatan WHERE id = '$id_aman'");
    if (mysqli_num_rows($cek_nama) > 0) {
        $nama_kec_judul = mysqli_fetch_assoc($cek_nama)['nama_kecamatan'];
    }
}

// === BACA DATA PASIEN IMUNISASI ===
$tgl_awal_safe = mysqli_real_escape_string($koneksi, $tgl_awal);
$tgl_akhir_safe = mysqli_real_escape_string($koneksi, $tgl_akhir);

$ambil = mysqli_query($koneksi, "
    SELECT pasien.*, kecamatan.nama_kecamatan
    FROM pasien
    LEFT JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id
    WHERE DATE(pasien.tgl_daftar) >= '$tgl_awal_safe' 
      AND DATE(pasien.tgl_daftar) <= '$tgl_akhir_safe'
      AND TRIM(LOWER(pasien.jenis_periksa_baru)) = 'imunisasi'
      $kondisi_kec
    ORDER BY pasien.tgl_daftar DESC, pasien.no_rm ASC
");

// === ✅ URUTAN SESUAI TABEL DI DATA_IMUNISASI.PHP ===
$daftar_imunisasi = [
    'HBO', 'BCG',
    'DPT1', 'POL1', 'RV1', 'PCV1',
    'DPT2', 'POL2', 'RV2', 'PCV2',
    'DPT3', 'POL3', 'PCV3',
    'IPV', 'MR1', 'MR2',
    'JE', 'Td'
];
?>

<style>
.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    border: 1px solid #dee2e6;
    border-radius: 6px;
}
table.table {
    width: 100%;
    margin-bottom: 0;
    border-collapse: collapse;
}
table.table th,
table.table td {
    padding: 6px 4px;
    font-size: 9pt;
    vertical-align: middle;
    text-align: center;
    border: 1px solid #dee2e6;
    white-space: nowrap;
}
table.table th {
    background: #0f766e;
    color: #fff;
    font-weight: 600;
}
table.table td.text-left {
    text-align: left;
}
.judul-laporan {
    text-align: center;
    margin-bottom: 15px;
}
.judul-laporan h4 {
    margin: 0;
    font-weight: bold;
    font-size: 14pt;
}
.judul-laporan p {
    margin: 5px 0;
    font-size: 11pt;
    color: #333;
}
.badge {
    font-size: 8pt;
    padding: 2px 4px;
    background-color: #28a745;
}
table th:nth-child(n+9),
table td:nth-child(n+9) {
    min-width: 36px;
    width: 36px;
}
</style>

<!-- Filter & Tombol -->
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>📋 Laporan Data Imunisasi</span>
        <button onclick="cetakPDF()" class="btn btn-danger btn-sm">📕 PDF</button>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Tanggal Awal</label>
                <input type="date" name="tgl_awal" value="<?=$tgl_awal?>" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" name="tgl_akhir" value="<?=$tgl_akhir?>" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Kecamatan</label>
                <select name="id_kecamatan" class="form-select">
                    <option value="">-- Semua Kecamatan --</option>
                    <?php while ($kec = mysqli_fetch_assoc($daftar_kecamatan)): ?>
                    <option value="<?=$kec['id']?>" <?=($id_kec_pilih == $kec['id']) ? 'selected' : ''?>>
                        <?=htmlspecialchars($kec['nama_kecamatan'])?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
            </div>
        </form>
    </div>
</div>

<!-- AREA CETAK -->
<div id="area-cetak">
    <div class="judul-laporan">
        <h4>LAPORAN IMUNISASI</h4>
        <p>Periode: <?=date('d/m/Y', strtotime($tgl_awal))?> s.d. <?=date('d/m/Y', strtotime($tgl_akhir))?> — Kecamatan: <?=htmlspecialchars($nama_kec_judul)?></p>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-sm" id="tabel-laporan">
            <thead>
                <tr>
                    <th>No</th>
                    <th>No.RM</th>
                    <th>Nama Anak</th>
                    <th>Nama Ortu</th>
                    <th>Tgl Lahir</th>
                    <th>JK</th>
                    <th>Kecamatan</th>
                    <th>Tgl Periksa</th>
                    <?php foreach ($daftar_imunisasi as $jenis): ?>
                    <th><?=$jenis?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while ($data = mysqli_fetch_assoc($ambil)) {
                    $tgl_periksa = !empty($data['tgl_daftar']) ? date('d-m-Y', strtotime($data['tgl_daftar'])) : '-';
                    $tgl_pendek = !empty($data['tgl_daftar']) ? date('d/m', strtotime($data['tgl_daftar'])) : '-';
                    $imun = trim($data['imunisasi'] ?? '');
                    $tercentang = !empty($imun) ? array_map('trim', explode(',', $imun)) : [];

                    $nilai_jk = trim($data['jenis_kelamin'] ?? '');
                    $jenis_kelamin = ($nilai_jk == 'L' || $nilai_jk == 'Laki-laki') ? 'L' : (($nilai_jk == 'P' || $nilai_jk == 'Perempuan') ? 'P' : '-');
                    $nama_ortu = trim($data['nama_suami'] ?? '-');
                    $tgl_lahir = !empty($data['tgl_lahir']) ? date('d-m-Y', strtotime($data['tgl_lahir'])) : '-';
                    $nama_kec = trim($data['nama_kecamatan'] ?? '-');
                ?>
                <tr>
                    <td><?=$no++?></td>
                    <td><?=htmlspecialchars($data['no_rm'])?></td>
                    <td class="text-left"><?=htmlspecialchars($data['nama_lengkap'])?></td>
                    <td class="text-left"><?=htmlspecialchars($nama_ortu)?></td>
                    <td><?=$tgl_lahir?></td>
                    <td><?=$jenis_kelamin?></td>
                    <td class="text-left"><?=htmlspecialchars($nama_kec)?></td>
                    <td><?=$tgl_periksa?></td>
                    <?php foreach ($daftar_imunisasi as $jenis): ?>
                    <td>
                        <?=in_array($jenis, $tercentang) ? "<span class='badge bg-success'>$tgl_pendek</span>" : '-'?>
                    </td>
                    <?php endforeach; ?>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function cetakPDF() {
    window.print();
}
</script>

<style media="print">
@page {
    size: A4 landscape;
    margin: 8mm 4mm;
}
body {
    background: #fff;
    font-size: 8.5pt;
}
form,
.card-header,
.mb-3,
.sidebar,
nav,
header,
.btn,
button {
    display: none !important;
}
.judul-laporan {
    display: block;
    margin-bottom: 8px;
}
.judul-laporan h4 {
    font-size: 13pt;
    text-align: center;
    margin: 0 0 4px;
}
.judul-laporan p {
    font-size: 9.5pt;
    text-align: center;
    margin: 0;
}
.table-responsive {
    overflow: visible !important;
}
table#tabel-laporan {
    width: 100%;
    border-collapse: collapse;
}
table#tabel-laporan th {
    background: #0f766e !important;
    color: #fff !important;
    border: 1px solid #000;
    padding: 4px 2px;
    font-size: 8pt;
}
table#tabel-laporan td {
    border: 1px solid #000;
    padding: 4px 2px;
    font-size: 8pt;
}
table#tabel-laporan th:nth-child(n+9),
table#tabel-laporan td:nth-child(n+9) {
    min-width: 34px;
    width: 34px;
}
table#tabel-laporan thead {
    display: table-header-group;
}
tr {
    page-break-inside: avoid;
}<?php
require 'config.php';
cek_login();
include 'sidebar.php';

// === DEFAULT TANGGAL ===
$tgl_awal = $_GET['tgl_awal'] ?? date('Y-m-01');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');
$id_kec_pilih = $_GET['id_kecamatan'] ?? '';

// === AMBIL DATA KECAMATAN ===
$daftar_kecamatan = mysqli_query($koneksi, "SELECT id, nama_kecamatan FROM kecamatan ORDER BY nama_kecamatan ASC");

$kondisi_kec = '';
$nama_kec_judul = 'Semua Kecamatan';
if (!empty($id_kec_pilih)) {
    $id_aman = mysqli_real_escape_string($koneksi, $id_kec_pilih);
    $kondisi_kec = "AND pasien.id_kecamatan = '$id_aman'";
    $cek_nama = mysqli_query($koneksi, "SELECT nama_kecamatan FROM kecamatan WHERE id = '$id_aman'");
    if (mysqli_num_rows($cek_nama) > 0) {
        $nama_kec_judul = mysqli_fetch_assoc($cek_nama)['nama_kecamatan'];
    }
}

// === BACA DATA PASIEN IMUNISASI — DIURUTKAN DARI YANG TERBARU ===
$tgl_awal_safe = mysqli_real_escape_string($koneksi, $tgl_awal);
$tgl_akhir_safe = mysqli_real_escape_string($koneksi, $tgl_akhir);

$ambil = mysqli_query($koneksi, "
    SELECT pasien.*, kecamatan.nama_kecamatan
    FROM pasien
    LEFT JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id
    WHERE DATE(pasien.tgl_daftar) >= '$tgl_awal_safe' 
      AND DATE(pasien.tgl_daftar) <= '$tgl_akhir_safe'
      AND TRIM(LOWER(pasien.jenis_periksa_baru)) = 'imunisasi'
      $kondisi_kec
    ORDER BY pasien.tgl_daftar DESC, pasien.no_rm DESC
");

// === ✅ URUTAN SESUAI TABEL DI DATA_IMUNISASI.PHP ===
$daftar_imunisasi = [
    'HBO', 'BCG',
    'DPT1', 'POL1', 'RV1', 'PCV1',
    'DPT2', 'POL2', 'RV2', 'PCV2',
    'DPT3', 'POL3', 'PCV3',
    'IPV', 'MR1', 'MR2',
    'JE', 'Td'
];
?>

<style>
.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    border: 1px solid #dee2e6;
    border-radius: 6px;
}
table.table {
    width: 100%;
    margin-bottom: 0;
    border-collapse: collapse;
}
table.table th,
table.table td {
    padding: 6px 4px;
    font-size: 9pt;
    vertical-align: middle;
    text-align: center;
    border: 1px solid #dee2e6;
    white-space: nowrap;
}
table.table th {
    background: #0f766e;
    color: #fff;
    font-weight: 600;
}
table.table td.text-left {
    text-align: left;
}
.judul-laporan {
    text-align: center;
    margin-bottom: 15px;
}
.judul-laporan h4 {
    margin: 0;
    font-weight: bold;
    font-size: 14pt;
}
.judul-laporan p {
    margin: 5px 0;
    font-size: 11pt;
    color: #333;
}
.badge {
    font-size: 8pt;
    padding: 2px 4px;
    background-color: #28a745;
}
table th:nth-child(n+9),
table td:nth-child(n+9) {
    min-width: 36px;
    width: 36px;
}
</style>

<!-- Filter & Tombol -->
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>📋 Laporan Data Imunisasi</span>
        <button onclick="cetakPDF()" class="btn btn-danger btn-sm">📕 PDF</button>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Tanggal Awal</label>
                <input type="date" name="tgl_awal" value="<?=$tgl_awal?>" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" name="tgl_akhir" value="<?=$tgl_akhir?>" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Kecamatan</label>
                <select name="id_kecamatan" class="form-select">
                    <option value="">-- Semua Kecamatan --</option>
                    <?php while ($kec = mysqli_fetch_assoc($daftar_kecamatan)): ?>
                    <option value="<?=$kec['id']?>" <?=($id_kec_pilih == $kec['id']) ? 'selected' : ''?>>
                        <?=htmlspecialchars($kec['nama_kecamatan'])?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
            </div>
        </form>
    </div>
</div>

<!-- AREA CETAK -->
<div id="area-cetak">
    <div class="judul-laporan">
        <h4>LAPORAN IMUNISASI</h4>
        <p>Periode: <?=date('d/m/Y', strtotime($tgl_awal))?> s.d. <?=date('d/m/Y', strtotime($tgl_akhir))?> — Kecamatan: <?=htmlspecialchars($nama_kec_judul)?></p>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-sm" id="tabel-laporan">
            <thead>
                <tr>
                    <th>No</th>
                    <th>No.RM</th>
                    <th>Nama Anak</th>
                    <th>Nama Ortu</th>
                    <th>Tgl Lahir</th>
                    <th>JK</th>
                    <th>Kecamatan</th>
                    <th>Tgl Periksa</th>
                    <?php foreach ($daftar_imunisasi as $jenis): ?>
                    <th><?=$jenis?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while ($data = mysqli_fetch_assoc($ambil)) {
                    $tgl_periksa = !empty($data['tgl_daftar']) ? date('d-m-Y', strtotime($data['tgl_daftar'])) : '-';
                    $tgl_pendek = !empty($data['tgl_daftar']) ? date('d/m', strtotime($data['tgl_daftar'])) : '-';
                    $imun = trim($data['imunisasi'] ?? '');
                    $tercentang = !empty($imun) ? array_map('trim', explode(',', $imun)) : [];

                    $nilai_jk = trim($data['jenis_kelamin'] ?? '');
                    $jenis_kelamin = ($nilai_jk == 'L' || $nilai_jk == 'Laki-laki') ? 'L' : (($nilai_jk == 'P' || $nilai_jk == 'Perempuan') ? 'P' : '-');
                    $nama_ortu = trim($data['nama_suami'] ?? '-');
                    $tgl_lahir = !empty($data['tgl_lahir']) ? date('d-m-Y', strtotime($data['tgl_lahir'])) : '-';
                    $nama_kec = trim($data['nama_kecamatan'] ?? '-');
                ?>
                <tr>
                    <td><?=$no++?></td>
                    <td><?=htmlspecialchars($data['no_rm'])?></td>
                    <td class="text-left"><?=htmlspecialchars($data['nama_lengkap'])?></td>
                    <td class="text-left"><?=htmlspecialchars($nama_ortu)?></td>
                    <td><?=$tgl_lahir?></td>
                    <td><?=$jenis_kelamin?></td>
                    <td class="text-left"><?=htmlspecialchars($nama_kec)?></td>
                    <td><?=$tgl_periksa?></td>
                    <?php foreach ($daftar_imunisasi as $jenis): ?>
                    <td>
                        <?=in_array($jenis, $tercentang) ? "<span class='badge bg-success'>$tgl_pendek</span>" : '-'?>
                    </td>
                    <?php endforeach; ?>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function cetakPDF() {
    window.print();
}
</script>

<style media="print">
@page {
    size: A4 landscape;
    margin: 8mm 4mm;
}
body {
    background: #fff;
    font-size: 8.5pt;
}
form,
.card-header,
.mb-3,
.sidebar,
nav,
header,
.btn,
button {
    display: none !important;
}
.judul-laporan {
    display: block;
    margin-bottom: 8px;
}
.judul-laporan h4 {
    font-size: 13pt;
    text-align: center;
    margin: 0 0 4px;
}
.judul-laporan p {
    font-size: 9.5pt;
    text-align: center;
    margin: 0;
}
.table-responsive {
    overflow: visible !important;
}
table#tabel-laporan {
    width: 100%;
    border-collapse: collapse;
}
table#tabel-laporan th {
    background: #0f766e !important;
    color: #fff !important;
    border: 1px solid #000;
    padding: 4px 2px;
    font-size: 8pt;
}
table#tabel-laporan td {
    border: 1px solid #000;
    padding: 4px 2px;
    font-size: 8pt;
}
table#tabel-laporan th:nth-child(n+9),
table#tabel-laporan td:nth-child(n+9) {
    min-width: 34px;
    width: 34px;
}
table#tabel-laporan thead {
    display: table-header-group;
}
tr {
    page-break-inside: avoid;
}
.badge {
    border: 1px solid #28a745;
    color: #28a745;
    background: transparent;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
.badge {
    border: 1px solid #28a745;
    color: #28a745;
    background: transparent;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>