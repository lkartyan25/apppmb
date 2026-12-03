<?php
// === JANGAN TULIS session_start() DI SINI ===
require 'config.php';

// Jika sudah login, langsung ke halaman utama
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: index.php");
    exit;
}

$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $pesan = '<div class="alert alert-danger">⚠️ Silakan isi Username & Kata Sandi!</div>';
    } else {
        $user_aman = mysqli_real_escape_string($koneksi, $username);
        
        $cek = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE username = '$user_aman' LIMIT 1");
        
        if (mysqli_num_rows($cek) === 1) {
            $data = mysqli_fetch_assoc($cek);
            
            // Bandingkan kata sandi langsung (tanpa enkripsi)
            if ($data['password'] === $password) {
                $_SESSION['login'] = true;
                $_SESSION['id'] = $data['id'];
                $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
                $_SESSION['level'] = $data['level'];
                
                header("Location: index.php");
                exit;
            }
            
            $pesan = '<div class="alert alert-danger">⚠️ Kata sandi salah!</div>';
        } else {
            $pesan = '<div class="alert alert-danger">⚠️ Pengguna tidak ditemukan!</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — PMB SITI SHOFIAH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0f0f1a, #1a1a2e, #16213e);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, sans-serif;
            margin: 0;
        }
        .kotak-login {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            padding: 40px 30px;
            width: 100%;
            max-width: 420px;
        }
        .judul {
            text-align: center;
            margin-bottom: 30px;
        }
        .judul h3 {
            color: #16213e;
            font-weight: 700;
            margin: 0;
        }
        .judul p {
            color: #6b7280;
            margin: 5px 0 0 0;
        }
        .form-control {
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
        }
        .form-control:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.15);
            outline: none;
        }
        .btn-login {
            background: linear-gradient(90deg, #4f46e5, #6366f1);
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
            color: #fff;
            font-size: 1rem;
            margin-top: 10px;
            cursor: pointer;
        }
        .btn-login:hover {
            background: linear-gradient(90deg, #4338ca, #4f46e5);
        }
        .alert { border-radius: 8px; }
    </style>
</head>
<body>
    <div class="kotak-login">
        <div class="judul">
            <h3>🏠 PMB SITI SHOFIAH</h3>
            <p>Sistem Informasi Pelayanan Ibu & Anak</p>
        </div>
        
        <?= $pesan ?>
        
        <form method="POST" class="mt-3">
            <div class="mb-3">
                <label class="form-label fw-medium">👤 Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label fw-medium">🔒 Kata Sandi</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
            </div>
            <button type="submit" class="btn-login">Masuk ke Sistem</button>
        </form>
    </div>
</body>
</html>