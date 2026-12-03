<?php
require 'config.php';
cek_login();
include 'sidebar.php';
include 'header_tanpacari.php';
date_default_timezone_set('Asia/Jakarta');

// === 🔑 TOKEN FONNTE ===
$token_fonnte = 'PtNGV4JeQwvZzgtQBh7X'; 
// ⚠️ Jika masih gagal kirim, ambil token baru di: https://dashboard.fonnte.com/

// === NOMOR APOTEK / PMB ===
$no_apotek = '6281234567890'; // Ganti nomor WA PMB yang benar

// === AMBIL NAMA PENGGUNA DARI DATABASE ===
$nama_pengguna = 'Pengguna';
if (isset($_SESSION['id_pengguna'])) {
    $id_user = intval($_SESSION['id_pengguna']);
    $ambil_user = mysqli_query($koneksi, "SELECT nama_lengkap FROM pengguna WHERE id = '$id_user'");
    if ($u = mysqli_fetch_assoc($ambil_user)) {
        $nama_pengguna = $u['nama_lengkap'];
    }
}

$pesan = '';
$nama_pasien = '';
$no_wa = '';
$nama_tujuan = '';      // Nama penerima tujuan
$no_wa_tujuan = '';     // Nomor WA tujuan
$permintaan_ke_apotek = '';

