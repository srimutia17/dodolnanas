<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// =========================================================
// LOGIKA PHP UNTUK KELOLA SEO
// =========================================================

require 'db.php'; 
$page_id = 'home'; 
$status_message = '';

// --- 1. PROSES UPDATE (POST REQUEST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_title       = mysqli_real_escape_string($conn, $_POST['title']);
    $new_description = mysqli_real_escape_string($conn, $_POST['description']);
    $new_keywords    = mysqli_real_escape_string($conn, $_POST['keywords']);

    $query_update = "
        UPDATE seo SET 
            title       = '$new_title', 
            description = '$new_description', 
            keywords    = '$new_keywords'
        WHERE page = '$page_id'
    ";

    if (mysqli_query($conn, $query_update)) {
        $status_message = '✅ Perubahan SEO berhasil disimpan!';
    } else {
        $status_message = '❌ Error saat menyimpan perubahan: ' . mysqli_error($conn);
    }
}

// --- 2. AMBIL DATA SEO TERBARU ---
$seo_data = [
    'title'       => '',
    'description' => '',
    'keywords'    => ''
];

$query_select = "SELECT title, description, keywords FROM seo WHERE page = '$page_id' LIMIT 1";
$result_select = mysqli_query($conn, $query_select);

if ($result_select && mysqli_num_rows($result_select) > 0) {
    $seo_data = mysqli_fetch_assoc($result_select);
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konten SEO | Dodol Nanas Wonosari</title>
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
            line-height: 1.6;
        }

        /* SEO Info Cards */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .info-card {
            background: linear-gradient(135deg, #EEF2FF 0%, #E0E7FF 100%);
            border: 1px solid #C7D2FE;
            border-radius: 12px;
            padding: 20px;
            display: flex;
            align-items: start;
            gap: 14px;
        }

        .info-icon {
            font-size: 32px;
            flex-shrink: 0;
        }

        .info-content h4 {
            font-size: 15px;
            font-weight: 700;
            color: #1E40AF;
            margin-bottom: 6px;
        }

        .info-content p {
            font-size: 13px;
            color: #4338CA;
            line-height: 1.5;
        }

        /* Form Container */
        .form-container {
            max-width: 900px;
        }

        .form-card {
            background: #FFFFFF;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            border: 1px solid #E5E7EB;
        }

        /* Status Message */
        .status-message {
            padding: 16px 20px;
            margin-bottom: 28px;
            border-radius: 12px;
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

        .status-success {
            background: #D1FAE5;
            color: #065F46;
            border: 1px solid #A7F3D0;
        }

        .status-error {
            background: #FEE2E2;
            color: #991B1B;
            border: 1px solid #FECACA;
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 28px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: #2D2D2D;
            margin-bottom: 8px;
            font-family: 'Roboto Slab', serif;
        }

        .form-group .label-helper {
            font-size: 13px;
            color: #6B6B6B;
            font-weight: 400;
            margin-left: 4px;
        }

        .char-counter {
            font-size: 12px;
            color: #9CA3AF;
            margin-top: 6px;
            text-align: right;
        }

        .char-counter.warning {
            color: #F59E0B;
        }

        .char-counter.error {
            color: #EF4444;
        }

        .form-group input[type="text"],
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

            .info-grid {
                grid-template-columns: 1fr;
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
            <a href="produk.php">
                <span class="menu-icon">📦</span>
                <span>Kelola Produk</span>
            </a>
            <a href="seo.php" class="active">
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
            <h2>Optimasi SEO Website</h2>
            <p>Tingkatkan visibilitas website Dodol Nanas Wonosari di mesin pencari dengan mengoptimalkan meta tags</p>
        </div>

        <!-- SEO Info Cards -->
        <div class="info-grid">
            <div class="info-card">
                <div class="info-icon">🎯</div>
                <div class="info-content">
                    <h4>Meta Title</h4>
                    <p>Maksimal 60 karakter. Judul yang muncul di hasil pencarian Google</p>
                </div>
            </div>
            <div class="info-card">
                <div class="info-icon">📝</div>
                <div class="info-content">
                    <h4>Meta Description</h4>
                    <p>Maksimal 160 karakter. Deskripsi singkat website Anda</p>
                </div>
            </div>
            <div class="info-card">
                <div class="info-icon">🔑</div>
                <div class="info-content">
                    <h4>Keywords</h4>
                    <p>Kata kunci yang relevan, pisahkan dengan koma</p>
                </div>
            </div>
        </div>

        <div class="form-container">
            <?php if ($status_message): ?>
                <?php 
                    $is_success   = strpos($status_message, '✅') !== false;
                    $status_class = $is_success ? 'status-success' : 'status-error';
                ?>
                <div class="status-message <?= $status_class ?>">
                    <?= $status_message ?>
                </div>
            <?php endif; ?>

            <div class="form-card">
                <form method="POST" action="seo.php">
                    <div class="form-group">
                        <label for="title">
                            Meta Title
                            <span class="label-helper">(Judul Halaman)</span>
                        </label>
                        <input 
                            type="text" 
                            id="title" 
                            name="title"
                            value="<?= htmlspecialchars($seo_data['title']) ?>"
                            placeholder="Contoh: Dodol Nanas Wonosari | Oleh-oleh Khas Bengkalis"
                            maxlength="60"
                            oninput="updateCounter('title', 60)"
                        >
                        <div class="char-counter" id="title-counter">0 / 60 karakter</div>
                    </div>

                    <div class="form-group">
                        <label for="description">
                            Meta Description
                            <span class="label-helper">(Deskripsi Website)</span>
                        </label>
                        <textarea 
                            id="description" 
                            name="description"
                            placeholder="Tulis deskripsi singkat tentang Dodol Nanas, maksimal 160 karakter..."
                            maxlength="160"
                            oninput="updateCounter('description', 160)"
                        ><?= htmlspecialchars($seo_data['description']) ?></textarea>
                        <div class="char-counter" id="description-counter">0 / 160 karakter</div>
                    </div>

                    <div class="form-group">
                        <label for="keywords">
                            Keywords
                            <span class="label-helper">(Kata Kunci)</span>
                        </label>
                        <input 
                            type="text" 
                            id="keywords" 
                            name="keywords"
                            value="<?= htmlspecialchars($seo_data['keywords']) ?>"
                            placeholder="Contoh: dodol nanas wonosari, oleh-oleh khas Bengkalis, dodol tradisional"
                        >
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <span>💾</span>
                            <span>Simpan Perubahan SEO</span>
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
        // Character counter
        function updateCounter(fieldId, maxLength) {
            const field = document.getElementById(fieldId);
            const counter = document.getElementById(fieldId + '-counter');
            const length = field.value.length;
            
            counter.textContent = length + ' / ' + maxLength + ' karakter';
            
            // Update color based on length
            counter.classList.remove('warning', 'error');
            if (length >= maxLength) {
                counter.classList.add('error');
            } else if (length >= maxLength * 0.8) {
                counter.classList.add('warning');
            }
        }

        // Initialize counters on page load
        window.onload = function() {
            updateCounter('title', 60);
            updateCounter('description', 160);
        };
    </script>
</body>
</html>