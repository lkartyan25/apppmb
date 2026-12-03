<?php
//Bisa tambahkan koneksi atau pengecekan login di sini
require 'config.php';
cek_login();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dash UI — Dashboard</title>
    <style>
        /* === DASAR === */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }

        body {
            background-color: #f8fafc;
            color: #1e293b;
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        ul {
            list-style: none;
        }

        /* ==============================================
           SIDEBAR — KIRI, WARNA GELAP
           ============================================== */
        .sidebar {
            width: 260px;
            background-color: #1e293b;
            color: #e2e8f0;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 100;
            transition: transform 0.3s ease;
        }

        .sidebar-tutup {
            transform: translateX(-100%);
        }

        .sidebar-logo {
            padding: 24px 20px;
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
            border-bottom: 1px solid #334155;
        }

        .sidebar-menu {
            flex: 1;
            padding: 20px 12px;
            overflow-y: auto;
        }

        .menu-judul {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #94a3b8;
            padding: 12px 12px 6px;
            margin-top: 16px;
        }

        .menu-judul:first-child {
            margin-top: 0;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            font-size: 14px;
            border-radius: 8px;
            margin: 2px 0;
            color: #cbd5e1;
            transition: all 0.2s ease;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.aktif {
            background-color: #3b82f6;
            color: #ffffff;
        }

        .sidebar-bawah {
            padding: 16px;
            border-top: 1px solid #334155;
        }

        /* ==============================================
           KONTEN UTAMA — KANAN
           ============================================== */
        .konten-utama {
            flex: 1;
            margin-left: 260px;
            transition: margin-left 0.3s ease;
        }

        .konten-penuh {
            margin-left: 0;
        }

        /* === NAVBAR ATAS === */
        .navbar-atas {
            background: #ffffff;
            padding: 16px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .tombol-menu {
            display: none;
            font-size: 22px;
            cursor: pointer;
            padding: 4px 10px;
            border-radius: 6px;
            border: none;
            background: transparent;
        }

        .tombol-menu:hover {
            background: #f1f5f9;
        }

        .kotak-pencarian {
            flex: 1;
            max-width: 320px;
            margin: 0 20px;
        }

        .kotak-pencarian input {
            width: 100%;
            padding: 10px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            background: #f8fafc;
        }

        .kotak-pencarian input:focus {
            outline: none;
            border-color: #3b82f6;
            background: #fff;
        }

        .navbar-kanan {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .ikon-lonceng {
            font-size: 20px;
            cursor: pointer;
            position: relative;
        }

        .titik-notif {
            position: absolute;
            top: 0;
            right: 0;
            width: 8px;
            height: 8px;
            background: #ef4444;
            border-radius: 50%;
        }

        .foto-profil {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            cursor: pointer;
        }

        /* === ISI KONTEN === */
        .isi {
            padding: 28px;
        }

        /* === HEADER UNGU === */
        .header-biru {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            color: white;
            padding: 32px 28px;
            border-radius: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .header-biru h1 {
            font-size: 26px;
            font-weight: 700;
        }

        .tombol-baru {
            background: white;
            color: #4f46e5;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .tombol-baru:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        }

        /* === KARTU STATISTIK === */
        .bungkus-kartu {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 32px;
        }

        .kartu {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .kartu-atas {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
        }

        .kartu-judul {
            font-size: 15px;
            color: #64748b;
            font-weight: 500;
        }

        .kartu-ikon {
            width: 40px;
            height: 40px;
            background: #eff6ff;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #3b82f6;
        }

        .kartu-angka {
            font-size: 32px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 4px;
        }

        .kartu-keterangan {
            font-size: 13px;
            color: #94a3b8;
        }

        /* === TABEL PROYEK === */
        .bungkus-tabel {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .tabel-judul {
            padding: 20px 24px;
            font-size: 17px;
            font-weight: 600;
            border-bottom: 1px solid #f1f5f9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 14px 24px;
            font-size: 13px;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #f1f5f9;
        }

        td {
            padding: 16px 24px;
            font-size: 14px;
            border-bottom: 1px solid #f8fafc;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .label-prioritas {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .prioritas-sedang {
            background: #fef3c7;
            color: #b45309;
        }

        .prioritas-tinggi {
            background: #fee2e2;
            color: #b91c1c;
        }

        .bar-progress {
            width: 100%;
            height: 6px;
            background: #e2e8f0;
            border-radius: 3px;
            overflow: hidden;
        }

        .isi-progress {
            height: 100%;
            border-radius: 3px;
            background: linear-gradient(90deg, #4f46e5, #6366f1);
        }

        .avatar-grup {
            display: flex;
        }

        .avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 2px solid white;
            margin-left: -8px;
        }

        .avatar:first-child {
            margin-left: 0;
        }

        /* ==============================================
           ✅ RESPONSIF — TABLET & HP
           ============================================== */

        /* === TABLET (Lebar ≤ 1024px) === */
        @media (max-width: 1024px) {
            .bungkus-kartu {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* === HP (Lebar ≤ 768px) === */
        @media (max-width: 768px) {
            .tombol-menu {
                display: block;
            }

            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar-terbuka {
                transform: translateX(0);
            }

            .konten-utama {
                margin-left: 0;
            }

            .bungkus-kartu {
                grid-template-columns: 1fr;
            }

            .header-biru {
                flex-direction: column;
                gap: 16px;
                text-align: center;
            }

            th:nth-child(3), td:nth-child(3),
            th:nth-child(4), td:nth-child(4) {
                display: none;
            }

            .isi {
                padding: 16px;
            }

            .navbar-atas {
                padding: 12px 16px;
            }
        }

        .kotak-pencarian input {
    width: 100%;
    padding: 10px 16px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 14px;
    background: #f8fafc;
}
.kotak-pencarian input:focus {
    outline: none;
    border-color: #3b82f6;
    background: #fff;
}
    </style>
</head>
<body>

    <!-- ✅ SIDEBAR KIRI -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">Dash UI</div>
        <nav class="sidebar-menu">
            <a href="#" class="aktif">🏠 Dashboard</a>

            <div class="menu-judul">Layouts & Pages</div>
            <a href="pasien.php">📄 Input Pasien Baru </a>
            <a href="#">🔐 Authentication ▾</a>
            <a href="#">📐 Layouts</a>

            <div class="menu-judul">UI Components</div>
            <a href="#">🧩 Components ▾</a>
            <a href="#">📋 Menu Level ▾</a>

            <div class="menu-judul">Documentation</div>
            <a href="#">📖 Docs</a>
            <a href="#">🔄 Changelog</a>
            <a href="#">⬇️ Download</a>
        </nav>
    </aside>

    <!-- ✅ KONTEN UTAMA KANAN -->
    <main class="konten-utama" id="kontenUtama">
        <!-- Navbar Atas -->
        <?php
require 'config.php'; // Pastikan file koneksi database ada
// cek_login(); // Hilangkan tanda // jika butuh login

// === PROSES PENCARIAN ===
$kata_kunci = '';
$hasil_pasien = [];

if (isset($_GET['cari']) && !empty(trim($_GET['kata_kunci']))) {
    $kata_kunci = mysqli_real_escape_string($koneksi, trim($_GET['kata_kunci']));
    
    // Cari berdasarkan No. RM, Nama Lengkap, atau Alamat
    $query = "SELECT * FROM pasien 
              WHERE no_rm LIKE '%$kata_kunci%' 
                 OR nama_lengkap LIKE '%$kata_kunci%' 
                 OR alamat LIKE '%$kata_kunci%'
              ORDER BY nama_lengkap ASC";
    
    $eksekusi = mysqli_query($koneksi, $query);
    while ($baris = mysqli_fetch_assoc($eksekusi)) {
        $hasil_pasien[] = $baris;
    }
}
?>

<!-- === NAVBAR ATAS DENGAN FORM PENCARIAN === -->
<div class="navbar-atas">
    <button class="tombol-menu" onclick="toggleSidebar()">☰</button>
    
    <!-- ✅ FORM PENCARIAN PASIEN -->
    <form method="GET" action="" class="kotak-pencarian">
        <input 
            type="text" 
            name="kata_kunci" 
            placeholder="Cari No. RM / Nama Pasien / Alamat..." 
            value="<?= htmlspecialchars($kata_kunci) ?>"
            required
        >
        <button type="submit" name="cari" style="display:none;"></button>
    </form>

    <div class="navbar-kanan">
        <div class="ikon-lonceng">🔔<span class="titik-notif"></span></div>
        <div class="foto-profil"></div>
    </div>
</div>

<!-- === HASIL PENCARIAN === -->
<?php if (!empty($kata_kunci)): ?>
<div style="padding: 20px 28px;">
    <div style="background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
        <h4 style="margin-bottom: 16px; color: #1e293b;">
            🔍 Hasil Pencarian: "<?= htmlspecialchars($kata_kunci) ?>"
            <span style="font-weight:normal; font-size:14px; color:#64748b;">
                — Ditemukan <?= count($hasil_pasien) ?> data
            </span>
        </h4>

        <?php if (count($hasil_pasien) > 0): ?>
        <table style="width:100%; border-collapse: collapse; margin-top:10px;">
            <thead>
                <tr style="background:#f8fafc;">
                    <th style="padding:12px; text-align:left; border-bottom:1px solid #e2e8f0;">No. RM</th>
                    <th style="padding:12px; text-align:left; border-bottom:1px solid #e2e8f0;">Nama Lengkap</th>
                    <th style="padding:12px; text-align:left; border-bottom:1px solid #e2e8f0;">Umur</th>
                    <th style="padding:12px; text-align:left; border-bottom:1px solid #e2e8f0;">Alamat</th>
                    <th style="padding:12px; text-align:left; border-bottom:1px solid #e2e8f0;">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($hasil_pasien as $p): ?>
                <tr>
                    <td style="padding:12px; border-bottom:1px solid #f1f5f9; font-weight:600; color:#4f46e5;">
                        <?= htmlspecialchars($p['no_rm']) ?>
                    </td>
                    <td style="padding:12px; border-bottom:1px solid #f1f5f9;">
                        <?= htmlspecialchars($p['nama_lengkap']) ?>
                    </td>
                    <td style="padding:12px; border-bottom:1px solid #f1f5f9;">
                        <?= htmlspecialchars($p['umur'] ?? '-') ?> Thn
                    </td>
                    <td style="padding:12px; border-bottom:1px solid #f1f5f9; font-size:13px;">
                        <?= htmlspecialchars(substr($p['alamat'] ?? '-', 0, 40)) ?>...
                    </td>
                    <td style="padding:12px; border-bottom:1px solid #f1f5f9;">
                        <a href="edit_pasien.php?id=<?= $p['id'] ?>" style="color:#3b82f6; text-decoration:none; font-weight:500;">Ubah</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p style="color:#dc2626; padding:10px 0;">❌ Data pasien tidak ditemukan.</p>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>


        <!-- Isi Halaman -->
        <div class="isi">
            <!-- Header Biru -->
            <div class="header-biru">
                <h1>Projects</h1>
                <button class="tombol-baru">➕ Create New Project</button>
            </div>

            <!-- Kartu Statistik -->
            <div class="bungkus-kartu">
                <div class="kartu">
                    <div class="kartu-atas">
                        <div class="kartu-judul">Projects</div>
                        <div class="kartu-ikon">📦</div>
                    </div>
                    <div class="kartu-angka">18</div>
                    <div class="kartu-keterangan">2 Completed</div>
                </div>
                <div class="kartu">
                    <div class="kartu-atas">
                        <div class="kartu-judul">Active Task</div>
                        <div class="kartu-ikon">📋</div>
                    </div>
                    <div class="kartu-angka">132</div>
                    <div class="kartu-keterangan">28 Completed</div>
                </div>
                <div class="kartu">
                    <div class="kartu-atas">
                        <div class="kartu-judul">Teams</div>
                        <div class="kartu-ikon">👥</div>
                    </div>
                    <div class="kartu-angka">12</div>
                    <div class="kartu-keterangan">1 Completed</div>
                </div>
                <div class="kartu">
                    <div class="kartu-atas">
                        <div class="kartu-judul">Productivity</div>
                        <div class="kartu-ikon">🎯</div>
                    </div>
                    <div class="kartu-angka">76%</div>
                    <div class="kartu-keterangan">5% Completed</div>
                </div>
            </div>

            <!-- Tabel Proyek -->
            <div class="bungkus-tabel">
                <div class="tabel-judul">Active Projects</div>
                <table>
                    <thead>
                        <tr>
                            <th>Project Name</th>
                            <th>Hours</th>
                            <th>Priority</th>
                            <th>Members</th>
                            <th>Progress</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <span style="font-size:20px;">🔷</span>
                                    <span>Dropbox Design System</span>
                                </div>
                            </td>
                            <td>34</td>
                            <td><span class="label-prioritas prioritas-sedang">Medium</span></td>
                            <td>
                                <div class="avatar-grup">
                                    <div class="avatar" style="background:#6366f1;"></div>
                                    <div class="avatar" style="background:#ec4899;"></div>
                                    <div class="avatar" style="background:#f59e0b;"></div>
                                    <div class="avatar" style="background:#10b981;"></div>
                                    <div class="avatar" style="background:#8b5cf6;display:flex;align-items:center;justify-content:center;color:white;font-size:11px;">+5</div>
                                </div>
                            </td>
                            <td>
                                <div style="display:flex;align-items:center;gap:8px;">
                                    <span>15%</span>
                                    <div class="bar-progress" style="flex:1;"><div class="isi-progress" style="width:15%;"></div></div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <span style="font-size:20px;">🟢</span>
                                    <span>Slack Team UI Design</span>
                                </div>
                            </td>
                            <td>47</td>
                            <td><span class="label-prioritas prioritas-tinggi">High</span></td>
                            <td>
                                <div class="avatar-grup">
                                    <div class="avatar" style="background:#f43f5e;"></div>
                                    <div class="avatar" style="background:#8b5cf6;"></div>
                                    <div class="avatar" style="background:#f59e0b;"></div>
                                    <div class="avatar" style="background:#06b6d4;"></div>
                                    <div class="avatar" style="background:#4f46e5;display:flex;align-items:center;justify-content:center;color:white;font-size:11px;">+5</div>
                                </div>
                            </td>
                            <td>
                                <div style="display:flex;align-items:center;gap:8px;">
                                    <span>35%</span>
                                    <div class="bar-progress" style="flex:1;"><div class="isi-progress" style="width:35%;"></div></div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- ✅ BUKA/TUTUP SIDEBAR DI HP -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('sidebar-terbuka');
        }

        // Klik di luar sidebar → tutup sidebar (di HP)
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const tombol = document.querySelector('.tombol-menu');
            if (window.innerWidth <= 768 && !sidebar.contains(e.target) && e.target !== tombol) {
                sidebar.classList.remove('sidebar-terbuka');
            }
        });
    </script>

</body>
</html>