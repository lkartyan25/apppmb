<?php
require 'config.php';
cek_login();
include 'sidebar.php';


// === FILTER TANGGAL & KECAMATAN ===
$tgl_awal = $_GET['tgl_awal'] ?? date('Y-m-01');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');
$kecamatan = $_GET['kecamatan'] ?? '';
$tgl_awal_aman = mysqli_real_escape_string($koneksi, $tgl_awal);
$tgl_akhir_aman = mysqli_real_escape_string($koneksi, $tgl_akhir);
$kecamatan_aman = mysqli_real_escape_string($koneksi, $kecamatan);

// === NAMA KECAMATAN FILTER ===
$nama_kec_filter = 'SEMUA KECAMATAN';
if ($kecamatan_aman) {
    $ambil_nama = mysqli_query($koneksi, "SELECT nama_kecamatan FROM kecamatan WHERE id = '$kecamatan_aman'");
    $r = mysqli_fetch_assoc($ambil_nama);
    if ($r) $nama_kec_filter = strtoupper($r['nama_kecamatan']);
}

// === NAMA BULAN ===
$bulan_id = [
    '01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni',
    '07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'
];
$bln = date('m', strtotime($tgl_awal));
$thn = date('Y', strtotime($tgl_awal));
$nama_bulan = $bulan_id[$bln] . ' ' . $thn;
$periode_tanggal = date('d/m/Y', strtotime($tgl_awal)) . ' s.d. ' . date('d/m/Y', strtotime($tgl_akhir));

// === FILTER KECAMATAN ===
$filter_kec = '';
if ($kecamatan_aman) {
    $filter_kec = " AND pasien.id_kecamatan = '$kecamatan_aman'";
}

// === QUERY DATA ===
$sql = "SELECT 
    pasien.id,
    pasien.no_ktp,
    pasien.nama_lengkap,
    pasien.nama_suami,
    pasien.tgl_lahir,
    pasien.alamat,
    pasien.id_kecamatan,
    kecamatan.nama_kecamatan,
    anc.tgl_periksa,
    anc.hpht,
    anc.hpl,
    anc.tb,
    anc.berat_badan,
    anc.tekanan_darah,
    anc.usia_kehamilan,
    anc.lila,
    anc.djj,
    anc.tinggi_pundus AS tfu,
    anc.gpa,
    anc.hb
FROM anc
JOIN pasien ON anc.id_pasien = pasien.id
LEFT JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id
WHERE DATE(anc.tgl_periksa) BETWEEN '$tgl_awal_aman' AND '$tgl_akhir_aman'
$filter_kec
ORDER BY anc.tgl_periksa DESC, anc.id DESC
";
$data = mysqli_query($koneksi, $sql);
$jumlah = mysqli_num_rows($data);
?>

<div class="card mb-3">
<div class="card-header bg-primary text-white">
<h5 class="mb-0">📊 LAPORAN ANC</h5>
</div>
<div class="card-body">
<form method="GET" class="row g-3 align-items-end" id="formFilter">
<div class="col-md-3">
<label class="form-label fw-semibold">Tanggal Awal</label>
<input type="date" name="tgl_awal" value="<?= $tgl_awal ?>" class="form-control">
</div>
<div class="col-md-3">
<label class="form-label fw-semibold">Tanggal Akhir</label>
<input type="date" name="tgl_akhir" value="<?= $tgl_akhir ?>" class="form-control">
</div>
<div class="col-md-3">
<label class="form-label fw-semibold">Kecamatan</label>
<select name="kecamatan" class="form-control">
<option value="">— Semua Kecamatan —</option>
<?php
$opsi_kec = mysqli_query($koneksi, "SELECT id, nama_kecamatan FROM kecamatan ORDER BY nama_kecamatan");
while ($k = mysqli_fetch_assoc($opsi_kec)) {
    $pilih = ($kecamatan_aman == $k['id']) ? 'selected' : '';
    echo "<option value='{$k['id']}' $pilih>{$k['nama_kecamatan']}</option>";
}
?>
</select>
</div>
<div class="col-md-3 d-flex gap-2">
<button type="submit" class="btn btn-primary flex-grow-1">🔍 Tampilkan</button>
<button type="button" onclick="eksporPDF()" class="btn btn-danger flex-grow-1">📄 PDF</button>
</div>
</form>
</div>
</div>

