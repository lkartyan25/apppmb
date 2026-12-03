<?php require 'config.php'; cek_login();
$id = $_GET['id'];
mysqli_query($koneksi,"DELETE FROM pasien WHERE id='$id'");
echo "<script>alert('Data berhasil dihapus!');location='index.php'</script>";
?>