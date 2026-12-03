<?php require 'config.php'; cek_login();
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM pasien WHERE id='$id'"));
$kecamatan = mysqli_query($koneksi,"SELECT * FROM kecamatan");

if(isset($_POST['ubah'])){
    $nama = $_POST['nama_lengkap'];
    $tmp = $_POST['tempat_lahir'];
    $tgl = $_POST['tgl_lahir'];
    $jk = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $kec = $_POST['id_kecamatan'];
    $hp = $_POST['no_hp'];
    $jenis = $_POST['jenis_periksa'];
    $keluhan = $_POST['keluhan'];
    
    mysqli_query($koneksi,"UPDATE pasien SET 
        nama_lengkap='$nama',tempat_lahir='$tmp',tgl_lahir='$tgl',jenis_kelamin='$jk',
        alamat='$alamat',id_kecamatan='$kec',no_hp='$hp',jenis_periksa='$jenis',keluhan='$keluhan'
        WHERE id='$id'");
    echo "<script>alert('Data berhasil diubah!');location='index.php'</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ubah Data Pasien</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container d-flex justify-content-between">
            <a class="navbar-brand">UBAH DATA PASIEN</a>
            <div>
                <a href="index.php" class="btn btn-light btn-sm me-1">Kembali</a>
                <a href="logout.php" class="btn btn-light btn-sm">Keluar</a>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
        <div class="card">
            <div class="card-body">
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label>No. Rekam Medis</label>
                            <input type="text" class="form-control" value="<?=$data['no_rm']?>" readonly>
                        </div>
                        <div class="col-md-8">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" value="<?=$data['nama_lengkap']?>" required>
                        </div>
                        <div class="col-md-4">
                            <label>Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-control" value="<?=$data['tempat_lahir']?>" required>
                        </div>
                        <div class="col-md-4">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="tgl_lahir" class="form-control" value="<?=$data['tgl_lahir']?>" required>
                        </div>
                        <div class="col-md-4">
                            <label>Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select" required>
                                <option <?=$data['jenis_kelamin']=='Laki-laki'?'selected':''?>>Laki-laki</option>
                                <option <?=$data['jenis_kelamin']=='Perempuan'?'selected':''?>>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="2" required><?=$data['alamat']?></textarea>
                        </div>
                        <div class="col-md-3">
                            <label>Kecamatan</label>
                            <select name="id_kecamatan" class="form-select" required>
                                <?php while($k=mysqli_fetch_assoc($kecamatan)){ ?>
                                <option value="<?=$k['id']?>" <?=$data['id_kecamatan']==$k['id']?'selected':''?>><?=$k['nama_kecamatan']?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>No. HP</label>
                            <input type="text" name="no_hp" class="form-control" value="<?=$data['no_hp']?>">
                        </div>
                        <div class="col-md-4">
                            <label>Jenis Pemeriksaan</label>
                            <select name="jenis_periksa" class="form-select" required>
                                <option <?=$data['jenis_periksa']=='Umum'?'selected':''?>>Umum</option>
                                <option <?=$data['jenis_periksa']=='Anak'?'selected':''?>>Anak</option>
                                <option <?=$data['jenis_periksa']=='ANC'?'selected':''?>>ANC</option>
                                <option <?=$data['jenis_periksa']=='Imunisasi'?'selected':''?>>Imunisasi</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label>Keluhan</label>
                            <textarea name="keluhan" class="form-control" rows="2" required><?=$data['keluhan']?></textarea>
                        </div>
                    </div>
                    <button class="btn btn-primary mt-3" name="ubah">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>