// === PROSES KIRIM PEMESANAN ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_pasien = trim($_POST['nama_pasien'] ?? '');
    $no_wa_mentah = trim($_POST['no_wa'] ?? '');
    $nama_tujuan = trim($_POST['nama_tujuan'] ?? '');
    $no_wa_tujuan_mentah = trim($_POST['no_wa_tujuan'] ?? '');
    $permintaan_ke_apotek = trim($_POST['permintaan_ke_apotek'] ?? '');
    $status_pemesanan = $_POST['status_pemesanan'] ?? 'dikirim_ke_apotek';

    // Ambil data dari tabel obat
    $nama_obat_arr = $_POST['nama_obat'] ?? [];
    $jumlah_arr = $_POST['jumlah'] ?? [];
    $satuan_arr = $_POST['satuan'] ?? [];
    
    // Susun daftar obat menjadi teks
    $daftar_obat = '';
    $nomor = 1;
    foreach ($nama_obat_arr as $i => $nama_obat) {
        $nama_obat = trim($nama_obat);
        $jumlah = trim($jumlah_arr[$i] ?? '');
        $satuan = trim($satuan_arr[$i] ?? '');
        if (!empty($nama_obat)) {
            $daftar_obat .= "$nomor. $nama_obat — $jumlah $satuan\n";
            $nomor++;
        }
    }

    // Format nomor ke 62...
    $no_wa = preg_replace('/[^0-9]/', '', $no_wa_mentah);
    if (substr($no_wa, 0, 1) === '0') {
        $no_wa = '62' . substr($no_wa, 1);
    }
    // Format nomor tujuan
    $no_wa_tujuan = preg_replace('/[^0-9]/', '', $no_wa_tujuan_mentah);
    if (substr($no_wa_tujuan, 0, 1) === '0') {
        $no_wa_tujuan = '62' . substr($no_wa_tujuan, 1);
    }

    if (!empty($nama_pasien) && !empty($no_wa) && !empty($daftar_obat)) {
        // === 1. PESAN UNTUK APOTEK ===
        $pesan_apotek = "📋 PEMESANAN OBAT DARI PMB SITI SHOFI'AH\n\n";
        $pesan_apotek .= "Apotek Tujuan: $nama_pasien\n";
        $pesan_apotek .= "No. WA: $no_wa\n";
        if (!empty($nama_tujuan)) {
            $pesan_apotek .= "Atas Nama: $nama_tujuan\n";
            $pesan_apotek .= "No. WA Tujuan: $no_wa_tujuan\n";
        }
        $pesan_apotek .= "Dikirim oleh: $nama_pengguna\n";
        $pesan_apotek .= "Tanggal: " . date('d/m/Y H:i') . "\n\n";
        $pesan_apotek .= "📦 DAFTAR OBAT YANG DIPESAN:\n";
        $pesan_apotek .= "--------------------------------\n";
        $pesan_apotek .= $daftar_obat;
        $pesan_apotek .= "--------------------------------\n";
        if (!empty($permintaan_ke_apotek)) {
            $pesan_apotek .= "Catatan untuk Apoteker:\n$permintaan_ke_apotek\n";
        }
        $pesan_apotek .= "\n— Mohon disiapkan —";

        // === 2. PESAN UNTUK TUJUAN ===
        $pesan_pasien = "📢 PEMESANAN OBAT DARI PMB SITI SHOFI'AH\n\n";
        $pesan_pasien .= "Kepada Yth. " . (!empty($nama_tujuan) ? $nama_tujuan : $nama_pasien) . ",\n\n";
        $pesan_pasien .= "+++++++++++++++++++++++++++++++++++++++\n";
        $pesan_pasien .= "🏥 " . (!empty($nama_tujuan) ? $nama_tujuan : $nama_pasien) . "\n\n";
        $pesan_pasien .= "Berikut daftar obatnya:\n";
        $pesan_pasien .= "________________________________\n";
        $pesan_pasien .= $daftar_obat;
        $pesan_pasien .= "________________________________\n";
        if (!empty($permintaan_ke_apotek)) {
            $pesan_pasien .= "Keterangan: $permintaan_ke_apotek\n";
        }
        $pesan_pasien .= "\nStatus: 📤 Dikirim — Sedang diproses\n";
        $pesan_pasien .= "+++++++++++++++++++++++++++++++++++++++++\n\n";
        $pesan_pasien .= "— PMB SITI SHOFI'AH —";

        // === FUNGSI KIRIM WA ===
        function kirimWA($nomor, $pesan, $token) {
            if (empty($nomor) || $nomor === '62') return 'tidak';
            $url = 'https://api.fonnte.com/send';
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
                'target' => $nomor,
                'message' => $pesan,
                'delay' => 2,
                'typing' => true
            ]));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: $token"]);
            $respon = curl_exec($ch);
            $kode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            return ($kode === 200) ? 'ya' : 'tidak';
        }

        // === KIRIM KE APOTEK & TUJUAN ===
        $notif_apotek = kirimWA($no_apotek, $pesan_apotek, $token_fonnte);
        $nomor_kirim = !empty($no_wa_tujuan) ? $no_wa_tujuan : $no_wa;
        $notif_pasien = kirimWA($nomor_kirim, $pesan_pasien, $token_fonnte);

        // === SIMPAN KE DATABASE ===
        $simpan = mysqli_query($koneksi, "
            INSERT INTO pemesanan_obat 
                (nama_pasien, no_wa, nama_tujuan, no_wa_tujuan, daftar_obat, permintaan_ke_apotek, status_pemesanan, dikirim_oleh, notif_ke_pasien, notif_ke_apotek)
            VALUES 
                ('" . mysqli_real_escape_string($koneksi, $nama_pasien) . "', 
                 '$no_wa',
                 '" . mysqli_real_escape_string($koneksi, $nama_tujuan) . "',
                 '$no_wa_tujuan',
                 '" . mysqli_real_escape_string($koneksi, $daftar_obat) . "', 
                 '" . mysqli_real_escape_string($koneksi, $permintaan_ke_apotek) . "', 
                 '$status_pemesanan', 
                 '" . mysqli_real_escape_string($koneksi, $nama_pengguna) . "', 
                 '$notif_pasien', 
                 '$notif_apotek')
        ");

        if ($simpan) {
            $pesan = '<div class="alert alert-success">✅ Pemesanan Tersimpan! ';
            $pesan .= ($notif_apotek === 'ya' ? '📤 Apotek: Terkirim ' : '📤 Apotek: Gagal ');
            $pesan .= ($notif_pasien === 'ya' ? '📤 Tujuan: Terkirim' : '📤 Tujuan: Gagal');
            $pesan .= '</div>';
            $nama_pasien = $no_wa = $nama_tujuan = $no_wa_tujuan = $permintaan_ke_apotek = '';
        } else {
            $pesan = '<div class="alert alert-danger">⚠️ Gagal Simpan: ' . mysqli_error($koneksi) . '</div>';
        }
    } else {
        $pesan = '<div class="alert alert-warning">⚠️ Lengkapi Nama Apotek, Nomor WA, dan Daftar Obat!</div>';
    }
}

