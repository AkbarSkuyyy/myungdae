<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) { header('Location: /login'); exit; }

$uid = $_SESSION['user_id'];
$msg = '';

// Proses Update Pengaturan & Foto Profil
if (isset($_POST['update_settings'])) {
    $profile_pic_query = "";
    $params = [
        $_POST['site_title'], $_POST['hero_text'], $_POST['about_text'], 
        $_POST['primary_color'], $_POST['secondary_color'], $_POST['theme_mode'],
        $_POST['contact_email'], $_POST['social_link']
    ];

    // Cek jika ada foto profil baru yang diunggah
    if (!empty($_FILES['profile_picture']['name'])) {
        $ppName = time() . '_pp_' . basename($_FILES['profile_picture']['name']);
        if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], __DIR__ . '/../uploads/' . $ppName)) {
            $profile_pic_query = ", profile_picture=?";
            $params[] = $ppName;
        }
    }
    
    $params[] = $uid; // Untuk klausa WHERE

    $sql = "UPDATE settings SET site_title=?, hero_text=?, about_text=?, primary_color=?, secondary_color=?, theme_mode=?, contact_email=?, social_link=? {$profile_pic_query} WHERE user_id=?";
    
    $pdo->prepare($sql)->execute($params);
    $msg = "Identitas visual dan profil berhasil diperbarui.";
}

// Proses Upload Karya
if (isset($_POST['add_portfolio']) && !empty($_FILES['image_file']['name'])) {
    $fileName = time() . '_' . basename($_FILES['image_file']['name']);
    if (move_uploaded_file($_FILES['image_file']['tmp_name'], __DIR__ . '/../uploads/' . $fileName)) {
        $pdo->prepare("INSERT INTO portfolio_items (user_id, title, category, image_file) VALUES (?, ?, ?, ?)")->execute([$uid, $_POST['title'], $_POST['category'], $fileName]);
        $msg = "Karya diunggah ke arsip.";
    }
}

// Proses Hapus Karya
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("SELECT image_file FROM portfolio_items WHERE id=? AND user_id=?");
    $stmt->execute([$id, $uid]);
    if ($item = $stmt->fetch()) {
        if (strpos($item['image_file'], 'http') !== 0) @unlink(__DIR__ . '/../uploads/' . $item['image_file']);
        $pdo->prepare("DELETE FROM portfolio_items WHERE id=?")->execute([$id]);
        $msg = "Karya dihapus.";
    }
}

$set = $pdo->prepare("SELECT * FROM settings WHERE user_id=?"); $set->execute([$uid]); $settings = $set->fetch();
$portfolios = $pdo->prepare("SELECT * FROM portfolio_items WHERE user_id=? ORDER BY id DESC"); $portfolios->execute([$uid]); $items = $portfolios->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Kreator | MYUNGDAE</title>
    <link rel="stylesheet" href="/assets/admin.css">
