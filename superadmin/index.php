<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'superadmin') {
    header('Location: /dashboard'); exit;
}
$msg = '';

if (isset($_GET['delete_user'])) {
    $tid = $_GET['delete_user'];
    if ($tid != $_SESSION['user_id']) { 
        // Hapus file gambar pengguna terlebih dahulu sebelum menghapus akunnya
        $stmtImg = $pdo->prepare("SELECT image_file FROM portfolio_items WHERE user_id=?");
        $stmtImg->execute([$tid]);
        while($img = $stmtImg->fetch()) {
            @unlink(__DIR__ . '/../uploads/' . $img['image_file']);
        }
        $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$tid]);
        $msg = "Akun kreator dan seluruh arsip gambarnya telah dihapus permanen.";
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
    <link rel="stylesheet" href="/assets/style.css">
    <style>
        .admin-sidebar { background: #111; border-right: 1px solid #222; }
        .admin-content { background: #0A0A0A; color: #FFF; }
        .admin-card { background: #141414; border: 1px solid #222; box-shadow: none; }
        .page-header h1 { color: #FFF; } .page-header p { color: #888; }
        table th { color: #A3B18A; border-bottom: 1px solid #222; }
        table td { border-bottom: 1px solid #222; color: #CCC; }
    </style>
</head>
<body>
<div class="admin-wrapper">
    <aside class="admin-sidebar">
        <a href="/superadmin/index.php" class="admin-brand" style="text-decoration:none; font-size: 1.4rem; color: #FFF;">God<span style="color:#A3B18A;">.Mode</span></a>
        <ul class="admin-menu">
            <li><a href="/superadmin/index.php" class="active" style="color:#A3B18A;">Pemantauan Jaringan</a></li>
            <li><a href="/dashboard">Kembali ke Dasbor Kreator</a></li>
            <li><a href="/" target="_blank">Lihat Beranda Publik &nearr;</a></li>
        </ul>
        <div style="margin-top: auto;"><a href="/admin/logout.php" class="logout-btn" style="color:#ff6b6b; text-decoration:none;">&larr; Akhiri Sesi</a></div>
    </aside>

    <main class="admin-content">
        <div class="page-header" style="margin-bottom: 30px; border-bottom: 1px solid #222; padding-bottom: 20px;">
            <h1 style="font-family:'Outfit'; font-size:2rem; margin-bottom:5px;">Pemantauan Jaringan Server</h1>
            <p style="color:#888;">Otoritas tertinggi atas pengguna platform myungdae.my.id.</p>
        </div>

        <?php if($msg) echo "<div style='color:#A3B18A; background:#1a1f18; padding:15px; margin-bottom:20px; border-left:4px solid #A3B18A;'>$msg</div>"; ?>

        <div style="display: flex; gap: 30px; margin-bottom: 40px;">
            <div class="admin-card" style="flex:1; border-left: 4px solid #A3B18A; padding: 30px;">
                <h3 style="color:#888; font-size:0.9rem; margin-top:0; letter-spacing: 1px;">TOTAL KREATOR AKTIF</h3>
                <div style="font-size:3.5rem; font-family:'Outfit'; font-weight:bold; color: #FFF;"><?= $t_users ?></div>
            </div>
            <div class="admin-card" style="flex:1; border-left: 4px solid #3A4736; padding: 30px;">
                <h3 style="color:#888; font-size:0.9rem; margin-top:0; letter-spacing: 1px;">TOTAL ASET KARYA</h3>
                <div style="font-size:3.5rem; font-family:'Outfit'; font-weight:bold; color: #FFF;"><?= $t_works ?></div>
            </div>
        </div>

        <div class="admin-card" style="padding: 30px;">
            <h3 style="border-bottom: 1px solid #222; padding-bottom: 15px; margin-bottom: 20px; color: #FFF;">Direktori Database Pengguna</h3>
            <table style="width: 100%; text-align: left; border-collapse: collapse;">
                <tr>
                    <th style="padding: 15px 0;">Username / Tautan</th>
                    <th style="padding: 15px 0;">Hak Akses</th>
                    <th style="padding: 15px 0;">Waktu Daftar</th>
                    <th align="right" style="padding: 15px 0;">Aksi Sistem</th>
                </tr>
                <?php foreach($usersList as $u): ?>
                <tr>
                    <td style="padding: 15px 0;">
                        <strong style="color:#FFF; font-size: 1.1rem;"><?= htmlspecialchars($u['username']) ?></strong><br>
                        <a href="/<?= htmlspecialchars($u['username']) ?>" target="_blank" style="font-size: 0.8rem; color: #A3B18A; text-decoration: none;">myungdae.my.id/<?= htmlspecialchars($u['username']) ?></a>
                    </td>
                    <td style="padding: 15px 0;"><span style="background:<?= $u['role']=='superadmin'?'#441111':'#113311' ?>; color:<?= $u['role']=='superadmin'?'#ffb3b3':'#b3ffb3' ?>; padding:5px 12px; font-size:0.75rem; border-radius:20px; font-weight: bold;"><?= strtoupper($u['role']) ?></span></td>
                    <td style="padding: 15px 0; color: #888; font-size: 0.9rem;"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                    <td align="right" style="padding: 15px 0;">
                        <?php if($u['id'] != $_SESSION['user_id']): ?>
                            <a href="?delete_user=<?= $u['id'] ?>" style="color:#D9534F; text-decoration:none; font-size: 0.9rem; font-weight:bold; border: 1px solid #D9534F; padding: 5px 10px; border-radius: 4px;" onclick="return confirm('PERINGATAN: Tindakan ini akan menghapus akun beserta seluruh gambar portofolio user ini. Lanjutkan?');">Hapus User</a>
                        <?php else: ?>
                            <span style="color:#555; font-size: 0.9rem; font-style: italic;">[Sistem Utama]</span>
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