<?php
require 'config.php';
cek_login();

// Ambil tanggal tampilkan
$tanggal = $_GET['tanggal'] ?? date('d-m-Y');
$tanggal_sql = date('Y-m-d', strtotime($tanggal));

$pesan = '';

// === SIMPAN / UBAH DATA KB ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    $id = intval($_POST['id'] ?? 0);
    $id_pasien = intval($_POST['id_pasien'] ?? 0);
    $metode_kb = $_POST['metode_kb'] ?? []; // array dari pilihan
    $metode_kb_str = implode(', ', $metode_kb); // gabungkan jadi teks
    $keterangan = trim($_POST['keterangan'] ?? '');

    if (empty($id_pasien)) {
        $pesan = '<div style="padding:12px; background:#fee2e2; color:#991b1b; border-radius:8px; margin-bottom:15px;">❌ Silakan pilih nama pasien terlebih dahulu!</div>';
    } else {
        if ($aksi === 'tambah') {
            mysqli_query($koneksi, "INSERT INTO data_kb (id_pasien, metode_kb, keterangan, tgl_input) 
                VALUES ('$id_pasien', '$metode_kb_str', '$keterangan', '$tanggal_sql')");
            $pesan = '<div style="padding:12px; background:#dcfce7; color:#166534; border-radius:8px; margin-bottom:15px;">✅ Data KB berhasil ditambahkan!</div>';
        } elseif ($aksi === 'ubah') {
            mysqli_query($koneksi, "UPDATE data_kb SET 
                id_pasien = '$id_pasien',
                metode_kb = '$metode_kb_str',
                keterangan = '$keterangan' 
                WHERE id = '$id'");
            $pesan = '<div style="padding:12px; background:#dcfce7; color:#166534; border-radius:8px; margin-bottom:15px;">✅ Data KB berhasil diperbarui!</div>';
        }
    }
}

// === HAPUS DATA ===
if (isset($_GET['hapus'])) {
    $id_hapus = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM data_kb WHERE id = '$id_hapus'");
    header("Location: peserta_kb.php?tanggal=$tanggal");
    exit;
}

// === AMBIL DAFTAR PASIEN (untuk pilihan) ===
$daftar_pasien = mysqli_query($koneksi, "SELECT * FROM pasien ORDER BY nama_pasien ASC");

// === AMBIL DATA KB + DATA PASIEN ===
$daftar_kb = mysqli_query($koneksi, "
    SELECT kb.*, p.no_rm, p.nama_pasien, p.alamat, p.kecamatan, p.no_hp, p.tgl_lahir 
    FROM data_kb kb 
    LEFT JOIN pasien p ON kb.id_pasien = p.id 
    WHERE DATE(kb.tgl_input) = '$tanggal_sql' 
    ORDER BY kb.id DESC
");

// Fungsi hitung umur otomatis
function hitung_umur($tgl_lahir) {
    if (empty($tgl_lahir)) return '-';
    $lahir = new DateTime($tgl_lahir);
    $sekarang = new DateTime();
    $diff = $sekarang->diff($lahir);
    return $diff->y . ' Thn ' . $diff->m . ' Bln';
}
?>
<?php include 'sidebar.php'; ?>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.konten-utama {
    margin-left: 250px;
    padding: 25px;
    min-height: 100vh;
    background-color: #f0f4f8;
}

/* === JUDUL BIRU UNGU === */
.judul-biru {
    background: linear-gradient(90deg, #4f46e5, #6366f1);
    color: white;
    padding: 14px 22px;
    border-radius: 10px;
    font-size: 17px;
    font-weight: 600;
    margin-bottom: 18px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* === KOTAK PILIH TANGGAL === */
.kotak-tanggal {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 18px;
    flex-wrap: wrap;
}

.kotak-tanggal label {
    font-weight: 600;
    font-size: 15px;
    color: #1e293b;
}

.kotak-tanggal input[type="date"] {
    padding: 12px 16px;
    font-size: 15px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    min-height: 48px;
    width: 220px;
}

.btn-biru {
    background: linear-gradient(90deg, #2563eb, #3b82f6);
    color: white;
    border: none;
    padding: 12px 32px;
    font-size: 15px;
    font-weight: 600;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-biru:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
}

.info-tanggal {
    margin-left: auto;
    font-weight: 600;
    color: #4f46e5;
    font-size: 15px;
}

/* === KOTAK FORM INPUT === */
.kotak-form {
    background: white;
    padding: 28px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    margin-bottom: 25px;
}

.kotak-form h5 {
    font-size: 16px;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e2e8f0;
}

.baris {
    display: flex;
    flex-wrap: wrap;
    gap: 15px 20px;
    margin-bottom: 18px;
}

.kolom {
    flex: 1;
    min-width: 180px;
}

.kolom label {
    display: block;
    font-weight: 600;
    font-size: 14px;
    color: #374151;
    margin-bottom: 8px;
}

.kolom input, .kolom select {
    width: 100%;
    padding: 12px 14px;
    font-size: 14px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    min-height: 46px;
}

.kolom input:disabled {
    background: #f1f5f9;
    color: #475569;
}

/* === CHECKBOX METODE KB === */
.kotak-metode {
    display: flex;
    flex-wrap: wrap;
    gap: 12px 20px;
    padding: 15px;
    background: #f8fafc;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
}

.item-metode {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
}

.item-metode input[type="checkbox"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
}

/* === TOMBOL === */
.btn-hijau {
    background: linear-gradient(90deg, #059669, #10b981);
    color: white;
    border: none;
    padding: 12px 28px;
    font-size: 15px;
    font-weight: 600;
    border-radius: 8px;
    cursor: pointer;
    margin-right: 10px;
}

.btn-hijau:hover {
    transform: translateY(-2px);
}

.btn-abu {
    background: #f1f5f9;
    color: #475569;
    border: none;
    padding: 12px 28px;
    font-size: 15px;
    font-weight: 600;
    border-radius: 8px;
    cursor: pointer;
}

.btn-abu:hover {
    background: #e2e8f0;
}

/* === TABEL DATA === */
.wadah-tabel {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    overflow: hidden;
}

.tabel-data {
    width: 100%;
    border-collapse: collapse;
}

.tabel-data thead {
    background: linear-gradient(90deg, #4f46e5, #6366f1);
}

.tabel-data th {
    color: white;
    padding: 12px 10px;
    font-size: 13.5px;
    font-weight: 600;
    text-align: left;
    white-space: nowrap;
}

.tabel-data td {
    padding: 12px 10px;
    font-size: 14px;
    color: #374151;
    border-bottom: 1px solid #e5e7eb;
}

.tabel-data tbody tr:hover {
    background: #f5f7ff;
}

.kosong {
    text-align: center;
    padding: 30px !important;
    color: #0c5460;
    background: #e0f2fe;
    font-weight: 500;
}

.tombol-ubah {
    background: #facc15;
    color: #78350f;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
    margin-right: 5px;
}

.tombol-hapus {
    background: #fca5a5;
    color: #991b1b;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
}
</style>

<div class="konten-utama">

    <!-- JUDUL HALAMAN -->
    <div class="judul-biru">
        <div>📋 Data Peserta KB</div>
    </div>

    <!-- PILIH TANGGAL -->
    <div class="kotak-tanggal">
        <form method="GET" action="">
            <label>Tanggal</label>
            <input type="date" name="tanggal" value="<?=date('Y-m-d', strtotime($tanggal))?>">
            <button type="submit" class="btn-biru">📅 Tampilkan</button>
        </form>
        <div class="info-tanggal">📋 Data Tanggal: <?=date('d-m-Y', strtotime($tanggal))?></div>
    </div>

    <!-- FORM INPUT DATA -->
    <div class="kotak-form">
        <?=$pesan?>
        <form method="POST" action="">
            <input type="hidden" name="aksi" id="aksi" value="tambah">
            <input type="hidden" name="id" id="id_edit" value="0">
            <h5 id="judul-form">➕ Tambah Peserta KB</h5>

            <div class="baris">
                <div class="kolom">
                    <label>Nama Pasien <span style="color:red">*</span></label>
                    <select name="id_pasien" id="id_pasien" onchange="ambilDataPasien()">
                        <option value="">-- Pilih Nama Pasien --</option>
                        <?php while ($p = mysqli_fetch_assoc($daftar_pasien)): ?>
                        <option value="<?=$p['id']?>" data-rm="<?=$p['no_rm']?>" 
                            data-nama="<?=$p['nama_pasien']?>" 
                            data-alamat="<?=htmlspecialchars($p['alamat'] ?? '')?>" 
                            data-kecamatan="<?=$p['kecamatan'] ?? ''?>" 
                            data-hp="<?=$p['no_hp'] ?? ''?>" 
                            data-tgllahir="<?=$p['tgl_lahir'] ?? ''?>">
                            <?=$p['nama_pasien']?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="kolom">
                    <label>No. RM</label>
                    <input type="text" id="no_rm" disabled placeholder="Otomatis">
                </div>
                <div class="kolom">
                    <label>Tanggal Lahir</label>
                    <input type="text" id="tgl_lahir" disabled placeholder="Otomatis">
                </div>
                <div class="kolom">
                    <label>Umur</label>
                    <input type="text" id="umur" disabled placeholder="Otomatis">
                </div>
            </div>

            <div class="baris">
                <div class="kolom">
                    <label>Alamat</label>
                    <input type="text" id="alamat" disabled placeholder="Otomatis">
                </div>
                <div class="kolom">
                    <label>Kecamatan</label>
                    <input type="text" id="kecamatan" disabled placeholder="Otomatis">
                </div>
                <div class="kolom">
                    <label>No. Telp / HP</label>
                    <input type="text" id="no_hp" disabled placeholder="Otomatis">
                </div>
            </div>

            <div style="margin-top:10px; margin-bottom:15px;">
                <label style="font-weight:600; display:block; margin-bottom:10px;">✅ Metode KB yang Digunakan</label>
                <div class="kotak-metode">
                    <label class="item-metode"><input type="checkbox" name="metode_kb[]" value="Pil"> Pil</label>
                    <label class="item-metode"><input type="checkbox" name="metode_kb[]" value="Kondom"> Kondom</label>
                    <label class="item-metode"><input type="checkbox" name="metode_kb[]" value="Suntik"> Suntik</label>
                    <label class="item-metode"><input type="checkbox" name="metode_kb[]" value="Implan"> Implan</label>
                    <label class="item-metode"><input type="checkbox" name="metode_kb[]" value="IUD"> IUD</label>
                    <label class="item-metode"><input type="checkbox" name="metode_kb[]" value="MOW"> MOW</label>
                    <label class="item-metode"><input type="checkbox" name="metode_kb[]" value="MOP"> MOP</label>
                    <label class="item-metode"><input type="checkbox" name="metode_kb[]" value="Lainnya"> Lainnya</label>
                </div>
            </div>

            <div class="baris">
                <div class="kolom">
                    <label>Keterangan Tambahan</label>
                    <input type="text" name="keterangan" id="keterangan" placeholder="Catatan tambahan jika ada">
                </div>
            </div>

            <div style="margin-top: 15px;">
                <button type="submit" class="btn-hijau">💾 Simpan Data</button>
                <button type="reset" class="btn-abu" onclick="resetForm()">↩️ Reset Form</button>
            </div>
        </form>
    </div>

    <!-- TABEL DATA -->
    <div class="judul-biru">📋 Daftar Peserta KB</div>
    <div class="wadah-tabel">
        <table class="tabel-data">
            <thead>
                <tr>
                    <th>No</th>
                    <th>No. RM</th>
                    <th>Nama Pasien</th>
                    <th>Alamat</th>
                    <th>Kecamatan</th>
                    <th>No. Telp</th>
                    <th>Tgl Lahir</th>
                    <th>Umur</th>
                    <th>Metode KB</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php $no = 1; while ($d = mysqli_fetch_assoc($daftar_kb)): ?>
                <tr>
                    <td><?=$no++?></td>
                    <td><?=htmlspecialchars($d['no_rm'] ?? '-')?></td>
                    <td><strong><?=htmlspecialchars($d['nama_pasien'] ?? '-')?></strong></td>
                    <td><?=htmlspecialchars($d['alamat'] ?? '-')?></td>
                    <td><?=htmlspecialchars($d['kecamatan'] ?? '-')?></td>
                    <td><?=htmlspecialchars($d['no_hp'] ?? '-')?></td>
                    <td><?=!empty($d['tgl_lahir']) ? date('d/m/Y', strtotime($d['tgl_lahir'])) : '-'?></td>
                    <td><?=hitung_umur($d['tgl_lahir'] ?? '')?></td>
                    <td><?=htmlspecialchars($d['metode_kb'] ?? '-')?></td>
                    <td><?=htmlspecialchars($d['keterangan'] ?? '-')?></td>
                    <td>
                        <a href="javascript:void(0)" class="tombol-ubah" onclick="editData(<?=htmlspecialchars(json_encode($d), ENT_QUOTES)?>)">✏️ Ubah</a>
                        <a href="?tanggal=<?=$tanggal?>&hapus=<?=$d['id']?>" class="tombol-hapus" onclick="return confirm('Yakin hapus data ini?')">🗑️ Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            <?php if (mysqli_num_rows($daftar_kb) == 0): ?>
                <tr>
                    <td colspan="11" class="kosong">📋 Tidak ada data peserta KB pada tanggal <?=date('d-m-Y', strtotime($tanggal))?></td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<script>
// === AMBIL DATA PASIEN OTOMATIS ===
function ambilDataPasien() {
    const sel = document.getElementById('id_pasien');
    const opt = sel.options[sel.selectedIndex];
    if (!opt.value) {
        document.getElementById('no_rm').value = '';
        document.getElementById('nama_pasien').value = '';
        document.getElementById('alamat').value = '';
        document.getElementById('kecamatan').value = '';
        document.getElementById('no_hp').value = '';
        document.getElementById('tgl_lahir').value = '';
        document.getElementById('umur').value = '';
        return;
    }
    document.getElementById('no_rm').value = opt.dataset.rm;
    document.getElementById('alamat').value = opt.dataset.alamat;
    document.getElementById('kecamatan').value = opt.dataset.kecamatan;
    document.getElementById('no_hp').value = opt.dataset.hp;
    
    // Tanggal lahir & hitung umur
    const tglLahir = opt.dataset.tgllahir;
    document.getElementById('tgl_lahir').value = tglLahir ? formatTanggal(tglLahir) : '-';
    document.getElementById('umur').value = tglLahir ? hitungUmurOtomatis(tglLahir) : '-';
}

// === FORMAT TANGGAL ===
function formatTanggal(tgl) {
    if (!tgl) return '-';
    const d = new Date(tgl);
    return String(d.getDate()).padStart(2,'0') + '/' + String(d.getMonth()+1)).padStart(2,'0') + '/' + d.getFullYear();
}

// === HITUNG UMUR OTOMATIS ===
function hitungUmurOtomatis(tglLahir) {
    const lahir = new Date(tglLahir);
    const sekarang = new Date();
    let thn = sekarang.getFullYear() - lahir.getFullYear();
    let bln = sekarang.getMonth() - lahir.getMonth();
    if (bln < 0) { thn--; bln += 12; }
    return thn + ' Thn ' + bln + ' Bln';
}

// === EDIT DATA ===
function editData(data) {
    document.getElementById('aksi').value = 'ubah';
    document.getElementById('id_edit').value = data.id;
    document.getElementById('id_pasien').value = data.id_pasien;
    document.getElementById('keterangan').value = data.keterangan || '';
    document.getElementById('judul-form').innerHTML = '✏️ Ubah Data Peserta KB';
    
    // Centangi metode KB yang tersimpan
    const pilihan = data.metode_kb ? data.metode_kb.split(', ') : [];
    document.querySelectorAll('input[name="metode_kb[]"]').forEach(cb => {
        cb.checked = pilihan.includes(cb.value);
    });
    
    // Tampilkan data pasien
    ambilDataPasien();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// === RESET FORM ===
function resetForm() {
    document.getElementById('aksi').value = 'tambah';
    document.getElementById('id_edit').value = '0';
    document.getElementById('id_pasien').value = '';
    document.getElementById('no_rm').value = '';
    document.getElementById('alamat').value = '';
    document.getElementById('kecamatan').value = '';
    document.getElementById('no_hp').value = '';
    document.getElementById('tgl_lahir').value = '';
    document.getElementById('umur').value = '';
    document.getElementById('keterangan').value = '';
    document.querySelectorAll('input[name="metode_kb[]"]').forEach(cb => cb.checked = false);
    document.getElementById('judul-form').innerHTML = '➕ Tambah Peserta KB';
}
</script>

</body>
</html>