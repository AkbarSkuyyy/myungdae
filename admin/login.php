<?php
session_start();
require_once __DIR__ . '/../config/db.php';

// Bypass 404: Arahkan langsung ke file dashboard.php
if (isset($_SESSION['user_id'])) {
    header('Location: /admin/dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT id, password, role FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        // Bypass 404: Arahkan langsung ke file dashboard.php
        header('Location: /admin/dashboard.php');
        exit;
    } else {
        $error = 'Username atau kata sandi salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Otorisasi Kreator | MYUNGDAE</title>
    <link rel="stylesheet" href="/assets/dark-login.css">
    <style>
        /* Parallax & Glassmorphism */
        body {
            background-image: url('https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=2564&auto=format&fit=crop'); 
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }
        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(to bottom, rgba(17, 17, 17, 0.6), rgba(17, 17, 17, 0.9));
            z-index: -1;
        }
        .login-card {
            background: rgba(30, 30, 30, 0.4) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.6) !important;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 35px 60px rgba(0, 0, 0, 0.8) !important;
        }
        .form-group input { background-color: rgba(0, 0, 0, 0.3) !important; }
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
                <p class="sub-header">Masuk ke Ruang Kerja Anda</p>
            </div>

            <?php if (!empty($error)): ?><div class="error-msg"><?= $error ?></div><?php endif; ?>
                
            <form method="POST">
                <div class="form-group">
                    <input type="text" name="username" required autocomplete="off" placeholder="Pilih Username">
                </div>
                <div class="form-group">
                    <input type="password" name="password" required placeholder="Kata Sandi">
                </div>
                <button type="submit" class="btn-login">Masuk ke Ruang Pameran</button>
            </form>
            
            <a href="/admin/register.php" class="back-link" style="margin-top: 30px;">Belum punya ruang? Buat di sini</a>
        </div>
    </div>
</body>
</html>