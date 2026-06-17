<?php
require_once __DIR__ . '/config/db.php';

$username = isset($_GET['user']) ? trim($_GET['user']) : '';
if (empty($username)) die("<h1 style='font-family:sans-serif; text-align:center; margin-top:20vh; color:#555;'>Kreator tidak ditemukan.</h1>");

try {
    $stmtUser = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmtUser->execute([$username]);
    $user = $stmtUser->fetch(PDO::FETCH_ASSOC);

    if (!$user) die("<h1 style='font-family:sans-serif; text-align:center; margin-top:20vh; color:#555;'>Ruang pameran @".htmlspecialchars($username)." belum tersedia.</h1>");

    $uid = $user['id'];
    $stmtSet = $pdo->prepare("SELECT * FROM settings WHERE user_id = ? LIMIT 1"); $stmtSet->execute([$uid]); $settings = $stmtSet->fetch(PDO::FETCH_ASSOC);
    $stmtPorto = $pdo->prepare("SELECT * FROM portfolio_items WHERE user_id = ? ORDER BY sort_order ASC, id DESC"); 
    $stmtPorto->execute([$uid]); $portfolios = $stmtPorto->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) { die("Sistem sedang mengalami gangguan jaringan."); }

$primary = htmlspecialchars($settings['primary_color'] ?? '#3A4736');
$secondary = htmlspecialchars($settings['secondary_color'] ?? '#A3B18A');
$siteTitle = htmlspecialchars($settings['site_title'] ?? 'Portfolio ' . $username);

// Deteksi Shortcode Tema Akurat
$db_theme = strtolower(trim($settings['theme_mode'] ?? 'cinematic'));
$theme = 'cinematic'; // Fallback

