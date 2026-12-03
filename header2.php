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
<!-- === HEADER — NAMA PENGGUNA AKTIF === -->
<div class="header-container">
    <div class="header-top">
        <h5 class="judul-sistem mb-1">🏠 Sistem Informasi Pelayanan Ibu & Anak</h5>
        <h5 class="judul-sistem mb-1">PMB SITI SHOFIAH</h5>
        <div class="info-user">
            <span id="tgl-sistem">📅 <?= $tgl_skrg ?></span>
            <span id="jam-sistem">🕐 <?= date('H:i:s') ?></span>
            <span>👤 <?= htmlspecialchars($nama_user) ?></span>
        </div>
    </div>
</div>

<script>
function perbaruiWaktu(){
    const s = new Date();
    const tgl = `${String(s.getDate()).padStart(2,'0')}-${String(s.getMonth()+1).padStart(2,'0')}-${s.getFullYear()}`;
    const jam = `${String(s.getHours()).padStart(2,'0')}:${String(s.getMinutes()).padStart(2,'0')}:${String(s.getSeconds()).padStart(2,'0')}`;
    document.getElementById('tgl-sistem').textContent = '📅 ' + tgl;
    document.getElementById('jam-sistem').textContent = '🕐 ' + jam;
}
perbaruiWaktu();
setInterval(perbaruiWaktu, 1000);
</script>

<style>
.header-container {
    position: sticky; top: 0; z-index: 999; width: 100%;
    box-shadow: 1px 2px 10px rgba(0,0,0,0.3);
    margin: 0 0 1rem 0;
}
.header-top {
    background: linear-gradient(90deg, #0f0f1a 0%, #1a1a2e 40%, #16213e 100%);
    color: #fff;
    padding: 15px 25px;
    text-align: center;
}
.judul-sistem {
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0 0 6px 0;
}
.info-user {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
    font-size: 0.9rem;
    color: #e5e7eb;
    margin-top: 8px;
}
@media (max-width: 576px) {
    .info-user {
        gap: 10px;
    }
}
</style>