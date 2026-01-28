<?php
session_start();
require 'db.php';
date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

// Pastikan ada id, kalau tidak kembalikan ke produk.php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
  header("Location: produk.php");
  exit;
}

// Ambil data produk (cek hasil query)
$result = $conn->query("SELECT * FROM produk WHERE id = $id");
if (!$result || $result->num_rows === 0) {
  // kalau produk tidak ditemukan, kembali ke daftar produk
  header("Location: produk.php");
  exit;
}
$data = $result->fetch_assoc();

// notifikasi
$notif = "";
$notif_type = ""; // 'success' atau 'error'

// Proses simpan ketika tombol disubmit
if (isset($_POST['simpan'])) {
    // ambil dan escape input
    $nama = $conn->real_escape_string($_POST['nama'] ?? '');
    $harga = $conn->real_escape_string($_POST['harga'] ?? '');
    $deskripsi = $conn->real_escape_string($_POST['deskripsi'] ?? '');
    $gambar = $data['gambar'] ?? '';

    // jika ada file gambar baru
    if (!empty($_FILES['gambar']['name'])) {
      $targetDir = "uploads/";
      if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
      $fileName = time() . "_" . basename($_FILES["gambar"]["name"]);
      $targetFile = $targetDir . $fileName;
      if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetFile)) {
        $gambar = $conn->real_escape_string($targetFile);
      }
    }

    // update query
    $sql = "UPDATE produk SET nama_produk='$nama', harga='$harga', deskripsi='$deskripsi', gambar='$gambar' WHERE id='$id'";
    if ($conn->query($sql)) {
      // catat ke laporan dengan waktu sekarang
      $tanggal = date('Y-m-d H:i:s');
      $conn->query("INSERT INTO laporan (aktivitas, deskripsi, jenis, tanggal) VALUES 
        ('Edit Produk', 'Admin mengedit produk bernama $nama', 'edit', '$tanggal')");

      $notif = "✅ Data produk berhasil disimpan! — Mengalihkan ke halaman produk...";
      $notif_type = "success";

      // refresh $data supaya form menampilkan nilai terbaru (opsional)
      $result = $conn->query("SELECT * FROM produk WHERE id = $id");
      $data = $result->fetch_assoc();
    } else {
      $notif = "❌ Gagal menyimpan data produk: " . $conn->error;
      $notif_type = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit Produk | Dodol Nanas Wonosari</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Roboto+Slab:wght@400;500&display=swap" rel="stylesheet">
  <style>
    *{margin:0;padding:0;box-sizing:border-box}
    body{
      font-family:'Roboto Slab', serif;
      background: linear-gradient(135deg,#fff6d3,#ffe7a2,#ffd874);
      background-size:300% 300%;
      animation:bgMove 12s ease infinite;
      color:#333; display:flex; height:100vh; overflow:hidden;
    }
    @keyframes bgMove{0%{background-position:0% 50%}50%{background-position:100% 50%}100%{background-position:0% 50%}}
    .sidebar{
      width:260px;
      background:rgba(255,255,255,0.3);
      backdrop-filter:blur(25px);
      box-shadow:8px 0 25px rgba(0,0,0,0.08);
      padding:30px 25px;
      display:flex; flex-direction:column; justify-content:space-between;
      border-right:1px solid rgba(255,255,255,0.3);
      position:fixed; left:0; top:0; bottom:0;
    }
    .sidebar h1{font-family:'Playfair Display',serif;font-size:1.6rem;margin-bottom:40px;color:#3a3a3a}
    .menu{display:flex;flex-direction:column;gap:15px}
    .menu a{ text-decoration:none;color:#333;padding:12px 15px;border-radius:12px;transition:.3s;font-weight:500;background:rgba(255,255,255,0.2);border:1px solid rgba(255,255,255,0.3);display:block }
    .menu a:hover,.menu a.active{background:linear-gradient(120deg,#ffd23f,#ffca3a);color:#3a3a3a;box-shadow:0 8px 20px rgba(255,210,63,0.3);transform:translateX(5px)}
    .logout{text-align:center}
    .logout a{display:inline-block;padding:10px 20px;background:linear-gradient(120deg,#ffd23f,#ffca3a);border-radius:10px;color:#333;font-weight:600;text-decoration:none;box-shadow:0 5px 15px rgba(255,210,63,0.3)}
    .main{margin-left:260px;padding:60px;width:calc(100% - 260px);overflow-y:auto;text-align:center}
    h2{font-family:'Playfair Display',serif;font-size:2rem;margin-bottom:25px;color:#333;animation:fadeInDown 1s ease-out}
    @keyframes fadeInDown{from{opacity:0;transform:translateY(-30px)}to{opacity:1;transform:translateY(0)}}
    form{background:rgba(255,255,255,0.4);backdrop-filter:blur(25px);border:1px solid rgba(255,255,255,0.5);border-radius:25px;padding:35px 40px;box-shadow:0 20px 40px rgba(0,0,0,0.1);max-width:650px;margin:0 auto 50px;text-align:left;position:relative}
    .notif{border-radius:10px;padding:10px 15px;margin-bottom:20px;text-align:center;font-weight:500;animation:fadeIn .5s}
    .notif.success{background:#fff3cd;color:#856404;border:1px solid #ffeeba}
    .notif.error{background:#f8d7da;color:#721c24;border:1px solid #f5c6cb}
    label{display:block;margin-bottom:8px;font-weight:600;color:#444}
    input,textarea{width:100%;padding:10px;border-radius:10px;border:1px solid rgba(0,0,0,0.1);margin-bottom:18px;font-family:'Roboto Slab',serif;font-size:.95rem}
    textarea{resize:none;height:100px}
    .btn{background:linear-gradient(120deg,#ffd23f,#ffca3a);border:none;color:#333;font-weight:600;padding:12px 25px;border-radius:12px;cursor:pointer;box-shadow:0 10px 25px rgba(255,210,63,0.3);display:block;margin:0 auto}
    .btn:hover{transform:translateY(-3px);background:linear-gradient(120deg,#ffe773,#ffd23f)}
    footer{margin-top:40px;text-align:center;color:#777;font-size:.85rem}
  </style>
</head>
<body>
  <div class="sidebar">
    <div>
      <h1>Dodol Nanas</h1>
      <div class="menu">
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="produk.php" class="active">📦 Kelola Produk</a>
        <a href="seo.php">⚙️ Konten SEO</a>
        <a href="laporan.php">📊 Laporan</a>
      </div>
    </div>
    <div class="logout"><a href="logout.php">🚪 Keluar</a></div>
  </div>

  <div class="main">
    <h2>Edit Produk</h2>

    <?php if (!empty($notif)): ?>
        <div class="notif <?= $notif_type === 'success' ? 'success' : 'error' ?>">
          <?= $notif ?>
        </div>

        <?php if ($notif_type === 'success'): // redirect setelah 2 detik ?>
          <script>
            setTimeout(function(){
              window.location.href = 'produk.php';
            }, 2000);
          </script>
        <?php endif; ?>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= (int)$data['id'] ?>">

      <label>Nama Produk:</label>
      <input type="text" name="nama" value="<?= htmlspecialchars($data['nama_produk'] ?? '') ?>" required>

      <label>Deskripsi:</label>
      <textarea name="deskripsi" required><?= htmlspecialchars($data['deskripsi'] ?? '') ?></textarea>

      <label>Harga (Rp):</label>
      <input type="number" name="harga" value="<?= htmlspecialchars($data['harga'] ?? '') ?>" required>

      <label>Gambar Produk (opsional):</label>
      <input type="file" name="gambar" accept="image/*">
      <?php if (!empty($data['gambar'])): ?>
        <p style="margin-top:8px"><small>Gambar saat ini:</small><br>
        <img src="<?= htmlspecialchars($data['gambar']) ?>" alt="gambar" width="100" style="border-radius:10px;margin-top:5px;"></p>
      <?php endif; ?>

      <button type="submit" name="simpan" class="btn">💾 Simpan Perubahan</button>
    </form>

    <footer>© 2025 Dodol Nanas Wonosari — Panel Admin Resmi</footer>
  </div>
</body>
</html>
