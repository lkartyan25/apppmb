<?php
require 'config.php';
cek_login();
include 'sidebar.php';
include 'header_tanpacari.php';

// === DEFAULT: TANGGAL AWAL & AKHIR BULAN INI ===
$tgl_awal = $_GET['tgl_awal'] ?? date('Y-m-01');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');
$id_kec_pilih = $_GET['id_kecamatan'] ?? '';

// === FUNGSI TAMPIL TANGGAL VAKSIN ===
function tgl_vaksin($kolom){
    if(!empty($kolom) && $kolom != '0000-00-00'){
        return "<span class='badge bg-success text-white text-xs'>".date('d/m', strtotime($kolom))."</span>";
    }
    return "<span class='text-muted'>-</span>";
}

// === PROSES HAPUS DATA ===
if(isset($_GET['hapus'])){
    $id_hapus = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM imunisasi WHERE id = '$id_hapus'");
    echo "<script>alert('✅ Data berhasil dihapus!'); 
    window.location.href='data_imunisasi.php?tgl_awal=$tgl_awal&tgl_akhir=$tgl_akhir&id_kecamatan=$id_kec_pilih';</script>";
    exit;
}

// === PROSES EKSPOR EXCEL ===
if(isset($_GET['ekspor_excel'])){
    $tgl_awal_judul = date('d-m-Y', strtotime($tgl_awal));
    $tgl_akhir_judul = date('d-m-Y', strtotime($tgl_akhir));
    $nama_kec_judul = '';
    $kondisi_kec = '';
    if(!empty($id_kec_pilih)){
        $id_aman = mysqli_real_escape_string($koneksi, $id_kec_pilih);
        $kondisi_kec = "AND pasien.id_kecamatan = '$id_aman'";
        $cek_nama = mysqli_query($koneksi, "SELECT nama_kecamatan FROM kecamatan WHERE id = '$id_aman'");
        if(mysqli_num_rows($cek_nama) > 0){
            $nama_kec_judul = " - ".mysqli_fetch_assoc($cek_nama)['nama_kecamatan'];
        }
    }

    // === AMBIL DATA DARI TABEL imunisasi ===
    $ambil = mysqli_query($koneksi, "
        SELECT imunisasi.*, pasien.no_rm, pasien.nama_lengkap, pasien.nama_suami, 
               pasien.tgl_lahir, pasien.jenis_kelamin, pasien.id_kecamatan,
               kecamatan.nama_kecamatan
        FROM imunisasi
        INNER JOIN pasien ON imunisasi.id_pasien = pasien.id
        LEFT JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id
        WHERE DATE(imunisasi.tgl_periksa) BETWEEN '$tgl_awal' AND '$tgl_akhir'
              $kondisi_kec
        ORDER BY imunisasi.tgl_periksa DESC, pasien.no_rm ASC
    ");

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Data_Imunisasi_$tgl_awal_judul_sd_$tgl_akhir_judul$nama_kec_judul.xls");
    header("Cache-Control: no-cache, must-revalidate");
?>
<style>table,th,td{border:1px solid #333; padding:4px; font-family:Arial; font-size:11px;}</style>
<table>
    <tr><th colspan="28">DATA IMUNISASI PERIODE: <?=date('d/m/Y',strtotime($tgl_awal))?> s.d. <?=date('d/m/Y',strtotime($tgl_akhir))?> <?=$nama_kec_judul?></th></tr>
    <tr>
        <th>No</th><th>No.RM</th><th>Nama Pasien</th><th>Nama Ortu</th><th>Tgl Lahir</th><th>JK</th>
        <th>Kecamatan</th><th>Tgl Periksa</th>
        <th>HBO</th><th>BCG</th><th>DPT1</th><th>POL1</th><th>RV1</th><th>PCV1</th>
        <th>DPT2</th><th>POL2</th><th>RV2</th><th>PCV2</th><th>DPT3</th><th>POL3</th>
        <th>POL4</th><th>IPV1</th><th>Campak</th><th>IPV2</th><th>PCV3</th><th>DPT Lnj</th><th>Campak Lnj</th>
        <th>Keterangan</th><th>Biaya</th>
    </tr>
<?php 
$no=1; 
while($data=mysqli_fetch_assoc($ambil)){ 
    $tgl=date('d/m/Y', strtotime($data['tgl_periksa']));
    $biaya = number_format($data['biaya_periksa']??0,0,',','.');
    $nilai_jk = trim($data['jenis_kelamin'] ?? '');
    $jenis_kelamin = $nilai_jk == 'L' || $nilai_jk == 'Laki-laki' ? 'Lk' : ($nilai_jk == 'P' || $nilai_jk == 'Perempuan' ? 'Pr' : '-');
?>
    <tr>
        <td><?=$no++?></td>
        <td><?=$data['no_rm']?></td>
        <td><?=htmlspecialchars($data['nama_lengkap'])?></td>
        <td><?=htmlspecialchars(trim($data['nama_suami'] ?? '-'))?></td>
        <td><?=!empty($data['tgl_lahir'])?date('d-m-Y',strtotime($data['tgl_lahir'])):'-'?></td>
        <td><?=$jenis_kelamin?></td>
        <td><?=htmlspecialchars(trim($data['nama_kecamatan'] ?? '-'))?></td>
        <td><?=$tgl?></td>
        <td><?=tgl_vaksin($data['hbo'])?></td>
        <td><?=tgl_vaksin($data['bcg'])?></td>
        <td><?=tgl_vaksin($data['dpt_hb_hib_1'])?></td>
        <td><?=tgl_vaksin($data['pol_1'])?></td>
        <td><?=tgl_vaksin($data['rv_1'])?></td>
        <td><?=tgl_vaksin($data['pcv_1'])?></td>
        <td><?=tgl_vaksin($data['dpt_hb_hib_2'])?></td>
        <td><?=tgl_vaksin($data['pol_2'])?></td>
        <td><?=tgl_vaksin($data['rv_2'])?></td>
        <td><?=tgl_vaksin($data['pcv_2'])?></td>
        <td><?=tgl_vaksin($data['dpt_hb_hib_3'])?></td>
        <td><?=tgl_vaksin($data['pol_3'])?></td>
        <td><?=tgl_vaksin($data['pol_4'])?></td>
        <td><?=tgl_vaksin($data['ipv_1'])?></td>
        <td><?=tgl_vaksin($data['campak'])?></td>
        <td><?=tgl_vaksin($data['ipv_2'])?></td>
        <td><?=tgl_vaksin($data['pcv_3'])?></td>
        <td><?=tgl_vaksin($data['dpt_hb_hib_lanjut'])?></td>
        <td><?=tgl_vaksin($data['campak_lanjut'])?></td>
        <td><?=htmlspecialchars(substr($data['keterangan']??'-',0,30))?></td>
        <td>Rp <?=$biaya?></td>
    </tr>
<?php } ?>
</table>
<?php exit; }

// === AMBIL DATA KECAMATAN ===
$daftar_kecamatan = mysqli_query($koneksi, "SELECT id, nama_kecamatan FROM kecamatan ORDER BY nama_kecamatan ASC");
$kondisi_kec = '';
$nama_kec_judul = '';
if(!empty($id_kec_pilih)){
    $id_aman = mysqli_real_escape_string($koneksi, $id_kec_pilih);
    $kondisi_kec = "AND pasien.id_kecamatan = '$id_aman'";
    $cek_nama = mysqli_query($koneksi, "SELECT nama_kecamatan FROM kecamatan WHERE id = '$id_aman'");
    if(mysqli_num_rows($cek_nama) > 0){
        $nama_kec_judul = mysqli_fetch_assoc($cek_nama)['nama_kecamatan'];
    }
}

// === AMBIL DATA DARI TABEL imunisasi ===
$ambil = mysqli_query($koneksi, "
    SELECT imunisasi.*, pasien.no_rm, pasien.nama_lengkap, pasien.nama_suami, 
           pasien.tgl_lahir, pasien.jenis_kelamin, pasien.id_kecamatan,
           kecamatan.nama_kecamatan
    FROM imunisasi
    INNER JOIN pasien ON imunisasi.id_pasien = pasien.id
    LEFT JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id
    WHERE DATE(imunisasi.tgl_periksa) BETWEEN '$tgl_awal' AND '$tgl_akhir'
          $kondisi_kec
    ORDER BY imunisasi.tgl_periksa DESC, pasien.no_rm ASC
");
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
    min-width: 1600px;
    margin-bottom: 0;
}
table.table th,
table.table td {
    padding: 6px 4px;
    font-size: 11px;
    vertical-align: middle;
    text-align: center;
    white-space: nowrap;
}
table.table th {
    background: #4f46e5;
    color: white;
    font-weight: 600;
}
table.table td.text-left { text-align: left; white-space: normal; }
.badge { font-size: 10px; padding: 2px 4px; }
.text-xs { font-size: 10px; }
.uang { font-weight: 600; color: #059669; white-space: nowrap; }
input[type="date"] { cursor: pointer; }
</style>

<!-- Filter & Tombol Atas -->
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>💉 Data Imunisasi Pasien</span>
        <div class="d-flex gap-2">
            <a href="?tgl_awal=<?=$tgl_awal?>&tgl_akhir=<?=$tgl_akhir?>&id_kecamatan=<?=$id_kec_pilih?>&ekspor_excel=1" class="btn btn-success btn-sm">📄 Excel</a>
            <button onclick="cetakPDF()" class="btn btn-danger btn-sm">📕 PDF</button>
        </div>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-semibold">📅 Tanggal Awal</label>
                <input type="date" name="tgl_awal" value="<?=$tgl_awal?>" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">📅 Tanggal Akhir</label>
                <input type="date" name="tgl_akhir" value="<?=$tgl_akhir?>" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Kecamatan</label>
                <select name="id_kecamatan" class="form-select">
                    <option value="">-- Semua Kecamatan --</option>
                    <?php while($kec = mysqli_fetch_assoc($daftar_kecamatan)): ?>
                    <option value="<?=$kec['id']?>" <?=($id_kec_pilih == $kec['id'])?'selected':''?>>
                        <?=htmlspecialchars($kec['nama_kecamatan'])?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">🔍 Tampilkan</button>
                <a href="data_imunisasi.php" class="btn btn-outline-secondary">↩️ Reset</a>
            </div>
        </form>
        <small class="d-block mt-2 text-muted">
            📆 Periode: <strong><?=date('d/m/Y', strtotime($tgl_awal))?></strong> s.d. <strong><?=date('d/m/Y', strtotime($tgl_akhir))?></strong>
            <?php if(!empty($id_kec_pilih)): ?>
                / Kecamatan: <strong><?=$nama_kec_judul?></strong>
            <?php else: ?>
                / <strong>Semua Kecamatan</strong>
            <?php endif; ?>
        </small>
    </div>
</div>

<!-- Tabel Data Imunisasi -->
<div class="card" id="area-cetak">
    <div class="card-header">Daftar Riwayat Imunisasi</div>
    <div class="card-body p-0">
        <div class="table-responsive p-3">
            <table class="table table-bordered table-sm table-striped table-hover">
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
                        <th>HBO</th>
                        <th>BCG</th>
                        <th>DPT1</th>
                        <th>POL1</th>
                        <th>RV1</th>
                        <th>PCV1</th>
                        <th>DPT2</th>
                        <th>POL2</th>
                        <th>RV2</th>
                        <th>PCV2</th>
                        <th>DPT3</th>
                        <th>POL3</th>
                        <th>POL4</th>
                        <th>IPV1</th>
                        <th>Campak</th>
                        <th>IPV2</th>
                        <th>PCV3</th>
                        <th>DPT Lnj</th>
                        <th>Campak Lnj</th>
                        <th>Ket</th>
                        <th>Biaya</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
<?php 
$no=1; 
while($data=mysqli_fetch_assoc($ambil)){ 
    $biaya = number_format($data['biaya_periksa']??0,0,',','.');
    $nilai_jk = trim($data['jenis_kelamin'] ?? '');
    $jenis_kelamin = $nilai_jk == 'L' || $nilai_jk == 'Laki-laki' ? 'L' : ($nilai_jk == 'P' || $nilai_jk == 'Perempuan' ? 'P' : '-');
    $nama_ortu = trim($data['nama_suami'] ?? '-');
?>
                    <tr>
                        <td><?=$no++?></td>
                        <td><?=$data['no_rm']?></td>
                        <td class="text-left"><?=htmlspecialchars($data['nama_lengkap'])?></td>
                        <td class="text-left"><?=htmlspecialchars($nama_ortu)?></td>
                        <td><?=!empty($data['tgl_lahir'])?date('d-m-Y',strtotime($data['tgl_lahir'])):'-'?></td>
                        <td><?=$jenis_kelamin?></td>
                        <td class="text-left"><?=htmlspecialchars(trim($data['nama_kecamatan'] ?? '-'))?></td>
                        <td><?=date('d-m-Y',strtotime($data['tgl_periksa']))?></td>
                        <td><?=tgl_vaksin($data['hbo'])?></td>
                        <td><?=tgl_vaksin($data['bcg'])?></td>
                        <td><?=tgl_vaksin($data['dpt_hb_hib_1'])?></td>
                        <td><?=tgl_vaksin($data['pol_1'])?></td>
                        <td><?=tgl_vaksin($data['rv_1'])?></td>
                        <td><?=tgl_vaksin($data['pcv_1'])?></td>
                        <td><?=tgl_vaksin($data['dpt_hb_hib_2'])?></td>
                        <td><?=tgl_vaksin($data['pol_2'])?></td>
                        <td><?=tgl_vaksin($data['rv_2'])?></td>
                        <td><?=tgl_vaksin($data['pcv_2'])?></td>
                        <td><?=tgl_vaksin($data['dpt_hb_hib_3'])?></td>
                        <td><?=tgl_vaksin($data['pol_3'])?></td>
                        <td><?=tgl_vaksin($data['pol_4'])?></td>
                        <td><?=tgl_vaksin($data['ipv_1'])?></td>
                        <td><?=tgl_vaksin($data['campak'])?></td>
                        <td><?=tgl_vaksin($data['ipv_2'])?></td>
                        <td><?=tgl_vaksin($data['pcv_3'])?></td>
                        <td><?=tgl_vaksin($data['dpt_hb_hib_lanjut'])?></td>
                        <td><?=tgl_vaksin($data['campak_lanjut'])?></td>
                        <td class="text-left small"><?=htmlspecialchars(substr($data['keterangan']??'-',0,20))?></td>
                        <td class="uang">Rp <?=$biaya?></td>
                        <td>
                            <a href="catat_imunisasi.php?id_pasien=<?=$data['id_pasien']?>&tgl=<?=$data['tgl_periksa']?>" class="btn btn-sm btn-primary py-0 px-1 mb-1">Ubah</a>
                            <a href="?tgl_awal=<?=$tgl_awal?>&tgl_akhir=<?=$tgl_akhir?>&id_kecamatan=<?=$id_kec_pilih?>&hapus=<?=$data['id']?>" 
                               class="btn btn-sm btn-danger py-0 px-1"
                               onclick="return confirm('Yakin hapus?')">Hapus</a>
                        </td>
                    </tr>
<?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function cetakPDF(){
    window.print();
}
</script>

<style media="print">
@page {
    size: A4 landscape;
    margin: 8mm;
}
form, .card-header .btn, td:last-child, th:last-child, .sidebar { display: none !important; }
.card { box-shadow: none !important; border: none !important; }
.table th { background-color: #5d5a9a !important; color: white !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
.badge { border:1px solid #28a745; color: #28a745 !important; background:transparent !important; }
body { background: white !important; padding: 0 !important; font-size: 10pt; }
.table-responsive { overflow: visible !important; border: none !important; }
table { page-break-inside: auto; }
tr { page-break-inside: avoid; }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>