<?php 
require 'config.php'; 
cek_login();
include 'sidebar.php';
include 'header.php';

// === AMBIL DATA DARI TABEL KB ===
$data_kb = mysqli_query($koneksi, "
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
        pasien.biaya_periksa AS biaya,
        kecamatan.nama_kecamatan,
        kb.id AS id_periksa,
        kb.tgl_periksa,
        kb.jenis_kb,
        kb.tekanan_darah,
        kb.berat_badan,
        kb.tb,
        kb.lila,
        kb.jarak_kelahiran,
        kb.anak_terakhir,
        kb.keluhan,
        kb.saran
    FROM kb
    JOIN pasien ON kb.id_pasien = pasien.id
    JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id
    ORDER BY kb.tgl_periksa DESC, kb.id DESC
");

// === FUNGSI UBAH JENIS KELAMIN MENJADI L/P ===
function ubah_jk($nilai){
    $n = strtolower(trim($nilai));
    if($n === 'l' || $n === 'laki-laki' || $n === 'lk') return 'L';
    if($n === 'p' || $n === 'perempuan' || $n === 'pr') return 'P';
    return '-';
}
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>📋 Daftar Riwayat Pemeriksaan KB</span>
        <a href="export_excel_kb.php" class="btn btn-success btn-sm">📁 Ekspor ke Excel</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-sm table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th style="text-align: left;">No RM</th>
                        <th class="nik-lebar" style="text-align: left;">NIK</th>
                        <th class="nama-lebar">Nama Pasien</th>
                        <th class="nama-lebar">Nama Suami</th>
                        <th>JK</th>
                        <th>Tgl Lahir</th>
                        <th>Umur</th>
                        <th>Tgl Periksa</th>
                        <th>Jenis KB</th>
                        <th>TD</th>
                        <th>BB</th>
                        <th>TB</th>
                        <th>LILA</th>
                        <th>Jarak Lahir</th>
                        <th>Anak Terakhir</th>
                        <th>Biaya</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no=1; while($d=mysqli_fetch_assoc($data_kb)){ 
                    $biaya = trim((string)($d['biaya'] ?? '0'));
                    $biaya = is_numeric($biaya) ? (float)$biaya : 0;
                    $jk_lengkap = ubah_jk($d['jenis_kelamin'] ?? '');
                ?>
                    <tr>
                        <td><?=$no++?></td>
                        <td style="text-align: left;"><?=$d['no_rm']?></td>
                        <td class="nik-lebar" style="text-align: left;">
                            <?php
                            $no_ktp = trim((string)$d['no_ktp']);
                            echo ($no_ktp !== '') ? $no_ktp : "-";
                            ?>
                        </td>
                        <td class="nama-lebar fw-medium"><?=$d['nama_pasien']?></td>
                        <td class="nama-lebar"><?=$d['nama_suami']?></td>
                        <td class="fw-bold text-primary"><?=$jk_lengkap?></td>
                        <td><?=!empty($d['tgl_lahir']) ? date('d-m-Y', strtotime($d['tgl_lahir'])) : '-'?></td>
                        <td><?=$d['umur']?> Thn</td>
                        <td><?=!empty($d['tgl_periksa']) ? date('d-m-Y', strtotime($d['tgl_periksa'])) : '-'?></td>
                        <td><?=$d['jenis_kb'] ?? '-'?></td>
                        <td><?=$d['tekanan_darah'] ?? '-'?></td>
                        <td><?=$d['berat_badan'] ?? '-'?></td>
                        <td><?=$d['tb'] ?? '-'?></td>
                        <td><?=$d['lila'] ?? '-'?></td>
                        <td><?=$d['jarak_kelahiran'] ?? '-'?></td>
                        <td><?=!empty($d['anak_terakhir']) ? date('d-m-Y', strtotime($d['anak_terakhir'])) : '-'?></td>
                        <td class="fw-bold text-success">
                            <?= $biaya > 0 ? 'Rp '.number_format($biaya,0,',','.') : '-' ?>
                        </td>
                        <td>
                            <a href="cetak_laporan_kb.php?id=<?=$d['id_periksa']?>" target="_blank" class="btn btn-sm btn-primary">🖨️</a>
                        </td>
                    </tr>
                <?php } ?>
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

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>