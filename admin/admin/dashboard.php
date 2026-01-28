<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin | Dodol Nanas </title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Roboto+Slab:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Roboto Slab', serif;
      background: #FAFAF8;
      color: #1A1A1A;
      display: flex;
      height: 100vh;
      overflow: hidden;
    }

    /* Sidebar */
    .sidebar {
      width: 280px;
      background: linear-gradient(180deg, #F5D98E 0%, #F0CE7A 100%);
      box-shadow: 4px 0 20px rgba(0, 0, 0, 0.08);
      padding: 0;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      position: fixed;
      left: 0;
      top: 0;
      bottom: 0;
      z-index: 100;
    }

    .sidebar-header {
      padding: 32px 28px 24px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.3);
    }

    .logo-section {
      display: flex;
      align-items: center;
      gap: 14px;
      margin-bottom: 16px;
    }

    .logo-badge {
      width: 48px;
      height: 48px;
      background: rgba(255, 255, 255, 0.95);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .sidebar h1 {
      font-family: 'Playfair Display', serif;
      font-size: 20px;
      font-weight: 700;
      color: #3D3D3D;
      letter-spacing: 0.3px;
    }

    .admin-badge {
      padding: 12px 16px;
      background: rgba(255, 255, 255, 0.5);
      border-radius: 10px;
      border: 1px solid rgba(255, 255, 255, 0.6);
    }

    .admin-badge p {
      font-size: 12px;
      color: #5A5A5A;
      font-weight: 500;
      margin-bottom: 4px;
    }

    .admin-badge strong {
      font-size: 14px;
      color: #3D3D3D;
      font-weight: 700;
    }

    .menu {
      display: flex;
      flex-direction: column;
      gap: 8px;
      padding: 24px 16px;
      flex: 1;
      overflow-y: auto;
    }

    .menu a {
      display: flex;
      align-items: center;
      gap: 12px;
      text-decoration: none;
      color: #3D3D3D;
      padding: 14px 16px;
      border-radius: 10px;
      transition: all 0.3s ease;
      font-weight: 500;
      font-size: 15px;
      border: 1px solid transparent;
    }

    .menu a:hover {
      background: rgba(255, 255, 255, 0.5);
      transform: translateX(4px);
      border-color: rgba(255, 255, 255, 0.6);
    }

    .menu a.active {
      background: rgba(255, 255, 255, 0.8);
      font-weight: 600;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      border-color: rgba(255, 255, 255, 0.9);
    }

    .menu-icon {
      font-size: 20px;
      width: 24px;
      text-align: center;
    }

    .logout {
      padding: 24px 28px;
      border-top: 1px solid rgba(255, 255, 255, 0.3);
    }

    .logout a {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      padding: 14px;
      background: rgba(255, 255, 255, 0.9);
      border-radius: 10px;
      color: #3D3D3D;
      font-weight: 600;
      text-decoration: none;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
      font-size: 15px;
    }

    .logout a:hover {
      transform: translateY(-2px);
      background: #FFFFFF;
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
    }

    /* Main */
    .main {
      margin-left: 280px;
      padding: 50px 60px;
      width: calc(100% - 280px);
      display: flex;
      flex-direction: column;
      justify-content: flex-start;
      align-items: stretch;
      overflow-y: auto;
      background: #FAFAF8;
    }

    .welcome {
      margin-bottom: 40px;
      animation: fadeInDown 0.6s ease-out;
    }

    @keyframes fadeInDown {
      from {
        opacity: 0;
        transform: translateY(-20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .welcome h2 {
      font-family: 'Playfair Display', serif;
      font-size: 36px;
      font-weight: 700;
      color: #1A1A1A;
      margin-bottom: 8px;
      letter-spacing: -0.5px;
    }

    .welcome p {
      font-size: 16px;
      color: #6B6B6B;
      font-weight: 400;
    }

    /* Cards */
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 28px;
      width: 100%;
      animation: fadeInUp 0.8s ease-out;
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .card {
      background: #FFFFFF;
      border-radius: 16px;
      padding: 32px 28px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
      border: 1px solid #E5E7EB;
      text-align: center;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 4px;
      background: linear-gradient(90deg, #F0CE7A 0%, #E8C166 100%);
    }

    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
      border-color: #F0CE7A;
    }

    .card-icon {
      font-size: 48px;
      margin-bottom: 20px;
      display: block;
    }

    .card h3 {
      font-family: 'Playfair Display', serif;
      font-size: 22px;
      font-weight: 700;
      color: #1A1A1A;
      margin-bottom: 12px;
      letter-spacing: -0.3px;
    }

    .card p {
      color: #6B6B6B;
      font-size: 15px;
      margin-bottom: 24px;
      line-height: 1.6;
    }

    .card a {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 12px 24px;
      background: linear-gradient(135deg, #F0CE7A 0%, #E8C166 100%);
      border-radius: 10px;
      color: #3D3D3D;
      text-decoration: none;
      font-weight: 600;
      font-size: 15px;
      box-shadow: 0 4px 12px rgba(232, 193, 102, 0.3);
      transition: all 0.3s ease;
    }

    .card a:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(232, 193, 102, 0.4);
    }

    footer {
      margin-top: 60px;
      padding-top: 24px;
      border-top: 1px solid #E5E7EB;
      text-align: center;
      color: #9CA3AF;
      font-size: 14px;
    }

    footer strong {
      color: #6B6B6B;
      font-weight: 600;
    }

    /* Responsive */
    @media (max-width: 1024px) {
      .sidebar {
        width: 240px;
      }

      .main {
        margin-left: 240px;
        width: calc(100% - 240px);
        padding: 40px 30px;
      }

      .welcome h2 {
        font-size: 28px;
      }
    }

    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
      }

      .main {
        margin-left: 0;
        width: 100%;
        padding: 30px 20px;
      }

      .cards {
        grid-template-columns: 1fr;
      }

      .welcome h2 {
        font-size: 24px;
      }
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <div class="sidebar-header">
      <div class="logo-section">
        <div class="logo-badge">🍍</div>
        <h1>Dodol Nanas</h1>
      </div>
      <div class="admin-badge">
        <p>Selamat datang,</p>
        <strong><?php echo $_SESSION['admin']; ?></strong>
      </div>
    </div>

    <div class="menu">
      <a href="dashboard.php" class="active">
        <span class="menu-icon">🏠</span>
        <span>Dashboard</span>
      </a>
      <a href="produk.php">
        <span class="menu-icon">📦</span>
        <span>Kelola Produk</span>
      </a>
      <a href="seo.php">
        <span class="menu-icon">⚙️</span>
        <span>Konten SEO</span>
      </a>
      <a href="laporan.php">
        <span class="menu-icon">📊</span>
        <span>Aktivitas Pengelolaan Website</span>
      </a>
    </div>

    <div class="logout">
      <a href="logout.php">
        <span>🚪</span>
        <span>Logout</span>
      </a>
    </div>
  </div>

  <!-- Main -->
  <div class="main">
    <div class="welcome">
      <h2>Selamat Datang, <?php echo $_SESSION['admin']; ?>! </h2>
      <p>Kelola website Dodol Nanas Wonosari dengan mudah dan profesional.</p>
    </div>

    <div class="cards">
      <div class="card">
        <span class="card-icon">📦</span>
        <h3>Kelola Produk</h3>
        <p>Tambah, ubah, atau hapus produk dodol dengan mudah dan cepat.</p>
        <a href="produk.php">
          <span>Buka Halaman</span>
          <span>→</span>
        </a>
      </div>
      <div class="card">
        <span class="card-icon">⚙️</span>
        <h3>Atur SEO Website</h3>
        <p>Optimalkan meta tag, deskripsi, dan kata kunci agar website makin dikenal.</p>
        <a href="seo.php">
          <span>Atur SEO</span>
          <span>→</span>
        </a>
      </div>
      <div class="card">
        <span class="card-icon">📊</span>
        <h3>Aktivitas Pengelolaan Website</h3>
        <p>Pantau aktivitas pengelolaan produk dan Pengunjung pada website Dodol Nanas.</p>
        <a href="laporan.php">
          <span>Lihat Laporan</span>
          <span>→</span>
        </a>
      </div>
    </div>

    <footer>
      <strong>© 2025 Dodol Nanas Wonosari</strong> — Panel Admin Resmi
    </footer>
  </div>
</body>
</html>