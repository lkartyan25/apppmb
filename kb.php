<?php 
require 'config.php'; 
cek_login();
include 'sidebar.php'; // ⬅ SIDEBAR MENU DI KIRI

// === AMBIL NOMOR RM TERAKHIR & BUAT NOMOR BARU OTOMATIS ===
$ambil_rm = mysqli_query($koneksi, "SELECT MAX(no_rm) AS nomor_terakhir FROM pasien");
$data_rm  = mysqli_fetch_assoc($ambil_rm);

// Jika tabel masih kosong → mulai dari 20260001, jika ada tambah 1
if ($data_rm['nomor_terakhir'] === null) {
    $nomor_baru = 20260001;
} else {
    $nomor_baru = (int)$data_rm['nomor_terakhir'] + 1;
}

// === PROSES SAAT TOMBOL SIMPAN DITEKAN ===
if(isset($_POST['simpan_data'])){
    // Ambil semua nilai dari form & amankan
    $no_rm         = mysqli_real_escape_string($koneksi, trim($_POST['no_rm']));
    $nama_lengkap  = mysqli_real_escape_string($koneksi, trim($_POST['nama_lengkap']));
    $nama_suami    = mysqli_real_escape_string($koneksi, trim($_POST['nama_suami'] ?? ''));
    $no_ktp        = mysqli_real_escape_string($koneksi, trim($_POST['no_ktp'] ?? ''));
    $tgl_lahir     = mysqli_real_escape_string($koneksi, trim($_POST['tgl_lahir']));
    $umur          = mysqli_real_escape_string($koneksi, trim($_POST['umur']));
    $jenis_kelamin = mysqli_real_escape_string($koneksi, trim($_POST['jenis_kelamin']));
    $no_hp         = mysqli_real_escape_string($koneksi, trim($_POST['no_hp'] ?? ''));
    $alamat        = mysqli_real_escape_string($koneksi, trim($_POST['alamat']));
    $id_kecamatan  = mysqli_real_escape_string($koneksi, trim($_POST['id_kecamatan']));

    // === CEK NOMOR RM SUDAH ADA ATAU BELUM ===
    $cek = mysqli_query($koneksi, "SELECT id FROM pasien WHERE no_rm = '$no_rm'");
    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('❌ Nomor RM $no_rm SUDAH TERDAFTAR! Gunakan nomor lain.'); history.back();</script>";
        exit;
    }

    // === SIMPAN KE DATABASE ===
    $simpan = mysqli_query($koneksi, "INSERT INTO pasien (
        no_rm, nama_lengkap, nama_suami, no_ktp, tgl_lahir, umur, jenis_kelamin, no_hp, alamat, id_kecamatan, tgl_daftar
    ) VALUES (
        '$no_rm', '$nama_lengkap', '$nama_suami', '$no_ktp', '$tgl_lahir', '$umur', '$jenis_kelamin', '$no_hp', '$alamat', '$id_kecamatan', NOW()
    )");

    // === JIKA BERHASIL ATAU GAGAL ===
    if($simpan){
        echo "<script>
            alert('✅ Data Pasien Berhasil Disimpan!');
            window.location.href = 'index.php';
        </script>";
        exit;
    } else {
        echo "<script>alert('❌ Gagal Simpan: ".mysqli_error($koneksi)."');</script>";
    }
}

// === AMBIL DATA KECAMATAN ===
$kecamatan = mysqli_query($koneksi, "SELECT * FROM kecamatan ORDER BY nama_kecamatan");
?>

