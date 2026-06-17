<?php
session_start();
require_once __DIR__ . '/../config/db.php';

// PENGAMAN EKSTRA: Hanya role 'superadmin' yang bisa masuk folder ini
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'superadmin') {
    header('Location: /dashboard'); exit;
}
$msg = '';

if (isset($_GET['delete_user'])) {
    $tid = $_GET['delete_user'];
    if ($tid != $_SESSION['user_id']) { // Cegah hapus diri sendiri
        $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$tid]);
        $msg = "Akun pengguna (Kreator) telah dihapus dari sistem.";
    }
}

$t_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$t_works = $pdo->query("SELECT COUNT(*) FROM portfolio_items")->fetchColumn();
$usersList = $pdo->query("SELECT id, username, role, created_at FROM users ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pusat Kendali | MYUNGDAE</title>
    <link rel="stylesheet" href="/assets/admin.css">
    <style>
        .admin-sidebar { background: #111; border-right: 1px solid #222; }
        .admin-content { background: #0A0A0A; color: #FFF; }
        .admin-card { background: #141414; border: 1px solid #222; }
        .page-header h1 { color: #FFF; } .page-header p { color: #888; }
        .card-title { color: #FFF; border-bottom: 1px solid #222; }
        table th { color: #A3B18A; border-bottom: 1px solid #222; }
        table td { border-bottom: 1px solid #222; color: #CCC; }
    </style>
</head>
<body>
<div class="admin-wrapper">
    <aside class="admin-sidebar">
        <a href="/superadmin/index.php" class="admin-brand">God<span>.Mode</span></a>
        <ul class="admin-menu">
            <li><a href="/superadmin/index.php" class="active">Pemantauan Server</a></li>
            <li><a href="/dashboard">Kembali ke Dasbor Kreator</a></li>
            <li><a href="/" target="_blank">Lihat Landing Page &nearr;</a></li>
        </ul>
        <div style="margin-top: auto;"><a href="/admin/logout.php" class="logout-btn">&larr; Akhiri Sesi</a></div>
    </aside>

    <main class="admin-content">
        <div class="page-header">
            <h1>Pemantauan Jaringan (Superadmin)</h1>
            <p>Otoritas tertinggi atas pengguna platform MYUNGDAE.</p>
        </div>

        <?php if($msg) echo "<div style='color:#A3B18A; background:#1a1f18; padding:15px; margin-bottom:20px; border:1px solid #3A4736;'>$msg</div>"; ?>

        <div style="display: flex; gap: 30px; margin-bottom: 40px;">
            <div class="admin-card" style="flex:1; border-left: 4px solid #A3B18A;">
                <h3 style="color:#888; font-size:0.9rem; margin-top:0;">TOTAL KREATOR</h3>
                <div style="font-size:3rem; font-family:'Outfit'; font-weight:bold;"><?= $t_users ?></div>
            </div>
            <div class="admin-card" style="flex:1; border-left: 4px solid #3A4736;">
                <h3 style="color:#888; font-size:0.9rem; margin-top:0;">TOTAL KARYA TEREKAM</h3>
                <div style="font-size:3rem; font-family:'Outfit'; font-weight:bold;"><?= $t_works ?></div>
            </div>
        </div>

        <div class="admin-card">
            <h3 class="card-title">Direktori Database Pengguna</h3>
            <table style="width: 100%; text-align: left; border-collapse: collapse;">
                <tr><th>Username</th><th>Hak Akses</th><th>Waktu Daftar</th><th align="right">Aksi</th></tr>
                <?php foreach($usersList as $u): ?>
                <tr>
                    <td style="padding: 15px 0;"><strong><?= htmlspecialchars($u['username']) ?></strong></td>
                    <td><span style="background:<?= $u['role']=='superadmin'?'#441111':'#113311' ?>; padding:5px 10px; font-size:0.8rem; border-radius:20px;"><?= strtoupper($u['role']) ?></span></td>
                    <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                    <td align="right">
                        <?php if($u['id'] != $_SESSION['user_id']): ?>
                            <a href="?delete_user=<?= $u['id'] ?>" style="color:#D9534F; text-decoration:none;" onclick="return confirm('Cabut akses permanen?');">Hapus User</a>
                        <?php else: ?>
                            <span style="color:#555;">[Sistem]</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </main>
</div>
</body>
</html>