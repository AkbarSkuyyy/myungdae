<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: /dashboard');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password']; // Menggunakan plain-text untuk keselarasan prototipe saat ini

    // Validasi username agar tidak ada spasi atau karakter aneh (karena akan jadi URL)
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error = 'Username hanya boleh berisi huruf, angka, dan garis bawah (_).';
    } else {
        // Cek ketersediaan username
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        
        if ($stmt->fetch()) {
            $error = 'Identitas kreator ini sudah digunakan. Silakan pilih yang lain.';
        } else {
            // 1. Buat Akun Pengguna Baru (Default role: 'user')
                $stmtInsert = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'user')");
                // Menerapkan enkripsi BCrypt standar industri
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                if ($stmtInsert->execute([$username, $hashed_password])) {
                $new_user_id = $pdo->lastInsertId();

                // 2. Buat Pengaturan Visual Bawaan (Tema Default: Light Minimalist)
                $default_title = ucfirst($username) . ' | Visual Portfolio';
                $default_hero = 'Visual Creator.';
                $default_about = 'Mengeksplorasi estetika dan tata letak minimalis.';
                
                $stmtSettings = $pdo->prepare("INSERT INTO settings (user_id, site_title, hero_text, about_text, primary_color, secondary_color, theme_mode) VALUES (?, ?, ?, ?, '#3A4736', '#A3B18A', 'light')");
                $stmtSettings->execute([$new_user_id, $default_title, $default_hero, $default_about]);

                $success = 'Ruang pameran berhasil dibuat. Silakan melakukan otorisasi login.';
            } else {
                $error = 'Terjadi kesalahan sistem. Pendaftaran gagal.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi Kreator | MYUNGDAE</title>
    <link rel="stylesheet" href="/assets/dark-login.css">
    <style>
        .success-msg { color: #A3B18A; font-size: 0.9rem; text-align: center; margin-bottom: 25px; background: rgba(163, 177, 138, 0.1); padding: 15px; border: 1px solid rgba(163, 177, 138, 0.3); border-radius: 6px; }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="brand-header">
                <a href="/" class="brand-logo">
                    <span class="brand-logo-berita">MAULANA</span>
                    <span class="brand-logo-almer" style="color: #A3B18A;">CMS</span>
                </a>
                <p class="sub-header">Inisiasi Ruang Kerja Baru</p>
            </div>

            <?php if (!empty($error)): ?><div class="error-msg"><?= $error ?></div><?php endif; ?>
            <?php if (!empty($success)): ?>
                <div class="success-msg"><?= $success ?></div>
                <a href="/login" class="btn-login" style="display:block; text-align:center; text-decoration:none; background:#A3B18A; color:#111;">Menuju Gerbang Otorisasi &rarr;</a>
            <?php else: ?>
                
                <form method="POST">
                    <div class="form-group">
                        <input type="text" name="username" required autocomplete="off" placeholder="Pilih Username (Tanpa Spasi)">
                    </div>
                    <div class="form-group">
                        <input type="password" name="password" required placeholder="Tentukan Kata Sandi">
                    </div>
                    <button type="submit" class="btn-login">Buka Ruang Pameran</button>
                </form>

            <?php endif; ?>

            <a href="/login" class="back-link" style="margin-top: 30px;">Sudah punya ruang? Masuk di sini</a>
        </div>
    </div>
</body>
</html>