<?php
require 'config.php';
cek_login();
include 'sidebar.php';
include 'header.php';

// === AMBIL ID PEMERIKSAAN ===
$id = intval($_GET['id_pemeriksaan'] ?? 0);
if (!$id) {
    echo "<script>alert('⚠️ Data pemeriksaan tidak ditemukan!'); history.back();</script>";
    exit;
}
$id_aman = mysqli_real_escape_string($koneksi, $id);

// === AMBIL DATA PEMERIKSAAN + DATA PASIEN ===
$ambil = mysqli_query($koneksi, "
    SELECT 
        anc.*,
        pasien.no_rm,
        pasien.nama_lengkap AS nama_pasien,
        pasien.nama_suami,
        pasien.tgl_lahir,
        kecamatan.nama_kecamatan
    FROM anc
    JOIN pasien ON anc.id_pasien = pasien.id
    LEFT JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id
    WHERE anc.id = '$id_aman'
");
$data = mysqli_fetch_assoc($ambil);
if (!$data) {
    echo "<script>alert('⚠️ Data tidak ditemukan!'); history.back();</script>";
    exit;
}

// === PROSES SIMPAN PERUBAHAN ===
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tgl_periksa         = mysqli_real_escape_string($koneksi, trim($_POST['tgl_periksa'] ?? ''));
    $usia_kehamilan      = mysqli_real_escape_string($koneksi, trim($_POST['usia_kehamilan'] ?? ''));
    $tekanan_darah       = mysqli_real_escape_string($koneksi, trim($_POST['tekanan_darah'] ?? ''));
    $berat_badan         = mysqli_real_escape_string($koneksi, trim($_POST['berat_badan'] ?? ''));
    $tb                  = mysqli_real_escape_string($koneksi, trim($_POST['tb'] ?? ''));
    $hpht                = mysqli_real_escape_string($koneksi, trim($_POST['hpht'] ?? ''));
    $hpl                 = mysqli_real_escape_string($koneksi, trim($_POST['hpl'] ?? ''));
    $lila                = mysqli_real_escape_string($koneksi, trim($_POST['lila'] ?? ''));
    $djj                 = mysqli_real_escape_string($koneksi, trim($_POST['djj'] ?? ''));
    $tinggi_pundus       = mysqli_real_escape_string($koneksi, trim($_POST['tinggi_pundus'] ?? ''));
    $gpa                 = mysqli_real_escape_string($koneksi, trim($_POST['gpa'] ?? ''));
    $hb                  = mysqli_real_escape_string($koneksi, trim($_POST['hb'] ?? ''));
    $letak_janin          = mysqli_real_escape_string($koneksi, trim($_POST['letak_janin'] ?? ''));
    $keluhan             = mysqli_real_escape_string($koneksi, trim($_POST['keluhan'] ?? ''));
    $saran               = mysqli_real_escape_string($koneksi, trim($_POST['saran'] ?? ''));
    $biaya_periksa       = mysqli_real_escape_string($koneksi, trim($_POST['biaya_periksa'] ?? '0'));

    $sql = "UPDATE anc SET
        tgl_periksa      = '$tgl_periksa',
        usia_kehamilan   = '$usia_kehamilan',
        tekanan_darah    = '$tekanan_darah',
        berat_badan      = '$berat_badan',
        tb               = '$tb',
        hpht             = '$hpht',
        lila             = '$lila',
        djj              = '$djj',
        tinggi_pundus    = '$tinggi_pundus',
        gpa              = '$gpa',
        hb               = '$hb',
        letak_janin      = '$letak_janin',
        keluhan          = '$keluhan',
        saran            = '$saran',
        biaya_periksa    = '$biaya_periksa'
    ";

    // Cek apakah kolom hpl ada di tabel
    $cek_hpl = mysqli_query($koneksi, "SHOW COLUMNS FROM anc LIKE 'hpl'");
    if (mysqli_num_rows($cek_hpl) > 0) {
        $sql .= ", hpl = '$hpl'";
    }

    $sql .= " WHERE id = '$id_aman'";

    if (mysqli_query($koneksi, $sql)) {
        $pesan = '<div class="alert alert-success">✅ Data pemeriksaan berhasil diperbarui!</div>';
        // Ambil data terbaru
        $data = mysqli_fetch_assoc(mysqli_query($koneksi, "
            SELECT anc.*, pasien.no_rm, pasien.nama_lengkap AS nama_pasien, 
                   pasien.nama_suami, pasien.tgl_lahir, kecamatan.nama_kecamatan
            FROM anc JOIN pasien ON anc.id_pasien = pasien.id
            LEFT JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id
            WHERE anc.id = '$id_aman'
        "));
    } else {
        $pesan = '<div class="alert alert-danger">⚠️ Gagal disimpan: ' . mysqli_error($koneksi) . '</div>';
    }
}
?>

<div class="card">
<div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">✏️ Ubah Data Pemeriksaan ANC</h5>
    <a href="data_anc.php" class="btn btn-secondary btn-sm">← Kembali ke Daftar</a>
</div>
<div class="card-body">

<?= $pesan ?>

<!-- === INFO PASIEN — TIDAK BISA DIUBAH === -->
<div class="alert alert-light border mb-4">
    <div class="row">
        <div class="col-md-3"><strong>No. RM</strong> : <?= htmlspecialchars($data['no_rm']) ?></div>
        <div class="col-md-4"><strong>Nama Pasien</strong> : <?= htmlspecialchars($data['nama_pasien']) ?></div>
        <div class="col-md-5"><strong>Nama Suami</strong> : <?= htmlspecialchars($data['nama_suami'] ?? '-') ?></div>
    </div>
    <div class="row mt-2">
        <div class="col-md-3"><strong>Tgl Lahir</strong> : <?= !empty($data['tgl_lahir']) ? date('d/m/Y', strtotime($data['tgl_lahir'])) : '-' ?></div>
        <div class="col-md-4"><strong>Kecamatan</strong> : <?= htmlspecialchars($data['nama_kecamatan'] ?? '-') ?></div>
        <div class="col-md-5 text-muted"><em>Data diri pasien tidak dapat diubah di halaman ini</em></div>
    </div>
</div>

<form method="POST">
    <div class="row">
        <!-- Baris 1 -->
        <div class="col-md-3 mb-3">
            <label class="form-label fw-bold">Tgl Periksa</label>
            <input type="date" name="tgl_periksa" value="<?= htmlspecialchars($data['tgl_periksa']) ?>" class="form-control" required>
        </div>
        <div class="col-md-3 mb-3">
            <label class="form-label fw-bold">Usia Kehamilan (Minggu)</label>
            <input type="text" name="usia_kehamilan" value="<?= htmlspecialchars($data['usia_kehamilan']) ?>" class="form-control" placeholder="contoh: 12 Minggu">
        </div>
        <div class="col-md-3 mb-3">
            <label class="form-label fw-bold">Tekanan Darah</label>
            <input type="text" name="tekanan_darah" value="<?= htmlspecialchars($data['tekanan_darah']) ?>" class="form-control" placeholder="contoh: 110/70">
        </div>
        <div class="col-md-3 mb-3">
            <label class="form-label fw-bold">Berat Badan (kg)</label>
            <input type="number" step="0.1" name="berat_badan" value="<?= htmlspecialchars($data['berat_badan']) ?>" class="form-control" placeholder="00.0">
        </div>

        <!-- Baris 2 -->
        <div class="col-md-3 mb-3">
            <label class="form-label fw-bold">Tinggi Badan (cm)</label>
            <input type="number" name="tb" value="<?= htmlspecialchars($data['tb']) ?>" class="form-control" placeholder="000">
        </div>
        <div class="col-md-3 mb-3">
            <label class="form-label fw-bold">HPHT</label>
            <input type="date" name="hpht" value="<?= htmlspecialchars($data['hpht']) ?>" class="form-control">
        </div>
        <?php
        $cek_hpl = mysqli_query($koneksi, "SHOW COLUMNS FROM anc LIKE 'hpl'");
        $ada_hpl = (mysqli_num_rows($cek_hpl) > 0);
        if ($ada_hpl):
        ?>
        <div class="col-md-3 mb-3">
            <label class="form-label fw-bold">HPL</label>
            <input type="date" name="hpl" value="<?= htmlspecialchars($data['hpl'] ?? '') ?>" class="form-control">
        </div>
        <?php endif; ?>
        <div class="col-md-3 mb-3">
            <label class="form-label fw-bold">LILA (cm)</label>
            <input type="number" step="0.1" name="lila" value="<?= htmlspecialchars($data['lila']) ?>" class="form-control" placeholder="00.0">
        </div>

        <!-- Baris 3 -->
        <div class="col-md-3 mb-3">
            <label class="form-label fw-bold">DJJ</label>
            <input type="text" name="djj" value="<?= htmlspecialchars($data['djj']) ?>" class="form-control" placeholder="contoh: 140 x/m">
        </div>
        <div class="col-md-3 mb-3">
            <label class="form-label fw-bold">Tinggi Fundus (cm)</label>
            <input type="number" step="0.1" name="tinggi_pundus" value="<?= htmlspecialchars($data['tinggi_pundus']) ?>" class="form-control" placeholder="00.0">
        </div>
        <div class="col-md-3 mb-3">
            <label class="form-label fw-bold">GPA</label>
            <input type="text" name="gpa" value="<?= htmlspecialchars($data['gpa']) ?>" class="form-control" placeholder="contoh: G3P2A0">
        </div>
        <div class="col-md-3 mb-3">
            <label class="form-label fw-bold">Hb (g/dL)</label>
            <input type="number" step="0.1" name="hb" value="<?= htmlspecialchars($data['hb']) ?>" class="form-control" placeholder="00.0">
        </div>

        <!-- Baris 4 -->
        <div class="col-md-4 mb-3">
            <label class="form-label fw-bold">Letak Janin</label>
            <input type="text" name="letak_janin" value="<?= htmlspecialchars($data['letak_janin']) ?>" class="form-control" placeholder="contoh: Kepala/Belakang">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label fw-bold">Biaya Periksa (Rp)</label>
            <input type="number" name="biaya_periksa" value="<?= htmlspecialchars($data['biaya_periksa'] ?? 0) ?>" class="form-control" required>
        </div>
    </div>

    <!-- Keluhan & Saran -->
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label fw-bold">Keluhan</label>
            <textarea name="keluhan" rows="3" class="form-control"><?= htmlspecialchars($data['keluhan']) ?></textarea>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label fw-bold">Saran / Tindakan</label>
            <textarea name="saran" rows="3" class="form-control"><?= htmlspecialchars($data['saran']) ?></textarea>
        </div>
    </div>

    <!-- Tombol -->
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
        <a href="data_anc.php" class="btn btn-secondary">Batal</a>
    </div>
</form>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>