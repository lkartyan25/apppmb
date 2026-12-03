<?php
require 'config.php';
cek_login();

// Atur header untuk file CSV
header("Content-Type: text/csv; charset=utf-8");
header("Content-Disposition: attachment; filename=Data_Pemeriksaan_ANC_".date('Ymd').".csv");
header("Cache-Control: no-cache, must-revalidate");

// Tambah tanda BOM agar huruf Indonesia tidak rusak di Excel/Numbers
echo "\xEF\xBB\xBF";

$output = fopen("php://output", "w");

// Baris Judul Kolom
$judul = [
    "No", "No RM", "Nama Pasien", "Nama Suami", 
    "Tgl Lahir", "Umur", "Tgl Periksa", 
    "Usia Kehamilan", "Tekanan Darah", "BB (kg)", "TB (cm)", 
    "HPHT", "LILA (cm)", "DJJ (x/mnt)", "TFU (cm)", "GPA", "HB (g/dL)"
];
fputcsv($output, $judul);

// Ambil & tulis data
$data = mysqli_query($koneksi,"
    SELECT 
        pasien.no_rm, pasien.nama_lengkap, pasien.nama_suami, pasien.tgl_lahir, 
        TIMESTAMPDIFF(YEAR,pasien.tgl_lahir,CURDATE()) AS umur, anc.tgl_periksa,
        anc.usia_kehamilan, anc.tekanan_darah, anc.berat_badan, anc.tb, anc.hpht,
        anc.lila, anc.djj, anc.tfu, anc.gpa, anc.hb
    FROM anc
    JOIN pasien ON anc.id_pasien=pasien.id
    ORDER BY anc.tgl_periksa DESC
");

$no=1;
while($d=mysqli_fetch_assoc($data)){
    $baris = [
        $no++,
        $d['no_rm'],
        $d['nama_lengkap'],
        $d['nama_suami'],
        date('d-m-Y', strtotime($d['tgl_lahir'])),
        $d['umur'],
        date('d-m-Y', strtotime($d['tgl_periksa'])),
        $d['usia_kehamilan'],
        $d['tekanan_darah'],
        $d['berat_badan'],
        $d['tb'],
        !empty($d['hpht']) ? date('d-m-Y', strtotime($d['hpht'])) : '-',
        $d['lila'],
        $d['djj'],
        $d['tfu'],
        $d['gpa'],
        $d['hb']
    ];
    fputcsv($output, $baris);
}

fclose($output);
exit;
?>