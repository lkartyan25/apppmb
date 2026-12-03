<?php
require 'config.php';
cek_login();
$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    mysqli_query($koneksi, "DELETE FROM pengguna WHERE id = '$id'");
}
header('Location: setting_user.php');
exit;