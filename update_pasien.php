<?php 
require 'config.php'; 
cek_login();
$id = $_GET['id'];
$pasien = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM pasien WHERE id='$id'"));
$kecamatan = mysqli_query($koneksi,"SELECT * FROM kecamatan ORDER BY nama_kecamatan");

if(isset($_POST['simpan'])){
    // ✅ Ambil dan amankan data
    $no_rm         = mysqli_real_escape_string($koneksi, trim($_POST['no_rm']));
    $nama_lengkap  = mysqli_real_escape_string($koneksi, trim($_POST['nama_lengkap']));
    $nama_suami    = mysqli_real_escape_string($koneksi, trim($_POST['nama_suami'] ?? ''));
    $no_ktp        = mysqli_real_escape_string($koneksi, trim($_POST['no_ktp'] ?? ''));
    $tgl_lahir     = mysqli_real_escape_string($koneksi, trim($_POST['tgl_lahir']));
    $umur          = (int)($_POST['umur'] ?? 0);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, trim($_POST['jenis_kelamin']));
    $alamat        = mysqli_real_escape_string($koneksi, trim($_POST['alamat']));
    $id_kecamatan  = (int)($_POST['id_kecamatan'] ?? 0);
    $no_hp         = mysqli_real_escape_string($koneksi, trim($_POST['no_hp'] ?? ''));
    $tekanan_darah = mysqli_real_escape_string($koneksi, trim($_POST['tekanan_darah'] ?? ''));

    // ✅ UPDATE termasuk tekanan darah
    mysqli_query($koneksi, "UPDATE pasien SET 
        no_rm         = '$no_rm',
        nama_lengkap  = '$nama_lengkap',
        nama_suami    = '$nama_suami',
        no_ktp        = '$no_ktp',
        tgl_lahir     = '$tgl_lahir',
        umur          = $umur,
        jenis_kelamin = '$jenis_kelamin',
        alamat        = '$alamat',
        id_kecamatan  = $id_kecamatan,
        no_hp         = '$no_hp',
        tekanan_darah = '$tekanan_darah'
    WHERE id = '$id'");

    echo "<script>alert('✅ Data pasien berhasil diperbarui!');location='index.php'</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Update Data Pasien</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-primary">
<div class="container d-flex justify-content-between">
<a class="navbar-brand">UPDATE DATA PASIEN</a>
<div>
<a href="index.php" class="btn btn-light btn-sm me-1">Kembali</a>
<a href="logout.php" class="btn btn-light btn-sm">Keluar</a>
</div>
</div>
</nav>

<div class="container mt-4">
<div class="card">
<div class="card-header">Ubah Data Pasien</div>
<div class="card-body">
<form method="POST">
<div class="row g-3">
<div class="col-md-4">
<label>No RM</label>
<input type="text" name="no_rm" value="<?=$pasien['no_rm']?>" class="form-control" required>
</div>
<div class="col-md-4">
<label>Nama Lengkap</label>
<input type="text" name="nama_lengkap" value="<?=$pasien['nama_lengkap']?>" class="form-control" required>
</div>
<div class="col-md-4">
<label>Nama Suami/Ortu</label>
<input type="text" name="nama_suami" value="<?=$pasien['nama_suami'] ?? ''?>" class="form-control">
</div>
<div class="col-md-4">
<label>No KTP</label>
<input type="text" name="no_ktp" value="<?=$pasien['no_ktp'] ?? ''?>" class="form-control" maxlength="16">
</div>
<div class="col-md-3">
<label>Tanggal Lahir</label>
<input type="date" name="tgl_lahir" id="tgl_lahir" value="<?=$pasien['tgl_lahir']?>" class="form-control" required>
</div>
<div class="col-md-2">
<label>Umur (Tahun)</label>
<input type="number" name="umur" id="umur" value="<?=$pasien['umur'] ?? ''?>" class="form-control bg-light" readonly required>
</div>
<div class="col-md-3">
<label>Jenis Kelamin</label>
<select name="jenis_kelamin" class="form-select" required>
<option value="Perempuan" <?=($pasien['jenis_kelamin']=='Perempuan')?'selected':''?>>Perempuan</option>
<option value="Laki-laki" <?=($pasien['jenis_kelamin']=='Laki-laki')?'selected':''?>>Laki-laki</option>
</select>
</div>
<div class="col-md-6">
<label>Alamat</label>
<textarea name="alamat" class="form-control" rows="2" required><?=$pasien['alamat'] ?? ''?></textarea>
</div>
<div class="col-md-3">
<label>Kecamatan</label>
<select name="id_kecamatan" class="form-select" required>
<?php 
$kec = mysqli_query($koneksi,"SELECT * FROM kecamatan ORDER BY nama_kecamatan");
while($k=mysqli_fetch_assoc($kec)){ 
?>
<option value="<?=$k['id']?>" <?=($pasien['id_kecamatan']==$k['id'])?'selected':''?>><?=$k['nama_kecamatan']?></option>
<?php } ?>
</select>
</div>
<div class="col-md-3">
<label>No HP</label>
<input type="text" name="no_hp" value="<?=$pasien['no_hp'] ?? ''?>" class="form-control">
</div>
<!-- ✅ KOLOM BARU: TEKANAN DARAH -->
<div class="col-md-4">
<label>Tekanan Darah (Contoh: 120/80)</label>
<input type="text" name="tekanan_darah" value="<?=$pasien['tekanan_darah'] ?? ''?>" class="form-control" placeholder="120/80">
</div>
</div>

<button class="btn btn-primary mt-3" name="simpan">💾 Simpan Perubahan</button>
<a href="index.php" class="btn btn-secondary mt-3 ms-2">Batal</a>
</form>
</div>
</div>
</div>

<!-- OTOMATIS HITUNG UMUR -->
<script>
const tglLahir = document.getElementById('tgl_lahir');
const umur = document.getElementById('umur');

function hitungUmur(tanggal){
    if(!tanggal) return '';
    const lahir = new Date(tanggal);
    const sekarang = new Date();
    let usia = sekarang.getFullYear() - lahir.getFullYear();
    const selisihBulan = sekarang.getMonth() - lahir.getMonth();
    if(selisihBulan < 0 || (selisihBulan === 0 && sekarang.getDate() < lahir.getDate())){
        usia--;
    }
    return usia;
}

// Jalankan saat halaman dibuka
if(tglLahir.value) umur.value = hitungUmur(tglLahir.value);

// Jalankan saat tanggal lahir diganti
tglLahir.addEventListener('change', ()=>{
    umur.value = hitungUmur(tglLahir.value);
});
</script>
</body>
</html>