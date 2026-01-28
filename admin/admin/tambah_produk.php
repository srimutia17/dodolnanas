<?php
session_start();
require 'db.php';

// Set zona waktu sesuai Bengkalis
date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

$notif = ""; // untuk menyimpan pesan notifikasi

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama_produk = $_POST['nama_produk'];
  $deskripsi = $_POST['deskripsi'];
  $harga = $_POST['harga'];
  $gambar = '';

  // Upload gambar
  if (!empty($_FILES['gambar']['name'])) {
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) mkdir($targetDir);
    $fileName = time() . "_" . basename($_FILES["gambar"]["name"]);
    $targetFile = $targetDir . $fileName;
    move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetFile);
    $gambar = $targetFile;
  }

  // Simpan produk ke database
  $query = "INSERT INTO produk (nama_produk, deskripsi, harga, gambar) 
            VALUES ('$nama_produk', '$deskripsi', '$harga', '$gambar')";

  if ($conn->query($query)) {
    // Catat aktivitas ke laporan
    $tanggal = date('Y-m-d H:i:s');
    $conn->query("INSERT INTO laporan (aktivitas, deskripsi, jenis, tanggal) VALUES 
    ('Tambah Produk', 'Admin menambahkan produk bernama $nama_produk', 'tambah', '$tanggal')");

    // Tampilkan notifikasi dan redirect otomatis ke produk.php
    $notif = "✅ Produk <b>$nama_produk</b> berhasil ditambahkan!";
    echo "<script>
            setTimeout(() => {
              window.location.href = 'produk.php';
            }, 2000);
          </script>";
  } else {
    $notif = "❌ Gagal menambahkan produk.";
  }
}

