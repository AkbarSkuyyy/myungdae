<?php
// Logika cerdas untuk mendeteksi URL saat ini agar menu 'active' berpindah otomatis
$current_uri = $_SERVER['REQUEST_URI'];
$page = basename(parse_url($current_uri, PHP_URL_PATH));

// Menghapus ekstensi .php (jika ada) untuk komparasi nama menu
$page = str_replace('.php', '', $page);

// Jika di root admin, default ke dashboard
if ($page == 'admin' || $page == '') $page = 'dashboard';
?>

<aside class="admin-sidebar">
    <a href="/admin/dashboard.php" class="brand">MAULANA<span>.CMS</span></a>
    
    <ul class="admin-menu">
        
        <li class="menu-section">Utama</li>
        <li>
            <a href="/admin/dashboard.php" class="<?= ($page == 'dashboard') ? 'active' : '' ?>">
                Ruang Kerja
            </a>
        </li>

        <li class="menu-section">Manajemen Karya</li>
        <li>
            <a href="/admin/galeri.php" class="<?= ($page == 'galeri') ? 'active' : '' ?>">
                Arsip Galeri
            </a>
        </li>
        <li>
            <a href="/admin/kategori.php" class="<?= ($page == 'kategori') ? 'active' : '' ?>">
                Kategori Desain
            </a>
        </li>
        <li>
            <a href="/admin/tipografi.php" class="<?= ($page == 'tipografi') ? 'active' : '' ?>">
                Katalog Font
            </a>
        </li>

        <li class="menu-section">Interaksi</li>
        <li>
            <a href="/admin/pesan.php" class="<?= ($page == 'pesan') ? 'active' : '' ?>" style="display: flex; justify-content: space-between; align-items: center;">
                Pesan Masuk <span class="menu-badge">3</span>
            </a>
        </li>

        <li class="menu-section">Sistem</li>
        <li>
            <a href="/admin/pengaturan.php" class="<?= ($page == 'pengaturan') ? 'active' : '' ?>">
                Pengaturan Situs
            </a>
        </li>
        <li>
            <a href="/admin/profil.php" class="<?= ($page == 'profil') ? 'active' : '' ?>">
                Profil Pengelola
            </a>
        </li>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'superadmin'): ?>
        <li class="menu-section" style="margin-top: 25px; color: #ff6b6b;">God Mode</li>
        <li>
            <a href="/superadmin/index.php" style="color: #ffb3b3;">
                [+] Pusat Kendali
            </a>
        </li>
        <?php endif; ?>

        <li style="margin-top: 30px;">
            <?php 
                // BYPASS 403: Memanggil file asli profile.php dengan parameter user
                $public_link = isset($usr['username']) ? '/profile.php?user=' . htmlspecialchars($usr['username']) : '/';
            ?>
            <a href="<?= $public_link ?>" target="_blank" style="color: #A3B18A; border: 1px dashed rgba(163, 177, 138, 0.3); padding: 10px; border-radius: 4px; text-align: center;">
                Lihat Situs Publik &nearr;
            </a>
        </li>
    </ul>
    
    <div style="margin-top: auto;">
        <a href="/admin/logout.php" class="logout-btn">&larr; Akhiri Sesi</a>
    </div>
</aside>