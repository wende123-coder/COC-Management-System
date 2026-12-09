<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>COC – Login</title>

  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      min-height: 100vh;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #1a1a2e 0%, #16213e 40%, #0f3460 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      overflow-x: hidden;
    }

    /* ── Animated background particles ── */
    .bg-particles {
      position: fixed;
      inset: 0;
      pointer-events: none;
      overflow: hidden;
      z-index: 0;
    }
    .bg-particles span {
      position: absolute;
      display: block;
      border-radius: 50%;
      background: rgba(99, 179, 237, 0.15);
      animation: float-up linear infinite;
    }
    .bg-particles span:nth-child(1)  { left:5%;  width:14px; height:14px; animation-duration:12s; animation-delay:0s; }
    .bg-particles span:nth-child(2)  { left:15%; width:22px; height:22px; animation-duration:17s; animation-delay:2s; }
    .bg-particles span:nth-child(3)  { left:25%; width:10px; height:10px; animation-duration:10s; animation-delay:4s; }
    .bg-particles span:nth-child(4)  { left:40%; width:18px; height:18px; animation-duration:14s; animation-delay:1s; }
    .bg-particles span:nth-child(5)  { left:55%; width:12px; height:12px; animation-duration:11s; animation-delay:3s; }
    .bg-particles span:nth-child(6)  { left:68%; width:24px; height:24px; animation-duration:16s; animation-delay:5s; }
    .bg-particles span:nth-child(7)  { left:78%; width:16px; height:16px; animation-duration:13s; animation-delay:0.5s; }
    .bg-particles span:nth-child(8)  { left:88%; width:20px; height:20px; animation-duration:18s; animation-delay:2.5s; }
    .bg-particles span:nth-child(9)  { left:33%; width:8px;  height:8px;  animation-duration:9s;  animation-delay:6s; }
    .bg-particles span:nth-child(10) { left:60%; width:30px; height:30px; animation-duration:20s; animation-delay:1.5s; }

    @keyframes float-up {
      0%   { bottom: -60px; transform: translateX(0) rotate(0deg);    opacity: 0; }
      10%  { opacity: 1; }
      90%  { opacity: 1; }
      100% { bottom: 110%;  transform: translateX(80px) rotate(720deg); opacity: 0; }
    }

    /* ── Wrapper ── */
    .login-wrapper {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 980px;
      padding: 20px;
      animation: slide-in 0.7s cubic-bezier(.22,.68,0,1.2) both;
    }
    @keyframes slide-in {
      from { opacity: 0; transform: translateY(60px) scale(.96); }
      to   { opacity: 1; transform: translateY(0)   scale(1); }
    }

    /* ── Glass card ── */
    .glass-card {
      background: rgba(255,255,255,0.07);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      border: 1px solid rgba(255,255,255,0.15);
      border-radius: 24px;
      box-shadow: 0 25px 60px rgba(0,0,0,0.5);
      display: grid;
      grid-template-columns: 1fr 1fr;
      overflow: hidden;
      min-height: 500px;
    }
    @media (max-width: 680px) {
      .glass-card { grid-template-columns: 1fr; }
      .card-left   { display: none; }
    }

    /* ── Left panel ── */
    .card-left {
      position: relative;
      background: linear-gradient(160deg, #667eea 0%, #764ba2 100%);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 48px 36px;
      overflow: hidden;
    }
    .card-left::before {
      content: '';
      position: absolute;
      width: 300px; height: 300px;
      border-radius: 50%;
      background: rgba(255,255,255,0.08);
      top: -80px; left: -80px;
    }
    .card-left::after {
      content: '';
      position: absolute;
      width: 200px; height: 200px;
      border-radius: 50%;
      background: rgba(255,255,255,0.06);
      bottom: -60px; right: -60px;
    }
    .card-left .brand-icon {
      width: 80px; height: 80px;
      background: rgba(255,255,255,0.18);
      border-radius: 24px;
      display: flex; align-items: center; justify-content: center;
      margin-bottom: 24px;
      border: 1px solid rgba(255,255,255,0.3);
      position: relative; z-index: 1;
      animation: pulse-icon 2.5s ease-in-out infinite;
    }
    @keyframes pulse-icon {
      0%,100% { box-shadow: 0 8px 24px rgba(0,0,0,.2); }
      50%      { box-shadow: 0 8px 36px rgba(0,0,0,.35); }
    }
    .card-left .brand-icon i { font-size: 36px; color: #fff; }
    .card-left h2 {
      color: #fff;
      font-size: 1.7rem;
      font-weight: 700;
      text-align: center;
      position: relative; z-index: 1;
      margin-bottom: 12px;
    }
    .card-left p {
      color: rgba(255,255,255,.75);
      font-size: .88rem;
      text-align: center;
      line-height: 1.7;
      position: relative; z-index: 1;
    }

    /* Floating exam tiles decoration */
    .tile-grid {
      display: grid;
      grid-template-columns: repeat(3, 44px);
      gap: 10px;
      margin-top: 36px;
      position: relative; z-index: 1;
    }
    .tile {
      width: 44px; height: 44px;
      background: rgba(255,255,255,0.15);
      border: 1px solid rgba(255,255,255,0.25);
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      color: #fff;
      font-weight: 700;
      font-size: 1rem;
      animation: tile-bob ease-in-out infinite;
    }
    .tile:nth-child(1) { animation-duration:3.1s; animation-delay:0s; }
    .tile:nth-child(2) { animation-duration:2.7s; animation-delay:.3s; }
    .tile:nth-child(3) { animation-duration:3.4s; animation-delay:.6s; }
    .tile:nth-child(4) { animation-duration:2.9s; animation-delay:.9s; }
    .tile:nth-child(5) {
      background: rgba(255,255,255,0.3);
      animation-duration:3.2s; animation-delay:1.2s;
    }
    .tile:nth-child(6) { animation-duration:2.8s; animation-delay:.4s; }
    .tile:nth-child(7) { animation-duration:3.5s; animation-delay:.7s; }
    .tile:nth-child(8) { animation-duration:3.0s; animation-delay:1.0s; }
    .tile:nth-child(9) { animation-duration:2.6s; animation-delay:.2s; }
    @keyframes tile-bob {
      0%,100% { transform: translateY(0); }
      50%      { transform: translateY(-6px); }
    }

    /* ── Right panel ── */
    .card-right {
      padding: 52px 48px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    @media (max-width: 480px) { .card-right { padding: 36px 24px; } }

    /* ── Header ── */
    .login-header { margin-bottom: 36px; }
    .login-header h1 {
      color: #fff;
      font-size: 1.9rem;
      font-weight: 700;
    }
    .login-header p {
      color: rgba(255,255,255,.5);
      font-size: .88rem;
      margin-top: 4px;
    }

    /* ── Alert banners ── */
    .alert-banner {
      border-radius: 12px;
      padding: 12px 16px;
      font-size: .86rem;
      margin-bottom: 24px;
      display: flex; align-items: center; gap: 8px;
    }
    .alert-error {
      background: rgba(254,78,78,.15);
      border: 1px solid rgba(254,78,78,.4);
      color: #fc8181;
    }
    .alert-info {
      background: rgba(99,179,237,.12);
      border: 1px solid rgba(99,179,237,.35);
      color: #90cdf4;
    }

    /* ── Floating label inputs ── */
    .field-group {
      position: relative;
      margin-bottom: 22px;
    }
    .field-group label {
      position: absolute;
      top: 14px; left: 16px;
      color: rgba(255,255,255,.45);
      font-size: .88rem;
      pointer-events: none;
      transition: all .25s ease;
    }
    .field-group input:focus ~ label,
    .field-group input:not(:placeholder-shown) ~ label {
      top: -9px; left: 12px;
      font-size: .72rem;
      color: #a78bfa;
      background: #1a1f3c;
      padding: 0 5px;
      border-radius: 4px;
    }
    .field-group input {
      width: 100%;
      padding: 14px 16px 14px 44px;
      background: rgba(255,255,255,.07);
      border: 1.5px solid rgba(255,255,255,.15);
      border-radius: 12px;
      color: #fff;
      font-family: 'Poppins', sans-serif;
      font-size: .9rem;
      outline: none;
      transition: border-color .3s, box-shadow .3s;
    }
    .field-group input:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 4px rgba(102,126,234,.2);
    }
    .field-group input::placeholder { color: transparent; }
    .field-icon {
      position: absolute;
      top: 50%; left: 15px;
      transform: translateY(-50%);
      color: rgba(255,255,255,.3);
      font-size: .9rem;
      pointer-events: none;
      transition: color .3s;
    }
    .field-group:focus-within .field-icon { color: #a78bfa; }

    /* Password toggle */
    .toggle-pass {
      position: absolute;
      top: 50%; right: 14px;
      transform: translateY(-50%);
      cursor: pointer;
      color: rgba(255,255,255,.3);
      font-size: .88rem;
      transition: color .2s;
      background: none; border: none; padding: 0;
    }
    .toggle-pass:hover { color: #a78bfa; }

    /* ── Submit button ── */
    .btn-login {
      width: 100%;
      padding: 14px;
      background: linear-gradient(135deg, #667eea, #764ba2);
      border: none;
      border-radius: 12px;
      color: #fff;
      font-family: 'Poppins', sans-serif;
      font-size: .95rem;
      font-weight: 600;
      cursor: pointer;
      transition: all .3s;
      box-shadow: 0 6px 20px rgba(102,126,234,.45);
      display: flex; align-items: center; justify-content: center; gap: 8px;
      margin-top: 8px;
    }
    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 28px rgba(102,126,234,.55);
    }
    .btn-login:active { transform: translateY(0); }

    /* ── Footer links ── */
    .form-footer {
      text-align: center;
      margin-top: 28px;
    }
    .form-footer a {
      color: rgba(255,255,255,.5);
      font-size: .82rem;
      text-decoration: none;
      transition: color .2s;
      display: inline-block;
      margin: 4px 8px;
    }
    .form-footer a:hover { color: #a78bfa; }
    .form-footer .divider { color: rgba(255,255,255,.2); }

    /* ── Divider ── */
    .or-divider {
      display: flex; align-items: center; gap: 12px;
      margin: 24px 0;
    }
    .or-divider::before, .or-divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: rgba(255,255,255,.12);
    }
    .or-divider span {
      color: rgba(255,255,255,.3);
      font-size: .78rem;
      white-space: nowrap;
    }
  </style>
</head>

<body>

<!-- Floating particles -->
<div class="bg-particles">
  <span></span><span></span><span></span><span></span><span></span>
  <span></span><span></span><span></span><span></span><span></span>
</div>

<div class="login-wrapper">
  <div class="glass-card">

    <!-- ── Left decorative panel ── -->
    <div class="card-left">
      <div class="brand-icon"><i class="fas fa-graduation-cap"></i></div>
      <h2>COC Exam System</h2>
      <p>Kombolcha TVET College<br>Competency Assessment Platform</p>

      <!-- Animated letter tiles -->
      <div class="tile-grid">
        <div class="tile">C</div>
        <div class="tile">O</div>
        <div class="tile">C</div>
        <div class="tile">E</div>
        <div class="tile"><i class="fas fa-star" style="font-size:.7rem"></i></div>
        <div class="tile">X</div>
        <div class="tile">A</div>
        <div class="tile">M</div>
        <div class="tile">S</div>
      </div>
    </div>

    <!-- ── Right login panel ── -->
    <div class="card-right">

      <div class="login-header">
        <h1>Welcome back</h1>
        <p>Sign in to your account to continue</p>
      </div>

      <?php
        if (isset($_SESSION['message'])) {
          echo '<div class="alert-banner alert-error"><i class="fas fa-exclamation-circle"></i>' . htmlspecialchars($_SESSION['message']) . '!</div>';
          unset($_SESSION['message']);
        } elseif (isset($_SESSION['activate'])) {
          echo '<div class="alert-banner alert-info"><i class="fas fa-info-circle"></i>' . htmlspecialchars($_SESSION['activate']) . '!</div>';
          unset($_SESSION['activate']);
        }
      ?>

      <form action="login_check.php" method="post">

        <div class="field-group">
          <i class="fas fa-user field-icon"></i>
          <input type="text" id="user_name" name="user_name" placeholder="Username" required>
          <label for="user_name">Username</label>
        </div>

        <div class="field-group">
          <i class="fas fa-lock field-icon"></i>
          <input type="password" id="password" name="password" placeholder="Password" required>
          <label for="password">Password</label>
          <button type="button" class="toggle-pass" onclick="togglePass()" id="toggleBtn">
            <i class="fas fa-eye" id="eyeIcon"></i>
          </button>
        </div>

        <button type="submit" name="submit" class="btn-login">
          <i class="fas fa-sign-in-alt"></i> Sign In
        </button>

      </form>

      <div class="or-divider"><span>or</span></div>

      <div class="form-footer">
        <a href="signup.php"><i class="fas fa-user-plus"></i> Register New Candidate</a>
        <span class="divider">|</span>
        <a href="index.php"><i class="fas fa-home"></i> Go Back</a>
      </div>

    </div><!-- /card-right -->
  </div><!-- /glass-card -->
</div><!-- /login-wrapper -->

<script>
  function togglePass() {
    const input   = document.getElementById('password');
    const icon    = document.getElementById('eyeIcon');
    const visible = input.type === 'text';
    input.type    = visible ? 'password' : 'text';
    icon.className = visible ? 'fas fa-eye' : 'fas fa-eye-slash';
  }
</script>

</body>
</html>
