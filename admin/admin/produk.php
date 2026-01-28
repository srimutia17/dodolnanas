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
  <title>Kelola Produk | Dodol Nanas Wonosari</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Roboto+Slab:wght@400;500;600&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 32px;
    }

    .page-header h2 {
      font-family: 'Playfair Display', serif;
      font-size: 32px;
      font-weight: 700;
      color: #1A1A1A;
      letter-spacing: -0.5px;
    }

    .btn-tambah {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 12px 24px;
      background: linear-gradient(135deg, #F0CE7A 0%, #E8C166 100%);
      border: none;
      border-radius: 10px;
      color: #3D3D3D;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(232, 193, 102, 0.3);
      font-size: 15px;
      cursor: pointer;
    }

    .btn-tambah:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(232, 193, 102, 0.4);
    }

    /* Table Container */
    .table-container {
      background: #FFFFFF;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
      border: 1px solid #E5E7EB;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    table th,
    table td {
      padding: 16px 20px;
      text-align: left;
      border-bottom: 1px solid #F3F4F6;
    }

    table th {
      background: linear-gradient(135deg, #F5D98E 0%, #F0CE7A 100%);
      font-family: 'Playfair Display', serif;
      font-size: 15px;
      font-weight: 700;
      color: #3D3D3D;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    table tbody tr {
      transition: all 0.2s ease;
    }

    table tbody tr:hover {
      background: #F9FAFB;
    }

    table tbody tr:last-child td {
      border-bottom: none;
    }

    table td {
      font-size: 14px;
      color: #4B5563;
      font-weight: 500;
    }

    /* Action Buttons */
    .action-buttons {
      display: flex;
      gap: 8px;
      align-items: center;
    }

    .btn-edit,
    .btn-hapus {
      padding: 8px 16px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      font-size: 13px;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      border: none;
      cursor: pointer;
    }

    .btn-edit {
      background: #F0CE7A;
      color: #3D3D3D;
    }

    .btn-edit:hover {
      background: #E8C166;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(240, 206, 122, 0.3);
    }

    .btn-hapus {
      background: #EF4444;
      color: #FFFFFF;
    }

    .btn-hapus:hover {
      background: #DC2626;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 60px 20px;
      color: #9CA3AF;
    }

    .empty-state-icon {
      font-size: 64px;
      margin-bottom: 16px;
      opacity: 0.5;
    }

    .empty-state p {
      font-size: 16px;
      font-weight: 500;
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

      .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
      }

      .page-header h2 {
        font-size: 26px;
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

      .table-container {
        overflow-x: auto;
      }

      table {
        min-width: 600px;
      }

      .page-header h2 {
        font-size: 22px;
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
      <h2>Kelola Produk Dodol Nanas Wonosari</h2>
      <a href="tambah_produk.php" class="btn-tambah">
        <span>➕</span>
        <span>Tambah Produk Baru</span>
      </a>
    </div>

    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th style="width: 60px;">No</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Deskripsi</th>
            <th style="width: 180px; text-align: center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php
        $conn = new mysqli("localhost", "pkke3676_dodolnanaswonosari", "dodolnanaswonosari", "pkke3676_dodolnanaswonosari");
        if ($conn->connect_error) { die("Koneksi gagal: " . $conn->connect_error); }

        $sql = "SELECT * FROM produk";
        $result = $conn->query($sql);
        $no = 1;

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "
                <tr>
                    <td>".$no++."</td>
                    <td><strong>".$row['nama_produk']."</strong></td>
                    <td><strong>Rp ".number_format($row['harga'],0,",",".")."</strong></td>
                    <td>".$row['deskripsi']."</td>
                    <td>
                        <div class='action-buttons' style='justify-content: center;'>
                            <a href='edit_produk.php?id={$row['id']}' class='btn-edit'>✏️ Edit</a>
                            <a href='hapus_produk.php?id={$row['id']}' class='btn-hapus' onclick=\"return confirm('Yakin ingin menghapus produk ini?')\">🗑️ Hapus</a>
                        </div>
                    </td>
                </tr>";
            }
        } else {
            echo "
            <tr>
                <td colspan='5'>
                    <div class='empty-state'>
                        <div class='empty-state-icon'>📦</div>
                        <p>Belum ada produk. Tambahkan produk pertama Anda!</p>
                    </div>
                </td>
            </tr>";
        }
        $conn->close();
        ?>
        </tbody>
      </table>
    </div>

    <footer>
      <strong>© 2025 Dodol Nanas Wonosari</strong> — Panel Admin Resmi
    </footer>
  </div>

  <script>
  function confirmHapus(event, nama, id) {
    event.preventDefault();
    Swal.fire({
      title: 'Yakin ingin menghapus?',
      text: `Produk "${nama}" akan dihapus secara permanen!`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#aaa',
      confirmButtonText: 'Ya, hapus!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = 'hapus_produk.php?id=' + id;
      }
    });
    return false;
  }
  </script>
</body>
</html>