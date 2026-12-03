<?php
require 'config.php';
cek_login();
include 'sidebar.php';
include 'header_tanpacari.php';
date_default_timezone_set('Asia/Jakarta');

// === 🔑 TOKEN FONNTE — Isi token Anda di sini ===
$token_fonnte = 'PtNGV4JeQwvZzgtQBh7X'; // Ganti dengan token Anda

// === AMBIL NAMA PENGGUNA ===
$nama_pengguna = 'Pengguna';
if (isset($_SESSION['id_pengguna'])) {
    $ambil_user = mysqli_query($koneksi, "SELECT nama_lengkap FROM pengguna WHERE id = '" . intval($_SESSION['id_pengguna']) . "'");
    if ($u = mysqli_fetch_assoc($ambil_user)) {
        $nama_pengguna = $u['nama_lengkap'];
    }
}

$pesan = '';
$nomor = '';
$isi_pesan = '';
$status_kirim = '';

// === PROSES KIRIM LANGSUNG ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomor_mentah = trim($_POST['nomor'] ?? '');
    $isi_pesan = trim($_POST['isi_pesan'] ?? '');
    $nama_tujuan = trim($_POST['nama_tujuan'] ?? '');

    // Format nomor ke 62...
    $nomor = preg_replace('/[^0-9]/', '', $nomor_mentah);
    if (substr($nomor, 0, 1) === '0') {
        $nomor = '62' . substr($nomor, 1);
    }

    if (!empty($nomor) && !empty($isi_pesan)) {
        // === KIRIM LANGSUNG MELALUI FONNTE ===
        $url = 'https://api.fonnte.com/send';
        $data = [
            'target' => $nomor,
            'message' => $isi_pesan,
            'delay' => 1,
            'typing' => true
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: $token_fonnte"
        ]);

        $respon = curl_exec($ch);
        $kode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $berhasil = ($kode === 200);

        // Simpan ke database
        mysqli_query($koneksi, "
            INSERT INTO pesan_whatsapp 
                (nomor_tujuan, nama_tujuan, isi_pesan, dikirim_oleh, status)
            VALUES 
                ('$nomor', '" . mysqli_real_escape_string($koneksi, $nama_tujuan) . "', 
                 '" . mysqli_real_escape_string($koneksi, $isi_pesan) . "', 
                 '" . mysqli_real_escape_string($koneksi, $nama_pengguna) . "', 
                 '" . ($berhasil ? 'terkirim' : 'gagal') . "')
        ");

        if ($berhasil) {
            $pesan = '<div class="alert alert-success">✅ Pesan BERHASIL dikirim langsung!</div>';
        } else {
            $pesan = '<div class="alert alert-danger">⚠️ Gagal kirim. Cek token & nomor. Respons: ' . htmlspecialchars($respon) . '</div>';
        }
    } else {
        $pesan = '<div class="alert alert-warning">⚠️ Isi nomor dan pesan terlebih dahulu!</div>';
    }
}

// === RIWAYAT ===
$riwayat = mysqli_query($koneksi, "
    SELECT * FROM pesan_whatsapp ORDER BY waktu_kirim DESC LIMIT 30
");
?>

<style>
.card { border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 20px; }
.card-header { background: linear-gradient(135deg, #25d366, #128c7e); color: white; font-weight: 600; }
.label-wa { color: #128c7e; font-weight: 600; }
.btn-kirim { background: #25d366; border-color: #25d366; color: white; }
.btn-kirim:hover { background: #1fb559; border-color: #1fb559; color: white; }
.status-terkirim { color: #10b981; font-weight: 600; }
.status-gagal { color: #ef4444; font-weight: 600; }
</style>

<div class="container-fluid px-2 py-3">
    <div class="card">
        <div class="card-header">💬 Kirim Pesan WhatsApp — Langsung</div>
        <div class="card-body">
            <?= $pesan ?>

            <form method="POST">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label label-wa">Nama Penerima</label>
                        <input type="text" name="nama_tujuan" class="form-control" placeholder="Nama pasien">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label label-wa">Nomor WhatsApp *</label>
                        <input type="tel" name="nomor" class="form-control" placeholder="08123456789" required>
                        <small class="text-muted">Bisa mulai dengan 0</small>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label label-wa">Isi Pesan *</label>
                        <textarea name="isi_pesan" class="form-control" rows="4" placeholder="Tulis pesan..." required></textarea>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-kirim">📤 Kirim Langsung Sekarang</button>
                    <a href="kirim_pesan_wa.php" class="btn btn-secondary">🔄 Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">📋 Riwayat Pesan</div>
        <div class="card-body p-0">
            <?php if (mysqli_num_rows($riwayat) === 0): ?>
            <p class="p-3 text-muted text-center">Belum ada pesan</p>
            <?php else: ?>
            <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead class="table-light">
                <tr>
                    <th>Waktu</th>
                    <th>Nama / Nomor</th>
                    <th>Pesan</th>
                    <th>Status</th>
                    <th>Oleh</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($r = mysqli_fetch_assoc($riwayat)): ?>
                <tr>
                    <td class="text-muted small"><?= date('d/m/Y H:i', strtotime($r['waktu_kirim'])) ?></td>
                    <td>
                        <strong><?= htmlspecialchars($r['nama_tujuan'] ?: '-') ?></strong><br>
                        <small><?= htmlspecialchars($r['nomor_tujuan']) ?></small>
                    </td>
                    <td><small><?= htmlspecialchars(substr($r['isi_pesan'], 0, 55)) ?>...</small></td>
                    <td class="<?= $r['status'] === 'terkirim' ? 'status-terkirim' : 'status-gagal' ?>">
                        <?= $r['status'] === 'terkirim' ? '✅ Terkirim' : '❌ Gagal' ?>
                    </td>
                    <td><small><?= htmlspecialchars($r['dikirim_oleh']) ?></small></td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>