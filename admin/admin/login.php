<?php
session_start();
include "config.php";

if (isset($_POST['login'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
  $data = mysqli_fetch_assoc($query);

  if ($data) {
    $_SESSION['admin'] = $data['username'];
    header("Location: dashboard.php");
    exit;
  } else {
    $error = "Username atau password tidak sesuai.";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk Admin | Dodol Nanas Wonosari 🍍</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Roboto+Slab:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      min-height: 100vh;
      display: grid;
      grid-template-columns: 1fr 1fr;
      font-family: 'Roboto Slab', serif;
      background: #FAFAF8;
      position: relative;
      overflow: hidden;
    }

    /* Left Panel - Brand */
    .brand-section {
      background: linear-gradient(135deg, #F5D98E 0%, #F0CE7A 50%, #E8C166 100%);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 60px;
      position: relative;
      overflow: hidden;
    }

    .brand-section::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: 
        linear-gradient(45deg, rgba(0,0,0,0.03) 25%, transparent 25%),
        linear-gradient(-45deg, rgba(0,0,0,0.03) 25%, transparent 25%),
        linear-gradient(45deg, transparent 75%, rgba(0,0,0,0.03) 75%),
        linear-gradient(-45deg, transparent 75%, rgba(0,0,0,0.03) 75%);
      background-size: 60px 60px;
      background-position: 0 0, 0 30px, 30px -30px, -30px 0px;
      opacity: 0.4;
    }

    .brand-section::after {
      content: '';
      position: absolute;
      width: 600px;
      height: 600px;
      background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
      top: -200px;
      right: -200px;
      animation: rotate 30s linear infinite;
    }

    @keyframes rotate {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }

    .brand-content {
      position: relative;
      z-index: 2;
    }

    .brand-logo {
      display: flex;
      align-items: center;
      gap: 16px;
      margin-bottom: 80px;
    }

    .logo-icon {
      width: 56px;
      height: 56px;
      background: rgba(255, 255, 255, 0.95);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 28px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    }

    .logo-text h1 {
      font-family: 'Playfair Display', serif;
      font-size: 22px;
      font-weight: 700;
      color: #3D3D3D;
      margin-bottom: 2px;
      letter-spacing: 0.3px;
    }

    .logo-text p {
      font-size: 12px;
      color: #5A5A5A;
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    .brand-main h2 {
      font-family: 'Playfair Display', serif;
      font-size: 48px;
      font-weight: 700;
      color: #3D3D3D;
      line-height: 1.2;
      margin-bottom: 24px;
      letter-spacing: -1px;
    }

    .brand-main p {
      font-size: 17px;
      color: #5A5A5A;
      line-height: 1.8;
      max-width: 480px;
      font-weight: 500;
    }

    .brand-features {
      position: relative;
      z-index: 2;
      display: grid;
      gap: 16px;
    }

    .feature {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 18px 22px;
      background: rgba(255, 255, 255, 0.5);
      border-radius: 12px;
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.6);
      transition: all 0.3s ease;
    }

    .feature:hover {
      background: rgba(255, 255, 255, 0.7);
      transform: translateX(8px);
    }

    .feature-icon {
      width: 44px;
      height: 44px;
      background: rgba(255, 255, 255, 0.95);
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      flex-shrink: 0;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .feature-text h4 {
      font-size: 15px;
      font-weight: 600;
      color: #3D3D3D;
      margin-bottom: 3px;
    }

    .feature-text p {
      font-size: 13px;
      color: #5A5A5A;
      font-weight: 500;
    }

    /* Right Panel - Form */
    .form-section {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 60px;
      background: #FAFAF8;
    }

    .form-container {
      width: 100%;
      max-width: 440px;
    }

    .form-header {
      margin-bottom: 40px;
    }

    .form-header h3 {
      font-family: 'Playfair Display', serif;
      font-size: 32px;
      font-weight: 700;
      color: #1A1A1A;
      margin-bottom: 10px;
      letter-spacing: -0.5px;
    }

    .form-header p {
      font-size: 15px;
      color: #6B6B6B;
      line-height: 1.6;
      font-weight: 400;
    }

    .alert-error {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      padding: 16px 18px;
      background: #FEF2F2;
      border: 1px solid #FCA5A5;
      border-left: 4px solid #DC2626;
      border-radius: 10px;
      margin-bottom: 28px;
      animation: slideDown 0.4s ease-out;
    }

    @keyframes slideDown {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .alert-icon {
      font-size: 20px;
      line-height: 1;
    }

    .alert-text {
      font-size: 14px;
      color: #991B1B;
      font-weight: 500;
      line-height: 1.5;
    }

    .form-field {
      margin-bottom: 24px;
    }

    .field-label {
      display: block;
      font-size: 14px;
      font-weight: 600;
      color: #2D2D2D;
      margin-bottom: 10px;
      font-family: 'Roboto Slab', serif;
    }

    .input-box {
      position: relative;
    }

    .field-icon {
      position: absolute;
      left: 18px;
      top: 50%;
      transform: translateY(-50%);
      font-size: 20px;
      color: #9CA3AF;
      transition: color 0.3s;
      pointer-events: none;
    }

    .form-field input {
      width: 100%;
      height: 52px;
      padding: 0 20px 0 54px;
      border: 2px solid #E5E7EB;
      border-radius: 10px;
      font-size: 15px;
      color: #1A1A1A;
      font-family: 'Roboto Slab', serif;
      font-weight: 500;
      outline: none;
      background: #FFFFFF;
      transition: all 0.3s ease;
    }

    .form-field input::placeholder {
      color: #9CA3AF;
      font-weight: 400;
    }

    .form-field input:focus {
      border-color: #E8C166;
      box-shadow: 0 0 0 4px rgba(232, 193, 102, 0.15);
    }

    .form-field input:focus ~ .field-icon {
      color: #E8C166;
    }

    .btn-primary {
      width: 100%;
      height: 54px;
      border: none;
      border-radius: 10px;
      font-size: 16px;
      font-weight: 600;
      color: #3D3D3D;
      background: linear-gradient(135deg, #F0CE7A 0%, #E8C166 100%);
      font-family: 'Roboto Slab', serif;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 16px rgba(232, 193, 102, 0.35);
      position: relative;
      overflow: hidden;
      margin-top: 8px;
    }

    .btn-primary::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: left 0.5s;
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(232, 193, 102, 0.45);
    }

    .btn-primary:hover::before {
      left: 100%;
    }

    .btn-primary:active {
      transform: translateY(0);
    }

    .form-footer {
      margin-top: 32px;
      padding-top: 24px;
      border-top: 1px solid #E5E7EB;
      text-align: center;
    }

    .footer-text {
      font-size: 13px;
      color: #6B6B6B;
      font-weight: 400;
      line-height: 1.6;
    }

    .footer-text strong {
      color: #2D2D2D;
      font-weight: 600;
    }

    /* Responsive */
    @media (max-width: 1024px) {
      body {
        grid-template-columns: 1fr;
      }

      .brand-section {
        min-height: 400px;
        padding: 40px 30px;
      }

      .brand-main h2 {
        font-size: 36px;
      }

      .brand-logo {
        margin-bottom: 50px;
      }

      .form-section {
        padding: 50px 30px;
      }
    }

    @media (max-width: 480px) {
      .form-section {
        padding: 40px 24px;
      }

      .form-header h3 {
        font-size: 26px;
      }

      .brand-section {
        padding: 30px 24px;
      }

      .brand-main h2 {
        font-size: 32px;
      }
    }
  </style>
</head>

<body>
  <!-- Left Panel -->
  <div class="brand-section">
    <div class="brand-content">
      <div class="brand-logo">
        <div class="logo-icon">🍍</div>
        <div class="logo-text">
          <h1>Dodol Nanas Wonosari</h1>
          <p>PREMIUM QUALITY SINCE 2020</p>
        </div>
      </div>

      <div class="brand-main">
        <h2>Admin Control Panel</h2>
        <p>Platform manajemen terpadu untuk mengelola produk, konten, dan performa bisnis Anda dengan efisien dan profesional.</p>
      </div>
    </div>

    <div class="brand-features">
      <div class="feature">
        <div class="feature-icon">📊</div>
        <div class="feature-text">
          <h4>Analytics Dashboard</h4>
          <p>Monitor performa real-time</p>
        </div>
      </div>
      <div class="feature">
        <div class="feature-icon">🛡️</div>
        <div class="feature-text">
          <h4>Enterprise Security</h4>
          <p>Proteksi data tingkat tinggi</p>
        </div>
      </div>
      <div class="feature">
        <div class="feature-icon">⚡</div>
        <div class="feature-text">
          <h4>Fast Performance</h4>
          <p>Response time optimal</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Right Panel -->
  <div class="form-section">
    <div class="form-container">
      <div class="form-header">
        <h3>Selamat Datang Kembali</h3>
        <p>Masukkan kredensial Anda untuk mengakses dashboard admin</p>
      </div>

      <?php if (!empty($error)): ?>
        <div class="alert-error">
          <span class="alert-icon">⚠️</span>
          <span class="alert-text"><?php echo $error; ?></span>
        </div>
      <?php endif; ?>

      <form method="POST" autocomplete="on">
        <div class="form-field">
          <label class="field-label" for="username">Username</label>
          <div class="input-box">
            <input 
              type="text" 
              id="username" 
              name="username" 
              placeholder="Masukkan username" 
              required
              autocomplete="username"
            >
            <span class="field-icon">👤</span>
          </div>
        </div>

        <div class="form-field">
          <label class="field-label" for="password">Password</label>
          <div class="input-box">
            <input 
              type="password" 
              id="password" 
              name="password" 
              placeholder="Masukkan password" 
              required
              autocomplete="current-password"
            >
            <span class="field-icon">🔒</span>
          </div>
        </div>

        <button type="submit" name="login" class="btn-primary">
          Masuk ke Dashboard
        </button>
      </form>

      <div class="form-footer">
        <p class="footer-text">
          <strong>© 2025 Dodol Nanas Wonosari</strong><br>
          Panel Admin Resmi - All Rights Reserved
        </p>
      </div>
    </div>
  </div>
</body>
</html>