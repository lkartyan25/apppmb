<?php
if(!isset($koneksi)) require 'config.php';
if(!function_exists('cek_login')) exit;

// === AMBIL NAMA PENGGUNA YANG SEDANG LOGIN ===
$nama_user = 'Pengguna';

// Cek sesi — sesuaikan dengan yang dipakai di login.php
// Coba cek kemungkinan nama sesi yang dipakai
$id_sesi = $_SESSION['id'] ?? $_SESSION['id_pengguna'] ?? 0;

if (!empty($_SESSION['login']) && !empty($id_sesi)) {
    $id_aman = intval($id_sesi);
    $ambil = mysqli_query($koneksi, "SELECT nama_lengkap FROM pengguna WHERE id = $id_aman LIMIT 1");
    
    if ($ambil && mysqli_num_rows($ambil) > 0) {
        $data = mysqli_fetch_assoc($ambil);
        if (!empty($data['nama_lengkap'])) {
            $nama_user = $data['nama_lengkap'];
        }
    }
}

$tgl_skrg = date('d-m-Y');
?>
<!-- === HEADER UNIVERSAL === -->
<div class="header-container">
    <div class="header-top">
        <h5 class="judul-sistem mb-2">🏠 Sistem Informasi Pelayanan Ibu & Anak — PMB SITI SHOFIAH</h5>
        <div class="info-user">
            <span id="tgl-sistem">📅 <?= $tgl_skrg ?></span>
            <span id="jam-sistem">🕐 <?= date('H:i:s') ?></span>
            <span>👤 <?= htmlspecialchars($nama_user) ?></span>
            <button type="button" class="btn-keluar" onclick="location='logout.php'">📤 Keluar</button>
        </div>
    </div>
</div>

<script>
function perbaruiWaktu(){
    const skrg = new Date();
    const hari   = String(skrg.getDate()).padStart(2, '0');
    const bulan  = String(skrg.getMonth() + 1).padStart(2, '0');
    const tahun  = skrg.getFullYear();
    const tglLengkap = hari + '-' + bulan + '-' + tahun;
    document.getElementById('tgl-sistem').textContent = '📅 ' + tglLengkap;

    const jam   = String(skrg.getHours()).padStart(2, '0');
    const menit = String(skrg.getMinutes()).padStart(2, '0');
    const detik = String(skrg.getSeconds()).padStart(2, '0');
    document.getElementById('jam-sistem').textContent = '🕐 ' + jam + ':' + menit + ':' + detik;
}
perbaruiWaktu();
setInterval(perbaruiWaktu, 1000);
</script>

<style>
/* === HEADER TETAP DI ATAS — PENUH SEJAJAR SIDEBAR === */
.header-container {
    position: fixed;
    top: 0;
    left: 250px;           /* Lebar sidebar */
    right: 0;
    width: calc(100% - 250px); /* ✅ PENUH dari tepi kanan sidebar sampai tepi layar */
    z-index: 9999;
    box-shadow: 0 3px 15px rgba(0, 0, 0, 0.35);
}

/* === ✅ JARAK ISI HALAMAN — DEKAT SIDEBAR & PENUH KE KANAN === */
body {
    margin: 0;
    padding: 100px 10px 20px 10px; 
    /*            atas kanan bawah KIRI */
    /* ✅ kanan = 0 → isi halaman penuh sampai tepi kanan layar */
    /* ✅ kiri = 255px → jarak sangat dekat sidebar */
    background-color: #f0f4f8;
    font-family: 'Segoe UI', Roboto, sans-serif;
    font-size: 1rem;
}

/* === GRADASI WARNA HEADER === */
.header-top {
    background: linear-gradient(90deg, #0f0f1a 0%, #1a1a2e 40%, #16213e 100%);
    color: #ffffff;
    padding: 12px 24px;
    border-bottom: 1px solid rgba(99, 102, 241, 0.25);
}

.judul-sistem {
    font-size: 1.15rem;
    font-weight: 600;
    margin: 0 0 8px 0;
    text-align: center;
}

/* === INFO PENGGUNA + TOMBOL KELUAR SEJAJAR === */
.info-user {
    display: flex;
    gap: 20px;
    align-items: center;
    justify-content: center;
    font-size: 0.9rem;
    color: #e5e7eb;
    flex-wrap: wrap;
}

/* === TOMBOL KELUAR === */
.btn-keluar {
    padding: 6px 16px;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: 500;
    border: none;
    cursor: pointer;
    background: linear-gradient(90deg, #b91c1c, #dc2626);
    color: #fff;
    transition: all 0.2s;
}
.btn-keluar:hover {
    background: linear-gradient(90deg, #a81818, #c82333);
}

/* === RESPONSIF DI HP === */
@media (max-width: 991px) {
    .header-container {
        left: 0;
        width: 100%;
    }
    body {
        padding: 110px 15px 15px 15px;
        font-size: 1rem;
    }
    .info-user {
        gap: 10px;
    }
}
</style>