<style>
    /* === KONTEN UTAMA — PERLEBAR === */
    .container-form {
        padding: 30px 25px !important; /* Ruang dalam lebih luas */
        max-width: 100% !important; /* Lebar penuh layar */
        width: 100% !important;
        margin-left: 0 !important;
    }

    /* === KOTAK FORM — PERLEBAR & PANJANG KE BAWAH === */
    .card-form {
        background: #bceoff;
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        padding: 35px !important; /* Ruang dalam diperbesar */
        width: 100% !important; /* Lebar penuh */
        max-width: 1500px !important; /* Lebar maksimal */
        min-height: 500px !important; /* Panjang ke bawah */
        margin: 0 auto !important; /* Tengah */
    }

    /* === LABEL INPUT — PERBESAR TULISAN === */
    .form-label {
        font-weight: 600;
        font-size: 16px !important; /* Tulisan lebih besar */
        margin-bottom: 10px !important; /* Jarak ke kotak input */
    }

    /* === JUDUL HALAMAN — PERLEBAR & PERBESAR === */
    .page-title {
        background: linear-gradient(135deg, #4f46e5, #6366f1);
        color: white;
        padding: 18px 25px !important; /* Ruang judul lebih besar */
        border-radius: 10px;
        margin-bottom: 25px !important;
        font-size: 18px !important; /* Tulisan judul lebih besar */
        font-weight: 600;
    }

    /* === KOTAK INPUT — PERLEBAR & TINGGI === */
    .form-control, .form-select {
        padding: 14px 18px !important;
        min-height: 52px !important;
        font-size: 15px !important;
        border-radius: 8px;
        width: 100% !important;
    }
</style>

<div class="container-form">
    <!-- JUDUL HALAMAN -->
    <div class="page-title d-flex justify-content-between align-items-center">
        <h4 class="mb-0">➕ Input Data Pasien Baru</h4>
        <a href="index.php" class="btn btn-light btn-sm">← Kembali ke Beranda</a>
    </div>

    <!-- FORM INPUT -->
    <div class="card-form">
        <form method="POST">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label"><strong>No. rekam Medis</strong></label>
                    <input type="text" name="no_rm" class="form-control form-control-sm" value="<?=$nomor_baru?>" readonly required>
                </div>
                <div class="col-md-3">
                    <label class="form-label"><strong>Nama Lengkap Pasien</strong></label>
                    <input type="text" name="nama_lengkap" class="form-control form-control-sm" required placeholder="Nama lengkap pasien">
                </div>
                <div class="col-md-3">
                    <label class="form-label"><strong>Nama Suami / Ortu</strong></label>
                    <input type="text" name="nama_suami" class="form-control form-control-sm" placeholder="Nama suami atau wali">
                </div>
                <div class="col-md-3">
                    <label class="form-label"><strong>No. KTP</strong><small class="text-muted">(Opsional)</small></label>
                    <input type="text" name="no_ktp" class="form-control form-control-sm" placeholder="Kosongkan jika belum ada">
                </div>

                <div class="col-md-3">
                    <label class="form-label"><strong>Tanggal Lahir</strong></label>
                    <input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label"><strong>Umur (Tahun)</strong></label>
                    <input type="number" name="umur" id="umur" class="form-control form-control-sm bg-light" placeholder="Otomatis" readonly required>
                </div>
                <div class="col-md-3">
                    <label class="form-label"><strong>Jenis Kelamin</strong></label>
                    <select name="jenis_kelamin" class="form-select form-select-sm" required>
                        <option value="">-- Pilih --</option>
                        <option value="Perempuan">Perempuan</option>
                        <option value="Laki-laki">Laki-laki</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label"><strong>No. HP / Telepon</strong></label>
                    <input type="text" name="no_hp" class="form-control form-control-sm" placeholder="Nomor yang bisa dihubungi">
                </div>

                <div class="col-md-6">
                    <label class="form-label"><strong>Alamat Lengkap</strong></label>
                    <textarea name="alamat" class="form-control form-control-sm" rows="3" required placeholder="Alamat lengkap tempat tinggal"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><strong>Kecamatan</strong></label>
                    <select name="id_kecamatan" class="form-select form-select-sm" required>
                        <option value="">-- Pilih Kecamatan --</option>
                        <?php while($k=mysqli_fetch_assoc($kecamatan)){ ?>
                            <option value="<?=$k['id']?>"><?=$k['nama_kecamatan']?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>

            <button type="submit" name="simpan_data" class="btn btn-primary mt-4">💾 Simpan Data Pasien</button>
        </form>
    </div>
</div>

<!-- HITUNG UMUR OTOMATIS DARI TANGGAL LAHIR -->
<script>
    const tglLahir = document.getElementById('tgl_lahir');
    const umur = document.getElementById('umur');

    function hitungUmur(tanggal) {
        if(!tanggal) return '';
        const lahir = new Date(tanggal);
        const sekarang = new Date();
        let usia = sekarang.getFullYear() - lahir.getFullYear();
        const cekBulan = sekarang.getMonth() - lahir.getMonth();
        if(cekBulan < 0 || (cekBulan === 0 && sekarang.getDate() < lahir.getDate())){
            usia--;
        }
        return usia;
    }

    // Jalankan saat tanggal diubah
    tglLahir.addEventListener('change', function(){
        umur.value = hitungUmur(this.value);
    });
</script>

</div> <!-- PENUTUP KONTEN DARI sidebar.php -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>