<!-- AREA YANG DI-EXPORT KE PDF -->
<div id="areaLaporan" style="background: #fff; padding: 15px;">
<div style="text-align: center; margin-bottom: 15px;">
<h3 style="margin: 0; padding: 0; text-transform: uppercase; font-size: 18px; font-weight: bold;">LAPORAN ANC PMB SITI SHOFI'AH</h3>
<h4 style="margin: 5px 0; padding: 0; text-transform: uppercase; font-size: 15px; font-weight: 600;"><?= $nama_kec_filter ?></h4>
<p style="margin: 8px 0; padding: 0; font-size: 13px;"><strong>PERIODE:</strong> <?= $nama_bulan ?> (<?= $periode_tanggal ?>)</p>
<hr style="border: 0.5px solid #333; margin: 10px 0;">
</div>

<div style="overflow-x: auto; width: 100%;">
<table style="width: 100%; border-collapse: collapse; font-size: 0.65rem;">
<thead>
<tr style="background-color: #b3d9ff; color: #000; font-weight: 600;">
<th style="border: 0.5px solid #333; padding: 6px 3px; width: 3%; text-align: center;">No</th>
<th style="border: 0.5px solid #333; padding: 6px 3px; width: 14%; text-align: center;">Nama Ibu/Suami</th>
<th style="border: 0.5px solid #333; padding: 6px 3px; width: 4%; text-align: center;">Umur</th>
<th style="border: 0.5px solid #333; padding: 6px 3px; width: 18%; text-align: center;">Alamat</th>
<th style="border: 0.5px solid #333; padding: 6px 3px; width: 8%; text-align: center;">HPHT/HPL</th>
<th style="border: 0.5px solid #333; padding: 6px 3px; width: 4%; text-align: center;">TB</th>
<th style="border: 0.5px solid #333; padding: 6px 3px; width: 4%; text-align: center;">BB</th>
<th style="border: 0.5px solid #333; padding: 6px 3px; width: 5%; text-align: center;">TD</th>
<th style="border: 0.5px solid #333; padding: 6px 3px; width: 4%; text-align: center;">UK</th>
<th style="border: 0.5px solid #333; padding: 6px 3px; width: 4%; text-align: center;">LILA</th>
<th style="border: 0.5px solid #333; padding: 6px 3px; width: 4%; text-align: center;">DJJ</th>
<th style="border: 0.5px solid #333; padding: 6px 3px; width: 4%; text-align: center;">TFU</th>
<th style="border: 0.5px solid #333; padding: 6px 3px; width: 4%; text-align: center;">GPA</th>
<th style="border: 0.5px solid #333; padding: 6px 3px; width: 7%; text-align: center;">Tgl Periksa</th>
<th style="border: 0.5px solid #333; padding: 6px 3px; width: 4%; text-align: center;">HB</th>
<th style="border: 0.5px solid #333; padding: 6px 3px; width: 10%; text-align: center;">NIK</th>
</tr>
</thead>
<tbody>
<?php if ($jumlah == 0): ?>
<tr>
<td colspan="16" style="border: 0.5px solid #333; padding: 10px; text-align: center;">
⚠️ Tidak ada data ANC pada periode ini
</td>
</tr>
<?php else: ?>
<?php 
$no = 1;
while ($d = mysqli_fetch_assoc($data)):
    // === HITUNG UMUR ===
    $umur = '-';
    if (!empty($d['tgl_lahir'])) {
        $umur = date('Y') - date('Y', strtotime($d['tgl_lahir']));
    }

    // === NAMA IBU & SUAMI ===
    $link_riwayat = "riwayat_anc.php?id_pasien=" . ($d['id'] ?? 0);
    $nama_ibu_suami = "<a href='$link_riwayat' target='_blank' style='color: #0d6efd; text-decoration: underline; font-weight: 600;'>" . htmlspecialchars($d['nama_lengkap'] ?? '-') . "</a>";
    if (!empty($d['nama_suami'])) {
        $nama_ibu_suami .= "<br>m. " . htmlspecialchars($d['nama_suami']);
    }

    // === ALAMAT + KECAMATAN ===
    $alamat = trim($d['alamat'] ?? '');
    if ($alamat === '') $alamat = '-';
    $nama_kec = trim($d['nama_kecamatan'] ?? '');
    $alamat_lengkap = $alamat;
    if ($nama_kec !== '') {
        $alamat_lengkap .= ', Kec. ' . $nama_kec;
    }

    // === HPHT / HPL ===
    $hpht = !empty($d['hpht']) ? date('d/m/y', strtotime($d['hpht'])) : '-';
    $hpl = !empty($d['hpl']) ? date('d/m/y', strtotime($d['hpl'])) : '-';
    $hpht_hpl = "$hpht<br>$hpl";

    // === TANGGAL PERIKSA ===
    $tgl_periksa = !empty($d['tgl_periksa']) ? date('d/m/Y', strtotime($d['tgl_periksa'])) : '-';
