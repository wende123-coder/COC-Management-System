<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>COC – Sign Up</title>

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
      width: 20px; height: 20px;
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
      0%   { bottom: -60px; transform: translateX(0) rotate(0deg);   opacity: 0; }
      10%  { opacity: 1; }
      90%  { opacity: 1; }
      100% { bottom: 110%;  transform: translateX(80px) rotate(720deg); opacity: 0; }
    }

    /* ── Card ── */
    .register-wrapper {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 760px;
      padding: 20px;
      animation: slide-in 0.7s cubic-bezier(.22,.68,0,1.2) both;
    }
    @keyframes slide-in {
      from { opacity: 0; transform: translateY(60px) scale(.96); }
      to   { opacity: 1; transform: translateY(0)   scale(1); }
    }

    .glass-card {
      background: rgba(255,255,255,0.07);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      border: 1px solid rgba(255,255,255,0.15);
      border-radius: 24px;
      padding: 40px 48px;
      box-shadow: 0 25px 60px rgba(0,0,0,0.5);
    }

    /* ── Header ── */
    .register-header {
      text-align: center;
      margin-bottom: 36px;
    }
    .register-header .logo-icon {
      width: 64px; height: 64px;
      background: linear-gradient(135deg, #667eea, #764ba2);
      border-radius: 18px;
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 16px;
      box-shadow: 0 8px 24px rgba(102,126,234,.5);
      animation: pulse-icon 2.5s ease-in-out infinite;
    }
    @keyframes pulse-icon {
      0%,100% { box-shadow: 0 8px 24px rgba(102,126,234,.5); }
      50%      { box-shadow: 0 8px 36px rgba(118,75,162,.8); }
    }
    .register-header .logo-icon i { font-size: 28px; color: #fff; }
    .register-header h1 { color: #fff; font-size: 1.9rem; font-weight: 700; letter-spacing: .5px; }
    .register-header p  { color: rgba(255,255,255,.55); font-size: .88rem; margin-top: 4px; }

    /* ── Step indicator ── */
    .steps {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 0;
      margin-bottom: 36px;
    }
    .step-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      position: relative;
    }
    .step-item:not(:last-child)::after {
      content: '';
      position: absolute;
      top: 18px;
      left: calc(50% + 20px);
      width: calc(100% + 20px);
      height: 2px;
      background: rgba(255,255,255,.2);
      transition: background .4s;
    }
    .step-item.done:not(:last-child)::after,
    .step-item.active:not(:last-child)::after {
      background: linear-gradient(90deg, #667eea, rgba(102,126,234,.3));
    }
    .step-bubble {
      width: 36px; height: 36px;
      border-radius: 50%;
      background: rgba(255,255,255,.12);
      border: 2px solid rgba(255,255,255,.25);
      color: rgba(255,255,255,.5);
      font-weight: 600;
      font-size: .85rem;
      display: flex; align-items: center; justify-content: center;
      transition: all .4s;
      position: relative;
      z-index: 1;
    }
    .step-item.active .step-bubble {
      background: linear-gradient(135deg, #667eea, #764ba2);
      border-color: transparent;
      color: #fff;
      box-shadow: 0 0 16px rgba(102,126,234,.7);
    }
    .step-item.done .step-bubble {
      background: #48bb78;
      border-color: transparent;
      color: #fff;
    }
    .step-label {
      font-size: .7rem;
      color: rgba(255,255,255,.4);
      margin-top: 6px;
      white-space: nowrap;
      transition: color .4s;
    }
    .step-item.active .step-label { color: rgba(255,255,255,.9); }
    .step-item.done  .step-label  { color: #48bb78; }

    /* ── Sections ── */
    .form-section { display: none; animation: fade-step .4s ease both; }
    .form-section.active { display: block; }
    @keyframes fade-step {
      from { opacity: 0; transform: translateX(30px); }
      to   { opacity: 1; transform: translateX(0); }
    }

    /* ── Floating label inputs ── */
    .field-group { position: relative; margin-bottom: 22px; }
    .field-group label {
      position: absolute;
      top: 14px; left: 16px;
      color: rgba(255,255,255,.45);
      font-size: .88rem;
      pointer-events: none;
      transition: all .25s ease;
      background: transparent;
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
      padding: 14px 16px;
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

    /* ── File upload ── */
    .file-upload-label {
      display: flex; align-items: center; gap: 10px;
      padding: 13px 16px;
      background: rgba(255,255,255,.07);
      border: 1.5px dashed rgba(255,255,255,.25);
      border-radius: 12px;
      cursor: pointer;
      color: rgba(255,255,255,.55);
      font-size: .88rem;
      transition: border-color .3s, background .3s;
    }
    .file-upload-label:hover {
      border-color: #667eea;
      background: rgba(102,126,234,.1);
      color: rgba(255,255,255,.8);
    }
    .file-upload-label i { font-size: 1.1rem; color: #a78bfa; }
    #file-name-display { font-size: .78rem; color: rgba(255,255,255,.4); margin-top: 4px; padding-left: 4px; }
    input[type="file"] { display: none; }

    /* ── Selects ── */
    .styled-select {
      width: 100%;
      padding: 14px 16px;
      background: rgba(255,255,255,.07);
      border: 1.5px solid rgba(255,255,255,.15);
      border-radius: 12px;
      color: rgba(255,255,255,.8);
      font-family: 'Poppins', sans-serif;
      font-size: .88rem;
      outline: none;
      appearance: none;
      cursor: pointer;
      transition: border-color .3s, box-shadow .3s;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23a78bfa' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 14px center;
    }
    .styled-select:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 4px rgba(102,126,234,.2);
    }
    .styled-select option { background: #1a1f3c; color: #fff; }
    .select-label {
      display: block;
      font-size: .75rem;
      color: rgba(255,255,255,.45);
      margin-bottom: 6px;
      padding-left: 2px;
    }

    /* ── Two-column grid ── */
    .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    @media(max-width: 540px) { .row-2 { grid-template-columns: 1fr; } }

    /* ── Buttons ── */
    .btn-next, .btn-back, .btn-submit {
      display: inline-flex;
      align-items: center; justify-content: center;
      gap: 8px;
      padding: 14px 32px;
      border: none;
      border-radius: 12px;
      font-family: 'Poppins', sans-serif;
      font-size: .92rem;
      font-weight: 600;
      cursor: pointer;
      transition: all .3s;
    }
    .btn-next, .btn-submit {
      background: linear-gradient(135deg, #667eea, #764ba2);
      color: #fff;
      box-shadow: 0 6px 20px rgba(102,126,234,.45);
    }
    .btn-next:hover, .btn-submit:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 28px rgba(102,126,234,.55);
    }
    .btn-back {
      background: rgba(255,255,255,.1);
      color: rgba(255,255,255,.8);
      border: 1px solid rgba(255,255,255,.2);
    }
    .btn-back:hover { background: rgba(255,255,255,.18); }
    .btn-submit { width: 100%; margin-top: 8px; }

    .btn-row { display: flex; justify-content: space-between; align-items: center; margin-top: 10px; }
    .btn-row.end { justify-content: flex-end; }

    /* ── Error banner ── */
    .error-banner {
      background: rgba(254,78,78,.15);
      border: 1px solid rgba(254,78,78,.4);
      color: #fc8181;
      border-radius: 12px;
      padding: 12px 16px;
      text-align: center;
      font-size: .88rem;
      margin-bottom: 24px;
      display: flex; align-items: center; justify-content: center; gap: 8px;
    }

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

    /* ── Password strength ── */
    .strength-bar { display: flex; gap: 4px; margin-top: 6px; }
    .strength-bar span {
      flex: 1; height: 3px; border-radius: 4px;
      background: rgba(255,255,255,.12);
      transition: background .3s;
    }
    .strength-label { font-size: .72rem; color: rgba(255,255,255,.4); margin-top: 4px; }
  </style>
</head>

<body>

<!-- Floating particles -->
<div class="bg-particles">
  <span></span><span></span><span></span><span></span><span></span>
  <span></span><span></span><span></span><span></span><span></span>
</div>

<div class="register-wrapper">
  <div class="glass-card">

    <!-- Header -->
    <div class="register-header">
      <div class="logo-icon"><i class="fas fa-graduation-cap"></i></div>
      <h1>Create Account</h1>
      <p>COC Management System &mdash; Candidate Registration</p>
    </div>

    <!-- Error banner -->
    <?php
      if (isset($_SESSION['pay_error'])) {
        echo '<div class="error-banner"><i class="fas fa-exclamation-circle"></i>' . htmlspecialchars($_SESSION['pay_error']) . '</div>';
        unset($_SESSION['pay_error']);
      }
    ?>

    <!-- Step indicators -->
    <div class="steps">
      <div class="step-item active" id="step-ind-1">
        <div class="step-bubble">1</div>
        <span class="step-label">Personal</span>
      </div>
      <div class="step-item" id="step-ind-2">
        <div class="step-bubble">2</div>
        <span class="step-label">Account</span>
      </div>
      <div class="step-item" id="step-ind-3">
        <div class="step-bubble">3</div>
        <span class="step-label">Program</span>
      </div>
      <div class="step-item" id="step-ind-4">
        <div class="step-bubble">4</div>
        <span class="step-label">Payment</span>
      </div>
    </div>

    <!-- Form -->
    <form id="regForm" action="#" method="POST" enctype="multipart/form-data">

      <!-- ── Step 1: Personal Info ── -->
      <div class="form-section active" id="section-1">
        <div class="row-2">
          <div class="field-group">
            <input type="text" name="first_name" id="first_name" placeholder="First Name" required>
            <label for="first_name">First Name</label>
          </div>
          <div class="field-group">
            <input type="text" name="last_name" id="last_name" placeholder="Last Name" required>
            <label for="last_name">Last Name</label>
          </div>
        </div>

        <div class="row-2">
          <div class="field-group">
            <input type="number" name="age" id="age" placeholder="Age" required min="10" max="100">
            <label for="age">Age</label>
          </div>
          <div class="field-group">
            <input type="text" name="phone_number" id="phone_number" placeholder="Phone Number" required>
            <label for="phone_number">Phone Number</label>
          </div>
        </div>

        <div class="field-group">
          <input type="text" name="address" id="address" placeholder="Address" required>
          <label for="address">Address</label>
        </div>

        <div class="row-2">
          <div>
            <span class="select-label">Gender</span>
            <select class="styled-select" name="gender" required>
              <option value="">Select Gender</option>
              <option value="1">Male</option>
              <option value="2">Female</option>
            </select>
          </div>
          <div>
            <span class="select-label">Profile Photo</span>
            <label class="file-upload-label" for="file">
              <i class="fas fa-cloud-upload-alt"></i>
              <span>Choose a photo…</span>
            </label>
            <input type="file" id="file" name="file" accept="image/*">
            <div id="file-name-display">No file selected</div>
          </div>
        </div>

        <div class="btn-row end">
          <button type="button" class="btn-next" onclick="nextStep(1)">
            Next <i class="fas fa-arrow-right"></i>
          </button>
        </div>
      </div>

      <!-- ── Step 2: Account Info ── -->
      <div class="form-section" id="section-2">
        <div class="row-2">
          <div class="field-group">
            <input type="text" name="user_name" id="user_name" placeholder="Username" required>
            <label for="user_name">Username</label>
          </div>
          <div class="field-group">
            <input type="email" name="email" id="email" placeholder="Email Address" required>
            <label for="email">Email Address</label>
          </div>
        </div>

        <div class="row-2">
          <div class="field-group">
            <input type="password" name="password" id="password" placeholder="Password" required>
            <label for="password">Password</label>
            <div class="strength-bar">
              <span id="sb1"></span><span id="sb2"></span>
              <span id="sb3"></span><span id="sb4"></span>
            </div>
            <div class="strength-label" id="strength-text"></div>
          </div>
          <div class="field-group">
            <input type="password" name="confirm_password" id="confirm_password" placeholder="Repeat Password" required>
            <label for="confirm_password">Repeat Password</label>
          </div>
        </div>

        <div class="btn-row">
          <button type="button" class="btn-back" onclick="prevStep(2)">
            <i class="fas fa-arrow-left"></i> Back
          </button>
          <button type="button" class="btn-next" onclick="nextStep(2)">
            Next <i class="fas fa-arrow-right"></i>
          </button>
        </div>
      </div>

      <!-- ── Step 3: Program Info ── -->
      <div class="form-section" id="section-3">
        <div class="row-2">
          <div>
            <span class="select-label">Level</span>
            <select class="styled-select" name="level" required>
              <option value="">Select Level</option>
              <option value="1">Level 1</option>
              <option value="2">Level 2</option>
              <option value="3">Level 3</option>
              <option value="4">Level 4</option>
            </select>
          </div>
          <div>
            <span class="select-label">Sector</span>
            <select class="styled-select" name="sector" required>
              <option value="">Select Sector</option>
              <option value="it">IT</option>
              <option value="cisco">Cisco</option>
              <option value="ict">ICT</option>
              <option value="constraction">Construction</option>
              <option value="turism">Tourism</option>
            </select>
          </div>
        </div>

        <div class="row-2">
          <div>
            <span class="select-label">Course</span>
            <select class="styled-select" name="occupation" required>
              <option value="">Select Course</option>
              <option value="datamining">Data Mining</option>
              <option value="os">Operating System</option>
              <option value="maintenance">Maintenance</option>
              <option value="networking">Networking</option>
            </select>
          </div>
          <div>
            <span class="select-label">Program</span>
            <select class="styled-select" name="program" required>
              <option value="">Select Program</option>
              <option value="regular">Regular</option>
              <option value="extention">Extension</option>
              <option value="distance">Distance</option>
            </select>
          </div>
        </div>

        <div class="btn-row">
          <button type="button" class="btn-back" onclick="prevStep(3)">
            <i class="fas fa-arrow-left"></i> Back
          </button>
          <button type="button" class="btn-next" onclick="nextStep(3)">
            Next <i class="fas fa-arrow-right"></i>
          </button>
        </div>
      </div>

      <!-- ── Step 4: Payment ── -->
      <div class="form-section" id="section-4">
        <div style="text-align:center; margin-bottom:24px;">
          <div style="font-size:3rem; color:#a78bfa; margin-bottom:12px;">
            <i class="fas fa-receipt"></i>
          </div>
          <p style="color:rgba(255,255,255,.6); font-size:.9rem;">
            Enter the receipt number you received from the cashier to complete registration.
          </p>
        </div>

        <div class="field-group">
          <input type="text" name="rec_number" id="rec_number" placeholder="Receipt Number" required>
          <label for="rec_number">Receipt Number</label>
        </div>

        <button type="submit" name="submit" class="btn-submit">
          <i class="fas fa-user-check"></i> Complete Registration
        </button>

        <div class="btn-row" style="margin-top:16px; justify-content:flex-start;">
          <button type="button" class="btn-back" onclick="prevStep(4)">
            <i class="fas fa-arrow-left"></i> Back
          </button>
        </div>
      </div>

    </form><!-- /form -->

    <!-- Footer links -->
    <div class="form-footer">
      <a href="login.php"><i class="fas fa-sign-in-alt"></i> Already have an account? Login</a>
      <span class="divider">|</span>
      <a href="index.php"><i class="fas fa-home"></i> Go Back</a>
    </div>

  </div><!-- /glass-card -->
</div><!-- /register-wrapper -->

<script>
  // ── Multi-step navigation ──
  const totalSteps = 4;
  let current = 1;

  function showStep(n) {
    for (let i = 1; i <= totalSteps; i++) {
      const sec = document.getElementById('section-' + i);
      const ind = document.getElementById('step-ind-' + i);
      sec.classList.remove('active');
      ind.classList.remove('active', 'done');
      if (i < n)  ind.classList.add('done');
      if (i === n) { sec.classList.add('active'); ind.classList.add('active'); }
    }
    current = n;
  }

  function nextStep(from) {
    if (!validateSection(from)) return;
    if (from < totalSteps) showStep(from + 1);
  }

  function prevStep(from) {
    if (from > 1) showStep(from - 1);
  }

  function validateSection(n) {
    const sec = document.getElementById('section-' + n);
    const inputs  = sec.querySelectorAll('input[required]');
    const selects = sec.querySelectorAll('select[required]');
    let valid = true;

    inputs.forEach(el => {
      if (!el.value.trim()) { shake(el); valid = false; }
    });
    selects.forEach(el => {
      if (!el.value) { shake(el); valid = false; }
    });

    if (n === 2) {
      const pw  = document.getElementById('password').value;
      const cpw = document.getElementById('confirm_password').value;
      if (pw && cpw && pw !== cpw) {
        shake(document.getElementById('confirm_password'));
        flashMsg('Passwords do not match!');
        valid = false;
      }
    }
    return valid;
  }

  function shake(el) {
    el.style.borderColor = '#fc8181';
    el.style.animation = 'none';
    el.offsetHeight; // reflow
    el.style.animation = 'shake .4s ease';
    setTimeout(() => { el.style.borderColor = ''; el.style.animation = ''; }, 1200);
  }

  function flashMsg(msg) {
    let toast = document.createElement('div');
    toast.textContent = msg;
    Object.assign(toast.style, {
      position:'fixed', bottom:'28px', left:'50%', transform:'translateX(-50%) translateY(20px)',
      background:'rgba(252,129,129,.95)', color:'#fff', padding:'10px 24px',
      borderRadius:'30px', fontSize:'.88rem', fontFamily:'Poppins,sans-serif',
      boxShadow:'0 4px 20px rgba(0,0,0,.3)', opacity:'0', transition:'all .3s', zIndex:'999'
    });
    document.body.appendChild(toast);
    requestAnimationFrame(() => { toast.style.opacity = '1'; toast.style.transform = 'translateX(-50%) translateY(0)'; });
    setTimeout(() => {
      toast.style.opacity = '0';
      setTimeout(() => toast.remove(), 400);
    }, 2800);
  }

  // ── Shake keyframe ──
  const ks = document.createElement('style');
  ks.textContent = `@keyframes shake {
    0%,100%{transform:translateX(0)}
    20%{transform:translateX(-8px)}
    40%{transform:translateX(8px)}
    60%{transform:translateX(-5px)}
    80%{transform:translateX(5px)}
  }`;
  document.head.appendChild(ks);

  // ── File name display ──
  document.getElementById('file').addEventListener('change', function() {
    const name = this.files[0] ? this.files[0].name : 'No file selected';
    document.getElementById('file-name-display').textContent = name;
    document.querySelector('.file-upload-label span').textContent = name.length > 24 ? name.slice(0,22)+'…' : name;
  });

  // ── Password strength ──
  document.getElementById('password').addEventListener('input', function() {
    const v = this.value;
    let score = 0;
    if (v.length >= 8)           score++;
    if (/[A-Z]/.test(v))        score++;
    if (/[0-9]/.test(v))        score++;
    if (/[^A-Za-z0-9]/.test(v)) score++;

    const colors = ['', '#fc8181', '#f6ad55', '#68d391', '#48bb78'];
    const labels = ['', 'Weak', 'Fair', 'Good', 'Strong'];
    for (let i = 1; i <= 4; i++) {
      document.getElementById('sb'+i).style.background = i <= score ? colors[score] : 'rgba(255,255,255,.12)';
    }
    document.getElementById('strength-text').textContent = v.length ? labels[score] : '';
    document.getElementById('strength-text').style.color = colors[score];
  });
</script>

</body>
</html>

<?php
if (isset($_POST['submit'])) {
  $conn = new mysqli("localhost", "root", "", "coc");
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  $can_register = 0;

  $first_name = $conn->real_escape_string($_POST['first_name']);
  $last_name  = $conn->real_escape_string($_POST['last_name']);
  $rec_number = $conn->real_escape_string($_POST['rec_number']);

  $check_if_payed = "SELECT * FROM rec_number WHERE first_name = '$first_name' AND last_name = '$last_name' AND rec_number = '$rec_number' AND status = 0";
  if ($result = $conn->query($check_if_payed)) {
    if ($result->num_rows > 0) $can_register = 1;
  }

  if ($can_register === 1) {
    $user_name       = $conn->real_escape_string($_POST['user_name']);
    $phone_number    = $conn->real_escape_string($_POST['phone_number']);
    $email           = $conn->real_escape_string($_POST['email']);
    $password        = $conn->real_escape_string($_POST['password']);
    $confirm_password= $conn->real_escape_string($_POST['confirm_password']);
    $address         = $conn->real_escape_string($_POST['address']);
    $age             = $conn->real_escape_string($_POST['age']);
    $gender          = $conn->real_escape_string($_POST['gender']);
    $level           = $conn->real_escape_string($_POST['level']);
    $sector          = $conn->real_escape_string($_POST['sector']);
    $occupation      = $conn->real_escape_string($_POST['occupation']);
    $program         = $conn->real_escape_string($_POST['program']);
    $role            = 'candidate';

    $minute = date('i'); $year = date('Y'); $month = date('m'); $day = date('d');

    $target_location = "images/" . $_FILES['file']['name'];
    $image = $target_location;
    if (!move_uploaded_file($_FILES['file']['tmp_name'], $target_location)) {
      echo "There was an error uploading the file, please try again";
    }

    $candidate_data = "INSERT INTO candidate (first_name,last_name,age,password,phone_number,address,day,month,year,email,gender,image,rec_number,
      level,occupation,role,sector,program,user_name) VALUES ('$first_name','$last_name','$age','$password','$phone_number','$address','$day','$month',
      '$year','$email','$gender','$image','$rec_number','$level','$occupation','$role','$sector','$program','$user_name')";

    $user_data = "INSERT INTO users (first_name,last_name,user_name,password,gender,age,address,email,phone_number,role)
      VALUES ('$first_name','$last_name','$user_name','$password','$gender','$age','$address','$email','$phone_number','$role')";

    $delete_payment = "UPDATE rec_number SET status = 1 WHERE first_name = '$first_name'";

    if ($password === $confirm_password) {
      if ($conn->query($candidate_data) && $conn->query($user_data) && $conn->query($delete_payment)) {
        echo "<script>alert('Successfully registered!');window.location='login.php';</script>";
      } else {
        $_SESSION['pay_error'] = 'Your Receipt Number Information is Incorrect!';
        echo "<script>alert('Your Receipt Number Information is Incorrect! Please pay at the Cashier.');window.location='signup.php';</script>";
      }
    } else {
      echo "<script>alert('The passwords do not match.');</script>";
    }

    $conn->close();
  } else {
    $_SESSION['pay_error'] = 'Your Receipt Number Information is Incorrect!';
    echo "<script>alert('Your Receipt Number Information is Incorrect! Please pay at the Cashier.');window.location='signup.php';</script>";
  }
}
?>
