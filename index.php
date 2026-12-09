<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>COC Management System – Kombolcha TVET</title>

  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --indigo:  #667eea;
      --purple:  #764ba2;
      --accent:  #a78bfa;
      --dark1:   #1a1a2e;
      --dark2:   #16213e;
      --dark3:   #0f3460;
      --glass:   rgba(255,255,255,0.07);
      --border:  rgba(255,255,255,0.13);
      --text:    rgba(255,255,255,0.75);
    }

    html { scroll-behavior: smooth; }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, var(--dark1) 0%, var(--dark2) 40%, var(--dark3) 100%);
      min-height: 100vh;
      color: #fff;
      overflow-x: hidden;
    }

    /* ═══════════════════════════════════════
       PARTICLES
    ═══════════════════════════════════════ */
    .bg-particles {
      position: fixed; inset: 0;
      pointer-events: none; overflow: hidden; z-index: 0;
    }
    .bg-particles span {
      position: absolute; display: block;
      border-radius: 50%;
      background: rgba(99,179,237,0.12);
      animation: float-up linear infinite;
    }
    .bg-particles span:nth-child(1)  { left:4%;  width:16px; height:16px; animation-duration:14s; animation-delay:0s; }
    .bg-particles span:nth-child(2)  { left:14%; width:24px; height:24px; animation-duration:18s; animation-delay:2s; }
    .bg-particles span:nth-child(3)  { left:24%; width:10px; height:10px; animation-duration:11s; animation-delay:4s; }
    .bg-particles span:nth-child(4)  { left:38%; width:20px; height:20px; animation-duration:15s; animation-delay:1s; }
    .bg-particles span:nth-child(5)  { left:52%; width:12px; height:12px; animation-duration:12s; animation-delay:3s; }
    .bg-particles span:nth-child(6)  { left:66%; width:28px; height:28px; animation-duration:17s; animation-delay:5s; }
    .bg-particles span:nth-child(7)  { left:76%; width:14px; height:14px; animation-duration:13s; animation-delay:0.5s; }
    .bg-particles span:nth-child(8)  { left:86%; width:22px; height:22px; animation-duration:19s; animation-delay:2.5s; }
    .bg-particles span:nth-child(9)  { left:32%; width:9px;  height:9px;  animation-duration:10s; animation-delay:6s; }
    .bg-particles span:nth-child(10) { left:58%; width:32px; height:32px; animation-duration:21s; animation-delay:1.5s; }
    .bg-particles span:nth-child(11) { left:9%;  width:18px; height:18px; animation-duration:16s; animation-delay:3.5s; }
    .bg-particles span:nth-child(12) { left:72%; width:11px; height:11px; animation-duration:9s;  animation-delay:7s; }

    @keyframes float-up {
      0%   { bottom:-60px; transform:translateX(0) rotate(0deg);    opacity:0; }
      10%  { opacity:1; }
      90%  { opacity:1; }
      100% { bottom:110%;  transform:translateX(80px) rotate(720deg); opacity:0; }
    }

    /* ═══════════════════════════════════════
       NAVBAR
    ═══════════════════════════════════════ */
    .navbar {
      position: fixed; top: 0; left: 0; right: 0; z-index: 100;
      padding: 18px 48px;
      display: flex; align-items: center; justify-content: space-between;
      background: rgba(15,20,50,0.6);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border-bottom: 1px solid var(--border);
      transition: padding .3s, background .3s;
    }
    .navbar.scrolled { padding: 12px 48px; background: rgba(15,20,50,0.9); }

    .nav-brand {
      display: flex; align-items: center; gap: 10px;
      text-decoration: none;
    }
    .nav-brand .logo-box {
      width: 38px; height: 38px;
      background: linear-gradient(135deg, var(--indigo), var(--purple));
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
    }
    .nav-brand .logo-box i { color:#fff; font-size:.95rem; }
    .nav-brand span { color:#fff; font-weight:700; font-size:1.1rem; letter-spacing:.5px; }

    .nav-links { display:flex; align-items:center; gap:8px; }
    .nav-links a {
      color: var(--text);
      text-decoration: none;
      font-size: .88rem;
      font-weight: 500;
      padding: 8px 16px;
      border-radius: 8px;
      transition: all .2s;
    }
    .nav-links a:hover, .nav-links a.active { color:#fff; background: rgba(255,255,255,.1); }
    .nav-links .btn-nav {
      background: linear-gradient(135deg, var(--indigo), var(--purple));
      color: #fff !important;
      box-shadow: 0 4px 14px rgba(102,126,234,.4);
    }
    .nav-links .btn-nav:hover { transform:translateY(-1px); box-shadow:0 6px 18px rgba(102,126,234,.55); }

    /* Hamburger */
    .nav-toggle { display:none; background:none; border:none; color:#fff; font-size:1.3rem; cursor:pointer; }
    @media(max-width:640px) {
      .navbar { padding:14px 20px; }
      .nav-links { display:none; flex-direction:column; position:absolute; top:100%; left:0; right:0;
        background:rgba(15,20,50,.97); padding:16px; gap:4px; border-bottom:1px solid var(--border); }
      .nav-links.open { display:flex; }
      .nav-toggle { display:block; }
    }

    /* ═══════════════════════════════════════
       HERO
    ═══════════════════════════════════════ */
    .hero {
      position: relative; z-index: 1;
      min-height: 100vh;
      display: flex; align-items: center; justify-content: center;
      text-align: center;
      padding: 120px 24px 80px;
    }
    .hero-content { max-width: 760px; }

    .hero-badge {
      display: inline-flex; align-items: center; gap: 8px;
      background: rgba(102,126,234,.15);
      border: 1px solid rgba(102,126,234,.35);
      border-radius: 30px;
      padding: 6px 18px;
      font-size: .78rem;
      color: var(--accent);
      font-weight: 500;
      margin-bottom: 28px;
      animation: fade-down .8s ease both;
    }
    .hero-badge span { width:6px; height:6px; border-radius:50%; background:var(--accent);
      animation: blink 1.5s ease-in-out infinite; }
    @keyframes blink { 0%,100%{opacity:1} 50%{opacity:.2} }

    .hero h1 {
      font-size: clamp(2.2rem, 5vw, 3.8rem);
      font-weight: 800;
      line-height: 1.15;
      margin-bottom: 20px;
      animation: fade-up .9s ease both .15s;
    }
    .hero h1 .grad {
      background: linear-gradient(135deg, var(--indigo), var(--accent));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .hero p {
      color: var(--text);
      font-size: 1.08rem;
      line-height: 1.8;
      max-width: 560px;
      margin: 0 auto 36px;
      animation: fade-up .9s ease both .3s;
    }

    .hero-btns {
      display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;
      animation: fade-up .9s ease both .45s;
    }
    .btn-primary-hero {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 15px 36px;
      background: linear-gradient(135deg, var(--indigo), var(--purple));
      border: none; border-radius: 12px;
      color: #fff; font-family:'Poppins',sans-serif;
      font-size: .95rem; font-weight: 600;
      cursor: pointer; text-decoration: none;
      box-shadow: 0 8px 24px rgba(102,126,234,.45);
      transition: all .3s;
    }
    .btn-primary-hero:hover { transform:translateY(-3px); box-shadow:0 12px 32px rgba(102,126,234,.55); }

    .btn-ghost-hero {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 15px 36px;
      background: rgba(255,255,255,.08);
      border: 1.5px solid rgba(255,255,255,.2);
      border-radius: 12px;
      color: rgba(255,255,255,.85); font-family:'Poppins',sans-serif;
      font-size: .95rem; font-weight: 600;
      cursor: pointer; text-decoration: none;
      transition: all .3s;
    }
    .btn-ghost-hero:hover { background:rgba(255,255,255,.14); color:#fff; }

    /* scroll indicator */
    .scroll-hint {
      position: absolute; bottom: 32px; left: 50%;
      transform: translateX(-50%);
      display: flex; flex-direction: column; align-items: center; gap: 6px;
      color: rgba(255,255,255,.3); font-size: .72rem;
      animation: fade-down 1s ease both 1.2s;
    }
    .scroll-hint i { font-size: 1.1rem; animation: bounce 1.8s ease-in-out infinite; }
    @keyframes bounce { 0%,100%{transform:translateY(0)} 50%{transform:translateY(6px)} }

    /* hero floating cards */
    .hero-cards {
      display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;
      margin-top: 56px;
      animation: fade-up .9s ease both .6s;
    }
    .hero-card {
      background: var(--glass);
      backdrop-filter: blur(12px);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 20px 24px;
      display: flex; align-items: center; gap: 14px;
      min-width: 190px;
      transition: transform .3s;
    }
    .hero-card:hover { transform: translateY(-4px); }
    .hero-card .hc-icon {
      width: 44px; height: 44px; border-radius: 12px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.1rem; flex-shrink: 0;
    }
    .hc-purple { background: rgba(102,126,234,.2); color: var(--indigo); }
    .hc-pink   { background: rgba(167,139,250,.2); color: var(--accent); }
    .hc-green  { background: rgba(72,187,120,.2);  color: #68d391; }
    .hero-card .hc-text strong { display:block; font-size:.95rem; font-weight:600; }
    .hero-card .hc-text span   { font-size:.75rem; color:var(--text); }

    /* ═══════════════════════════════════════
       STATS STRIP
    ═══════════════════════════════════════ */
    .stats-strip {
      position: relative; z-index: 1;
      background: rgba(255,255,255,.04);
      border-top: 1px solid var(--border);
      border-bottom: 1px solid var(--border);
      padding: 40px 24px;
    }
    .stats-inner {
      max-width: 900px; margin: 0 auto;
      display: grid; grid-template-columns: repeat(4,1fr); gap: 24px;
      text-align: center;
    }
    @media(max-width:600px){ .stats-inner { grid-template-columns:repeat(2,1fr); } }
    .stat-item .num {
      font-size: 2.4rem; font-weight: 800;
      background: linear-gradient(135deg, var(--indigo), var(--accent));
      -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
    }
    .stat-item .lbl { font-size:.8rem; color:var(--text); margin-top:4px; }

    /* ═══════════════════════════════════════
       FEATURES
    ═══════════════════════════════════════ */
    .section {
      position: relative; z-index: 1;
      padding: 90px 24px;
    }
    .section-inner { max-width: 1100px; margin: 0 auto; }

    .section-label {
      display: inline-block;
      background: rgba(102,126,234,.15);
      border: 1px solid rgba(102,126,234,.3);
      border-radius: 20px;
      padding: 4px 14px;
      font-size: .75rem;
      color: var(--accent);
      font-weight: 500;
      margin-bottom: 14px;
    }
    .section-title {
      font-size: clamp(1.6rem, 3vw, 2.4rem);
      font-weight: 700;
      margin-bottom: 12px;
    }
    .section-sub { color:var(--text); font-size:.95rem; line-height:1.75; max-width:540px; }

    .features-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
      margin-top: 56px;
    }
    @media(max-width:860px){ .features-grid{ grid-template-columns:repeat(2,1fr); } }
    @media(max-width:540px){ .features-grid{ grid-template-columns:1fr; } }

    .feat-card {
      background: var(--glass);
      backdrop-filter: blur(14px);
      border: 1px solid var(--border);
      border-radius: 20px;
      padding: 32px 28px;
      transition: transform .3s, box-shadow .3s, border-color .3s;
      cursor: default;
    }
    .feat-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 20px 50px rgba(0,0,0,.35);
      border-color: rgba(102,126,234,.4);
    }
    .feat-icon {
      width: 54px; height: 54px;
      border-radius: 14px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.3rem;
      margin-bottom: 20px;
    }
    .fi-1 { background:rgba(102,126,234,.18); color:var(--indigo); }
    .fi-2 { background:rgba(167,139,250,.18); color:var(--accent); }
    .fi-3 { background:rgba(72,187,120,.18);  color:#68d391; }
    .fi-4 { background:rgba(246,173,85,.18);  color:#f6ad55; }
    .fi-5 { background:rgba(252,129,129,.18); color:#fc8181; }
    .fi-6 { background:rgba(99,179,237,.18);  color:#63b3ed; }

    .feat-card h3 { font-size:1.05rem; font-weight:600; margin-bottom:10px; }
    .feat-card p  { font-size:.85rem; color:var(--text); line-height:1.75; }

    /* ═══════════════════════════════════════
       HOW IT WORKS
    ═══════════════════════════════════════ */
    .steps-section {
      position: relative; z-index: 1;
      padding: 80px 24px;
      background: rgba(255,255,255,.025);
      border-top: 1px solid var(--border);
      border-bottom: 1px solid var(--border);
    }
    .steps-inner { max-width: 1000px; margin: 0 auto; }
    .steps-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 24px;
      margin-top: 56px;
      position: relative;
    }
    .steps-grid::before {
      content:'';
      position:absolute;
      top:36px; left:calc(12.5% + 18px); right:calc(12.5% + 18px);
      height:2px;
      background: linear-gradient(90deg, var(--indigo), var(--accent));
      opacity:.35;
    }
    @media(max-width:680px){ .steps-grid{ grid-template-columns:repeat(2,1fr); } .steps-grid::before{display:none;} }
    @media(max-width:380px){ .steps-grid{ grid-template-columns:1fr; } }

    .step-card { text-align:center; padding:0 10px; }
    .step-num {
      width: 72px; height: 72px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--indigo), var(--purple));
      display: flex; align-items: center; justify-content: center;
      font-size: 1.4rem; font-weight: 800;
      margin: 0 auto 20px;
      box-shadow: 0 8px 24px rgba(102,126,234,.4);
      position: relative; z-index: 1;
    }
    .step-card h3 { font-size:.95rem; font-weight:600; margin-bottom:8px; }
    .step-card p  { font-size:.8rem; color:var(--text); line-height:1.7; }

    /* ═══════════════════════════════════════
       CTA BANNER
    ═══════════════════════════════════════ */
    .cta-section {
      position: relative; z-index: 1;
      padding: 90px 24px;
    }
    .cta-box {
      max-width: 820px; margin: 0 auto;
      background: linear-gradient(135deg, rgba(102,126,234,.25), rgba(118,75,162,.25));
      border: 1px solid rgba(102,126,234,.3);
      border-radius: 28px;
      padding: 60px 48px;
      text-align: center;
      backdrop-filter: blur(16px);
      position: relative; overflow: hidden;
    }
    .cta-box::before {
      content:'';
      position:absolute; width:300px; height:300px; border-radius:50%;
      background:rgba(102,126,234,.12);
      top:-100px; right:-80px; pointer-events:none;
    }
    .cta-box::after {
      content:'';
      position:absolute; width:200px; height:200px; border-radius:50%;
      background:rgba(167,139,250,.1);
      bottom:-80px; left:-60px; pointer-events:none;
    }
    .cta-box h2 { font-size:clamp(1.5rem,3vw,2.2rem); font-weight:700; margin-bottom:14px; position:relative;z-index:1; }
    .cta-box p  { color:var(--text); font-size:.95rem; margin-bottom:32px; position:relative;z-index:1; }
    .cta-box .cta-btns { display:flex; gap:14px; justify-content:center; flex-wrap:wrap; position:relative;z-index:1; }

    /* ═══════════════════════════════════════
       FOOTER
    ═══════════════════════════════════════ */
    footer {
      position: relative; z-index: 1;
      background: rgba(0,0,0,.35);
      border-top: 1px solid var(--border);
      padding: 60px 24px 32px;
    }
    .footer-inner {
      max-width: 1100px; margin: 0 auto;
      display: grid; grid-template-columns: 2fr 1fr 1fr 1.5fr;
      gap: 40px; margin-bottom: 48px;
    }
    @media(max-width:800px){ .footer-inner{ grid-template-columns:1fr 1fr; } }
    @media(max-width:480px){ .footer-inner{ grid-template-columns:1fr; } }

    .footer-brand .logo-row {
      display:flex; align-items:center; gap:10px; margin-bottom:16px;
    }
    .footer-brand .logo-row .lb {
      width:36px; height:36px; border-radius:9px;
      background:linear-gradient(135deg,var(--indigo),var(--purple));
      display:flex; align-items:center; justify-content:center;
    }
    .footer-brand .logo-row .lb i { color:#fff; font-size:.85rem; }
    .footer-brand .logo-row span { font-weight:700; font-size:1rem; }
    .footer-brand p { font-size:.82rem; color:var(--text); line-height:1.75; }

    .footer-col h4 { font-size:.88rem; font-weight:600; margin-bottom:16px; color:rgba(255,255,255,.9); }
    .footer-col ul { list-style:none; }
    .footer-col ul li { margin-bottom:10px; }
    .footer-col ul li a {
      color:var(--text); text-decoration:none; font-size:.82rem;
      display:flex; align-items:center; gap:8px; transition:color .2s;
    }
    .footer-col ul li a:hover { color:var(--accent); }
    .footer-col ul li a i { font-size:.7rem; color:var(--indigo); }

    /* Comment form */
    .comment-form input,
    .comment-form textarea {
      width:100%;
      background:rgba(255,255,255,.07);
      border:1.5px solid rgba(255,255,255,.12);
      border-radius:10px;
      padding:10px 14px;
      color:#fff;
      font-family:'Poppins',sans-serif;
      font-size:.82rem;
      outline:none;
      margin-bottom:10px;
      transition:border-color .3s;
    }
    .comment-form input::placeholder,
    .comment-form textarea::placeholder { color:rgba(255,255,255,.35); }
    .comment-form input:focus,
    .comment-form textarea:focus { border-color:var(--indigo); }
    .comment-form textarea { resize:none; }
    .comment-form button {
      width:100%;
      padding:10px;
      background:linear-gradient(135deg,var(--indigo),var(--purple));
      border:none; border-radius:10px;
      color:#fff; font-family:'Poppins',sans-serif;
      font-size:.82rem; font-weight:600;
      cursor:pointer; transition:all .3s;
    }
    .comment-form button:hover { transform:translateY(-2px); box-shadow:0 6px 18px rgba(102,126,234,.4); }

    .footer-bottom {
      max-width:1100px; margin:0 auto;
      border-top:1px solid var(--border);
      padding-top:24px;
      display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;
    }
    .footer-bottom p { font-size:.78rem; color:rgba(255,255,255,.35); }
    .footer-bottom .dev { font-size:.78rem; color:rgba(255,255,255,.35); }

    /* ═══════════════════════════════════════
       ANIMATIONS
    ═══════════════════════════════════════ */
    @keyframes fade-up {
      from { opacity:0; transform:translateY(30px); }
      to   { opacity:1; transform:translateY(0); }
    }
    @keyframes fade-down {
      from { opacity:0; transform:translateY(-20px); }
      to   { opacity:1; transform:translateY(0); }
    }

    /* scroll-reveal */
    .reveal { opacity:0; transform:translateY(40px); transition:opacity .7s ease, transform .7s ease; }
    .reveal.visible { opacity:1; transform:translateY(0); }
    .reveal-delay-1 { transition-delay:.1s; }
    .reveal-delay-2 { transition-delay:.2s; }
    .reveal-delay-3 { transition-delay:.3s; }
    .reveal-delay-4 { transition-delay:.4s; }
    .reveal-delay-5 { transition-delay:.5s; }
    .reveal-delay-6 { transition-delay:.6s; }
  </style>
</head>

<body>

<!-- Particles -->
<div class="bg-particles">
  <span></span><span></span><span></span><span></span><span></span>
  <span></span><span></span><span></span><span></span><span></span>
  <span></span><span></span>
</div>

<!-- ═══════════════════════════════════════
     NAVBAR
═══════════════════════════════════════ -->
<nav class="navbar" id="navbar">
  <a href="index.php" class="nav-brand">
    <div class="logo-box"><i class="fas fa-graduation-cap"></i></div>
    <span>COC System</span>
  </a>
  <button class="nav-toggle" id="navToggle"><i class="fas fa-bars"></i></button>
  <div class="nav-links" id="navLinks">
    <a href="index.php" class="active">Home</a>
    <a href="#features">Features</a>
    <a href="#how-it-works">How It Works</a>
    <a href="signup.php">Register</a>
    <a href="login.php" class="btn-nav">Login</a>
  </div>
</nav>

<!-- ═══════════════════════════════════════
     HERO
═══════════════════════════════════════ -->
<section class="hero">
  <div class="hero-content">
    <div class="hero-badge">
      <span></span> Kombolcha TVET College &mdash; Official Platform
    </div>
    <h1>
      Competency Assessment<br>
      <span class="grad">Made Simple &amp; Smart</span>
    </h1>
    <p>
      The COC Management System streamlines every step of your occupational
      certification — from registration and payment to exam delivery and
      certificate issuance.
    </p>
    <div class="hero-btns">
      <a href="signup.php" class="btn-primary-hero">
        <i class="fas fa-user-plus"></i> Register Now
      </a>
      <a href="login.php" class="btn-ghost-hero">
        <i class="fas fa-sign-in-alt"></i> Sign In
      </a>
    </div>

    <!-- Mini info cards -->
    <div class="hero-cards">
      <div class="hero-card">
        <div class="hc-icon hc-purple"><i class="fas fa-users"></i></div>
        <div class="hc-text">
          <strong>Multi-Role</strong>
          <span>6 user roles</span>
        </div>
      </div>
      <div class="hero-card">
        <div class="hc-icon hc-pink"><i class="fas fa-clipboard-check"></i></div>
        <div class="hc-text">
          <strong>Online Exams</strong>
          <span>3 question types</span>
        </div>
      </div>
      <div class="hero-card">
        <div class="hc-icon hc-green"><i class="fas fa-certificate"></i></div>
        <div class="hc-text">
          <strong>Certificates</strong>
          <span>Instant PDF</span>
        </div>
      </div>
    </div>
  </div>

  <div class="scroll-hint">
    <span>Scroll down</span>
    <i class="fas fa-chevron-down"></i>
  </div>
</section>

<!-- ═══════════════════════════════════════
     STATS
═══════════════════════════════════════ -->
<div class="stats-strip">
  <div class="stats-inner">
    <div class="stat-item reveal">
      <div class="num" data-target="6">0</div>
      <div class="lbl">User Roles</div>
    </div>
    <div class="stat-item reveal reveal-delay-1">
      <div class="num" data-target="3">0</div>
      <div class="lbl">Question Types</div>
    </div>
    <div class="stat-item reveal reveal-delay-2">
      <div class="num" data-target="100">0</div>
      <div class="lbl">% Online Process</div>
    </div>
    <div class="stat-item reveal reveal-delay-3">
      <div class="num" data-target="1">0</div>
      <div class="lbl">College Campus</div>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════
     FEATURES
═══════════════════════════════════════ -->
<section class="section" id="features">
  <div class="section-inner">
    <div style="text-align:center; margin-bottom:0;">
      <span class="section-label reveal">Platform Features</span>
      <h2 class="section-title reveal reveal-delay-1">Everything You Need in One Place</h2>
      <p class="section-sub reveal reveal-delay-2" style="margin:0 auto;">
        From candidate onboarding to final certification, every workflow is
        handled end-to-end inside a single system.
      </p>
    </div>

    <div class="features-grid">
      <div class="feat-card reveal">
        <div class="feat-icon fi-1"><i class="fas fa-user-check"></i></div>
        <h3>Candidate Registration</h3>
        <p>Multi-step registration with receipt verification ensures only paid candidates can enroll.</p>
      </div>
      <div class="feat-card reveal reveal-delay-1">
        <div class="feat-icon fi-2"><i class="fas fa-money-bill-wave"></i></div>
        <h3>Payment Management</h3>
        <p>Cashiers issue and track receipt numbers. The system validates payment before allowing sign-up.</p>
      </div>
      <div class="feat-card reveal reveal-delay-2">
        <div class="feat-icon fi-3"><i class="fas fa-calendar-alt"></i></div>
        <h3>Exam Scheduling</h3>
        <p>Admins and managers schedule exams per sector and level. Candidates view their own timetable.</p>
      </div>
      <div class="feat-card reveal reveal-delay-3">
        <div class="feat-icon fi-4"><i class="fas fa-pencil-alt"></i></div>
        <h3>Online Examination</h3>
        <p>Candidates take timed exams with multiple choice, true/false, and fill-in-the-blank questions.</p>
      </div>
      <div class="feat-card reveal reveal-delay-4">
        <div class="feat-icon fi-5"><i class="fas fa-chart-bar"></i></div>
        <h3>Auto Grading &amp; Results</h3>
        <p>The system auto-calculates scores and displays competent / not-yet-competent results instantly.</p>
      </div>
      <div class="feat-card reveal reveal-delay-5">
        <div class="feat-icon fi-6"><i class="fas fa-certificate"></i></div>
        <h3>Certificate Printing</h3>
        <p>Competent candidates can download and print their official PDF certificate directly from the system.</p>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════
     HOW IT WORKS
═══════════════════════════════════════ -->
<section class="steps-section" id="how-it-works">
  <div class="steps-inner">
    <div style="text-align:center;">
      <span class="section-label reveal">Process</span>
      <h2 class="section-title reveal reveal-delay-1">How It Works</h2>
      <p class="section-sub reveal reveal-delay-2" style="margin:0 auto;">
        Four simple steps from registration to certification.
      </p>
    </div>

    <div class="steps-grid">
      <div class="step-card reveal">
        <div class="step-num">1</div>
        <h3>Pay at Cashier</h3>
        <p>Visit the college cashier, pay the exam fee, and receive your receipt number.</p>
      </div>
      <div class="step-card reveal reveal-delay-1">
        <div class="step-num">2</div>
        <h3>Register Online</h3>
        <p>Complete the online registration form using your receipt number to verify payment.</p>
      </div>
      <div class="step-card reveal reveal-delay-2">
        <div class="step-num">3</div>
        <h3>Take the Exam</h3>
        <p>Log in on your scheduled exam date and complete your online COC assessment.</p>
      </div>
      <div class="step-card reveal reveal-delay-3">
        <div class="step-num">4</div>
        <h3>Get Certified</h3>
        <p>Pass the exam and instantly download your competency certificate as a PDF.</p>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════
     CTA
═══════════════════════════════════════ -->
<section class="cta-section">
  <div class="cta-box reveal">
    <h2>Ready to Challenge Your Skills?</h2>
    <p>
      Join hundreds of candidates who have certified their competency through the
      Kombolcha TVET COC Management System.
    </p>
    <div class="cta-btns">
      <a href="signup.php" class="btn-primary-hero">
        <i class="fas fa-rocket"></i> Start Registration
      </a>
      <a href="login.php" class="btn-ghost-hero">
        <i class="fas fa-sign-in-alt"></i> Already Registered? Login
      </a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════
     FOOTER
═══════════════════════════════════════ -->
<footer>
  <div class="footer-inner">

    <!-- Brand -->
    <div class="footer-brand">
      <div class="logo-row">
        <div class="lb"><i class="fas fa-graduation-cap"></i></div>
        <span>COC System</span>
      </div>
      <p>
        The official Competency-Based Occupational Certificate management platform
        for Kombolcha TVET College. Streamlining assessment from registration to certification.
      </p>
    </div>

    <!-- Quick Links -->
    <div class="footer-col">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="index.php"><i class="fas fa-chevron-right"></i> Home</a></li>
        <li><a href="signup.php"><i class="fas fa-chevron-right"></i> Register</a></li>
        <li><a href="login.php"><i class="fas fa-chevron-right"></i> Login</a></li>
      </ul>
    </div>

    <!-- Services -->
    <div class="footer-col">
      <h4>Services</h4>
      <ul>
        <li><a href="#"><i class="fas fa-chevron-right"></i> Consulting</a></li>
        <li><a href="#"><i class="fas fa-chevron-right"></i> Examination</a></li>
        <li><a href="#"><i class="fas fa-chevron-right"></i> Certification</a></li>
        <li><a href="#"><i class="fas fa-chevron-right"></i> Scheduling</a></li>
      </ul>
    </div>

    <!-- Comment form -->
    <div class="footer-col">
      <h4>Leave a Comment</h4>
      <form class="comment-form" action="add_comment.php" method="post">
        <input type="text" name="name" placeholder="Your name…" required>
        <textarea name="comment" rows="3" placeholder="Write your comment…" required></textarea>
        <button type="submit" name="submit"><i class="fas fa-paper-plane"></i> Send</button>
      </form>
    </div>

  </div>

  <div class="footer-bottom">
    <p>&copy; <span id="yr"></span> COC Management System. All rights reserved.</p>
    <p class="dev">Developed by W/H &mdash; Kombolcha TVET College</p>
  </div>
</footer>

<script>
  // ── Year ──
  document.getElementById('yr').textContent = new Date().getFullYear();

  // ── Navbar shrink on scroll ──
  window.addEventListener('scroll', () => {
    document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 50);
  });

  // ── Mobile nav toggle ──
  document.getElementById('navToggle').addEventListener('click', () => {
    document.getElementById('navLinks').classList.toggle('open');
  });

  // ── Scroll-reveal ──
  const reveals = document.querySelectorAll('.reveal');
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); observer.unobserve(e.target); } });
  }, { threshold: 0.15 });
  reveals.forEach(el => observer.observe(el));

  // ── Counter animation ──
  const nums = document.querySelectorAll('.num[data-target]');
  const countObserver = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (!e.isIntersecting) return;
      const el     = e.target;
      const target = +el.getAttribute('data-target');
      let current  = 0;
      const step   = Math.ceil(target / 40);
      const timer  = setInterval(() => {
        current += step;
        if (current >= target) { el.textContent = target; clearInterval(timer); }
        else el.textContent = current;
      }, 35);
      countObserver.unobserve(el);
    });
  }, { threshold: 0.5 });
  nums.forEach(n => countObserver.observe(n));
</script>

</body>
</html>