// === RIWAYAT PEMESANAN — DIPERBAIKI KOLASI ===
$riwayat = mysqli_query($koneksi, "
    SELECT po.*, u.nama_lengkap AS nama_pengguna 
    FROM pemesanan_obat po
    LEFT JOIN pengguna u 
      ON po.dikirim_oleh COLLATE utf8mb4_unicode_ci = u.nama_lengkap COLLATE utf8mb4_unicode_ci
    ORDER BY po.waktu_kirim_apotek DESC 
    LIMIT 30
");
?>

<style>
.card { border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 20px; }
.card-header { background: linear-gradient(135deg, #28a745, #20c997); color: white; font-weight: 600; }
.label-obat { color: #20c997; font-weight: 600; }
.btn-kirim { background: #28a745; border-color: #28a745; color: white; }
.btn-kirim:hover { background: #218838; border-color: #218838; color: white; }
.btn-tambah { background: #0d6efd; color: white; }
.btn-tambah:hover { background: #0b5ed7; color: white; }
.btn-hapus { background: #dc3545; color: white; padding: 2px 8px; font-size: 0.8rem; }
.btn-hapus:hover { background: #bb2d3b; color: white; }
.table-obat th, .table-obat td { padding: 8px 10px; vertical-align: middle; }
.status-kirim { color: #3b82f6; font-weight: 600; }
.status-proses { color: #f59e0b; font-weight: 600; }
.status-siap { color: #10b981; font-weight: 600; }
.status-ambil { color: #7c3aed; font-weight: 600; }
.status-batal { color: #ef4444; font-weight: 600; }
</style>

<div class="container-fluid px-2 py-3">
    <div class="card">
        <div class="card-header">💊 Pemesanan Obat ke Apotek</div>
        <div class="card-body">
            <?= $pesan ?>
            
            <form method="POST" id="formPemesanan">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label label-obat">Nama Apotek Tujuan *</label>
                        <select name="nama_pasien" id="pilihApotek" class="form-control" required>
                            <option value="">— Pilih Apotek —</option>
                            <option value="Apotek Sido Waras" <?= ($nama_pasien === 'Apotek Sido Waras') ? 'selected' : '' ?>>Apotek Sido Waras</option>
                            <option value="Apotek Bergas Waras" <?= ($nama_pasien === 'Apotek Bergas Waras') ? 'selected' : '' ?>>Apotek Bergas Waras</option>
                            <option value="Yozep" <?= ($nama_pasien === 'Yozep') ? 'selected' : '' ?>>Yozep</option>
                            <option value="Lainnya" <?= ($nama_pasien === 'Lainnya') ? 'selected' : '' ?>>Lainnya</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label label-obat">Nomor W.A Apotek *</label>
                        <input type="tel" name="no_wa" class="form-control" 
                               placeholder="08" value="<?= htmlspecialchars($no_wa) ?>" required>
                        
                    </div>
                    <!-- === NAMA & NOMOR TUJUAN BARU === -->
                    <div class="col-md-6">
                        <label class="form-label label-obat">Nama Penerima Tujuan</label>
                        <input type="text" name="nama_tujuan" class="form-control" 
                               placeholder="" value="<?= htmlspecialchars($nama_tujuan) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label label-obat">Nomor WhatsApp</label>
                        <input type="tel" name="no_wa_tujuan" class="form-control" 
                               placeholder="08" value="<?= htmlspecialchars($no_wa_tujuan) ?>">
                        <small class="text-muted">-</small>
                    </div>
                </div>

                <!-- TABEL DAFTAR OBAT DENGAN KOLOM SATUAN -->
                <div class="mb-3">
                    <label class="form-label label-obat">📦 Daftar Obat & Jumlah *</label>
                    <div class="table-responsive">
                        <table class="table table-bordered table-obat" id="tabelObat">
                            <thead style="background: #f0fdf4;">
                                <tr>
                                    <th width="60" class="text-center">No</th>
                                    <th>Nama Obat</th>
                                    <th width="150">Jumlah</th>
                                    <th width="130">Satuan</th>
                                    <th width="70" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="badanTabelObat">
                                <tr class="baris-obat">
                                    <td class="text-center nomor-urut">1</td>
                                    <td>
                                        <input type="text" name="nama_obat[]" class="form-control form-control-sm" 
                                               placeholder="Contoh: Paracetamol 500mg" required>
                                    </td>
                                    <td>
                                        <input type="text" name="jumlah[]" class="form-control form-control-sm" 
                                               placeholder="Contoh: 10" required>
                                    </td>
                                    <td>
                                        <select name="satuan[]" class="form-control form-control-sm">
                                            <option value="Pcs">Pcs</option>
                                            <option value="Pack">Pack</option>
                                            <option value="Box">Box</option>
                                            <option value="Botol">Botol</option>
                                            <option value="Strip">Strip</option>
                                            <option value="Kotak">Kotak</option>
                                        </select>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-hapus" onclick="hapusBaris(this)">✕</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-tambah btn-sm mt-2" onclick="tambahBaris()">
                        ➕ Tambah Baris Obat
                    </button>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-12">
                        <label class="form-label label-obat">📝 Catatan Khusus untuk Apoteker</label>
                        <textarea name="permintaan_ke_apotek" class="form-control" rows="3" 
                                  placeholder="Tidak Ada"><?= htmlspecialchars($permintaan_ke_apotek) ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label label-obat">Status Pemesanan</label>
                        <select name="status_pemesanan" class="form-control">
                            <option value="dikirim_ke_apotek" selected>📤 Dikirim ke Apotek</option>
                            <option value="diproses_apotek">🔄 Sedang Diproses Apotek</option>
                            <option value="siap_diambil">✅ Siap Diambil</option>
                            <option value="sudah_diambil">✅ Sudah Diambil</option>
                            <option value="dibatalkan">❌ Dibatalkan</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label label-obat">No. WA PMB SITI SHOFI'AH</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($no_apotek) ?>" readonly>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-kirim">📤 Kirim Pemesanan ke Apotek & Tujuan</button>
                    <a href="pemesanan_obat.php" class="btn btn-secondary">🔄 Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">📋 Riwayat Pemesanan Obat</div>
        <div class="card-body p-0">
            <?php if (mysqli_num_rows($riwayat) === 0): ?>
            <p class="p-4 text-muted text-center">Belum ada pemesanan obat</p>
            <?php else: ?>
            <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead class="table-light">
                <tr>
                    <th width="150">Waktu Kirim</th>
                    <th>Apotek / Tujuan</th>
                    <th width="130">Status</th>
                    <th width="90">Apotek</th>
                    <th width="90">Tujuan</th>
                    <th width="150">Dikirim Oleh</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($r = mysqli_fetch_assoc($riwayat)): ?>
                <tr>
                    <td class="text-muted small"><?= date('d/m/Y H:i', strtotime($r['waktu_kirim_apotek'])) ?></td>
                    <td>
                        <strong><?= htmlspecialchars($r['nama_pasien']) ?></strong><br>
                        <?php if (!empty($r['nama_tujuan'])): ?>
                        <small>→ <?= htmlspecialchars($r['nama_tujuan']) ?></small><br>
                        <?php endif; ?>
                        <small><?= htmlspecialchars($r['no_wa']) ?><?= !empty($r['no_wa_tujuan']) ? " / {$r['no_wa_tujuan']}" : '' ?></small>
                    </td>
                    <td class="
                        <?php 
                        switch ($r['status_pemesanan']) {
                            case 'dikirim_ke_apotek': echo 'status-kirim'; break;
                            case 'diproses_apotek': echo 'status-proses'; break;
                            case 'siap_diambil': echo 'status-siap'; break;
                            case 'sudah_diambil': echo 'status-ambil'; break;
                            case 'dibatalkan': echo 'status-batal'; break;
                        }
                        ?>
                    ">
                        <?php 
                        $label = [
                            'dikirim_ke_apotek' => '📤 Ke Apotek',
                            'diproses_apotek' => '🔄 Diproses',
                            'siap_diambil' => '✅ Siap Ambil',
                            'sudah_diambil' => '✅ Sudah Ambil',
                            'dibatalkan' => '❌ Dibatalkan'
                        ];
                        echo $label[$r['status_pemesanan']];
                        ?>
                    </td>
                    <td class="text-center">
                        <?= $r['notif_ke_apotek'] === 'ya' ? '<span class="text-success">✅</span>' : '<span class="text-danger">❌</span>' ?>
                    </td>
                    <td class="text-center">
                        <?= $r['notif_ke_pasien'] === 'ya' ? '<span class="text-success">✅</span>' : '<span class="text-danger">❌</span>' ?>
                    </td>
                    <td><strong><?= htmlspecialchars($r['nama_pengguna'] ?? $r['dikirim_oleh']) ?></strong></td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- === JAVASCRIPT: TAMBAH/HAPUS BARIS === -->
<script>
function tambahBaris() {
    const badan = document.getElementById('badanTabelObat');
    const nomor = badan.children.length + 1;
    const barisBaru = document.createElement('tr');
    barisBaru.className = 'baris-obat';
    barisBaru.innerHTML = `
        <td class="text-center nomor-urut">${nomor}</td>
        <td>
            <input type="text" name="nama_obat[]" class="form-control form-control-sm" 
                   placeholder="Contoh: Paracetamol 500mg" required>
        </td>
        <td>
            <input type="text" name="jumlah[]" class="form-control form-control-sm" 
                   placeholder="Contoh: 10" required>
        </td>
        <td>
            <select name="satuan[]" class="form-control form-control-sm">
                <option value="Pcs">Pcs</option>
                <option value="Pack">Pack</option>
                <option value="Box">Box</option>
                <option value="Botol">Botol</option>
                <option value="Strip">Strip</option>
                <option value="Kotak">Kotak</option>
            </select>
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-hapus" onclick="hapusBaris(this)">✕</button>
        </td>
    `;
    badan.appendChild(barisBaru);
}

function hapusBaris(tombol) {
    const baris = tombol.closest('.baris-obat');
    const badan = document.getElementById('badanTabelObat');
    if (badan.children.length > 1) {
        baris.remove();
        perbaruiNomorUrut();
    } else {
        alert('⚠️ Minimal harus ada 1 baris obat!');
    }
}

function perbaruiNomorUrut() {
    const baris = document.querySelectorAll('.baris-obat');
    baris.forEach((b, indeks) => {
        b.querySelector('.nomor-urut').textContent = indeks + 1;
    });
}
</script>