</head>
<body>
<div class="admin-wrapper">
    
    <aside class="admin-sidebar">
        <a href="/dashboard" class="admin-brand">MYUNGDAE<span>.CMS</span></a>
        <ul class="admin-menu">
            <li><a href="/dashboard" class="active">Ruang Kerja</a></li>
            <?php 
                $usrStmt = $pdo->prepare("SELECT username FROM users WHERE id=?"); $usrStmt->execute([$uid]); $usr = $usrStmt->fetch();
            ?>
            <li><a href="/<?= htmlspecialchars($usr['username']) ?>" target="_blank">Lihat Portofolio Saya &nearr;</a></li>
            
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'superadmin'): ?>
            <li style="margin-top: 30px; border-top: 1px solid #222; padding-top: 15px;">
                <a href="/superadmin/index.php" style="color: #A3B18A; font-weight: bold;">[+] Akses Superadmin</a>
            </li>
            <?php endif; ?>
        </ul>
        <div style="margin-top: auto;"><a href="/admin/logout.php" class="logout-btn">&larr; Keluar Sistem</a></div>
    </aside>

    <main class="admin-content">
        <div class="page-header">
            <h1>Panel Kreator</h1>
            <p>Kelola portofolio personal Anda di sini.</p>
        </div>

        <?php if($msg) echo "<div class='alert' style='background:#EDF7ED; color:#3A4736; padding:15px; margin-bottom:20px; border-left:4px solid #A3B18A;'>$msg</div>"; ?>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
            <div class="admin-card">
                <h3 class="card-title">Identitas Visual & Profil</h3>
                <form method="POST" enctype="multipart/form-data">
                    <div style="display: flex; gap: 20px; align-items: center; margin-bottom: 20px;">
                        <?php if(!empty($settings['profile_picture'])): ?>
                            <img src="/uploads/<?= htmlspecialchars($settings['profile_picture']) ?>" style="width: 70px; height: 70px; border-radius: 50%; object-fit: cover; border: 2px solid #EAEAEA;">
                        <?php endif; ?>
                        <div class="form-group" style="flex: 1; margin: 0;">
                            <label>Foto Profil (Opsional)</label>
                            <input type="file" name="profile_picture" class="form-control" accept="image/*" style="padding: 10px;">
                        </div>
                    </div>

                    <div class="form-group"><label>Judul Situs</label><input type="text" name="site_title" class="form-control" value="<?= htmlspecialchars($settings['site_title'] ?? '') ?>"></div>
                    <div class="form-group"><label>Teks Hero Utama</label><textarea name="hero_text" class="form-control" rows="2"><?= htmlspecialchars($settings['hero_text'] ?? '') ?></textarea></div>
                    <div class="form-group"><label>Tentang</label><textarea name="about_text" class="form-control" rows="2"><?= htmlspecialchars($settings['about_text'] ?? '') ?></textarea></div>
                    
                    <div style="display: flex; gap: 15px;">
                        <div class="form-group" style="flex: 1;"><label>Email Kontak</label><input type="email" name="contact_email" class="form-control" value="<?= htmlspecialchars($settings['contact_email'] ?? '') ?>" placeholder="hello@email.com"></div>
                        <div class="form-group" style="flex: 1;"><label>Tautan Eksternal (IG/LinkedIn)</label><input type="text" name="social_link" class="form-control" value="<?= htmlspecialchars($settings['social_link'] ?? '') ?>" placeholder="https://..."></div>
                    </div>
                    
                    <div class="form-group" style="margin-top: 10px;">
                        <label>Gaya Visual & Arsitektur Template</label>
                        <select name="theme_mode" class="form-control" style="cursor: pointer;">
                            <option value="cinematic" <?= ($settings['theme_mode'] ?? '') == 'cinematic' ? 'selected' : '' ?>>1. Cinematic Website (Layar Penuh & Imersif)</option>
                            <option value="corporate" <?= ($settings['theme_mode'] ?? '') == 'corporate' ? 'selected' : '' ?>>2. Luxury Corporate Modern (Elegan & Formal)</option>
                            <option value="dark_luxury" <?= ($settings['theme_mode'] ?? '') == 'dark_luxury' ? 'selected' : '' ?>>3. Dark Luxury (Minimalis Gelap Kelas Atas)</option>
                            <option value="apple_style" <?= ($settings['theme_mode'] ?? '') == 'apple_style' ? 'selected' : '' ?>>4. Neo-Futuristic (Apple Style - Presisi Tinggi)</option>
                            <option value="glassmorphism" <?= ($settings['theme_mode'] ?? '') == 'glassmorphism' ? 'selected' : '' ?>>5. Glassmorphism Premium (Efek Kaca Transparan)</option>
                        </select>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <div class="form-group" style="flex: 1;"><label>Warna Utama (Gelap)</label><input type="color" name="primary_color" class="form-control" value="<?= htmlspecialchars($settings['primary_color'] ?? '#3A4736') ?>" style="height:40px; padding:2px;"></div>
                        <div class="form-group" style="flex: 1;"><label>Warna Aksen (Terang)</label><input type="color" name="secondary_color" class="form-control" value="<?= htmlspecialchars($settings['secondary_color'] ?? '#A3B18A') ?>" style="height:40px; padding:2px;"></div>
                    </div>
                    <button type="submit" name="update_settings" class="btn-primary" style="width: 100%; margin-top: 15px;">Simpan Perubahan</button>
                </form>
            </div>

            <div class="admin-card">
                <h3 class="card-title">Unggah Karya Baru</h3>
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group"><label>Judul Karya</label><input type="text" name="title" class="form-control" required></div>
                    <div class="form-group"><label>Kategori</label><input type="text" name="category" class="form-control" required></div>
                    <div class="form-group"><label>File Gambar</label><input type="file" name="image_file" class="form-control" accept="image/*" required style="padding:10px;"></div>
                    <button type="submit" name="add_portfolio" class="btn-primary" style="width: 100%;">Upload ke Galeri</button>
                </form>
            </div>
        </div>

        <div class="admin-card" style="margin-top: 20px;">
            <h3 class="card-title">Arsip Portofolio Anda</h3>
            <table class="portfolio-list">
                <tr><th>Pratinjau</th><th>Informasi</th><th align="right">Aksi</th></tr>
                <?php foreach($items as $i): ?>
                <tr>
                    <td><img src="<?= strpos($i['image_file'], 'http') === 0 ? $i['image_file'] : '/uploads/'.$i['image_file'] ?>" style="width:60px; height:60px; object-fit:cover; border-radius:4px;"></td>
                    <td><strong><?= htmlspecialchars($i['title']) ?></strong><br><span style="font-size:0.85rem; color:#888; text-transform:uppercase;"><?= htmlspecialchars($i['category']) ?></span></td>
                    <td align="right"><a href="?delete=<?= $i['id'] ?>" style="color:#D9534F; text-decoration:none; font-weight:bold; font-size:0.9rem;" onclick="return confirm('Hapus?');">Hapus</a></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </main>
</div>
</body>
</html>