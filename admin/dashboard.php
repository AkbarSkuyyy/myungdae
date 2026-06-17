<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) { header('Location: /admin/login.php'); exit; }

$uid = $_SESSION['user_id'];
$msg = '';
$err = ''; 

function isValidImage($filename) {
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    return in_array($ext, $allowed);
}

if (isset($_POST['update_settings'])) {
    $profile_pic_query = "";
    $params = [
        $_POST['site_title'], $_POST['hero_text'], $_POST['about_text'], 
        $_POST['primary_color'], $_POST['secondary_color'], $_POST['theme_mode'],
        $_POST['contact_email'], $_POST['social_link']
    ];

    if (!empty($_FILES['profile_picture']['name'])) {
        if (isValidImage($_FILES['profile_picture']['name'])) {
            $safeName = preg_replace('/[^A-Za-z0-9.\-]/', '', basename($_FILES['profile_picture']['name']));
            $ppName = time() . '_pp_' . $safeName;
            if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], __DIR__ . '/../uploads/' . $ppName)) {
                $profile_pic_query = ", profile_picture=?";
                $params[] = $ppName;
            }
        } else { $err = "Gagal: Format foto profil harus JPG, PNG, GIF, atau WEBP."; }
    }
    
    $params[] = $uid;
    if (empty($err)) {
        try {
            $sql = "UPDATE settings SET site_title=?, hero_text=?, about_text=?, primary_color=?, secondary_color=?, theme_mode=?, contact_email=?, social_link=? {$profile_pic_query} WHERE user_id=?";
            $pdo->prepare($sql)->execute($params);
            $msg = "Identitas visual dan profil berhasil diperbarui.";
        } catch (PDOException $e) {
            $err = "Terjadi kesalahan sistem saat menyimpan tema. Hubungi administrator.";
        }
    }
}

if (isset($_POST['add_portfolio']) && !empty($_FILES['image_file']['name'])) {
    if (isValidImage($_FILES['image_file']['name'])) {
        $safeFileName = preg_replace('/[^A-Za-z0-9.\-]/', '', basename($_FILES['image_file']['name']));
        $fileName = time() . '_' . $safeFileName;
        if (move_uploaded_file($_FILES['image_file']['tmp_name'], __DIR__ . '/../uploads/' . $fileName)) {
            $pdo->prepare("INSERT INTO portfolio_items (user_id, title, category, image_file) VALUES (?, ?, ?, ?)")->execute([$uid, $_POST['title'], $_POST['category'], $fileName]);
            $msg = "Karya visual berhasil ditambahkan ke galeri.";
        }
    } else { $err = "Gagal: File karya harus berupa gambar (JPG, PNG, GIF, WEBP)."; }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("SELECT image_file FROM portfolio_items WHERE id=? AND user_id=?");
    $stmt->execute([$id, $uid]);
    if ($item = $stmt->fetch()) {
        if (strpos($item['image_file'], 'http') !== 0) @unlink(__DIR__ . '/../uploads/' . $item['image_file']);
        $pdo->prepare("DELETE FROM portfolio_items WHERE id=?")->execute([$id]);
        $msg = "Karya dihapus dari arsip.";
    }
}

$set = $pdo->prepare("SELECT * FROM settings WHERE user_id=?"); $set->execute([$uid]); $settings = $set->fetch();
$portfolios = $pdo->prepare("SELECT * FROM portfolio_items WHERE user_id=? ORDER BY sort_order ASC, id DESC"); $portfolios->execute([$uid]); $items = $portfolios->fetchAll();
$usrStmt = $pdo->prepare("SELECT username FROM users WHERE id=?"); $usrStmt->execute([$uid]); $usr = $usrStmt->fetch();

