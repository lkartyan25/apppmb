<?php
require 'config.php';
cek_login();
include 'sidebar.php';


// === DEFAULT: TANGGAL AWAL s.d. AKHIR ===
$tgl_awal = $_GET['tgl_awal'] ?? date('Y-m-01');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');
$id_kec_pilih = $_GET['id_kecamatan'] ?? '';

// === PROSES HAPUS DATA ===
if (isset($_GET['hapus'])) {
    $id_hapus = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    mysqli_query($koneksi, "UPDATE pasien SET 
        imunisasi = NULL, 
        keluhan = NULL, 
        biaya_periksa = NULL, 
        uang_bayar = NULL, 
        jenis_periksa_baru = NULL 
        WHERE id = '$id_hapus'");
    echo "<script>alert('Data berhasil dihapus!'); window.location.href='laporan_imunisasi_hb0.php?tgl_awal=$tgl_awal&tgl_akhir=$tgl_akhir&id_kecamatan=$id_kec_pilih';</script>";
    exit;
}

// === AMBIL DATA FILTER ===
$daftar_kecamatan = mysqli_query($koneksi, "SELECT id, nama_kecamatan FROM kecamatan ORDER BY nama_kecamatan ASC");

$kondisi_kec = '';
$nama_kec_judul = '';
if (!empty($id_kec_pilih)) {
    $id_aman = mysqli_real_escape_string($koneksi, $id_kec_pilih);
    $kondisi_kec = "AND pasien.id_kecamatan = '$id_aman'";
    $cek_nama = mysqli_query($koneksi, "SELECT nama_kecamatan FROM kecamatan WHERE id = '$id_aman'");
    if (mysqli_num_rows($cek_nama) > 0) {
        $nama_kec_judul = mysqli_fetch_assoc($cek_nama)['nama_kecamatan'];
    }
}

// === BACA DATA — FILTER TANGGAL ===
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
?>

<style>
    .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; border: 1px solid #dee2e6; border-radius: 6px; }
    table.table { width: 100%; min-width: 1200px; margin-bottom: 0; }
    table.table th, table.table td { padding: 6px 5px; font-size: 11px; vertical-align: middle; text-align: center; white-space: nowrap; }
    table.table th { background: #0f766e; color: white; font-weight: 600; }
    table.table td.text-left { text-align: left; white-space: normal; }
    .judul-laporan { text-align: center; margin-bottom: 8px; }
    .judul-laporan h4 { margin: 0; font-weight: bold; font-size: 14pt; }
    .judul-laporan p { margin: 4px 0 12px 0; font-size: 11pt; color: #333; }
</style>

<!-- Filter & Tombol Atas (Tetap Tampil di Halaman Web) -->
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>💉 Laporan Imunisasi HB0</span>
        <div class="d-flex gap-2">
            <a href="?tgl_awal=<?=$tgl_awal?>&tgl_akhir=<?=$tgl_akhir?>&id_kecamatan=<?=$id_kec_pilih?>&ekspor_excel=1" class="btn btn-success btn-sm">📄 Excel</a>
            <button onclick="cetakPDF()" class="btn btn-danger btn-sm">📕 PDF</button>
        </div>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Tanggal Awal</label>
                <input type="date" name="tgl_awal" value="<?=$tgl_awal?>" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Tanggal Akhir</label>
                <input type="date" name="tgl_akhir" value="<?=$tgl_akhir?>" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Kecamatan</label>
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

<!-- AREA CETAK: JUDUL + PERIODE + TABEL SAJA -->
<div id="area-cetak">
    <!-- Judul Laporan -->
    <div class="judul-laporan">
        <h4>DATA IMUNISASI HB0</h4>
        <p>Periode: <?=date('d/m/Y', strtotime($tgl_awal))?> s.d. <?=date('d/m/Y', strtotime($tgl_akhir))?>
           <?php if (!empty($nama_kec_judul)): ?> — Kecamatan: <?=htmlspecialchars($nama_kec_judul)?><?php endif; ?>
        </p>
    </div>

    <!-- Tabel Data -->
    <div class="table-responsive">
        <table class="table table-bordered table-sm" id="tabel-laporan">
            <thead>
                <tr>
                    <th width="4%">No</th>
                    <th width="6%">No.RM</th>
                    <th width="10%">Nama Anak</th>
                    <th width="10%">Nama Orang Tua</th>
                    <th width="9%">Tanggal Lahir</th>
                    <th width="4%">JK</th>
                    <th width="10%">Alamat</th>
                    <th width="7%">Kecamatan</th>
                    <th width="9%">Tanggal Imunisasi</th>
                    <th width="6%">HBO</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $daftar_nama = ['HBO'];
            $no = 1;
            while ($data = mysqli_fetch_assoc($ambil)) {
                $tgl = !empty($data['tgl_daftar']) ? date('d-m-Y', strtotime($data['tgl_daftar'])) : '-';
                $tgl_pendek = !empty($data['tgl_daftar']) ? date('d/m', strtotime($data['tgl_daftar'])) : '-';
                $imun = $data['imunisasi'] ?? '';
                $tercentang = explode(', ', $imun);
                $nilai_jk = trim($data['jenis_kelamin'] ?? '');
                $jenis_kelamin = ($nilai_jk == 'L' || $nilai_jk == 'Laki-laki') ? 'L' : (($nilai_jk == 'P' || $nilai_jk == 'Perempuan') ? 'P' : '-');
                $nama_ortu = trim($data['nama_suami'] ?? '-');
                $tgl_lahir = !empty($data['tgl_lahir']) ? date('d-m-Y', strtotime($data['tgl_lahir'])) : '-';
                $alamat = trim($data['alamat'] ?? '-');
                $nama_kec = trim($data['nama_kecamatan'] ?? '-');
            ?>
                <tr>
                    <td><?=$no++?></td>
                    <td><?=$data['no_rm']?></td>
                    <td class="text-left"><?=htmlspecialchars($data['nama_lengkap'])?></td>
                    <td class="text-left"><?=htmlspecialchars($nama_ortu)?></td>
                    <td><?=$tgl_lahir?></td>
                    <td><?=$jenis_kelamin?></td>
                    <td class="text-left"><?=htmlspecialchars($alamat)?></td>
                    <td class="text-left"><?=htmlspecialchars($nama_kec)?></td>
                    <td><?=$tgl?></td>
                    <?php foreach ($daftar_nama as $v): ?>
                    <td><?=in_array($v, $tercentang) ? $tgl_pendek : '-'?></td>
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

<!-- === PENGATURAN CETAK: HANYA JUDUL + PERIODE + TABEL === -->
<style media="print">
    @page {
        size: A4 landscape;
        margin: 10mm 8mm;
    }
    body {
        background: white !important;
        padding: 0 !important;
        font-size: 10pt;
    }
    /* SEMUA DISEMBUNYIKAN KECUALI AREA CETAK */
    form,
    .card-header,
    .mb-3,
    .sidebar,
    nav,
    header,
    .btn,
    .d-flex {
        display: none !important;
    }
    /* JUDUL LAPORAN TAMPIL */
    .judul-laporan {
        display: block !important;
        margin-bottom: 10px;
    }
    .judul-laporan h4 {
        font-size: 14pt;
        font-weight: bold;
        text-align: center;
        margin: 0 0 5px 0;
    }
    .judul-laporan p {
        font-size: 11pt;
        text-align: center;
        margin: 0;
    }
    /* TABEL TAMPIL RAPI */
    .table-responsive {
        overflow: visible !important;
        border: none !important;
        width: 100% !important;
    }
    table#tabel-laporan {
        width: 100% !important;
        min-width: unset !important;
        border-collapse: collapse;
    }
    table#tabel-laporan th {
        background-color: #0f766e !important;
        color: white !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
        border: 1px solid #000;
        padding: 7px 4px !important;
        font-size: 9.5pt;
    }
    table#tabel-laporan td {
        border: 1px solid #000 !important;
        padding: 6px 4px !important;
        font-size: 9.5pt;
    }
    table#tabel-laporan td.text-left {
        text-align: left;
    }
    /* Hindari tabel terpotong antar halaman */
    table { page-break-inside: auto; }
    tr { page-break-inside: avoid; }
    thead { display: table-header-group; }
</style>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>