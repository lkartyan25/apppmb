<?php
require 'config.php';
cek_login();
include 'sidebar.php';
include 'header_tanpacari.php';

// Ambil parameter
$id_pasien = $_GET['id_pasien'] ?? '';
$tgl = $_GET['tgl'] ?? date('Y-m-d');

// Ambil data pasien
$pasien = null;
if(!empty($id_pasien)){
    $id_aman = mysqli_real_escape_string($koneksi, $id_pasien);
    $ambil = mysqli_query($koneksi, "
        SELECT pasien.*, kecamatan.nama_kecamatan 
        FROM pasien 
        LEFT JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id
        WHERE pasien.id = '$id_aman'
    ");
    $pasien = mysqli_fetch_assoc($ambil);
}
if(!$pasien){
    echo "<script>alert('⚠️ Data pasien tidak ditemukan!');location='index.php';</script>";
    exit;
}

// === AMBIL DATA IMUNISASI TERAKHIR DARI TABEL imunisasi ===
$imun_terakhir = [];
$ambil_imun = mysqli_query($koneksi, "SELECT * FROM imunisasi WHERE id_pasien = '$id_aman' ORDER BY tgl_periksa DESC, id DESC LIMIT 1");
if(mysqli_num_rows($ambil_imun) > 0){
    $imun_terakhir = mysqli_fetch_assoc($ambil_imun);
}

// === FUNGSI HITUNG UMUR ===
function hitung_lengkap($tgl_lahir){
    if(empty($tgl_lahir) || $tgl_lahir == '0000-00-00') return '-';
    $lahir = new DateTime($tgl_lahir);
    $sekarang = new DateTime();
    $diff = $sekarang->diff($lahir);
    return $diff->y . ' Thn, ' . $diff->m . ' Bln, ' . $diff->d . ' Hr';
}
$umur_lengkap = hitung_lengkap($pasien['tgl_lahir'] ?? '');

// === PROSES SIMPAN KE TABEL imunisasi ===
if(isset($_POST['simpan'])){
    $id     = intval($_POST['id_pasien']);
    $tgl_periksa = mysqli_real_escape_string($koneksi, trim($_POST['tgl_periksa']));
    $keterangan = mysqli_real_escape_string($koneksi, trim($_POST['keterangan'] ?? ''));

    // Tanggal periksa untuk vaksin yang dicentang
    $tgl_vaksin = $tgl_periksa;

    // Siapkan nilai setiap vaksin
    $hbo = !empty($_POST['HBO']) ? "'$tgl_vaksin'" : 'NULL';
    $bcg = !empty($_POST['BCG']) ? "'$tgl_vaksin'" : 'NULL';
    $dpt1 = !empty($_POST['DPT1']) ? "'$tgl_vaksin'" : 'NULL';
    $pol1 = !empty($_POST['POL1']) ? "'$tgl_vaksin'" : 'NULL';
    $rv1 = !empty($_POST['RV1']) ? "'$tgl_vaksin'" : 'NULL';
    $pcv1 = !empty($_POST['PCV1']) ? "'$tgl_vaksin'" : 'NULL';
    $dpt2 = !empty($_POST['DPT2']) ? "'$tgl_vaksin'" : 'NULL';
    $pol2 = !empty($_POST['POL2']) ? "'$tgl_vaksin'" : 'NULL';
    $rv2 = !empty($_POST['RV2']) ? "'$tgl_vaksin'" : 'NULL';
    $pcv2 = !empty($_POST['PCV2']) ? "'$tgl_vaksin'" : 'NULL';
    $dpt3 = !empty($_POST['DPT3']) ? "'$tgl_vaksin'" : 'NULL';
    $pol3 = !empty($_POST['POL3']) ? "'$tgl_vaksin'" : 'NULL';
    $pol4 = !empty($_POST['POL4']) ? "'$tgl_vaksin'" : 'NULL';
    $ipv1 = !empty($_POST['IPV1']) ? "'$tgl_vaksin'" : 'NULL';
    $campak = !empty($_POST['CAMPAK']) ? "'$tgl_vaksin'" : 'NULL';
    $ipv2 = !empty($_POST['IPV2']) ? "'$tgl_vaksin'" : 'NULL';
    $pcv3 = !empty($_POST['PCV3']) ? "'$tgl_vaksin'" : 'NULL';
    $dpt_lanjut = !empty($_POST['DPT_LANJUT']) ? "'$tgl_vaksin'" : 'NULL';
    $campak_lanjut = !empty($_POST['CAMPAK_LANJUT']) ? "'$tgl_vaksin'" : 'NULL';

    // Biaya & Pembayaran
    $biaya       = mysqli_real_escape_string($koneksi, trim($_POST['biaya'] ?? 0));
    $uang_bayar  = mysqli_real_escape_string($koneksi, trim($_POST['uang_bayar'] ?? 0));
    $uang_kembalian = $uang_bayar - $biaya;

    // === SIMPAN KE TABEL imunisasi ===
    $simpan = mysqli_query($koneksi, "INSERT INTO imunisasi (
        id_pasien, tgl_periksa,
        hbo, bcg, dpt_hb_hib_1, pol_1, rv_1, pcv_1,
        dpt_hb_hib_2, pol_2, rv_2, pcv_2,
        dpt_hb_hib_3, pol_3, pol_4, ipv_1, campak, ipv_2, pcv_3,
        dpt_hb_hib_lanjut, campak_lanjut,
        keterangan, biaya_periksa, uang_bayar
    ) VALUES (
        '$id', '$tgl_periksa',
        $hbo, $bcg, $dpt1, $pol1, $rv1, $pcv1,
        $dpt2, $pol2, $rv2, $pcv2,
        $dpt3, $pol3, $pol4, $ipv1, $campak, $ipv2, $pcv3,
        $dpt_lanjut, $campak_lanjut,
        '$keterangan', '$biaya', '$uang_bayar'
    )") or die("❌ Error Simpan: " . mysqli_error($koneksi));

    if($simpan){
        echo "<script>
            alert('✅ Data Imunisasi Berhasil Disimpan!\\nBiaya: Rp ".number_format($biaya,0,',','.')."\\nUang Bayar: Rp ".number_format($uang_bayar,0,',','.')."\\nKembalian: Rp ".number_format($uang_kembalian,0,',','.')."');
            window.location.href = 'data_imunisasi.php';
        </script>";
        exit;
    }
}

// === FUNGSI CEK SUDAH DIBERIKAN ===
function sudah_imunisasi($nama, $data){
    if(empty($data)) return ['checked' => '', 'warna' => ''];
    $kolom_map = [
        'HBO' => 'hbo', 'BCG' => 'bcg', 'DPT1' => 'dpt_hb_hib_1',
        'POL1' => 'pol_1', 'RV1' => 'rv_1', 'PCV1' => 'pcv_1',
        'DPT2' => 'dpt_hb_hib_2', 'POL2' => 'pol_2', 'RV2' => 'rv_2', 'PCV2' => 'pcv_2',
        'DPT3' => 'dpt_hb_hib_3', 'POL3' => 'pol_3', 'POL4' => 'pol_4',
        'IPV1' => 'ipv_1', 'CAMPAK' => 'campak', 'IPV2' => 'ipv_2', 'PCV3' => 'pcv_3',
        'DPT_LANJUT' => 'dpt_hb_hib_lanjut', 'CAMPAK_LANJUT' => 'campak_lanjut'
    ];
    $k = $kolom_map[$nama] ?? '';
    $tercentang = !empty($data[$k]) ? 'checked' : '';
    $warna = !empty($data[$k]) ? 'style="color: red; font-weight: 600;"' : '';
    return ['checked' => $tercentang, 'warna' => $warna];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Catat Imunisasi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.kartu-atas {
    background: linear-gradient(135deg, #e8fff3, #626c67);
    border-left: 2px solid #3b443e;
    border-radius: 8px;
    padding: 20px 22px;
    margin-bottom: 25px;
}
.form-check-input { width: 18px; height: 18px; margin-top: 3px; cursor: pointer; }
.form-check-label { font-size: 0.95rem; padding-left: 6px; cursor: pointer; }
.baris-imun { margin-bottom: 10px; }
.kotak-imun { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px 20px; margin-bottom: 20px; }
.kotak-bayar { background: #fffbeb; border: 1px solid #fcd34d; border-radius: 8px; padding: 18px 20px; margin-top: 20px; }
.label-bayar { font-weight: 600; color: #92400e; }
</style>
</head>
<body>

<div class="kartu-atas">
    <div class="row">
        <div class="col-md-3"><strong>No RM</strong>            &nbsp;&nbsp;: <?= htmlspecialchars($pasien['no_rm']) ?></div>
        <div class="col-md-4"><strong>Nama Anak</strong>      &nbsp;&nbsp;: <?= htmlspecialchars($pasien['nama_lengkap'])?> .AN </div>
        <div class="col-md-5"><strong>Nama Orang Tua</strong>   &nbsp;&nbsp;: <?= htmlspecialchars($pasien['nama_suami'] ?? '-') ?></div>
        <div class="col-md-3 mt-2"><strong>Umur</strong>         &nbsp;&nbsp;: <?= $umur_lengkap ?></div>
        <div class="col-md-4 mt-2"><strong>Tanggal Lahir</strong>&nbsp;&nbsp;: <?= !empty($pasien['tgl_lahir']) ? date('d-m-Y', strtotime($pasien['tgl_lahir'])) : '-' ?></div>
    </div>
</div>

<form method="POST">
    <input type="hidden" name="id_pasien" value="<?=$pasien['id']?>">

    <div class="mb-4">
        <label class="form-label fw-semibold">Tanggal Imunisasi</label>
        <input type="date" name="tgl_periksa" class="form-control" value="<?=$tgl?>" required>
    </div>

    <div class="kotak-imun">
        <h5 class="text-success mb-3">✅ Pemberian Imunisasi (Centang jika sudah diberikan)</h5>
        <div class="row baris-imun">
            <div class="col-md-3">
                <?php $s = sudah_imunisasi('HBO', $imun_terakhir); ?>
                <div class="form-check"><input class="form-check-input" type="checkbox" name="HBO" value="HBO" id="i1" <?=$s['checked']?>><label class="form-check-label" for="i1" <?=$s['warna']?>>HBO</label></div>
                <?php $s = sudah_imunisasi('RV1', $imun_terakhir); ?>
                <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="RV1" value="RV 1" id="i2" <?=$s['checked']?>><label class="form-check-label" for="i2" <?=$s['warna']?>>RV 1</label></div>
                <?php $s = sudah_imunisasi('RV2', $imun_terakhir); ?>
                <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="RV2" value="RV 2" id="i3" <?=$s['checked']?>><label class="form-check-label" for="i3" <?=$s['warna']?>>RV 2</label></div>
                <?php $s = sudah_imunisasi('POL4', $imun_terakhir); ?>
                <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="POL4" value="POL 4" id="i4" <?=$s['checked']?>><label class="form-check-label" for="i4" <?=$s['warna']?>>POL 4</label></div>
                <?php $s = sudah_imunisasi('PCV3', $imun_terakhir); ?>
                <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="PCV3" value="PCV 3" id="i5" <?=$s['checked']?>><label class="form-check-label" for="i5" <?=$s['warna']?>>PCV 3</label></div>
            </div>
            <div class="col-md-3">
                <?php $s = sudah_imunisasi('BCG', $imun_terakhir); ?>
                <div class="form-check"><input class="form-check-input" type="checkbox" name="BCG" value="BCG" id="i6" <?=$s['checked']?>><label class="form-check-label" for="i6" <?=$s['warna']?>>BCG</label></div>
                <?php $s = sudah_imunisasi('PCV1', $imun_terakhir); ?>
                <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="PCV1" value="PCV 1" id="i7" <?=$s['checked']?>><label class="form-check-label" for="i7" <?=$s['warna']?>>PCV 1</label></div>
                <?php $s = sudah_imunisasi('PCV2', $imun_terakhir); ?>
                <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="PCV2" value="PCV 2" id="i8" <?=$s['checked']?>><label class="form-check-label" for="i8" <?=$s['warna']?>>PCV 2</label></div>
                <?php $s = sudah_imunisasi('IPV1', $imun_terakhir); ?>
                <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="IPV1" value="IPV 1" id="i9" <?=$s['checked']?>><label class="form-check-label" for="i9" <?=$s['warna']?>>IPV 1</label></div>
            </div>
            <div class="col-md-3">
                <?php $s = sudah_imunisasi('DPT1', $imun_terakhir); ?>
                <div class="form-check"><input class="form-check-input" type="checkbox" name="DPT1" value="DPT-HB-Hib-1" id="i10" <?=$s['checked']?>><label class="form-check-label" for="i10" <?=$s['warna']?>>DPT-HB-Hib-1</label></div>
                <?php $s = sudah_imunisasi('DPT2', $imun_terakhir); ?>
                <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="DPT2" value="DPT-HB-Hib-2" id="i11" <?=$s['checked']?>><label class="form-check-label" for="i11" <?=$s['warna']?>>DPT-HB-Hib-2</label></div>
                <?php $s = sudah_imunisasi('DPT3', $imun_terakhir); ?>
                <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="DPT3" value="DPT-HB-Hib-3" id="i12" <?=$s['checked']?>><label class="form-check-label" for="i12" <?=$s['warna']?>>DPT-HB-Hib-3</label></div>
                <?php $s = sudah_imunisasi('DPT_LANJUT', $imun_terakhir); ?>
                <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="DPT_LANJUT" value="DPT-HB-Hib-LANJUT" id="i13" <?=$s['checked']?>><label class="form-check-label" for="i13" <?=$s['warna']?>>DPT-HB-Hib-LANJUT</label></div>
            </div>
            <div class="col-md-3">
                <?php $s = sudah_imunisasi('POL1', $imun_terakhir); ?>
                <div class="form-check"><input class="form-check-input" type="checkbox" name="POL1" value="POL 1" id="i14" <?=$s['checked']?>><label class="form-check-label" for="i14" <?=$s['warna']?>>POL 1</label></div>
                <?php $s = sudah_imunisasi('POL2', $imun_terakhir); ?>
                <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="POL2" value="POL 2" id="i15" <?=$s['checked']?>><label class="form-check-label" for="i15" <?=$s['warna']?>>POL 2</label></div>
                <?php $s = sudah_imunisasi('POL3', $imun_terakhir); ?>
                <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="POL3" value="POL 3" id="i16" <?=$s['checked']?>><label class="form-check-label" for="i16" <?=$s['warna']?>>POL 3</label></div>
                <?php $s = sudah_imunisasi('IPV2', $imun_terakhir); ?>
                <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="IPV2" value="IPV 2" id="i17" <?=$s['checked']?>><label class="form-check-label" for="i17" <?=$s['warna']?>>IPV 2</label></div>
                <?php $s = sudah_imunisasi('CAMPAK', $imun_terakhir); ?>
                <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="CAMPAK" value="CAMPAK" id="i18" <?=$s['checked']?>><label class="form-check-label" for="i18" <?=$s['warna']?>>CAMPAK</label></div>
                <?php $s = sudah_imunisasi('CAMPAK_LANJUT', $imun_terakhir); ?>
                <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="CAMPAK_LANJUT" value="CAMPAK LANJUT" id="i19" <?=$s['checked']?>><label class="form-check-label" for="i19" <?=$s['warna']?>>CAMPAK LANJUT</label></div>
            </div>
        </div>
    </div>

    <!-- ✅ KETERANGAN DENGAN ISIAN DEFAULT -->
    <div class="mb-4">
        <label class="form-label fw-semibold">Keterangan Tambahan</label>
        <textarea name="keterangan" class="form-control" rows="4" placeholder="Misal: kondisi anak sehat, tidak ada reaksi, dll...">Kondisi Anak Sehat</textarea>
    </div>

    <!-- BAGIAN BIAYA & PEMBAYARAN -->
    <div class="kotak-bayar">
        <h5 class="mb-3 label-bayar">💰 Rincian Pembayaran</h5>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Biaya Pemeriksaan (Rp)</label>
                <input type="number" name="biaya" id="biaya" class="form-control" min="0" value="0" required placeholder="Masukkan Biaya">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Uang Yang Dibayarkan (Rp)</label>
                <input type="number" name="uang_bayar" id="bayar" class="form-control" min="0" value="0" required placeholder="Masukkan Uang Bayar">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Uang Kembalian (Rp)</label>
                <input type="text" id="kembali" class="form-control bg-light" readonly placeholder="Otomatis Terhitung">
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" name="simpan" class="btn btn-success px-4">💾 Simpan Data Imunisasi</button>
        <a href="data_imunisasi.php" class="btn btn-secondary px-4">⬅ Kembali</a>
    </div>
</form>

<script>
const biaya = document.getElementById('biaya');
const bayar = document.getElementById('bayar');
const kembali = document.getElementById('kembali');
function hitungKembali(){
    let b = parseInt(biaya.value) || 0;
    let byr = parseInt(bayar.value) || 0;
    let hasil = byr - b;
    kembali.value = hasil.toLocaleString('id-ID');
    if(hasil < 0){
        kembali.className = 'form-control bg-danger text-white';
    } else if(hasil === 0){
        kembali.className = 'form-control bg-info text-white';
    } else {
        kembali.className = 'form-control bg-light';
    }
}
hitungKembali();
biaya.addEventListener('input', hitungKembali);
bayar.addEventListener('input', hitungKembali);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>