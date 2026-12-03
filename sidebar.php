<?php
// Deteksi nama halaman aktif untuk menandai menu aktif
$halaman_aktif = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { background-color: #f0f4f8; font-family: 'Segoe UI', Roboto, sans-serif; }
/* === SIDEBAR KIRI — GRADASI HITAM MODERN === */
.sidebar {
position: fixed;
top: 0;
left: 0;
width: 250px;
height: 100vh;
background: linear-gradient(180deg, #0f0f1a 0%, #1a1a2e 40%, #16213e 100%);
color: white;
padding-top: 20px;
padding-bottom: 20px;
overflow-y: auto;
box-shadow: 3px 0 15px rgba(0, 0, 0, 0.35);
z-index: 100;
        }
.sidebar h4 {
text-align: center;
padding: 18px 15px;
margin: 0 12px 24px 12px;
border-bottom: 1px solid rgba(99, 102, 241, 0.25);
font-size: 16px;
line-height: 1.4;
background: linear-gradient(90deg, rgba(99, 102, 241, 0.15), transparent);
border-radius: 10px;
letter-spacing: 0.3px;
        }
.sidebar .nav-link {
color: #e5e7eb;
padding: 12px 20px;
margin: 4px 12px;
border-radius: 10px;
display: flex;
align-items: center;
gap: 10px;
transition: all 0.3s ease;
text-decoration: none;
font-size: 14px;
border-left: 3px solid transparent;
        }
.sidebar .nav-link:hover {
background: linear-gradient(90deg, rgba(99, 102, 241, 0.2), rgba(79, 70, 229, 0.08));
color: #ffffff;
transform: translateX(4px);
border-left-color: #6366f1;
        }
.sidebar .nav-link.active {
background: linear-gradient(90deg, rgba(99, 102, 241, 0.3), rgba(79, 70, 229, 0.15));
color: #ffffff;
font-weight: 600;
border-left-color: #818cf8;
box-shadow: 0 2px 8px rgba(99, 102, 241, 0.15);
        }
.sidebar .menu-induk {
margin: 8px 12px 4px 12px;
padding: 11px 16px;
border-radius: 10px;
background: linear-gradient(90deg, rgba(255,255,255,0.06), rgba(255,255,255,0.02));
border: 1px solid rgba(255,255,255,0.08);
cursor: pointer;
display: flex;
justify-content: space-between;
align-items: center;
font-size: 14px;
font-weight: 500;
color: #e5e7eb;
transition: all 0.3s ease;
        }
.sidebar .menu-induk:hover {
background: linear-gradient(90deg, rgba(99, 102, 241, 0.15), rgba(79, 70, 229, 0.05));
color: #ffffff;
        }
.sidebar .menu-induk.buka {
background: linear-gradient(90deg, rgba(99, 102, 241, 0.2), rgba(79, 70, 229, 0.08));
color: #ffffff;
border-left: 3px solid #6366f1;
        }
.sidebar .menu-induk.buka .panah {
transform: rotate(90deg);
        }
.sidebar .sub-menu {
max-height: 0;
overflow: hidden;
transition: max-height 0.35s ease;
        }
.sidebar .sub-menu.buka {
max-height: 220px;
        }
.sidebar .sub-menu a {
padding: 10px 18px 10px 44px;
font-size: 13px;
opacity: 0.9;
        }
.sidebar .panah {
transition: transform 0.3s ease;
font-size: 12px;
color: #9ca3af;
        }
.sidebar .pemisah {
height: 1px;
background: linear-gradient(90deg, transparent, rgba(99, 102, 241, 0.3), transparent);
margin: 16px 20px;
border: none;
        }
.sidebar .keluar {
margin: 8px 12px;
background: linear-gradient(90deg, #b91c1c, #dc2626);
color: white;
justify-content: center;
border: none;
        }       
.sidebar .keluar:hover {
background: linear-gradient(90deg, #a81818, #c82333);
color: white;
transform: translateX(4px);
border: none;
        }
.konten-utama {
margin-left: 250px;
padding: 0;
min-height: 100vh;
        }
@media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
.konten-utama { margin-left: 0; }
        }
</style>
</head>
<body>
<div class="sidebar">
<h4>🏠 PMB SITI SHOFI'AH</h4>
<a href="index.php" class="nav-link <?= ($halaman_aktif == 'index.php') ? 'active' : '' ?>">📋 Dashboard</a>
<div class="pemisah"></div>
<a href="pasien.php" class="nav-link <?= ($halaman_aktif == 'pasien.php') ? 'active' : '' ?>">➕ Input Pasien Baru</a>
<a href="data_umum.php" class="nav-link <?= ($halaman_aktif == 'data_umum.php') ? 'active' : '' ?>">📊 Data Umum</a>
<a href="data_anc.php" class="nav-link <?= ($halaman_aktif == 'data_anc.php') ? 'active' : '' ?>">🤰 Data ANC</a>
<a href="data_anak.php" class="nav-link <?= ($halaman_aktif == 'data_anak.php') ? 'active' : '' ?>">👶 Data Anak</a>
<a href="data_imunisasi.php" class="nav-link <?= ($halaman_aktif == 'data_imunisasi.php') ? 'active' : '' ?>">💉 Data Imunisasi</a>
<a href="data_kb.php" class="nav-link <?= ($halaman_aktif == 'data_kb.php') ? 'active' : '' ?>">💊 Data KB</a>
<a href="data_partus.php" class="nav-link <?= ($halaman_aktif == 'data_partus.php') ? 'active' : '' ?>">🏥 Data Partus</a>

<a href="kirim_pesan_wa.php" class="nav-link <?= ($halaman_aktif == 'kirim_pesan_wa.php') ? 'active' : '' ?>">
        💬 Kirim Pesan WA
</a>

<!-- ✅ MENU BARU: PEMESANAN OBAT -->
<a href="pemesanan_obat.php" class="nav-link <?= ($halaman_aktif == 'pemesanan_obat.php') ? 'active' : '' ?>">
        💊 Pemesanan Obat
</a>

<div class="menu-induk" id="btn-laporan" onclick="bukaTutup('laporan')">
<span>📑 Laporan</span>
<span class="panah">▶</span>
</div>
<div class="sub-menu" id="sub-laporan">
<a href="laporan_harian.php" class="nav-link <?= ($halaman_aktif == 'laporan_harian.php') ? 'active' : '' ?>">📅 Laporan Harian</a>
<a href="laporan_anc.php" class="nav-link <?= ($halaman_aktif == 'laporan_anc.php') ? 'active' : '' ?>">📑 Laporan ANC</a>
<a href="laporan_imunisasi_hb0.php" class="nav-link <?= ($halaman_aktif == 'laporan_imunisasi_hb0.php') ? 'active' : '' ?>">📅 Laporan Imunisasi HB0</a>
<a href="laporan_imunisasi.php" class="nav-link <?= ($halaman_aktif == 'laporan_imunisasi.php') ? 'active' : '' ?>">📅 Laporan Imunisasi</a>
<a href="laporan_partus.php" class="nav-link <?= ($halaman_aktif == 'laporan_partus.php') ? 'active' : '' ?>">📅 Laporan Partus</a>
</div>

<div class="menu-induk" id="btn-pengaturan" onclick="bukaTutup('pengaturan')">
<span>⚙️ Pengaturan</span>
<span class="panah">▶</span>
</div>
<div class="sub-menu" id="sub-pengaturan">
<a href="setting.php" class="nav-link <?= ($halaman_aktif == 'setting.php') ? 'active' : '' ?>">👤 Pengaturan Pengguna</a>
<a href="setting_printer.php" class="nav-link <?= ($halaman_aktif == 'setting_printer.php') ? 'active' : '' ?>">🖨️ Pengaturan Printer</a>
<a href="setting_koneksi.php" class="nav-link <?= ($halaman_aktif == 'setting_koneksi.php') ? 'active' : '' ?>">🔗 Pengaturan Koneksi</a>
</div>
</div>

<div class="konten-utama">

<script>
function bukaTutup(jenis){
const btn = document.getElementById('btn-' + jenis);
const sub = document.getElementById('sub-' + jenis);
    btn.classList.toggle('buka');
    sub.classList.toggle('buka');
}
const halaman = '<?=$halaman_aktif?>';
if(halaman === 'laporan.php' || halaman === 'laporan_harian.php'){
    document.getElementById('btn-laporan').classList.add('buka');
    document.getElementById('sub-laporan').classList.add('buka');
}
if(halaman === 'setting.php' || halaman === 'setting_printer.php' || halaman === 'setting_koneksi.php'){
    document.getElementById('btn-pengaturan').classList.add('buka');
    document.getElementById('sub-pengaturan').classList.add('buka');
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>