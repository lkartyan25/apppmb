<?php 
require 'config.php'; 
cek_login();
include 'sidebar.php';
include 'header.php';

// === AMBIL NOMOR RM TERAKHIR ===
$ambil_rm = mysqli_query($koneksi, "SELECT MAX(no_rm) AS nomor_terakhir FROM pasien");
$data_rm  = mysqli_fetch_assoc($ambil_rm);
$nomor_baru = ($data_rm['nomor_terakhir'] === null) ? 20260001 : ((int)$data_rm['nomor_terakhir'] + 1);

// === PROSES SIMPAN DATA ===
if(isset($_POST['simpan_data'])){
$no_rm         = mysqli_real_escape_string($koneksi, trim($_POST['no_rm']));
$nama_lengkap  = mysqli_real_escape_string($koneksi, trim($_POST['nama_lengkap']));
$nama_suami    = mysqli_real_escape_string($koneksi, trim($_POST['nama_suami'] ?? ''));
$no_ktp        = mysqli_real_escape_string($koneksi, trim($_POST['no_ktp'] ?? ''));
$no_hp         = mysqli_real_escape_string($koneksi, trim($_POST['no_hp'] ?? ''));
$tgl_lahir     = mysqli_real_escape_string($koneksi, trim($_POST['tgl_lahir'] ?? ''));
$jenis_kelamin = mysqli_real_escape_string($koneksi, trim($_POST['jenis_kelamin'] ?? ''));
$alamat        = mysqli_real_escape_string($koneksi, trim($_POST['alamat'] ?? ''));
$id_kecamatan  = (int)($_POST['id_kecamatan'] ?? 0);

// === HITUNG UMUR OTOMATIS ===
$umur_simpan = "NULL";
if(!empty($tgl_lahir) && $tgl_lahir !== '0000-00-00'){
$tgl1 = new DateTime($tgl_lahir);
$tgl2 = new DateTime(date('Y-m-d'));
$umur = $tgl2->diff($tgl1)->y;
$umur_simpan = (int)$umur;
}

// === CEK DUPLIKASI NO RM ===
$cek_rm = mysqli_query($koneksi, "SELECT id FROM pasien WHERE no_rm = '$no_rm'");
if(mysqli_num_rows($cek_rm) > 0){
echo "<script>alert('⚠️ Nomor RM $no_rm SUDAH ADA! Gunakan nomor lain.'); history.back();</script>";
exit;
}

// === SIMPAN KE DATABASE ===
$simpan = mysqli_query($koneksi, "INSERT INTO pasien 
        (no_rm, nama_lengkap, nama_suami, no_ktp, no_hp, tgl_lahir, jenis_kelamin, umur, alamat, id_kecamatan, tgl_daftar)
VALUES 
        ('$no_rm', '$nama_lengkap', '$nama_suami', '$no_ktp', '$no_hp', '$tgl_lahir', '$jenis_kelamin', $umur_simpan, '$alamat', $id_kecamatan, NOW())");

if(!$simpan){
die("<div class='alert alert-danger m-3'>❌ Error: " . mysqli_error($koneksi) . "</div>");
}

echo "<script>alert('✅ Data Pasien Berhasil Disimpan!\\nNo. RM: $no_rm\\nNama: $nama_lengkap');location='pasien.php';</script>";
exit;
}

// === PROSES UBAH DATA ===
if(isset($_POST['ubah_data'])){
$id            = (int)$_POST['id_pasien'];
$no_rm         = mysqli_real_escape_string($koneksi, trim($_POST['no_rm']));
$nama_lengkap  = mysqli_real_escape_string($koneksi, trim($_POST['nama_lengkap']));
$nama_suami    = mysqli_real_escape_string($koneksi, trim($_POST['nama_suami'] ?? ''));
$no_ktp        = mysqli_real_escape_string($koneksi, trim($_POST['no_ktp'] ?? ''));
$no_hp         = mysqli_real_escape_string($koneksi, trim($_POST['no_hp'] ?? ''));
$tgl_lahir     = mysqli_real_escape_string($koneksi, trim($_POST['tgl_lahir'] ?? ''));
$jenis_kelamin = mysqli_real_escape_string($koneksi, trim($_POST['jenis_kelamin'] ?? ''));
$alamat        = mysqli_real_escape_string($koneksi, trim($_POST['alamat'] ?? ''));
$id_kecamatan  = (int)($_POST['id_kecamatan'] ?? 0);

// === HITUNG ULANG UMUR ===
$umur_simpan = "NULL";
if(!empty($tgl_lahir) && $tgl_lahir !== '0000-00-00'){
$tgl1 = new DateTime($tgl_lahir);
$tgl2 = new DateTime(date('Y-m-d'));
$umur = $tgl2->diff($tgl1)->y;
$umur_simpan = (int)$umur;
}

mysqli_query($koneksi, "UPDATE pasien SET 
        no_rm = '$no_rm',
        nama_lengkap = '$nama_lengkap',
        nama_suami = '$nama_suami',
        no_ktp = '$no_ktp',
        no_hp = '$no_hp',
        tgl_lahir = '$tgl_lahir',
        jenis_kelamin = '$jenis_kelamin',
        umur = $umur_simpan,
        alamat = '$alamat',
        id_kecamatan = $id_kecamatan
WHERE id = $id");

echo "<script>alert('✅ Data Pasien Berhasil Diperbarui!');location='pasien.php';</script>";
exit;
}

// === AMBIL DATA PASIEN ===
$data = mysqli_query($koneksi, "SELECT pasien.*, kecamatan.nama_kecamatan 
FROM pasien 
LEFT JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id 
ORDER BY pasien.id DESC");
?>

<style>
.card { border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.card-header { background: linear-gradient(135deg, #0d6efd, #0b5ed7); color:white; font-weight:600; border-radius:12px 12px 0 0 !important; }
.form-label { font-weight:500; font-size:0.85rem; margin-bottom:0.2rem; }
.btn-primary { background: linear-gradient(135deg, #0d6efd, #0b5ed7); border:none; }
.form-control, .form-select { border-radius: 6px; padding: 0.4rem 0.5rem; font-size:0.85rem; }
.table { font-size:0.82rem; }
</style>

<div class="container-fluid px-2 py-3">
<!-- === FORM TAMBAH PASIEN === -->
<div class="card mb-4">
<div class="card-header">➕ Tambah Data Pasien</div>
<div class="card-body">
<form method="POST">
<input type="hidden" name="id_pasien" id="id_pasien">
<div class="row g-3">
<div class="col-md-4">
<label class="form-label">No. Rekam Medis</label>
<input type="number" name="no_rm" id="no_rm" class="form-control" value="<?= $nomor_baru ?>" required>
</div>
<div class="col-md-4">
<label class="form-label">Nama Pasien : </label>
<input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" required>
</div>
<div class="col-md-4">
<label class="form-label">Nama Suami</label>
<input type="text" name="nama_suami" id="nama_suami" class="form-control">
</div>
<div class="col-md-4">
<label class="form-label">NIK / KTP</label>
<input type="text" name="no_ktp" id="no_ktp" class="form-control" maxlength="16">
</div>
<div class="col-md-4">
<label class="form-label">Tanggal Lahir</label>
<input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control" required>
</div>
<div class="col-md-4">
<label class="form-label">Umur</label>
<input type="text" id="umur_tampil" class="form-control bg-light" readonly placeholder="Otomatis dihitung">
</div>
<div class="col-md-4">
<label class="form-label">Jenis Kelamin</label>
<select name="jenis_kelamin" class="form-select">
<option value="">-- Pilih --</option>
<option value="Perempuan">Perempuan</option>
<option value="Laki-Laki">Laki-Laki</option>
</select>
</div>
<div class="col-md-4">
<label class="form-label">Alamat</label>
<input type="text" name="alamat" id="alamat" class="form-control">
</div>
<div class="col-md-4">
<label class="form-label">No. HP / Telepon</label>
<input type="text" name="no_hp" id="no_hp" class="form-control" maxlength="15" placeholder="08xx-xxxx-xxxx">
</div>
<div class="col-md-4">
<label class="form-label">Kecamatan</label>
<select name="id_kecamatan" class="form-select">
<option value="">-- Pilih Kecamatan --</option>
<option value="1">Bandungan</option>
<option value="2">Sumowono</option>
<option value="3">Ambarawa</option>
</select>
</div>
</div>
<div class="mt-3">
<button type="submit" name="simpan_data" id="btn_simpan" class="btn btn-primary">💾 Simpan Data</button>
<button type="submit" name="ubah_data" id="btn_ubah" class="btn btn-success d-none">✏️ Ubah Data</button>
<button type="reset" id="btn_reset" class="btn btn-secondary ms-2">↩ Reset</button>
</div>
</form>
</div>
</div>

<!-- === DAFTAR PASIEN === -->
<div class="card">
<div class="card-header">📋 Daftar Data Pasien</div>
<div class="card-body p-0">
<div class="table-responsive">
<table class="table table-bordered table-sm table-striped table-hover mb-0">
<thead class="table-dark">
<tr>
<th width="80" class="text-center">No RM</th>
<th>Nama Pasien</th>
<th>Nama Suami</th>
<th width="110" class="text-center">Tgl Lahir</th>
<th width="60" class="text-center">Umur</th>
<th width="110" class="text-center">Jenis Kelamin</th>
<th>Alamat</th>
<th width="110" class="text-center">No. HP</th>
<th width="130" class="text-center">Kecamatan</th>
<th width="140" class="text-center">Aksi</th>
</tr>
</thead>
<tbody>
<?php $no=1; while($d=mysqli_fetch_assoc($data)): ?>
<tr>
<td class="text-center"><?= $d['no_rm'] ?></td>
<td><?= $d['nama_lengkap'] ?></td>
<td><?= $d['nama_suami'] ?? '-' ?></td>
<td class="text-center"><?= !empty($d['tgl_lahir']) ? date('d/m/Y', strtotime($d['tgl_lahir'])) : '-' ?></td>
<td class="text-center"><?= $d['umur'] ?? '-' ?> thn</td>
<td class="text-center"><?= $d['jenis_kelamin'] ?? '-' ?></td>
<td><?= $d['alamat'] ?? '-' ?></td>
<td class="text-center"><?= $d['no_hp'] ?? '-' ?></td>
<td class="text-center"><?= $d['nama_kecamatan'] ?? '-' ?></td>
<td class="text-center">
<a href="javascript:;" class="btn btn-sm btn-info text-white btn-ubah" 
data-id="<?= $d['id'] ?>"
data-no_rm="<?= $d['no_rm'] ?>"
data-nama="<?= $d['nama_lengkap'] ?>"
data-suami="<?= $d['nama_suami'] ?? '' ?>"
data-ktp="<?= $d['no_ktp'] ?? '' ?>"
data-hp="<?= $d['no_hp'] ?? '' ?>"
data-tgl="<?= $d['tgl_lahir'] ?? '' ?>"
data-jk="<?= $d['jenis_kelamin'] ?? '' ?>"
data-alamat="<?= $d['alamat'] ?? '' ?>"
data-kec="<?= $d['id_kecamatan'] ?? '' ?>">Ubah</a>
<a href="hapus_pasien.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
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
// === HITUNG UMUR OTOMATIS SAAT PILIH TANGGAL LAHIR ===
document.getElementById('tgl_lahir').addEventListener('change', function(){
const tglLahir = this.value;
if(tglLahir){
const lahir = new Date(tglLahir);
const sekarang = new Date();
let umur = sekarang.getFullYear() - lahir.getFullYear();
const bulan = sekarang.getMonth() - lahir.getMonth();
if (bulan < 0 || (bulan === 0 && sekarang.getDate() < lahir.getDate())) {
umur--;
}
document.getElementById('umur_tampil').value = umur + ' Tahun';
} else {
document.getElementById('umur_tampil').value = '';
}
});

// === ISI FORM SAAT KLIK UBAH ===
document.querySelectorAll('.btn-ubah').forEach(btn => {
btn.addEventListener('click', function(){
document.getElementById('id_pasien').value = this.dataset.id;
document.getElementById('no_rm').value = this.dataset.no_rm;
document.getElementById('nama_lengkap').value = this.dataset.nama;
document.getElementById('nama_suami').value = this.dataset.suami;
document.getElementById('no_ktp').value = this.dataset.ktp;
document.getElementById('no_hp').value = this.dataset.hp;
document.getElementById('tgl_lahir').value = this.dataset.tgl;
document.querySelector('[name="jenis_kelamin"]').value = this.dataset.jk;
document.getElementById('alamat').value = this.dataset.alamat;
// Pilih kecamatan
const kec = this.dataset.kec;
document.querySelector('[name="id_kecamatan"]').value = kec;
// Hitung ulang umur
document.getElementById('tgl_lahir').dispatchEvent(new Event('change'));
// Ganti tombol
document.getElementById('btn_simpan').classList.add('d-none');
document.getElementById('btn_ubah').classList.remove('d-none');
window.scrollTo({top:0,behavior:'smooth'});
});
});

// === RESET KEMBALI KE MODE SIMPAN ===
document.getElementById('btn_reset').addEventListener('click', function(){
document.getElementById('btn_simpan').classList.remove('d-none');
document.getElementById('btn_ubah').classList.add('d-none');
});
</script>