$myUrl = "https://myungdae.my.id/profile.php?user=" . htmlspecialchars($usr['username']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kreator | MYUNGDAE</title>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@300;400;500;700&display=swap');
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background-color: #121212; color: #FFFFFF; font-family: 'Inter', sans-serif; line-height: 1.6; -webkit-font-smoothing: antialiased; }
        .admin-wrapper { display: flex; min-height: 100vh; }
        
        .admin-sidebar { width: 280px; background-color: #1A1A1A; position: fixed; height: 100vh; padding: 40px 30px; display: flex; flex-direction: column; z-index: 100; border-right: 1px solid #2D2D2D; overflow-y: auto; }
        .admin-sidebar::-webkit-scrollbar { width: 5px; }
        .admin-sidebar::-webkit-scrollbar-thumb { background: #333; border-radius: 10px; }
        .admin-sidebar .brand { font-family: 'Outfit', sans-serif; font-size: 1.4rem; font-weight: 700; letter-spacing: 2px; margin-bottom: 40px; color: #FFF; text-decoration: none; display: block; }
        .admin-sidebar .brand span { color: #A3B18A; }
        .admin-menu { list-style: none; flex-grow: 1; }
        .admin-menu li { margin-bottom: 12px; }
        .admin-menu a { color: rgba(255,255,255,0.6); text-decoration: none; font-size: 0.95rem; transition: 0.3s; display: block; padding: 5px 0; }
        .admin-menu a:hover, .admin-menu a.active { color: #A3B18A !important; font-weight: 600; padding-left: 5px; }
        
        .menu-section { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1.5px; color: #666; margin-top: 30px !important; margin-bottom: 15px !important; font-weight: 600; }
        .menu-badge { background: #A3B18A; color: #111; padding: 2px 8px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; }

        .logout-btn { color: #ff6b6b !important; text-decoration: none; font-size: 0.9rem; font-weight: 500; transition: 0.3s ease; display: inline-block; margin-top: auto;}
        .logout-btn:hover { color: #d9534f !important; transform: translateX(-3px); }

        .admin-content { margin-left: 280px; padding: 60px; flex-grow: 1; width: calc(100% - 280px); }
        .page-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 40px; border-bottom: 1px solid #2D2D2D; padding-bottom: 20px; }
        .page-header h1 { font-family: 'Outfit', sans-serif; font-size: 2rem; margin-bottom: 5px; color: #FFF;}
        .page-header p { color: #888; font-size: 1rem;}
        .admin-card { background: #1E1E1E; padding: 40px; border-radius: 8px; border: 1px solid #2D2D2D; margin-bottom: 40px; box-shadow: 0 4px 30px rgba(0,0,0,0.2);}
        .admin-card h3 { border-bottom: 1px solid #2D2D2D; padding-bottom: 12px; margin-bottom: 20px; font-family:'Outfit', sans-serif; color: #FFF; display: flex; justify-content: space-between; align-items: center;}
        
        .form-group { margin-bottom: 25px; }
        .form-group label { display: block; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; color: #AAAAAA; font-weight: 500;}
        .form-group input[type="text"], .form-group input[type="email"], .form-group textarea, .form-group select { width: 100%; padding: 14px; border: 1px solid #333333; background: #252525; font-family: 'Inter', sans-serif; outline: none; border-radius: 4px; font-size: 0.9rem; color: #FFFFFF; transition: 0.3s;}
        .form-group select option { background: #1E1E1E; color: #FFF; }
        .form-group input[type="file"] { width: 100%; padding: 10px; border: 1px dashed #444; background: #252525; color: #CCC; border-radius: 4px; cursor: pointer;}
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus { border-color: #A3B18A; background: #2A2A2A; }

        .btn-premium { padding: 16px 30px; background: #A3B18A; color: #111; border: none; font-family: 'Outfit', sans-serif; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; cursor: pointer; transition: 0.3s; border-radius: 4px; width: 100%;}
        .btn-premium:hover { background: #3A4736; color: #FFF; box-shadow: 0 4px 15px rgba(163, 177, 138, 0.2); }

        .copy-box { background: #1E1E1E; padding: 8px 12px; border-radius: 6px; border: 1px solid #2D2D2D; display: flex; align-items: center; gap: 10px; }
        .copy-box input { border: none; background: #252525; padding: 8px 12px; border-radius: 4px; width: 220px; font-size: 0.8rem; color: #FFF; outline: none; font-family: monospace; border: 1px solid #333;}
        .copy-box button { background: #A3B18A; color: #111; border: none; padding: 8px 14px; border-radius: 4px; cursor: pointer; font-weight: 600; font-size: 0.75rem; transition: 0.3s; }
        .copy-box button:hover { background: #3A4736; color: #FFF; }

        .portfolio-table { width: 100%; border-collapse: collapse; text-align: left; margin-top: 10px; }
        .portfolio-table th { padding: 12px 15px; border-bottom: 2px solid #2D2D2D; color: #AAAAAA; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; font-weight: 500; }
        .portfolio-table td { padding: 15px; border-bottom: 1px solid #2D2D2D; vertical-align: middle; color: #E0E0E0; background: #1E1E1E; transition: 0.2s;}
        
        .drag-handle { cursor: grab; padding-right: 15px; color: #666; font-size: 1.2rem; }
        .drag-handle:active { cursor: grabbing; color: #A3B18A; }
        .sortable-ghost td { background: #2A2A2A; opacity: 0.6; }
        .sortable-drag td { background: #252525; box-shadow: 0 5px 15px rgba(0,0,0,0.5); }
        .save-indicator { font-size: 0.8rem; color: #A3B18A; font-weight: 400; opacity: 0; transition: 0.3s; }

        .alert-box { padding: 15px; margin-bottom: 25px; border-radius: 4px; font-size: 0.9rem; border-left: 4px solid; }

        @media (max-width: 992px) {
            .admin-wrapper { flex-direction: column; }
            .admin-sidebar { width: 100%; height: auto; position: relative; padding: 30px; border-right: none; border-bottom: 1px solid #2D2D2D; overflow-y: visible; }
            .admin-sidebar .brand { margin-bottom: 30px; }
            .admin-content { margin-left: 0; width: 100%; padding: 30px; }
            .page-header { flex-direction: column; align-items: flex-start !important; gap: 15px; }
            .copy-box { width: 100%; justify-content: space-between; }
            .copy-box input { flex: 1; }
            div[style*="grid-template-columns"] { grid-template-columns: 1fr !important; gap: 20px !important; }
        }
    </style>
</head>
<body>
<div class="admin-wrapper">
    
    <?php include __DIR__ . '/sidebar.php'; ?>

    <main class="admin-content">
        <div class="page-header">
            <div>
                <h1>Panel Kerja</h1>
                <p>Kelola identitas visual dan arsip karya pameran Anda.</p>
            </div>
            
            <div class="copy-box">
                <span style="font-size:0.75rem; font-weight:bold; color:#AAA;">TAUTAN:</span>
                <input type="text" value="<?= $myUrl ?>" id="linkPorto" readonly>
                <button onclick="copyToClipboard()" id="btnCopy">Salin</button>
            </div>
        </div>

        <?php if($msg): ?><div class="alert-box" style="background: rgba(163, 177, 138, 0.1); color: #A3B18A; border-color: #A3B18A;"><?= $msg ?></div><?php endif; ?>
        <?php if($err): ?><div class="alert-box" style="background: rgba(217, 83, 79, 0.1); color: #D9534F; border-color: #D9534F;"><?= $err ?></div><?php endif; ?>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
            <div class="admin-card">
                <h3>Identitas Visual & Profil</h3>
                <form method="POST" enctype="multipart/form-data">
                    <div style="display: flex; gap: 20px; align-items: center; margin-bottom: 20px;">
                        <?php if(!empty($settings['profile_picture'])): ?>
                            <img src="/uploads/<?= htmlspecialchars($settings['profile_picture']) ?>" style="width: 65px; height: 65px; border-radius: 50%; object-fit: cover; border: 1px solid #333;">
                        <?php endif; ?>
                        <div class="form-group" style="flex: 1; margin: 0;">
                            <label>Foto Profil (Opsional)</label>
                            <input type="file" name="profile_picture" accept=".jpg,.jpeg,.png,.gif,.webp">
                        </div>
                    </div>
                    <div class="form-group"><label>Judul Situs</label><input type="text" name="site_title" value="<?= htmlspecialchars($settings['site_title'] ?? '') ?>"></div>
                    <div class="form-group"><label>Teks Hero Utama</label><textarea name="hero_text" rows="2"><?= htmlspecialchars($settings['hero_text'] ?? '') ?></textarea></div>
                    <div class="form-group"><label>Tentang</label><textarea name="about_text" rows="2"><?= htmlspecialchars($settings['about_text'] ?? '') ?></textarea></div>
                    <div style="display: flex; gap: 15px;">
                        <div class="form-group" style="flex: 1;"><label>Email Kontak</label><input type="email" name="contact_email" value="<?= htmlspecialchars($settings['contact_email'] ?? '') ?>" placeholder="name@email.com"></div>
                        <div class="form-group" style="flex: 1;"><label>Tautan Sosial (IG/LinkedIn)</label><input type="text" name="social_link" value="<?= htmlspecialchars($settings['social_link'] ?? '') ?>" placeholder="https://..."></div>
                    </div>
                    <div class="form-group" style="margin-top: 10px;">
                        <label>Gaya Visual & Arsitektur Template</label>
                        <select name="theme_mode">
                            <option value="cinematic" <?= (strpos($settings['theme_mode'] ?? '', 'cinematic') !== false || empty($settings['theme_mode'])) ? 'selected' : '' ?>>1. Cinematic (Layar Penuh & Imersif)</option>
                            <option value="corporate" <?= (strpos($settings['theme_mode'] ?? '', 'corporate') !== false) ? 'selected' : '' ?>>2. Luxury Corporate Modern</option>
                            <option value="dark" <?= (strpos($settings['theme_mode'] ?? '', 'dark') !== false) ? 'selected' : '' ?>>3. Dark Luxury (Minimalis Gelap)</option>
                            <option value="apple" <?= (strpos($settings['theme_mode'] ?? '', 'apple') !== false) ? 'selected' : '' ?>>4. Neo-Futuristic (Apple Style)</option>
                            <option value="glass" <?= (strpos($settings['theme_mode'] ?? '', 'glass') !== false) ? 'selected' : '' ?>>5. Glassmorphism (Efek Transparan)</option>
                        </select>
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <div class="form-group" style="flex: 1;"><label>Warna Utama</label><input type="color" name="primary_color" value="<?= htmlspecialchars($settings['primary_color'] ?? '#3A4736') ?>" style="height:45px; padding:2px; border:1px solid #333; background:#252525;"></div>
                        <div class="form-group" style="flex: 1;"><label>Warna Aksen</label><input type="color" name="secondary_color" value="<?= htmlspecialchars($settings['secondary_color'] ?? '#A3B18A') ?>" style="height:45px; padding:2px; border:1px solid #333; background:#252525;"></div>
                    </div>
                    <button type="submit" name="update_settings" class="btn-premium">Simpan Perubahan</button>
                </form>
            </div>

            <div class="admin-card">
                <h3>Unggah Karya Baru</h3>
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group"><label>Judul Karya</label><input type="text" name="title" required></div>
                    <div class="form-group"><label>Kategori</label><input type="text" name="category" placeholder="UI/UX, Fotografi, Komik..." required></div>
                    <div class="form-group"><label>File Gambar</label><input type="file" name="image_file" accept=".jpg,.jpeg,.png,.gif,.webp" required></div>
                    <button type="submit" name="add_portfolio" class="btn-premium">Upload ke Galeri</button>
                </form>
            </div>
        </div>

        <div class="admin-card" style="margin-top: 25px;">
            <h3>
                <span>Arsip Portofolio (Drag & Drop)</span>
                <span id="saveIndicator" class="save-indicator">✓ Menyimpan Urutan...</span>
            </h3>
            <table class="portfolio-table">
                <thead>
                    <tr>
                        <th width="30"></th>
                        <th>Pratinjau</th>
                        <th>Informasi Karya</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="sortablePortfolio">
                    <?php if(empty($items)): ?>
                        <tr><td colspan="4" style="text-align: center; padding: 30px; color: #888;">Belum ada karya seni yang diunggah ke arsip.</td></tr>
                    <?php endif; ?>
                    
                    <?php foreach($items as $i): ?>
                    <tr data-id="<?= $i['id'] ?>">
                        <td class="drag-handle" title="Tahan dan geser untuk memindahkan">&#9776;</td>
                        <td><img src="<?= strpos($i['image_file'], 'http') === 0 ? $i['image_file'] : '/uploads/'.$i['image_file'] ?>" style="width:60px; height:60px; object-fit:cover; border-radius:4px; border: 1px solid #333;"></td>
                        <td>
                            <strong style="font-size:1rem; color:#FFF;"><?= htmlspecialchars($i['title']) ?></strong><br>
                            <span style="font-size:0.8rem; color:#A3B18A; text-transform:uppercase; font-weight:600; letter-spacing:0.5px;"><?= htmlspecialchars($i['category']) ?></span>
                        </td>
                        <td align="right"><a href="?delete=<?= $i['id'] ?>" style="color:#ff6b6b; text-decoration:none; font-weight:600; font-size:0.85rem;" onclick="return confirm('Hapus karya ini dari arsip?');">Hapus</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<script>
    var tbody = document.getElementById('sortablePortfolio');
    if (tbody && tbody.getElementsByTagName('tr').length > 0 && !tbody.innerText.includes('Belum ada karya')) {
        new Sortable(tbody, {
            handle: '.drag-handle',
            animation: 150,
            ghostClass: 'sortable-ghost',
            dragClass: 'sortable-drag',
            onEnd: function (evt) {
                let rows = tbody.querySelectorAll('tr');
                let order = [];
                rows.forEach(row => { if (row.dataset.id) order.push(row.dataset.id); });

                let indicator = document.getElementById('saveIndicator');
                indicator.style.opacity = '1';

                fetch('/admin/update_order.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ order: order })
                }).then(response => response.json())
                  .then(data => {
                      if(data.status === 'success') {
                          setTimeout(() => { indicator.style.opacity = '0'; }, 1500);
                      }
                  });
            }
        });
    }

    function copyToClipboard() {
        var copyText = document.getElementById("linkPorto");
        var btn = document.getElementById("btnCopy");
        copyText.select();
        copyText.setSelectionRange(0, 99999); 
        navigator.clipboard.writeText(copyText.value);
        
        btn.innerHTML = "Disalin!";
        btn.style.background = "#3A4736";
        btn.style.color = "#FFF";
        setTimeout(function() {
            btn.innerHTML = "Salin";
            btn.style.background = "#A3B18A";
            btn.style.color = "#111";
        }, 2000);
    }
</script>
</body>
</html>