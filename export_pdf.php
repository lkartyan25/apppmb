<?php
require 'config.php';
cek_login();

// === SANITASI INPUT — AMAN DARI SQL INJECTION ===
$jenis = !empty($_GET['jenis']) ? mysqli_real_escape_string($koneksi, trim($_GET['jenis'])) : '';
$tgl_awal = !empty($_GET['tgl_awal']) ? mysqli_real_escape_string($koneksi, trim($_GET['tgl_awal'])) : '';
$tgl_akhir = !empty($_GET['tgl_akhir']) ? mysqli_real_escape_string($koneksi, trim($_GET['tgl_akhir'])) : '';

// === SUSUN FILTER ===
$where = "WHERE 1=1";
if(!empty($jenis)) $where .= " AND jenis_periksa_baru = '$jenis'";
if(!empty($tgl_awal)) $where .= " AND DATE(tgl_daftar) >= '$tgl_awal'";
if(!empty($tgl_akhir)) $where .= " AND DATE(tgl_daftar) <= '$tgl_akhir'";

// === AMBIL DATA ===
$laporan = mysqli_query($koneksi, "
    SELECT pasien.*, kecamatan.nama_kecamatan 
    FROM pasien 
    JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id 
    $where 
    ORDER BY pasien.tgl_daftar DESC, pasien.id DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Data Pasien</title>
    <style>
        @page {
            size: A4 landscape; /* ⬅ Lanskap agar muat semua kolom */
            margin: 10mm;
        }
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 10px; /* Tulisan sedikit lebih kecil */
            padding: 5px;
            line-height: 1.3;
        }
        h2 {
            text-align: center;
            margin-bottom: 12px;
            font-size: 14px;
            font-weight: bold;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            table-layout: fixed; /* Lebar kolom tetap & rapi */
        }
        th, td {
            border: 1px solid #222;
            padding: 5px 4px;
            vertical-align: middle;
            word-wrap: break-word;
        }
        th {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            font-weight: bold;
        }
        td {
            font-size: 10px;
        }
        /* Warna kecamatan */
        .kec-sumowono   { background-color: #e3f2fd; color: #0d47a1; font-weight: bold; }
        .kec-bandungan  { background-color: #e8f5e9; color: #2e7d32; font-weight: bold; }
        .kec-ambarawa   { background-color: #fff3e0; color: #e65100; font-weight: bold; }
        /* Cetak: pastikan warna muncul */
        @media print {
            body { margin: 0; padding: 0; }
            table { page-break-inside: auto; }
            tr { page-break-inside: avoid; } /* Jangan potong baris */
            th { background-color: #2c3e50 !important; color: white !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .kec-sumowono, .kec-bandungan, .kec-ambarawa { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>

    <h2>LAPORAN DATA PASIEN PMB Siti Shofi'ah</h2>

    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="16%">Nama Pasien</th>
                <th width="14%">Nama Suami</th>
                <th width="9%">Tgl Lahir</th>
                <th width="5%">Umur</th>
                <th width="9%">Tgl Periksa</th>
                <th width="23%">Alamat</th>
                <th width="16%">Kecamatan</th>
            </tr>
        </thead>
        <tbody>
<?php
$no = 1;
while($d = mysqli_fetch_assoc($laporan)){
    // Format tanggal lahir — aman jika kosong
    $tgl_lahir = !empty($d['tgl_lahir']) ? date('d-m-Y', strtotime($d['tgl_lahir'])) : '-';
    // Format tanggal periksa
    $tgl_periksa = !empty($d['tgl_daftar']) ? date('d-m-Y', strtotime($d['tgl_daftar'])) : '-';
    // Hitung umur — aman jika tgl lahir kosong
    $umur = '-';
    if(!empty($d['tgl_lahir'])){
        $tgl_lahir_obj = date_create($d['tgl_lahir']);
        if($tgl_lahir_obj){
            $umur_obj = date_diff($tgl_lahir_obj, date_create('now'));
            $umur = $umur_obj->y . ' Tahun';
        }
    }
    if(!empty($d['umur'])) $umur = trim($d['umur']) . ' Tahun';

    // Tentukan warna kecamatan
    $warna = '';
    $kec = strtolower(trim($d['nama_kecamatan'] ?? ''));
    if($kec === 'sumowono')   $warna = 'kec-sumowono';
    elseif($kec === 'bandungan') $warna = 'kec-bandungan';
    elseif($kec === 'ambarawa')  $warna = 'kec-ambarawa';
?>
            <tr>
                <td align="center"><?=$no++?></td>
                <td><?=htmlspecialchars(trim($d['nama_lengkap'] ?? '-'))?></td>
                <td><?=htmlspecialchars(trim($d['nama_suami'] ?? '-'))?></td>
                <td align="center"><?=$tgl_lahir?></td>
                <td align="center"><?=$umur?></td>
                <td align="center"><?=$tgl_periksa?></td>
                <td><?=htmlspecialchars(trim($d['alamat'] ?? '-'))?></td>
                <td align="center" class="<?=$warna?>"><?=htmlspecialchars(trim($d['nama_kecamatan'] ?? '-'))?></td>
            </tr>
<?php } ?>
        </tbody>
    </table>

    <script>
        window.onload = function(){
            window.print();
        };
    </script>

</body>
</html>