// Ambil semua produk
$produk = $conn->query("SELECT * FROM produk ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Produk | Dodol Nanas</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Roboto+Slab:wght@400;500;600;700&display=swap" rel="stylesheet">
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

    /* Main Content */
    .main {
      margin-left: 280px;
      padding: 50px 60px;
      width: calc(100% - 280px);
      overflow-y: auto;
      background: #FAFAF8;
    }

    .page-header {
      margin-bottom: 32px;
    }

    .page-header h2 {
      font-family: 'Playfair Display', serif;
      font-size: 32px;
      font-weight: 700;
      color: #1A1A1A;
      letter-spacing: -0.5px;
      margin-bottom: 8px;
    }

    .page-header p {
      font-size: 16px;
      color: #6B6B6B;
      font-weight: 400;
    }

    /* Form Container */
    .form-container {
      max-width: 700px;
      margin: 0 auto;
    }

    .form-card {
      background: #FFFFFF;
      border-radius: 16px;
      padding: 40px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
      border: 1px solid #E5E7EB;
    }

    /* Notification */
    .notif {
      background: #D1FAE5;
      color: #065F46;
      border: 1px solid #A7F3D0;
      border-radius: 12px;
      padding: 16px 20px;
      margin-bottom: 28px;
      font-weight: 600;
      text-align: center;
      font-size: 15px;
      animation: slideDown 0.5s ease-out;
    }

    @keyframes slideDown {
      from {
        opacity: 0;
        transform: translateY(-10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .notif.error {
      background: #FEE2E2;
      color: #991B1B;
      border-color: #FECACA;
    }

    /* Form Groups */
    .form-group {
      margin-bottom: 24px;
    }

    .form-group label {
      display: block;
      font-size: 14px;
      font-weight: 600;
      color: #2D2D2D;
      margin-bottom: 10px;
      font-family: 'Roboto Slab', serif;
    }

    .form-group label .required {
      color: #EF4444;
      margin-left: 4px;
    }

    .form-group input[type="text"],
    .form-group input[type="number"],
    .form-group textarea {
      width: 100%;
      padding: 14px 18px;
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

    .form-group input:focus,
    .form-group textarea:focus {
      border-color: #E8C166;
      box-shadow: 0 0 0 4px rgba(232, 193, 102, 0.15);
    }

    .form-group textarea {
      resize: vertical;
      min-height: 120px;
      line-height: 1.6;
    }

    /* File Input Custom */
    .file-input-wrapper {
      position: relative;
      overflow: hidden;
      display: inline-block;
      width: 100%;
    }

    .file-input-wrapper input[type="file"] {
      position: absolute;
      left: -9999px;
    }

    .file-input-label {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
      padding: 40px 20px;
      border: 2px dashed #D1D5DB;
      border-radius: 10px;
      background: #F9FAFB;
      cursor: pointer;
      transition: all 0.3s ease;
      text-align: center;
    }

    .file-input-label:hover {
      border-color: #E8C166;
      background: #FFFEF9;
    }

    .file-input-label .upload-icon {
      font-size: 32px;
    }

    .file-input-text {
      display: flex;
      flex-direction: column;
      gap: 4px;
    }

    .file-input-text strong {
      font-size: 15px;
      color: #1A1A1A;
      font-weight: 600;
    }

    .file-input-text small {
      font-size: 13px;
      color: #6B6B6B;
    }

    .file-name {
      margin-top: 12px;
      padding: 10px 14px;
      background: #F0CE7A;
      border-radius: 8px;
      font-size: 14px;
      color: #3D3D3D;
      font-weight: 600;
      display: none;
    }

    .file-name.show {
      display: block;
    }

    /* Form Actions */
    .form-actions {
      display: flex;
      gap: 12px;
      margin-top: 32px;
      padding-top: 24px;
      border-top: 1px solid #E5E7EB;
    }

    .btn {
      flex: 1;
      padding: 14px 24px;
      border: none;
      border-radius: 10px;
      font-weight: 600;
      font-size: 15px;
      cursor: pointer;
      transition: all 0.3s ease;
      font-family: 'Roboto Slab', serif;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }

    .btn-primary {
      background: linear-gradient(135deg, #F0CE7A 0%, #E8C166 100%);
      color: #3D3D3D;
      box-shadow: 0 4px 12px rgba(232, 193, 102, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(232, 193, 102, 0.4);
    }

    .btn-secondary {
      background: #F3F4F6;
      color: #4B5563;
      border: 1px solid #E5E7EB;
    }

    .btn-secondary:hover {
      background: #E5E7EB;
    }

    /* Footer */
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

      .page-header h2 {
        font-size: 26px;
      }

      .form-card {
        padding: 32px 24px;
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

      .form-card {
        padding: 28px 20px;
      }

      .page-header h2 {
        font-size: 22px;
      }

      .form-actions {
        flex-direction: column;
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
      <a href="dashboard.php">
        <span class="menu-icon">🏠</span>
        <span>Dashboard</span>
      </a>
      <a href="produk.php" class="active">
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

  <!-- Main Content -->
  <div class="main">
    <div class="page-header">
      <h2>Tambah Produk Baru</h2>
      <p>Lengkapi informasi produk dodol nanas untuk ditampilkan di website</p>
    </div>

    <div class="form-container">
      <?php if (!empty($notif)): ?>
        <div class="notif <?= strpos($notif, '❌') !== false ? 'error' : '' ?>">
          <?= $notif ?>
        </div>
      <?php endif; ?>

      <div class="form-card">
        <form method="POST" enctype="multipart/form-data">
          <div class="form-group">
            <label for="nama_produk">
              Nama Produk
              <span class="required">*</span>
            </label>
            <input 
              type="text" 
              id="nama_produk" 
              name="nama_produk" 
              placeholder="Contoh: Dodol Nanas Premium 500gr"
              required
            >
          </div>

          <div class="form-group">
            <label for="deskripsi">
              Deskripsi Produk
              <span class="required">*</span>
            </label>
            <textarea 
              id="deskripsi" 
              name="deskripsi" 
              placeholder="Jelaskan detail produk, bahan, keunggulan, dan informasi penting lainnya..."
              required
            ></textarea>
          </div>

          <div class="form-group">
            <label for="harga">
              Harga (Rp)
              <span class="required">*</span>
            </label>
            <input 
              type="number" 
              id="harga" 
              name="harga" 
              placeholder="50000"
              required
              min="0"
            >
          </div>

          <div class="form-group">
            <label>
              Gambar Produk
              <span class="required">*</span>
            </label>
            <div class="file-input-wrapper">
              <input 
                type="file" 
                id="gambar" 
                name="gambar" 
                accept="image/*" 
                required
                onchange="showFileName(this)"
              >
              <label for="gambar" class="file-input-label">
                <span class="upload-icon">📸</span>
                <div class="file-input-text">
                  <strong>Klik untuk upload gambar</strong>
                  <small>Format: JPG, PNG, JPEG (Max 5MB)</small>
                </div>
              </label>
              <div class="file-name" id="fileName"></div>
            </div>
          </div>

          <div class="form-actions">
            <button type="button" class="btn btn-secondary" onclick="window.location.href='produk.php'">
              <span>✖️</span>
              <span>Batal</span>
            </button>
            <button type="submit" class="btn btn-primary">
              <span>💾</span>
              <span>Simpan Produk</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <footer>
      <strong>© 2025 Dodol Nanas Wonosari</strong> — Panel Admin Resmi
    </footer>
  </div>

  <script>
    function showFileName(input) {
      const fileName = document.getElementById('fileName');
      if (input.files && input.files[0]) {
        fileName.textContent = '📁 ' + input.files[0].name;
        fileName.classList.add('show');
      } else {
        fileName.classList.remove('show');
      }
    }
  </script>
</body>
</html>