<?php
require 'config.php';
cek_login();

$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    $id = intval($_POST['id'] ?? 0);
    $nama = trim($_POST['nama'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $nama_suami = trim($_POST['nama_suami'] ?? '');
    $tgl_lahir = trim($_POST['tgl_lahir'] ?? '');
    $metode_kb = trim($_POST['metode_kb'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');

    if (empty($nama)) {
        $pesan = '<div class="alert alert-danger">❌ Nama peserta tidak boleh kosong!</div>';
    } else {
        if ($aksi === 'tambah') {
            mysqli_query($koneksi, "INSERT INTO data_kb (nama, alamat, nama_suami, tgl_lahir, metode_kb, keterangan) 
                VALUES ('$nama', '$alamat', '$nama_suami', '$tgl_lahir', '$metode_kb', '$keterangan')");
            $pesan = '<div class="alert alert-success">✅ Data KB berhasil ditambahkan!</div>';
        } elseif ($aksi === 'ubah') {
            mysqli_query($koneksi, "UPDATE data_kb SET 
                nama = '$nama', 
                alamat = '$alamat', 
                nama_suami = '$nama_suami', 
                tgl_lahir = '$tgl_lahir', 
                metode_kb = '$metode_kb', 
                keterangan = '$keterangan' 
                WHERE id = '$id'");
            $pesan = '<div class="alert alert-success">✅ Data KB berhasil diperbarui!</div>';
        }
    }
}

// Hapus Data
if (isset($_GET['hapus'])) {
    $id_hapus = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM data_kb WHERE id = '$id_hapus'");
    header("Location: peserta_kb.php");
    exit;
}

// Pencarian
$cari = $_GET['cari'] ?? '';
$where = '';
if (!empty($cari)) {
    $where = "WHERE nama LIKE '%$cari%' OR alamat LIKE '%$cari%' OR metode_kb LIKE '%$cari%'";
}

// Ambil Data
$daftar_kb = mysqli_query($koneksi, "SELECT * FROM data_kb $where ORDER BY id DESC");
?>
<?php include 'sidebar.php'; ?>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background-color: #f0f4f8;
    font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
}

.konten-utama {
    display: flex;
    justify-content: flex-start;
    align-items: flex-start;
    min-height: 100vh;
    padding: 30px 25px;
    margin-left: 220px;
}

.konten-utama > .card {
    width: 100%;
    max-width: 1100px;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
    border: none;
    overflow: hidden;
}

.card-header {
    background: linear-gradient(135deg, #059669, #10b981);
    color: white;
    padding: 16px 22px;
    font-size: 18px;
    font-weight: 600;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border: none;
}

.judul-halaman {
    text-align: center;
    flex: 1;
}

.tombol-logout {
    background: rgba(255,255,255,0.2);
    color: white;
    border: 1px solid rgba(255,255,255,0.3);
    padding: 8px 16px;
    font-size: 14px;
    font-weight: 500;
    border-radius: 20px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.tombol-logout:hover {
    background: rgba(255,255,255,0.3);
    color: white;
    transform: scale(1.05);
}

.card-body {
    padding: 25px;
}

.form-label {
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 8px;
    display: block;
    font-size: 14px;
}

.form-control, .form-select {
    border-radius: 10px;
    border: 1px solid #cbd5e1;
    padding: 10px 14px;
    font-size: 14px;
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    border-color: #059669;
    box-shadow: 0 0 0 4px rgba(5, 150, 105, 0.12);
    outline: none;
}

.btn {
    border-radius: 10px;
    padding: 10px 22px;
    font-weight: 600;
    font-size: 14px;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.btn-primary {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: white;
}

.btn-success {
    background: linear-gradient(135deg, #059669, #10b981);
    color: white;
}

.btn-secondary {
    background: #f1f5f9;
    color: #475569;
}

.btn-secondary:hover {
    background: #e2e8f0;
    color: #1e293b;
}

.alert {
    padding: 12px 16px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-weight: 500;
}

.alert-success {
    background: #dcfce7;
    color: #166534;
    border: 1px solid #bbf7d0;
}

.alert-danger {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fecaca;
}

.row {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
}

.col-md-4, .col-md-6 {
    flex: 1;
    min-width: 200px;
}

.col-md-3 {
    flex: 0 0 calc(25% - 12px);
    min-width: 160px;
}

.text-center {
    text-align: center;
}

.text-end {
    text-align: right;
}

.me-2 {
    margin-right: 8px;
}

.mb-3 {
    margin-bottom: 18px;
}

.mb-4 {
    margin-bottom: 22px;
}

.mt-3 {
    margin-top: 15px;
}

.p-4 {
    padding: 22px;
}

.bg-light {
    background: #f8fafc;
}

.rounded {
    border-radius: 12px;
}

.border {
    border: 1px solid #e2e8f0;
}

.judul-tabel {
    text-align: center;
    font-size: 17px;
    font-weight: 700;
    color: #1e293b;
    margin: 30px 0 18px;
    letter-spacing: 0.5px;
}

.bungkus-tabel {
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
}

.tabel-kb {
    width: 100%;
    border-collapse: collapse;
    background: #ffffff;
}

.tabel-kb thead {
    background: linear-gradient(90deg, #059669, #10b981);
}

.tabel-kb th {
    color: white;
    padding: 14px 10px;
    font-size: 13.5px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: none;
    white-space: nowrap;
}

.tabel-kb td {
    padding: 14px 10px;
    font-size: 14px;
    color: #334155;
    border-bottom: 1px solid #e2e8f0;
}

.tabel-kb tbody tr {
    transition: all 0.25s ease;
}

.tabel-kb tbody tr:hover {
    background: #f0fdf4;
}

.nomor-urut {
    text-align: center;
    font-weight: 700;
    color: #059669;
    width: 50px;
}

.teks-kiri { text-align: left; padding-left: 12px !important; }
.teks-tengah { text-align: center; }

.kolom-tombol {
    text-align: center;
    display: flex;
    justify-content: center;
    gap: 8px;
    padding: 10px 6px !important;
    white-space: nowrap;
}

.tombol-ubah {
    background: linear-gradient(135deg, #facc15, #f59e0b);
    color: #78350f;
    border: none;
    padding: 8px 14px;
    font-size: 13px;
    font-weight: 600;
    border-radius: 20px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
}

.tombol-ubah:hover {
    transform: scale(1.08);
    box-shadow: 0 5px 14px rgba(245, 158, 11, 0.35);
}

.tombol-hapus {
    background: linear-gradient(135deg, #f87171, #ef4444);
    color: white;
    border: none;
    padding: 8px 14px;
    font-size: 13px;
    font-weight: 600;
    border-radius: 20px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.tombol-hapus:hover {
    transform: scale(1.08);
    box-shadow: 0 5px 14px rgba(239, 68, 68, 0.35);
}

.form-cari {
    display: flex;
    gap: 10px;
    align-items: center;
    justify-content: flex-end;
    margin-bottom: 20px;
}

.form-cari input {
    max-width: 280px;
}
</style>

<div class="konten-utama">
    <div class="card">
        <div class="card-header">
            <div></div>
            <div class="judul-halaman">📋 Data Peserta KB</div>
            <a href="logout.php" class="tombol-logout" onclick="return confirm('Yakin ingin keluar dari sistem?')">🚪 Keluar</a>
        </div>

        <div class="card-body">
            <?=$pesan?>

            <form method="POST" class="mb-4 p-4 bg-light rounded border">
                <input type="hidden" name="aksi" id="aksi" value="tambah">
                <input type="hidden" name="id" id="id_edit" value="0">

                <h5 id="judul-form" class="mb-3 text-center">➕ Tambah Peserta KB</h5>
                <hr class="mb-4">

                <div class="row mb-3">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Nama Peserta <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="nama" class="form-control" placeholder="Nama lengkap peserta" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Nama Suami</label>
                        <input type="text" name="nama_suami" id="nama_suami" class="form-control" placeholder="Nama suami">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamat" id="alamat" class="form-control" placeholder="Alamat lengkap">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Metode KB</label>
                        <select name="metode_kb" id="metode_kb" class="form-select">
                            <option value="">-- Pilih --</option>
                            <option value="Pil">Pil</option>
                            <option value="Kondom">Kondom</option>
                            <option value="Suntik">Suntik</option>
                            <option value="Implan">Implan</option>
                            <option value="IUD">IUD</option>
                            <option value="MOW">MOW</option>
                            <option value="MOP">MOP</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Keterangan</label>
                        <input type="text" name="keterangan" id="keterangan" class="form-control" placeholder="Catatan tambahan">
                    </div>
                </div>

                <div class="text-center" style="margin-top: 8px;">
                    <button type="submit" class="btn btn-success me-2">💾 Simpan</button>
                    <button type="reset" class="btn btn-secondary" onclick="resetForm()">↩️ Reset</button>
                </div>
            </form>

            <form method="GET" class="form-cari">
                <input type="text" name="cari" class="form-control" placeholder="🔍 Cari nama / alamat / metode KB..." value="<?=htmlspecialchars($cari)?>">
                <button type="submit" class="btn btn-primary">Cari</button>
                <?php if (!empty($cari)): ?>
                <a href="peserta_kb.php" class="btn btn-secondary">Reset</a>
                <?php endif; ?>
            </form>

            <h5 class="judul-tabel">📋 Daftar Peserta KB</h5>
            <div class="bungkus-tabel">
                <table class="tabel-kb">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Peserta</th>
                            <th>Nama Suami</th>
                            <th>Tanggal Lahir</th>
                            <th>Alamat</th>
                            <th>Metode KB</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $no = 1; while ($d = mysqli_fetch_assoc($daftar_kb)): ?>
                        <tr>
                            <td class="nomor-urut"><?=$no++?></td>
                            <td class="teks-kiri"><strong><?=htmlspecialchars($d['nama'])?></strong></td>
                            <td class="teks-kiri"><?=htmlspecialchars($d['nama_suami'] ?? '-')?></td>
                            <td class="teks-tengah"><?=!empty($d['tgl_lahir']) ? date('d/m/Y', strtotime($d['tgl_lahir'])) : '-'?></td>
                            <td class="teks-kiri"><?=htmlspecialchars($d['alamat'] ?? '-')?></td>
                            <td class="teks-tengah"><?=htmlspecialchars($d['metode_kb'] ?? '-')?></td>
                            <td class="kolom-tombol">
                                <a href="javascript:void(0)" class="tombol-ubah" onclick="editData(<?=htmlspecialchars(json_encode($d), ENT_QUOTES)?>)">✏️ Ubah</a>
                                <a href="?hapus=<?=$d['id']?>" class="tombol-hapus" onclick="return confirm('Yakin hapus data ini?')">🗑️ Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function editData(data) {
    document.getElementById('aksi').value = 'ubah';
    document.getElementById('id_edit').value = data.id;
    document.getElementById('nama').value = data.nama;
    document.getElementById('nama_suami').value = data.nama_suami || '';
    document.getElementById('tgl_lahir').value = data.tgl_lahir || '';
    document.getElementById('alamat').value = data.alamat || '';
    document.getElementById('metode_kb').value = data.metode_kb || '';
    document.getElementById('keterangan').value = data.keterangan || '';
    document.getElementById('judul-form').innerHTML = '✏️ Ubah Data Peserta KB';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function resetForm() {
    document.getElementById('aksi').value = 'tambah';
    document.getElementById('id_edit').value = '0';
    document.getElementById('nama').value = '';
    document.getElementById('nama_suami').value = '';
    document.getElementById('tgl_lahir').value = '';
    document.getElementById('alamat').value = '';
    document.getElementById('metode_kb').value = '';
    document.getElementById('keterangan').value = '';
    document.getElementById('judul-form').innerHTML = '➕ Tambah Peserta KB';
}
</script>

</body>
</html>