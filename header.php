<?php
if(!isset($koneksi)) require 'config.php';
if(!function_exists('cek_login')) exit;

$nama_user = $_SESSION['nama_lengkap'] ?? 'Pengguna';
$tgl_skrg = date('d-m-Y');
?>

<!-- === HEADER UNIVERSAL — LEBIH RINGKAS === -->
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
    <div class="header-bottom">
        <form method="GET" action="index.php" class="form-pencarian">
            <input type="text" name="cari" class="input-cari" placeholder="Cari No.RM / Nama / Kecamatan..." 
                   value="<?= htmlspecialchars($_GET['cari'] ?? '') ?>">
            <button type="submit" class="btn-cari">🔍 Cari</button>
            <a href="index.php" class="btn-reset">🔄 Reset</a>
            <button type="button" class="btn-keluar" onclick="location='logout.php'">📤 Keluar</button>
        </form>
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
setInterval(perbaruiWaktu,1000);
</script>

<style>
.header-container {
    position: sticky; top: 0; z-index: 999; width: 100%;
    box-shadow: 1px 2px 10px rgba(0,0,0,0.3);
    margin: 0px 0px 1rem 0;
}
.header-top {
    background: linear-gradient(90deg, #0f0f1a 0%, #1a1a2e 40%, #16213e 100%);
    color: #fff;
    padding: 5px 80px; /* ✅ DIPERKECIL */
    text-align: center;
    border-bottom: 1px solid rgba(99,102,241,0.25);
}
.judul-sistem {
    font-size: 2rem; /* ✅ DIPERKECIL */
    font-weight: 700;
    margin: 0 0 4px 0;
}
.info-user {
    display: flex; gap: 18px; justify-content: center; flex-wrap: wrap;
    font-size: 0.95rem; color: #e5e7eb; /* ✅ DIPERKECIL */
}
.header-bottom {
    background: linear-gradient(90deg, #16213e, #1a1a2e);
    padding: 10px 18px; /* ✅ DIPERKECIL */
    border-top: 1px solid rgba(255,255,255,0.08);
}
.form-pencarian {
    display: flex; gap: 10px; align-items: center; justify-content: center; flex-wrap: wrap;
}
.input-cari {
    flex: 1; min-width: 220px; max-width: 450px; /* ✅ DIPERKECIL */
    padding: 8px 12px; /* ✅ DIPERKECIL */
    border: 1px solid rgba(99,102,241,0.3);
    border-radius: 8px;
    font-size: 0.92rem;
    background: rgba(255,255,255,0.08);
    color: #fff;
}
.input-cari::placeholder { color: #9ca3af; }
.input-cari:focus {
    outline: none; border-color: #6366f1;
    background: rgba(99,102,241,0.12);
    box-shadow: 0 0 0 2px rgba(99,102,241,0.15);
}
.btn-cari, .btn-reset, .btn-keluar {
    padding: 8px 18px; /* ✅ DIPERKECIL */
    border-radius: 8px; font-size: 0.9rem; font-weight: 500; border: none; cursor: pointer; text-decoration: none;
}
.btn-cari { background: linear-gradient(90deg, #4f46e5, #6366f1); color: #fff; }
.btn-cari:hover { background: linear-gradient(90deg, #4338ca, #4f46e5); }
.btn-reset { background: rgba(255,255,255,0.1); color: #e5e7eb; border: 1px solid rgba(255,255,255,0.15); }
.btn-reset:hover { background: rgba(255,255,255,0.18); color: #fff; }
.btn-keluar { background: linear-gradient(90deg, #b91c1c, #dc2626); color: #fff; }
.btn-keluar:hover { background: linear-gradient(90deg, #a81818, #c82333); }

@media (max-width: 991px) {
    .info-user { gap: 10px; }
    .form-pencarian { flex-direction: column; align-items: stretch; }
    .input-cari { min-width: auto; max-width: 100%; }
}
</style>