?>
<tr>
<td style="border: 0.5px solid #333; padding: 5px 3px; text-align: center;"><?= $no++ ?></td>
<td style="border: 0.5px solid #333; padding: 5px 3px; text-align: left;"><?= $nama_ibu_suami ?></td>
<td style="border: 0.5px solid #333; padding: 5px 3px; text-align: center;"><?= $umur ?></td>
<td style="border: 0.5px solid #333; padding: 5px 3px; text-align: left;"><?= htmlspecialchars($alamat_lengkap) ?></td>
<td style="border: 0.5px solid #333; padding: 5px 3px; text-align: center; font-size: 0.6rem;"><?= $hpht_hpl ?></td>
<td style="border: 0.5px solid #333; padding: 5px 3px; text-align: center;"><?= htmlspecialchars($d['tb'] ?? '-') ?></td>
<td style="border: 0.5px solid #333; padding: 5px 3px; text-align: center;"><?= htmlspecialchars($d['berat_badan'] ?? '-') ?></td>
<td style="border: 0.5px solid #333; padding: 5px 3px; text-align: center;"><?= htmlspecialchars($d['tekanan_darah'] ?? '-') ?></td>
<td style="border: 0.5px solid #333; padding: 5px 3px; text-align: center;">
<?php
$uk = $d['usia_kehamilan'] ?? '-';
if ($uk !== '-') {
    $uk = preg_replace('/\s*(Minggu|Hari)\s*/i', '', $uk);
    $uk = trim($uk);
    $uk = preg_replace('/\s*0+$/', '', $uk);
    $uk = trim($uk);
}
echo htmlspecialchars($uk);
?>
</td>
<td style="border: 0.5px solid #333; padding: 5px 3px; text-align: center;"><?= htmlspecialchars($d['lila'] ?? '-') ?></td>
<td style="border: 0.5px solid #333; padding: 5px 3px; text-align: center;"><?= htmlspecialchars($d['djj'] ?? '-') ?></td>
<td style="border: 0.5px solid #333; padding: 5px 3px; text-align: center;"><?= htmlspecialchars($d['tfu'] ?? '-') ?></td>
<td style="border: 0.5px solid #333; padding: 5px 3px; text-align: center;"><?= htmlspecialchars($d['gpa'] ?? '-') ?></td>
<td style="border: 0.5px solid #333; padding: 5px 3px; text-align: center; font-size: 0.65rem;"><?= $tgl_periksa ?></td>
<td style="border: 0.5px solid #333; padding: 5px 3px; text-align: center;"><?= htmlspecialchars($d['hb'] ?? '-') ?></td>
<td style="border: 0.5px solid #333; padding: 5px 3px; text-align: center; font-size: 0.65rem;"><?= htmlspecialchars($d['no_ktp'] ?? '-') ?></td>
</tr>
<?php endwhile; ?>
<?php endif; ?>
</tbody>
</table>
</div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function eksporPDF() {
    const elemen = document.getElementById('areaLaporan');
    const opsi = {
        margin: [5, 5, 5, 5],
        filename: 'Laporan_ANC_<?= date("d-m-Y", strtotime($tgl_awal)) ?>.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2, useCORS: true },
        jsPDF: { unit: 'mm', format: 'A4', orientation: 'landscape' }
    };
    html2pdf().set(opsi).from(elemen).save();
}
</script>

<style>
#areaLaporan { background: #fff; }
@media print {
    form, .card-header, .btn { display: none !important; }
    @page { size: A4 landscape; margin: 10mm; }
}
</style>
</body>
</html>