if (strpos($db_theme, 'corporate') !== false) { $theme = 'corporate'; }
elseif (strpos($db_theme, 'dark') !== false) { $theme = 'dark'; }
elseif (strpos($db_theme, 'apple') !== false) { $theme = 'apple'; }
elseif (strpos($db_theme, 'glass') !== false) { $theme = 'glass'; }
elseif (strpos($db_theme, 'cinematic') !== false) { $theme = 'cinematic'; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $siteTitle ?></title>
    
    <meta property="og:title" content="<?= $siteTitle ?>">
    <meta property="og:description" content="<?= htmlspecialchars(substr($settings['about_text'] ?? 'Lihat portofolio visual interaktif di platform MYUNGDAE.', 0, 150)) ?>">
    <meta property="og:url" content="https://myungdae.my.id/profile.php?user=<?= htmlspecialchars($username) ?>">
    <meta property="og:type" content="website">
    <?php if(!empty($settings['profile_picture'])): ?>
    <meta property="og:image" content="https://myungdae.my.id/uploads/<?= htmlspecialchars($settings['profile_picture']) ?>">
    <?php endif; ?>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@300;400;700&family=Playfair+Display:ital,wght@0,500;1,400&display=swap" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        .avatar { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin-bottom: 25px; }
        .contact-links { margin-top: 35px; display: flex; gap: 20px; justify-content: center; }
        .contact-links a { text-decoration: none; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1.5px; border-bottom: 1px solid transparent; transition: 0.3s; padding-bottom: 5px; }
        
        /* 1: CINEMATIC */
        <?php if($theme === 'cinematic'): ?>
        body { background: #050505; color: #FFF; font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; }
        .nav { position: absolute; top: 0; width: 100%; padding: 40px 8%; display: flex; justify-content: space-between; z-index: 10; mix-blend-mode: difference; }
        .nav .logo { font-family: 'Outfit'; font-weight: 700; font-size: 1.5rem; letter-spacing: 4px; color: #FFF; text-decoration: none; text-transform: uppercase; }
        .hero { height: 100vh; display: flex; align-items: center; justify-content: center; text-align: center; position: relative; background: url('https://images.unsplash.com/photo-1600697395543-ef3ee6e9af7b?auto=format&fit=crop&q=80') center/cover fixed; }
        .hero-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, rgba(0,0,0,0.4), rgba(5,5,5,1)); z-index: 1; }
        .hero-content { position: relative; z-index: 2; padding: 0 20px; }
        .avatar { border: 2px solid rgba(255,255,255,0.2); }
        .hero h1 { font-family: 'Outfit'; font-size: clamp(3rem, 8vw, 7rem); font-weight: 700; text-transform: uppercase; line-height: 1; margin-bottom: 25px; }
        .hero p { font-size: 1.25rem; font-weight: 300; opacity: 0.8; max-width: 650px; margin: 0 auto; }
        .contact-links a { color: #FFF; border-bottom-color: <?= $secondary ?>; }
        .contact-links a:hover { color: <?= $secondary ?>; }
        .gallery { padding: 80px 8% 120px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 40px; }
        .item { position: relative; overflow: hidden; aspect-ratio: 16/9; cursor: pointer; border-radius: 8px;}
        .image { width: 100%; height: 100%; object-fit: cover; filter: grayscale(60%); transition: 0.8s ease; }
        .item:hover .image { filter: grayscale(0%); transform: scale(1.05); }
        .meta { position: absolute; bottom: 0; width: 100%; padding: 30px; background: linear-gradient(to top, rgba(0,0,0,0.9), transparent); transform: translateY(20px); opacity: 0; transition: 0.4s; }
        .item:hover .meta { transform: translateY(0); opacity: 1; }
        .meta h3 { font-family: 'Outfit'; font-size: 1.4rem; color: #FFF; margin-bottom: 5px; }
        .meta span { color: <?= $secondary ?>; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 2px; }

        /* 2: LUXURY CORPORATE */
        <?php elseif($theme === 'corporate'): ?>
        body { background: #FFFFFF; color: #1A1A1A; font-family: 'Inter', sans-serif; }
        .nav { padding: 40px 8%; border-bottom: 1px solid #EAEAEA; display: flex; justify-content: space-between; }
        .nav .logo { font-family: 'Playfair Display'; font-style: italic; font-size: 1.6rem; color: #111; text-decoration: none; }
        .hero { padding: 100px 8% 60px; max-width: 1200px; display: flex; flex-wrap: wrap; align-items: center; gap: 50px; }
        .hero-text-area { flex: 1; min-width: 300px; }
        .avatar { width: 180px; height: 180px; margin-bottom: 0; border: 1px solid #EAEAEA; padding: 10px; border-radius: 0; }
        .hero h1 { font-family: 'Playfair Display'; font-size: clamp(2.5rem, 5vw, 4.5rem); font-weight: 500; margin-bottom: 30px; color: <?= $primary ?>; }
        .hero p { font-size: 1.15rem; line-height: 1.8; color: #555; max-width: 700px; }
        .contact-links { justify-content: flex-start; }
        .contact-links a { color: <?= $primary ?>; border-bottom-color: #EAEAEA; }
        .contact-links a:hover { color: <?= $secondary ?>; border-color: <?= $secondary ?>; }
        .gallery { padding: 40px 8% 120px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 50px 30px; }
        .item { border-bottom: 1px solid #EAEAEA; padding-bottom: 20px; }
        .image { width: 100%; aspect-ratio: 4/5; object-fit: cover; margin-bottom: 20px; border: 1px solid #EAEAEA; padding: 10px; background: #FAFAFA; }
        .meta h3 { font-family: 'Playfair Display'; font-size: 1.3rem; font-weight: 500; margin-bottom: 5px; }
        .meta span { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1.5px; color: #888; }

        /* 3: DARK LUXURY */
        <?php elseif($theme === 'dark'): ?>
        body { background: #0A0A0A; color: #F5F5F5; font-family: 'Inter', sans-serif; }
        .nav { padding: 40px 8%; border-bottom: 1px solid #161616; display: flex; justify-content: space-between; }
        .nav .logo { font-family: 'Outfit'; font-weight: 300; font-size: 1.4rem; letter-spacing: 3px; color: #FFF; text-decoration: none; }
        .hero { padding: 120px 8% 80px; text-align: center; }
        .avatar { border: 1px solid #333; }
        .hero h1 { font-family: 'Outfit'; font-weight: 300; font-size: clamp(2.5rem, 6vw, 5rem); letter-spacing: -0.02em; margin-bottom: 30px; }
        .hero p { font-size: 1.1rem; color: #888; max-width: 600px; margin: 0 auto; line-height: 1.8; }
        .contact-links a { color: #888; border-bottom-color: #333; }
        .contact-links a:hover { color: <?= $secondary ?>; border-color: <?= $secondary ?>; }
        .gallery { padding: 0 8% 120px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 40px; }
        .item { background: #111111; border: 1px solid #1C1C1C; padding: 20px; transition: 0.4s; }
        .item:hover { border-color: <?= $secondary ?>; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .image { width: 100%; aspect-ratio: 1/1; object-fit: cover; margin-bottom: 15px; }
        .meta h3 { font-family: 'Outfit'; font-weight: 500; font-size: 1.2rem; margin-bottom: 5px; }
        .meta span { font-size: 0.8rem; color: <?= $secondary ?>; text-transform: uppercase; letter-spacing: 1px; }

        /* 4: APPLE STYLE */
        <?php elseif($theme === 'apple'): ?>
        body { background: #F5F5F7; color: #1D1D1F; font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; }
        .nav { padding: 30px 8%; display: flex; justify-content: space-between; max-width: 1400px; margin: 0 auto; }
        .nav .logo { font-family: 'Outfit'; font-weight: 700; font-size: 1.3rem; color: #1D1D1F; text-decoration: none; }
        .hero { padding: 100px 8% 80px; text-align: center; max-width: 1000px; margin: 0 auto; }
        .avatar { box-shadow: 0 10px 30px rgba(0,0,0,0.1); border: none; }
        .hero h1 { font-size: clamp(2.5rem, 7vw, 5.5rem); font-weight: 600; letter-spacing: -0.03em; line-height: 1.1; margin-bottom: 20px; }
        .hero p { font-size: 1.3rem; color: #86868b; font-weight: 400; max-width: 650px; margin: 0 auto; }
        .contact-links a { color: #0066cc; font-weight: 500; border: none; }
        .contact-links a:hover { text-decoration: underline; }
        .gallery { padding: 0 8% 120px; max-width: 1400px; margin: 0 auto; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px; }
        .item { background: #FFFFFF; border-radius: 18px; overflow: hidden; box-shadow: 0 4px 30px rgba(0,0,0,0.02); transition: 0.5s cubic-bezier(0.25, 1, 0.5, 1); }
        .item:hover { transform: scale(1.02); box-shadow: 0 20px 40px rgba(0,0,0,0.08); }
        .image { width: 100%; aspect-ratio: 4/3; object-fit: cover; }
        .meta { padding: 30px; }
        .meta h3 { font-size: 1.4rem; font-weight: 600; margin-bottom: 5px; }
        .meta span { font-size: 0.85rem; color: #86868b; font-weight: 500; }

        /* 5: GLASSMORPHISM */
        <?php elseif($theme === 'glass'): ?>
        body { background: #0F172A; color: #F8FAFC; font-family: 'Inter', sans-serif; background-image: radial-gradient(circle at 20% 20%, #1E293B 0%, transparent 50%), radial-gradient(circle at 80% 80%, <?= $primary ?> 0%, transparent 60%); background-attachment: fixed; min-height: 100vh;}
        .nav { padding: 40px 8%; display: flex; justify-content: space-between; }
        .nav .logo { font-family: 'Outfit'; font-weight: 700; font-size: 1.4rem; color: #FFF; text-decoration: none; }
        .hero { padding: 100px 8% 60px; text-align: center; }
        .avatar { border: 2px solid rgba(255,255,255,0.1); box-shadow: 0 0 20px rgba(255,255,255,0.05); }
        .hero h1 { font-family: 'Outfit'; font-size: clamp(3rem, 6vw, 5rem); margin-bottom: 20px; background: linear-gradient(to right, #FFF, <?= $secondary ?>); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .hero p { font-size: 1.2rem; opacity: 0.7; max-width: 600px; margin: 0 auto; }
        .contact-links a { color: #FFF; background: rgba(255,255,255,0.05); padding: 8px 20px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.1); }
        .contact-links a:hover { background: rgba(255,255,255,0.1); color: <?= $secondary ?>; border-color: <?= $secondary ?>; }
        .gallery { padding: 40px 8% 120px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 40px; }
        .item { background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.08); border-radius: 16px; padding: 20px; transition: 0.3s; }
        .item:hover { background: rgba(255, 255, 255, 0.06); border-color: rgba(255,255,255,0.2); }
        .image { width: 100%; aspect-ratio: 4/5; object-fit: cover; border-radius: 10px; margin-bottom: 15px;}
        .meta h3 { font-family: 'Outfit'; font-size: 1.25rem; font-weight: 500; margin-bottom: 5px; }
        .meta span { font-size: 0.8rem; color: <?= $secondary ?>; text-transform: uppercase; letter-spacing: 1px; }
        <?php endif; ?>

        .nav-link-platform { font-family: 'Inter'; font-size: 0.85rem; text-decoration: none; letter-spacing: 1.5px; text-transform: uppercase; font-weight: 500; <?= $theme==='corporate'||$theme==='apple' ? 'color:#111;' : 'color:#FFF;' ?> }
        .animate-fade-up { opacity: 0; animation: frameFadeUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        @keyframes frameFadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <nav class="nav">
        <a href="/" class="logo">
            <?php if($theme === 'corporate'): ?>
                <?= htmlspecialchars(strtoupper($username)) ?>
            <?php else: ?>
                @<?= htmlspecialchars($username) ?>.
            <?php endif; ?>
        </a>
        <a href="/" class="nav-link-platform">Platform MYUNGDAE &nearr;</a>
    </nav>

    <header class="hero">
        <?php if($theme === 'cinematic'): ?><div class="hero-overlay"></div><?php endif; ?>
        
        <div class="hero-content animate-fade-up" <?= $theme === 'corporate' ? 'style="display:flex; align-items:center; gap:50px; flex-wrap:wrap; justify-content:center;"' : '' ?>>
            
            <?php if(!empty($settings['profile_picture'])): ?>
                <img src="/uploads/<?= htmlspecialchars($settings['profile_picture']) ?>" class="avatar" alt="Avatar Kreator">
            <?php endif; ?>
            
            <div class="hero-text-area" <?= $theme === 'corporate' && empty($settings['profile_picture']) ? 'style="text-align:center; flex:100%;"' : '' ?>>
                <h1><?= nl2br(htmlspecialchars($settings['hero_text'] ?? 'Visual Storyteller')) ?></h1>
                <p><?= nl2br(htmlspecialchars($settings['about_text'] ?? '')) ?></p>
                
                <div class="contact-links">
                    <?php if(!empty($settings['contact_email'])): ?>
                        <a href="mailto:<?= htmlspecialchars($settings['contact_email']) ?>">Inquiries</a>
                    <?php endif; ?>
                    <?php if(!empty($settings['social_link'])): ?>
                        <a href="<?= htmlspecialchars($settings['social_link']) ?>" target="_blank">Connect</a>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </header>

    <section class="gallery">
        <div class="grid">
            <?php if (!empty($portfolios)): ?>
                <?php $delay = 1; foreach ($portfolios as $item): ?>
                    <?php $img_src = (strpos($item['image_file'], 'http') === 0) ? htmlspecialchars($item['image_file']) : '/uploads/' . htmlspecialchars($item['image_file']); ?>
                    <div class="item animate-fade-up" style="animation-delay: <?= $delay * 0.1 ?>s;">
                        <img src="<?= $img_src ?>" class="image" loading="lazy" alt="<?= htmlspecialchars($item['title']) ?>">
                        <div class="meta">
                            <h3><?= htmlspecialchars($item['title']) ?></h3>
                            <span><?= htmlspecialchars($item['category']) ?></span>
                        </div>
                    </div>
                <?php $delay++; endforeach; ?>
            <?php else: ?>
                <div style="grid-column: 1/-1; padding: 60px; text-align: center; border: 1px dashed rgba(150,150,150,0.3); border-radius: 8px;">
                    <p style="opacity: 0.5;">Belum ada karya yang diunggah ke ruang pameran ini.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

</body>
</html>