<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MYUNGDAE CMS — Arsitektur Portofolio Digital</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;1,9..144,300;1,9..144,400&family=Inter:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollToPlugin.min.js"></script>

<style>
  :root{
    --ink:#050505;
    --paper:#F5F3EE;
    --bronze:#A3B18A; /* Diubah ke matcha tone untuk konsistensi */
    --gold:#C9A876;
    --line:#222222;
    --paper-dim: rgba(245,243,238,0.6);
    --paper-faint: rgba(245,243,238,0.15);
  }

  *{margin:0;padding:0;box-sizing:border-box;}

  html{background:var(--ink); scroll-behavior: auto;} 

  body{
    background:var(--ink);
    color:var(--paper);
    font-family:'Inter',sans-serif;
    overflow-x:hidden;
    cursor:default;
  }

  /* Efek Noise Halus di Seluruh Halaman */
  .grain{
    position:fixed; inset:0; z-index:999; pointer-events:none;
    opacity:0.04; mix-blend-mode:overlay;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
  }

  a{ color:inherit; text-decoration:none; }

  .eyebrow{
    font-family:'JetBrains Mono', monospace;
    font-size:11px;
    letter-spacing:0.18em;
    text-transform:uppercase;
    color:var(--bronze);
  }

  /* ---------- NAVBAR CLAUDE AESTHETIC ---------- */
  .nav-stage{
    position:fixed; top:0; left:0; right:0; z-index:100;
  }
  nav{
    display:flex; justify-content:space-between; align-items:center;
    padding:25px 6vw;
    background: linear-gradient(to bottom, rgba(5,5,5,0.9) 0%, rgba(5,5,5,0) 100%);
    transition: all 0.4s ease;
  }
  nav.scrolled {
    background: rgba(5, 5, 5, 0.75);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border-bottom: 1px solid rgba(255,255,255,0.05);
    padding: 15px 6vw;
  }
  .nav-mark{
    font-family:'Fraunces', serif;
    font-weight:400;
    font-size:22px;
    letter-spacing:0.02em;
    color: var(--paper);
  }
  .nav-links{
    display:flex; gap:32px; align-items: center;
    font-family:'Inter', sans-serif;
    font-size:13px;
    letter-spacing:0.05em;
  }
  .nav-links a{ opacity:0.6; transition:0.3s; font-weight: 400; }
  .nav-links a:hover{ opacity:1; color:var(--paper); }
  
  .btn-nav-primary {
    background: var(--paper);
    color: var(--ink) !important;
    padding: 10px 24px;
    border-radius: 100px;
    font-weight: 500 !important;
    opacity: 1 !important;
  }
  .btn-nav-primary:hover { background: var(--bronze); color: var(--ink) !important; }
  
  @media (max-width: 720px){ .nav-links{ display:none; } }

  /* ---------- HERO CLAUDE / FABLE AESTHETIC ---------- */
  .hero{
    min-height:100vh;
    position:relative;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items: center;
    text-align: center;
    padding:0 6vw;
    overflow:hidden;
  }

  /* Efek Cahaya Ambient (Aura) Khas AI Interfaces */
  .hero-glow {
    position: absolute;
    width: 60vw;
    height: 60vw;
    background: radial-gradient(circle, rgba(163, 177, 138, 0.15) 0%, rgba(5, 5, 5, 0) 60%);
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 0;
    pointer-events: none;
    border-radius: 50%;
    filter: blur(40px);
  }

  .hero-content {
    position: relative;
    z-index: 2;
    max-width: 900px;
    display: flex;
    flex-direction: column;
    align-items: center;
  }

  .hero-eyebrow {
    font-family: 'JetBrains Mono', monospace;
    font-size: 11px;
    letter-spacing: 0.2em;
    color: var(--bronze);
    text-transform: uppercase;
    margin-bottom: 30px;
    opacity: 0;
  }

  .hero-title{
    font-family:'Fraunces', serif;
    font-weight:300;
    line-height:1.05;
    font-size:clamp(45px, 8vw, 100px);
    letter-spacing:-0.02em;
    color: #FFFFFF;
  }
  .hero-title .line{ overflow:hidden; display: block; }
  .hero-title .line span{ display:block; transform:translateY(110%); }
  
  /* Kata yang ditekankan (Fable Italic Style) */
  .hero-title em{
    font-style:italic;
    font-weight:300;
    color:var(--bronze);
    padding: 0 4px;
  }

  .hero-sub{
    margin-top:35px;
    max-width:600px;
    font-size: clamp(16px, 2vw, 19px);
    line-height:1.7;
    color:var(--paper-dim);
    font-weight:300;
    opacity:0;
  }

  .hero-actions {
    margin-top: 50px;
    display: flex;
    gap: 15px;
    opacity: 0;
  }

  .btn-hero {
    display: inline-flex; align-items: center; justify-content: center;
    padding: 16px 36px;
    border-radius: 100px;
    font-family: 'Inter', sans-serif;
    font-size: 14px;
    font-weight: 500;
    letter-spacing: 0.02em;
    transition: all 0.3s ease;
    text-decoration: none;
  }
  .btn-hero.primary {
    background: var(--paper);
    color: var(--ink);
  }
  .btn-hero.primary:hover {
    background: var(--bronze);
    transform: translateY(-2px);
  }
  .btn-hero.secondary {
    background: transparent;
    color: var(--paper);
    border: 1px solid rgba(255,255,255,0.15);
  }
  .btn-hero.secondary:hover {
    background: rgba(255,255,255,0.05);
    border-color: var(--paper-dim);
  }

  /* Sisa CSS Sama Seperti Sebelumnya (Disiplin, Fitur, Proses, dll) */
  /* ---------- INTRO STRIP ---------- */
  .intro{ padding:14vh 6vw; border-top:1px solid var(--line); border-bottom:1px solid var(--line); }
  .intro-grid{ display:grid; grid-template-columns: 1fr 2fr; gap:60px; }
  @media (max-width: 880px){ .intro-grid{ grid-template-columns:1fr; gap:28px; } }
  .intro p{ font-family:'Fraunces', serif; font-size:clamp(26px, 3.4vw, 44px); font-weight:300; line-height:1.35; letter-spacing:-0.005em; }
  .intro p em{ color:var(--bronze); font-style:italic; font-weight:300; }
  .intro .reveal-word{ display:inline-block; opacity:0.16; }

  /* ---------- DISCIPLINE (FITUR CMS) ---------- */
  .discipline{ position:relative; min-height:100vh; display:flex; align-items:center; padding:10vh 6vw; border-bottom:1px solid var(--line); overflow:hidden; }
  .discipline-texture{ position:absolute; inset:0; z-index:0; opacity:0.5; }
  .discipline-content{ position:relative; z-index:2; display:grid; grid-template-columns: 0.9fr 1.6fr 1fr; gap:40px; width:100%; align-items:start; }
  @media (max-width: 980px){ .discipline-content{ grid-template-columns:1fr; gap:24px; } }
  .d-index{ font-family:'JetBrains Mono', monospace; font-size:13px; color:var(--bronze); letter-spacing:0.1em; padding-top:14px; }
  .d-name{ font-family:'Fraunces', serif; font-weight:300; font-size:clamp(48px, 8.5vw, 118px); line-height:0.95; letter-spacing:-0.01em; }
  .d-name .word{ overflow:hidden; display:block; }
  .d-name .word span{ display:block; transform:translateY(100%); }
  .d-desc{ padding-top:16px; }
  .d-desc p{ font-size:15px; line-height:1.85; color:var(--paper-dim); font-weight:300; max-width:340px; }
  .d-tags{ margin-top:24px; display:flex; flex-wrap:wrap; gap:8px; }
  .d-tags span{ font-family:'JetBrains Mono', monospace; font-size:10px; letter-spacing:0.08em; text-transform:uppercase; padding:6px 12px; border:1px solid var(--line); border-radius:100px; color:var(--paper-dim); }

  .tex-video{ background: repeating-linear-gradient(90deg, rgba(245,243,238,0.02) 0 1px, transparent 1px 90px), radial-gradient(circle at 15% 70%, rgba(201,168,118,0.14), transparent 50%); }
  .tex-design{ background: linear-gradient(135deg, rgba(139,115,85,0.10) 0%, transparent 60%), repeating-linear-gradient(45deg, rgba(245,243,238,0.018) 0 2px, transparent 2px 28px); }

  /* ---------- PHOTO STAGE (DRAG & DROP) ---------- */
  .photo-stage{ position:relative; height:340vh; }
  .photo-pin{ position:sticky; top:0; left:0; height:100vh; width:100%; overflow:hidden; background:#0a0a0b; }
  .photo-camera{ position:absolute; inset:0; display:grid; grid-template-columns: repeat(3, 1fr); grid-template-rows: repeat(2, 1fr); gap:2px; width:165%; height:165%; left:-32%; top:-32%; will-change:transform; }
  .photo-frame{ position:relative; overflow:hidden; background:#0a0a0b; }
  .photo-frame .pf-art{ position:absolute; inset:0; }
  .pf-1{ background: radial-gradient(circle at 30% 30%, rgba(139,115,85,0.35), transparent 60%), linear-gradient(160deg,#1c160f,#0a0a0b); }
  .pf-2{ background: linear-gradient(135deg,#171310,#0a0a0b); }
  .pf-2::after{ content:""; position:absolute; inset:0; background:repeating-linear-gradient(100deg, rgba(245,243,238,0.05) 0 2px, transparent 2px 22px); }
  .pf-3{ background: radial-gradient(circle at 70% 60%, rgba(201,168,118,0.3), transparent 55%), #0d0b08; }
  .pf-4{ background: linear-gradient(200deg,#19140e,#0a0a0b); }
  .pf-4::after{ content:""; position:absolute; inset:0; background:repeating-linear-gradient(0deg, rgba(245,243,238,0.04) 0 1px, transparent 1px 30px); }
  .pf-5{ background: radial-gradient(circle at 40% 70%, rgba(139,115,85,0.28), transparent 60%), #0c0a08; }
  .pf-6{ background: linear-gradient(160deg,#151110,#0a0a0b); }

  .photo-overlay{ position:absolute; inset:0; z-index:5; display:flex; flex-direction:column; justify-content:center; padding:0 6vw; pointer-events:none; mix-blend-mode:overlay; }
  .photo-overlay .d-index{ color:var(--paper); opacity:0.9; mix-blend-mode:normal; }
  .photo-overlay .d-name{ font-family:'Fraunces', serif; font-weight:300; font-size:clamp(64px, 13vw, 200px); line-height:0.9; color:var(--paper); letter-spacing:-0.01em; }
  .photo-overlay .d-name em{ font-style:italic; color:var(--gold); }
  .photo-meta{ position:absolute; bottom:48px; left:6vw; right:6vw; z-index:6; display:flex; justify-content:space-between; align-items:flex-end; pointer-events:none; }
  .photo-meta p{ max-width:360px; font-size:14px; line-height:1.8; color:var(--paper-dim); font-weight:300; }
  .photo-meta .d-tags{ display:flex; gap:8px; }
  .photo-meta .d-tags span{ font-family:'JetBrains Mono', monospace; font-size:10px; letter-spacing:0.08em; text-transform:uppercase; padding:6px 12px; border:1px solid rgba(245,243,238,0.25); border-radius:100px; color:var(--paper-dim); }

  /* ---------- THEMES CARD GRID ---------- */
  .shop{ padding:16vh 6vw; border-bottom:1px solid var(--line); }
  .shop-head{ display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:7vh; gap:24px; flex-wrap:wrap; }
  .shop-head h2{ font-family:'Fraunces', serif; font-weight:300; font-size:clamp(34px, 5vw, 58px); letter-spacing:-0.01em; }
  .shop-head h2 em{ color:var(--bronze); font-style:italic; }
  .shop-head p{ max-width:320px; color:var(--paper-dim); font-size:14px; line-height:1.7; font-weight:300; }

  .shop-grid{ display:grid; grid-template-columns:repeat(3, 1fr); gap:1px; background:var(--line); border:1px solid var(--line); }
  @media (max-width:980px){ .shop-grid{ grid-template-columns:repeat(2, 1fr); } }
  @media (max-width:620px){ .shop-grid{ grid-template-columns:1fr; } }

  .product-card{ background:var(--ink); padding:0; display:flex; flex-direction:column; position:relative; overflow:hidden; }
  .product-visual{ position:relative; height:280px; overflow:hidden; display:flex; align-items:center; justify-content:center; }
  .product-visual::after{ content:""; position:absolute; inset:0; background:linear-gradient(180deg, transparent 60%, rgba(5,5,5,0.85) 100%); z-index:10; }
  .pv-art{ position:absolute; inset:0; width:100%; height:100%; transition:transform .7s cubic-bezier(.16,1,.3,1); }
  .product-card:hover .pv-art{ transform:scale(1.06); }

  .vis-cinematic { background: linear-gradient(160deg, #111, #000); }
  .vis-cinematic .letterbox { position: absolute; top: 20%; bottom: 20%; left: 0; right: 0; border-top: 1px solid #222; border-bottom: 1px solid #222; z-index: 2; }
  .vis-corporate { background: #EAEAEA; display:flex; align-items:center; justify-content:center; }
  .vis-corporate .corp-text { font-family: 'Fraunces', serif; font-size: 5rem; font-style: italic; color: #111; z-index: 2; }
  .vis-neo { background: #F5F5F7; display:flex; align-items:center; justify-content:center; }
  .vis-neo .neo-box { width: 55%; height: 65%; background: #FFF; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); z-index: 2; }
  .vis-dark { background: #080808; display:flex; align-items:center; justify-content:center; }
  .vis-dark .gold-line { width: 60px; height: 2px; background: var(--bronze); z-index: 2; }
  .vis-glass { background: radial-gradient(circle at 20% 20%, #1A1A1A, transparent), radial-gradient(circle at 80% 80%, rgba(163, 177, 138, 0.2), transparent); display:flex; align-items:center; justify-content:center; }
  .vis-glass .glass-panel { width: 55%; height: 55%; background: rgba(255,255,255,0.02); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.05); border-radius: 12px; z-index: 2; }

  .product-tag{ position:absolute; top:14px; left:14px; z-index:11; font-family:'JetBrains Mono', monospace; font-size:10px; letter-spacing:0.08em; text-transform:uppercase; color:var(--paper); background:rgba(5,5,5,0.55); border:1px solid rgba(255,255,255,0.1); padding:5px 10px; border-radius:100px; backdrop-filter:blur(4px); }
  .tag-dark { background:rgba(255,255,255,0.8); color:var(--ink); border:none; }

  .product-info{ padding:22px 22px 26px; display:flex; flex-direction:column; gap:10px; flex:1; }
  .product-info .p-name{ font-family:'Fraunces', serif; font-size:21px; font-weight:400; }
  .product-info .p-desc{ font-size:13px; color:var(--paper-dim); line-height:1.6; font-weight:300; flex:1; }
  .product-info .p-row{ display:flex; justify-content:space-between; align-items:center; margin-top:6px; padding-top:14px; border-top:1px solid var(--line); }
  .p-price{ font-family:'JetBrains Mono', monospace; font-size:13px; color:var(--paper-dim); }
  .p-cta{ font-family:'JetBrains Mono', monospace; font-size:11px; letter-spacing:0.08em; text-transform:uppercase; display:flex; align-items:center; gap:6px; color:var(--paper); transition:color .3s, gap .3s; cursor: pointer; }
  .product-card:hover .p-cta{ color:var(--bronze); gap:10px; }

  /* ---------- STUDIO PROGRESS & PROCESS ---------- */
  .progress-section{ padding:14vh 6vw; border-bottom:1px solid var(--line); }
  .progress-head{ display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:6vh; gap:20px; flex-wrap:wrap; }
  .progress-head h2{ font-family:'Fraunces', serif; font-weight:300; font-size:clamp(30px,4.4vw,48px); letter-spacing:-0.01em; }
  .progress-head h2 em{ font-style:italic; color:var(--bronze); }
  .progress-list{ display:flex; flex-direction:column; gap:28px; }
  .progress-item{ display:grid; grid-template-columns: 200px 1fr 80px; gap:24px; align-items:center; }
  @media (max-width:780px){ .progress-item{ grid-template-columns:1fr; gap:10px; } }
  .progress-item .pi-name{ font-family:'Fraunces', serif; font-size:18px; font-weight:400; }
  .progress-item .pi-name .pi-sub{ display:block; font-family:'JetBrains Mono', monospace; font-size:10px; color:var(--paper-faint); margin-top:6px; letter-spacing:0.06em; line-height:1.6; }
  .pi-bar-track{ height:6px; border-radius:100px; background:var(--line); overflow:hidden; position:relative; }
  .pi-bar-fill{ position:absolute; inset:0; width:0%; background:linear-gradient(90deg, var(--bronze), #EAEAEA); border-radius:100px; }
  .pi-pct{ font-family:'JetBrains Mono', monospace; font-size:13px; color:var(--paper-dim); text-align:right; }

  .process{ padding:16vh 6vw; border-bottom:1px solid var(--line); }
  .process-head{ margin-bottom:8vh; }
  .process-head h2{ font-family:'Fraunces', serif; font-weight:300; font-size:clamp(34px, 5vw, 58px); letter-spacing:-0.01em; }
  .process-head h2 em{ color:var(--bronze); font-style:italic; }
  .process-row{ display:grid; grid-template-columns: 100px 1fr 1fr; gap:30px; padding:32px 0; border-top:1px solid var(--line); align-items:baseline; }
  @media (max-width: 780px){ .process-row{ grid-template-columns:60px 1fr; } .process-row .pr-detail{ grid-column:1 / -1; } }
  .process-row:last-child{ border-bottom:1px solid var(--line); }
  .pr-num{ font-family:'JetBrains Mono', monospace; color:var(--bronze); font-size:13px; }
  .pr-title{ font-family:'Fraunces', serif; font-size:clamp(20px, 2.6vw, 30px); font-weight:400; }
  .pr-detail{ color:var(--paper-dim); font-size:14px; line-height:1.7; font-weight:300; max-width:420px; }

  /* ---------- MARQUEE ---------- */
  .marquee-wrap{ padding:8vh 0; border-bottom:1px solid var(--line); overflow:hidden; white-space:nowrap; }
  .marquee-track{ display:inline-flex; font-family:'Fraunces', serif; font-style:italic; font-weight:300; font-size:clamp(40px, 7vw, 90px); color:transparent; -webkit-text-stroke: 1px var(--line); }
  .marquee-track span{ padding:0 40px; }
  .marquee-track span.fill{ color:var(--paper); -webkit-text-stroke: 1px var(--paper); }

  /* ---------- CLOSING / CONTACT ---------- */
  .closing{ min-height:100vh; display:flex; flex-direction:column; justify-content:center; padding:10vh 6vw; position:relative; }
  .closing-eyebrow{ margin-bottom:24px; }
  .closing h2{ font-family:'Fraunces', serif; font-weight:300; font-size:clamp(48px, 10vw, 130px); line-height:0.98; letter-spacing:-0.01em; }
  .closing h2 em{ font-style:italic; color:var(--bronze); font-weight:300; }
  .closing-row{ margin-top:8vh; display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:30px; border-top:1px solid var(--line); padding-top:30px; }
  .closing-email{ font-family:'JetBrains Mono', monospace; font-size:clamp(14px,2vw,18px); letter-spacing:0.02em; }
  .closing-email:hover{ color:var(--bronze); }
  .closing-meta{ display:flex; gap:40px; font-family:'JetBrains Mono', monospace; font-size:11px; letter-spacing:0.08em; text-transform:uppercase; color:var(--paper-dim); }
  .closing-meta a:hover{ color:var(--bronze); }

  footer{ padding:24px 6vw 36px; display:flex; justify-content:space-between; font-family:'JetBrains Mono', monospace; font-size:10px; letter-spacing:0.08em; color:var(--paper-faint); }
  .progress{ position:fixed; top:0; left:0; height:2px; background:var(--bronze); width:0%; z-index:200; }

  @media (prefers-reduced-motion: reduce){ *{ animation:none !important; transition:none !important; } }
</style>
</head>
<body>

<div class="grain"></div>
<div class="progress" id="progress"></div>

<div class="nav-stage">
<nav id="navbar">
  <div class="nav-mark">MYUNGDAE.</div>
  <div class="nav-links">
    <a href="#themes">Mesin Tema</a>
    <a href="#features">Fitur</a>
    <a href="#process">Sistem</a>
    <?php if(isset($_SESSION['user_id'])): ?>
        <a href="/admin/dashboard.php" class="btn-nav-primary">Ruang Kerja Anda</a>
    <?php else: ?>
        <a href="/admin/login.php">Masuk</a>
        <a href="/admin/register.php" class="btn-nav-primary">Buat Portofolio</a>
    <?php endif; ?>
  </div>
</nav>
</div>

<section class="hero">
  <div class="hero-glow"></div>
  
  <div class="hero-content">
      <div class="hero-eyebrow gsap-hero">MYUNGDAE.MY.ID — CREATIVE CMS</div>
    
      <h1 class="hero-title">
        <div class="line"><span class="gsap-hero-title">Arsitektur visual</span></div>
        <div class="line"><span class="gsap-hero-title"><em>untuk</em> karya terbaik Anda.</span></div>
      </h1>
    
      <p class="hero-sub gsap-hero-desc">Platform CMS eksklusif yang mengeliminasi kerumitan teknis. Kami merancang arsitekturnya, Anda hanya perlu mengisi jiwanya. Hadir dengan lima mode estetika kelas dunia.</p>
    
      <div class="hero-actions gsap-hero-desc">
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="/admin/dashboard.php" class="btn-hero primary">Kelola Portofolio Saya</a>
        <?php else: ?>
            <a href="/admin/register.php" class="btn-hero primary">Inisiasi Ruang Gratis</a>
            <a href="#themes" class="btn-hero secondary">Lihat Contoh Desain</a>
        <?php endif; ?>
      </div>
  </div>
</section>

<section class="intro">
  <div class="intro-grid">
    <div class="eyebrow">01 / PHILOSOPHY</div>
    <p id="introText">
      Setiap mahakarya butuh <em>ruang</em> yang tepat — gelap memunculkan kontras, sementara kanvas putih memberi ketenangan. MYUNGDAE menyediakan arsitektur yang Anda butuhkan tanpa perlu menulis satu baris kode pun.
    </p>
  </div>
</section>

<div id="features">
  <section class="photo-stage">
    <div class="photo-pin">
      <div class="photo-camera" id="photoCamera">
        <div class="photo-frame"><div class="pf-art pf-1"></div></div>
        <div class="photo-frame"><div class="pf-art pf-2"></div></div>
        <div class="photo-frame"><div class="pf-art pf-3"></div></div>
        <div class="photo-frame"><div class="pf-art pf-4"></div></div>
        <div class="photo-frame"><div class="pf-art pf-5"></div></div>
        <div class="photo-frame"><div class="pf-art pf-6"></div></div>
      </div>

      <div class="photo-overlay">
        <div class="d-index">01 — FITUR UTAMA</div>
        <h3 class="d-name">Drag &<br><em>Drop</em></h3>
      </div>

      <div class="photo-meta">
        <p>Atur tata letak galeri Anda sesuka hati secara visual. Apa yang Anda geser di Dasbor Kreator, itulah yang dilihat oleh dunia secara seketika.</p>
        <div class="d-tags"><span>Interactive</span><span>Real-time</span><span>No-Code</span></div>
      </div>
    </div>
  </section>

  <section class="discipline" style="position:relative;">
    <div class="discipline-texture tex-video"></div>
    <div class="discipline-content">
      <div class="d-index">02 — TAILORED FOR CREATORS</div>
      <h3 class="d-name">
        <div class="word"><span>Clean</span></div>
        <div class="word"><span>URL</span></div>
      </h3>
      <div class="d-desc">
        <p>Dapatkan identitas digital Anda sendiri dengan format tautan yang rapi dan mudah dibagikan di profil media sosial manapun.</p>
        <div class="d-tags"><span>SEO Ready</span><span>Open Graph</span><span>Branding</span></div>
      </div>
    </div>
  </section>
</div>

<section class="shop" id="themes">
  <div class="shop-head">
    <div>
      <div class="eyebrow">THEME ENGINES</div>
      <h2>Satu klik, <em>lima estetika</em>.</h2>
    </div>
    <p>Setiap tema dibangun dengan struktur CSS tingkat lanjut dan tipografi terkurasi. Beralih antar estetika kapan saja tanpa menghilangan karya yang sudah diunggah.</p>
  </div>

  <div class="shop-grid">

    <article class="product-card">
      <div class="product-visual">
        <div class="pv-art vis-cinematic"><div class="letterbox"></div></div>
        <span class="product-tag">Tema 01 · Fullscreen</span>
      </div>
      <div class="product-info">
        <div class="p-name">Cinematic Display</div>
        <p class="p-desc">Menjadikan gambar Anda penguasa layar. Tata letak layar penuh imersif dengan filter dramatis bawaan.</p>
        <div class="p-row">
          <div class="p-price">Siap Pakai</div>
          <a class="p-cta" onclick="alert('Silakan buat akun untuk melihat Live Demo tema ini.')">Live Demo →</a>
        </div>
      </div>
    </article>

    <article class="product-card">
      <div class="product-visual">
        <div class="pv-art vis-corporate"><span class="corp-text">Ag</span></div>
        <span class="product-tag tag-dark">Tema 02 · Clean Serif</span>
      </div>
      <div class="product-info">
        <div class="p-name">Corporate Luxury</div>
        <p class="p-desc">Bersih, tegas, dan terang. Menggunakan tipografi klasik untuk memancarkan profesionalisme tingkat tinggi.</p>
        <div class="p-row">
          <div class="p-price">Siap Pakai</div>
          <a class="p-cta" onclick="alert('Silakan buat akun untuk melihat Live Demo tema ini.')">Live Demo →</a>
        </div>
      </div>
    </article>

    <article class="product-card">
      <div class="product-visual">
        <div class="pv-art vis-neo"><div class="neo-box"></div></div>
        <span class="product-tag tag-dark">Tema 03 · Apple Style</span>
      </div>
      <div class="product-info">
        <div class="p-name">Neo-Futuristic</div>
        <p class="p-desc">Mengadopsi antarmuka presisi simetris, sudut membulat, dan ruang putih yang sangat melegakan.</p>
        <div class="p-row">
          <div class="p-price">Siap Pakai</div>
          <a class="p-cta" onclick="alert('Silakan buat akun untuk melihat Live Demo tema ini.')">Live Demo →</a>
        </div>
      </div>
    </article>

    <article class="product-card">
      <div class="product-visual">
        <div class="pv-art vis-dark"><div class="gold-line"></div></div>
        <span class="product-tag">Tema 04 · High Contrast</span>
      </div>
      <div class="product-info">
        <div class="p-name">Dark Luxury</div>
        <p class="p-desc">Mode gelap pekat misterius. Dirancang untuk membuat kontras warna karya Anda memancar tajam.</p>
        <div class="p-row">
          <div class="p-price">Siap Pakai</div>
          <a class="p-cta" onclick="alert('Silakan buat akun untuk melihat Live Demo tema ini.')">Live Demo →</a>
        </div>
      </div>
    </article>

    <article class="product-card">
      <div class="product-visual">
        <div class="pv-art vis-glass"><div class="glass-panel"></div></div>
        <span class="product-tag">Tema 05 · Frosted UI</span>
      </div>
      <div class="product-info">
        <div class="p-name">Glassmorphism</div>
        <p class="p-desc">Efek kaca transparan mutakhir yang menangkap dan membiaskan warna. Visual paling ekspresif menembus 2D.</p>
        <div class="p-row">
          <div class="p-price">Siap Pakai</div>
          <a class="p-cta" onclick="alert('Silakan buat akun untuk melihat Live Demo tema ini.')">Live Demo →</a>
        </div>
      </div>
    </article>

  </div>
</section>

<section class="progress-section" id="progress">
  <div class="progress-head">
    <div>
      <div class="eyebrow">BUILT FOR PERFORMANCE</div>
      <h2>Keunggulan sistem, <em>terukur</em>.</h2>
    </div>
    <div class="sync-tag">Synced from server log</div>
  </div>

  <div class="progress-list" id="progressList">
    <div class="progress-item" data-pct="98">
      <div class="pi-name">Server Response Time<span class="pi-sub">OPTIMIZATION · LIGHTWEIGHT QUERIES</span></div>
      <div class="pi-bar-track"><div class="pi-bar-fill"></div></div>
      <div class="pi-pct">98%</div>
    </div>
    <div class="progress-item" data-pct="100">
      <div class="pi-name">Mobile Responsiveness<span class="pi-sub">CSS GRID & FLEXBOX · ALL 5 THEMES</span></div>
      <div class="pi-bar-track"><div class="pi-bar-fill"></div></div>
      <div class="pi-pct">100%</div>
    </div>
    <div class="progress-item" data-pct="100">
      <div class="pi-name">SEO Open Graph Ready<span class="pi-sub">META TAGS · SOCIAL MEDIA PREVIEWS</span></div>
      <div class="pi-bar-track"><div class="pi-bar-fill"></div></div>
      <div class="pi-pct">100%</div>
    </div>
  </div>
</section>

<section class="process" id="process">
  <div class="process-head">
    <div class="eyebrow">HOW A PORTFOLIO GETS BUILT</div>
    <h2>Empat tahap, <em>satu</em> klik publikasi.</h2>
  </div>

  <div class="process-row">
    <div class="pr-num">01</div>
    <div class="pr-title">Inisiasi Akun</div>
    <div class="pr-detail">Klaim username unik Anda untuk mengamankan tautan permanen ruang pameran visual Anda.</div>
  </div>
  <div class="process-row">
    <div class="pr-num">02</div>
    <div class="pr-title">Unggah Karya</div>
    <div class="pr-detail">Tambahkan gambar resolusi tinggi. Sistem Drag & Drop mengatur urutan visual Anda dengan mudah.</div>
  </div>
  <div class="process-row">
    <div class="pr-num">03</div>
    <div class="pr-title">Pilih Estetika</div>
    <div class="pr-detail">Ubah seluruh arsitektur web dalam sekejap dengan memilih salah satu dari 5 Mesin Tema premium di Dasbor.</div>
  </div>
  <div class="process-row">
    <div class="pr-num">04</div>
    <div class="pr-title">Publikasi Live</div>
    <div class="pr-detail">Tidak ada tombol "Deploy". Sistem merender perubahan secara seketika. Salin tautan dan langsung bagikan.</div>
  </div>
</section>

<div class="marquee-wrap">
  <div class="marquee-track" id="marquee">
    <span>CINEMATIC</span><span class="fill">CORPORATE</span><span>APPLE STYLE</span><span class="fill">DARK LUXURY</span><span>GLASSMORPHISM</span>
    <span>CINEMATIC</span><span class="fill">CORPORATE</span><span>APPLE STYLE</span><span class="fill">DARK LUXURY</span><span>GLASSMORPHISM</span>
  </div>
</div>

<section class="closing" id="contact">
  <div class="closing-eyebrow eyebrow">LET'S BUILD YOURS</div>
  <h2>Punya karya yang<br>belum punya <em>rumah</em>?</h2>

  <div class="closing-row">
    <a href="/admin/register.php" class="closing-email" style="text-decoration:underline; color: var(--paper);">Mulai Buat Portofolio Anda →</a>
    <div class="closing-meta">
      <a href="/admin/login.php">Masuk Dasbor</a>
      <a href="#">Terms & Privacy</a>
    </div>
  </div>
</section>

<footer>
  <span>© <?= date('Y') ?> MYUNGDAE CMS. HAK CIPTA DILINDUNGI.</span>
  <span>DIRANCANG KHUSUS UNTUK KREATOR VISUAL.</span>
</footer>

<script>
gsap.registerPlugin(ScrollTrigger);

/* progress bar header */
ScrollTrigger.create({
  start:0, end: () => document.body.scrollHeight - innerHeight, scrub:true,
  onUpdate: self => gsap.set("#progress", { width: (self.progress*100)+"%" })
});

/* ---------- HERO LOAD SEQUENCE (CLAUDE AESTHETIC) ---------- */
window.addEventListener("DOMContentLoaded", () => {
  const tl = gsap.timeline({ delay: 0.1 });
  
  // 1. Munculkan Label "MYUNGDAE.MY.ID"
  tl.to(".hero-eyebrow", { opacity: 1, y: 0, duration: 0.8, ease: "power2.out" })
  
  // 2. Munculkan Judul Besar secara berjenjang dari bawah
  .to(".gsap-hero-title", { y: "0%", duration: 1.2, ease: "power4.out", stagger: 0.15 }, "-=0.4")
  
  // 3. Munculkan Subteks & Tombol
  .to(".gsap-hero-desc", { opacity: 1, y: -10, duration: 1, ease: "power3.out", stagger: 0.1 }, "-=0.6");
});

/* Hero Parallax */
gsap.to(".hero-content", {
  y: -100, opacity: 0,
  scrollTrigger:{ trigger:".hero", start:"top top", end:"bottom top", scrub:true }
});

/* ---------- NAVBAR GLASSMORPHISM SCROLL ---------- */
window.addEventListener("scroll", () => {
    const nav = document.getElementById('navbar');
    if (window.scrollY > 50) {
        nav.classList.add('scrolled');
    } else {
        nav.classList.remove('scrolled');
    }
});

/* intro word reveal */
(function(){
  const el = document.getElementById("introText");
  const text = el.textContent.trim();
  el.innerHTML = text.split(" ").map(w => `<span class="reveal-word">${w}</span>`).join(" ");
})();
gsap.utils.toArray(".intro p .reveal-word").forEach(word => {
  gsap.to(word, { opacity:1, scrollTrigger:{ trigger: word, start:"top 85%", end:"top 55%", scrub:true } });
});

/* photo camera-scroll (Drag & Drop features) */
(function(){
  const stage = document.querySelector(".photo-stage");
  const camera = document.getElementById("photoCamera");
  if(!stage || !camera) return;

  gsap.timeline({
    scrollTrigger:{ trigger: stage, start:"top top", end:"bottom top", scrub:true }
  })
  .to(camera, { xPercent: -10, yPercent: -6, scale:1.18, ease:"none" }, 0)
  .to(camera, { xPercent: 6, yPercent: -14, scale:1.05, ease:"none" }, 0.5);

  gsap.fromTo(".photo-overlay .d-name", { opacity:0.2 }, { opacity:1, ease:"none", scrollTrigger:{ trigger: stage, start:"top top", end:"30% top", scrub:true } });
  gsap.to(".photo-overlay .d-name", { opacity:0.15, ease:"none", scrollTrigger:{ trigger: stage, start:"70% top", end:"bottom top", scrub:true } });
})();

/* studio progress bars */
gsap.utils.toArray(".progress-item").forEach(item => {
  const pct = item.getAttribute("data-pct") || 0;
  const fill = item.querySelector(".pi-bar-fill");
  gsap.from(item, { opacity:0, y:20, duration:0.7, ease:"power2.out", scrollTrigger:{ trigger: item, start:"top 90%" } });
  gsap.to(fill, { width: pct + "%", duration:1.2, ease:"power3.out", scrollTrigger:{ trigger: item, start:"top 88%" } });
});
gsap.from(".progress-head", { opacity:0, y:20, duration:0.8, ease:"power2.out", scrollTrigger:{ trigger:".progress-head", start:"top 88%" } });

/* discipline name reveal */
gsap.utils.toArray(".discipline").forEach((sec) => {
  const words = sec.querySelectorAll(".d-name .word span");
  gsap.to(words, { y:"0%", duration:1, ease:"power4.out", stagger:0.08, scrollTrigger:{ trigger: sec, start:"top 75%" } });
  gsap.from(sec.querySelectorAll(".d-index, .d-desc"), { opacity:0, y:24, duration:0.9, ease:"power3.out", stagger:0.1, scrollTrigger:{ trigger: sec, start:"top 70%" } });
  gsap.to(sec.querySelector(".discipline-texture"), { yPercent: 18, ease:"none", scrollTrigger:{ trigger: sec, start:"top bottom", end:"bottom top", scrub:true } });
});

/* shop product cards reveal */
gsap.from(".shop-head", { opacity:0, y:24, duration:0.9, ease:"power3.out", scrollTrigger:{ trigger:".shop-head", start:"top 85%" } });
gsap.utils.toArray(".product-card").forEach((card, i) => {
  gsap.from(card, { opacity:0, y:40, duration:0.8, ease:"power3.out", delay: (i % 3) * 0.08, scrollTrigger:{ trigger: card, start:"top 90%" } });
});

/* process rows */
gsap.utils.toArray(".process-row").forEach(row => {
  gsap.from(row, { opacity:0, y:30, duration:0.8, ease:"power3.out", scrollTrigger:{ trigger: row, start:"top 88%" } });
});
gsap.from(".process-head h2", { opacity:0, y:24, duration:0.9, ease:"power3.out", scrollTrigger:{ trigger:".process-head", start:"top 85%" } });

/* marquee infinite scroll */
let marqueeTween = gsap.to("#marquee", { xPercent: -50, repeat:-1, duration:14, ease:"none" });
ScrollTrigger.create({
  onUpdate(self){
    const vel = self.getVelocity ? self.getVelocity() : 0;
    const speed = gsap.utils.clamp(0.4, 3, 1 + Math.abs(vel)/3000);
    marqueeTween.timeScale(speed);
  }
});

/* closing reveal */
gsap.from(".closing h2", { opacity:0, y:50, duration:1, ease:"power4.out", scrollTrigger:{ trigger:".closing", start:"top 70%" } });
gsap.from(".closing-row", { opacity:0, y:30, duration:0.9, ease:"power3.out", scrollTrigger:{ trigger:".closing-row", start:"top 90%" } });

/* nav link smooth scroll */
document.querySelectorAll('a[href^="#"]').forEach(a=>{
  a.addEventListener("click", e=>{
    e.preventDefault();
    const target = document.querySelector(a.getAttribute("href"));
    if(target){ gsap.to(window, { scrollTo:{ y: target, offsetY:0 }, duration:1.2, ease:"power3.inOut" }); }
  });
});

gsap.registerPlugin(ScrollToPlugin);
</script>
</body>
</html>