<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}
include 'db.php';

// =========================================
// AMBIL DATA GRAFIK PENGUNJUNG
// =========================================
$labels = [];
$dataPengunjung = [];

$q = $conn->query("SELECT tanggal, jumlah_pengunjung FROM visitor_logs ORDER BY tanggal ASC");

while ($row = $q->fetch_assoc()) {
    $labels[] = $row['tanggal'];
    $dataPengunjung[] = (int)$row['jumlah_pengunjung'];
}

// Hitung total dan rata-rata pengunjung
$totalPengunjung = array_sum($dataPengunjung);
$rataPengunjung = count($dataPengunjung) > 0 ? round($totalPengunjung / count($dataPengunjung)) : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan | Dodol Nanas Wonosari</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Roboto+Slab:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Roboto Slab', serif;
      background: #F5F5F3;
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
      background: #F5F5F3;
    }

    .page-header {
      margin-bottom: 40px;
    }

    .page-header h2 {
      font-family: 'Playfair Display', serif;
      font-size: 36px;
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

    /* Stats Grid */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 24px;
      margin-bottom: 40px;
    }

    .stat-card {
      background: #FFFFFF;
      border-radius: 16px;
      padding: 24px;
      border: 1px solid #E5E7EB;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
      position: relative;
      overflow: hidden;
    }

    .stat-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 4px;
      height: 100%;
      background: linear-gradient(180deg, #F0CE7A 0%, #E8C166 100%);
    }

    .stat-icon {
      width: 48px;
      height: 48px;
      background: linear-gradient(135deg, #F5D98E 0%, #F0CE7A 100%);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      margin-bottom: 16px;
      box-shadow: 0 4px 12px rgba(240, 206, 122, 0.3);
    }

    .stat-label {
      font-size: 13px;
      font-weight: 600;
      color: #6B6B6B;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 8px;
    }

    .stat-value {
      font-family: 'Playfair Display', serif;
      font-size: 32px;
      font-weight: 700;
      color: #1A1A1A;
    }

    /* Report Box */
    .report-box {
      background: #FFFFFF;
      border-radius: 16px;
      padding: 40px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
      border: 1px solid #E5E7EB;
      margin-bottom: 32px;
    }

    .report-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 32px;
      padding-bottom: 20px;
      border-bottom: 2px solid #F3F4F6;
    }

    .report-header h3 {
      font-family: 'Playfair Display', serif;
      font-size: 24px;
      font-weight: 700;
      color: #1A1A1A;
      letter-spacing: -0.3px;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .report-icon {
      font-size: 28px;
    }

    /* Chart Container */
    .chart-wrapper {
      position: relative;
      height: 400px;
      margin-bottom: 28px;
    }

    /* Download Button */
    .download-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 14px 28px;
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
      font-family: 'Roboto Slab', serif;
    }

    .download-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(232, 193, 102, 0.4);
    }

    /* Table */
    .table-wrapper {
      overflow-x: auto;
      border-radius: 12px;
      border: 1px solid #E5E7EB;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: #FFFFFF;
    }

    table th,
    table td {
      padding: 18px 24px;
      text-align: left;
      border-bottom: 1px solid #F3F4F6;
    }

    table th {
      background: linear-gradient(135deg, #F5F5F3 0%, #EFEFED 100%);
      font-family: 'Roboto Slab', serif;
      font-size: 13px;
      font-weight: 700;
      color: #4B5563;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      text-align: center;
    }

    table tbody tr {
      transition: all 0.2s ease;
    }

    table tbody tr:hover {
      background: #FAFAF9;
    }

    table tbody tr:last-child td {
      border-bottom: none;
    }

    table td {
      font-size: 14px;
      color: #1F2937;
      font-weight: 500;
      text-align: center;
    }

    table td:first-child {
      font-weight: 700;
      color: #6B6B6B;
    }

    /* Badge */
    .badge {
      padding: 8px 16px;
      border-radius: 8px;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 13px;
      text-transform: capitalize;
      letter-spacing: 0.3px;
    }

    .tambah {
      background: #D1FAE5;
      color: #065F46;
      border: 1px solid #A7F3D0;
    }

    .edit {
      background: #DBEAFE;
      color: #1E40AF;
      border: 1px solid #BFDBFE;
    }

    .hapus {
      background: #FEE2E2;
      color: #991B1B;
      border: 1px solid #FECACA;
    }

    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 80px 20px;
      color: #9CA3AF;
    }

    .empty-state-icon {
      font-size: 80px;
      margin-bottom: 20px;
      opacity: 0.4;
    }

    .empty-state p {
      font-size: 16px;
      font-weight: 500;
      color: #6B7280;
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
        font-size: 28px;
      }

      .report-box {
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

      .report-box {
        padding: 24px 20px;
      }

      .page-header h2 {
        font-size: 24px;
      }

      .stats-grid {
        grid-template-columns: 1fr;
      }

      .report-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
      }

      .chart-wrapper {
        height: 300px;
      }

      table {
        min-width: 700px;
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
      <a href="seo.php">
        <span class="menu-icon">⚙️</span>
        <span>Konten SEO</span>
      </a>
      <a href="laporan.php" class="active">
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
      <h2>Laporan & Analytics</h2>
      <p>Monitor performa website dan aktivitas pengelolaan secara real-time</p>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon">👥</div>
        <div class="stat-label">Total Pengunjung</div>
        <div class="stat-value"><?php echo number_format($totalPengunjung); ?></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">📊</div>
        <div class="stat-label">Rata-rata Harian</div>
        <div class="stat-value"><?php echo number_format($rataPengunjung); ?></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">📅</div>
        <div class="stat-label">Total Hari</div>
        <div class="stat-value"><?php echo count($dataPengunjung); ?></div>
      </div>
    </div>

    <!-- ===================== -->
    <!-- GRAFIK PENGUNJUNG -->
    <!-- ===================== -->
    <div class="report-box">
      <div class="report-header">
        <h3>
          <span class="report-icon">📈</span>
          <span>Grafik Pengunjung Website</span>
        </h3>
        <button class="download-btn" onclick="unduhPDF()">
          <span>⬇️</span>
          <span>Unduh PDF</span>
        </button>
      </div>

      <div class="chart-wrapper">
        <canvas id="grafikPengunjung"></canvas>
      </div>
    </div>

    <!-- ===================== -->
    <!-- TABEL AKTIVITAS ADMIN -->
    <!-- ===================== -->
    <div class="report-box">
      <div class="report-header">
        <h3>
          <span class="report-icon">📋</span>
          <span>Riwayat Aktivitas Admin</span>
        </h3>
      </div>
      
      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th style="width: 80px;">No</th>
              <th style="width: 180px;">Tanggal & Waktu</th>
              <th style="width: 160px;">Aktivitas</th>
              <th>Deskripsi</th>
            </tr>
          </thead>

          <tbody>
            <?php
            $result = $conn->query("SELECT * FROM laporan ORDER BY id DESC");
            $no = 1;

            if ($result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {

                echo "<tr>";
                echo "<td>{$no}</td>";

                $tanggal = !empty($row['tanggal']) ? date('d M Y, H:i', strtotime($row['tanggal'])) : '-';
                echo "<td>{$tanggal}</td>";

                $aktivitas = strtolower($row['aktivitas'] ?? '');
                $kelas = '';
                $icon = '';
                if (strpos($aktivitas, 'tambah') !== false) {
                  $kelas = 'tambah';
                  $icon = '➕';
                }
                elseif (strpos($aktivitas, 'edit') !== false) {
                  $kelas = 'edit';
                  $icon = '✏️';
                }
                elseif (strpos($aktivitas, 'hapus') !== false) {
                  $kelas = 'hapus';
                  $icon = '🗑️';
                }

                echo "<td><span class='badge {$kelas}'>{$icon} " . htmlspecialchars($row['aktivitas'] ?? '-') . "</span></td>";
                echo "<td style='text-align: left;'>" . htmlspecialchars($row['deskripsi'] ?? '-') . "</td>";
                echo "</tr>";

                $no++;
              }
            } else {
              echo "
              <tr>
                  <td colspan='4'>
                      <div class='empty-state'>
                          <div class='empty-state-icon'>📊</div>
                          <p>Belum ada aktivitas tercatat</p>
                      </div>
                  </td>
              </tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    // Debug: Cek data
    console.log('Labels:', <?= json_encode($labels); ?>);
    console.log('Data:', <?= json_encode($dataPengunjung); ?>);

    const labels = <?= json_encode($labels); ?>;
    const dataPengunjung = <?= json_encode($dataPengunjung); ?>;

    // Cek apakah ada data
    if (labels.length === 0 || dataPengunjung.length === 0) {
        console.warn('Tidak ada data untuk grafik!');
        document.querySelector('.chart-wrapper').innerHTML = '<div class="empty-state"><div class="empty-state-icon">📊</div><p>Belum ada data pengunjung</p></div>';
    } else {
        new Chart(document.getElementById('grafikPengunjung'), {
    type: 'bar',  // ← UBAH DARI 'line' JADI 'bar'
    data: {
        labels: labels,
        datasets: [{
            label: 'Jumlah Pengunjung',
            data: dataPengunjung,
            backgroundColor: function(context) {
                const chart = context.chart;
                const {ctx, chartArea} = chart;
                if (!chartArea) return 'rgba(240, 206, 122, 0.85)';
                
                const gradient = ctx.createLinearGradient(0, chartArea.bottom, 0, chartArea.top);
                gradient.addColorStop(0, 'rgba(232, 193, 102, 0.6)');
                gradient.addColorStop(0.5, 'rgba(240, 206, 122, 0.8)');
                gradient.addColorStop(1, 'rgba(245, 217, 142, 0.95)');
                return gradient;
            },
            borderColor: 'rgba(232, 193, 102, 1)',
            borderWidth: 2,
            borderRadius: 8,
            borderSkipped: false,
            hoverBackgroundColor: 'rgba(232, 193, 102, 0.95)',
            hoverBorderColor: 'rgba(61, 61, 61, 0.8)',
            hoverBorderWidth: 3,
            barPercentage: 0.7,
            categoryPercentage: 0.85
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
            mode: 'index',
            intersect: false
        },
        plugins: {
            legend: {
                display: true,
                position: 'top',
                align: 'start',
                labels: {
                    font: {
                        family: "'Roboto Slab', serif",
                        size: 14,
                        weight: 600
                    },
                    padding: 16,
                    usePointStyle: true,
                    pointStyle: 'rectRounded',
                    color: '#3D3D3D',
                    boxWidth: 12,
                    boxHeight: 12
                }
            },
            tooltip: {
                enabled: true,
                backgroundColor: 'rgba(26, 26, 26, 0.96)',
                titleColor: '#F5D98E',
                bodyColor: '#FFFFFF',
                borderColor: 'rgba(240, 206, 122, 0.6)',
                borderWidth: 2,
                padding: 16,
                displayColors: true,
                boxWidth: 10,
                boxHeight: 10,
                boxPadding: 8,
                titleFont: {
                    family: "'Roboto Slab', serif",
                    size: 14,
                    weight: 700
                },
                bodyFont: {
                    family: "'Roboto Slab', serif",
                    size: 13,
                    weight: 500
                },
                callbacks: {
                    title: function(tooltipItems) {
                        return '📅 ' + tooltipItems[0].label;
                    },
                    label: function(context) {
                        return '👥 Pengunjung: ' + context.parsed.y.toLocaleString('id-ID') + ' orang';
                    }
                },
                cornerRadius: 10
            }
        },
        scales: {
            y: { 
                beginAtZero: true,
                grace: '5%',
                grid: {
                    color: 'rgba(107, 107, 107, 0.08)',
                    drawBorder: false,
                    lineWidth: 1
                },
                border: {
                    display: false
                },
                ticks: {
                    font: {
                        family: "'Roboto Slab', serif",
                        size: 12,
                        weight: 500
                    },
                    color: '#6B6B6B',
                    padding: 10,
                    callback: function(value) {
                        return value.toLocaleString('id-ID');
                    }
                },
                title: {
                    display: true,
                    text: 'Jumlah Pengunjung',
                    font: {
                        family: "'Roboto Slab', serif",
                        size: 12,
                        weight: 600
                    },
                    color: '#3D3D3D',
                    padding: {top: 0, bottom: 10}
                }
            },
            x: {
                grid: {
                    display: false,
                    drawBorder: false
                },
                border: {
                    display: false
                },
                ticks: {
                    font: {
                        family: "'Roboto Slab', serif",
                        size: 11,
                        weight: 500
                    },
                    color: '#6B6B6B',
                    maxRotation: 45,
                    minRotation: 45,
                    padding: 8
                },
                title: {
                    display: true,
                    text: 'Tanggal',
                    font: {
                        family: "'Roboto Slab', serif",
                        size: 12,
                        weight: 600
                    },
                    color: '#3D3D3D',
                    padding: {top: 10, bottom: 0}
                }
            }
        },
        animation: {
            duration: 1200,
            easing: 'easeInOutQuart'
        }
    }
});
    }
  </script>

  <script>
  function unduhPDF() {
      const canvas = document.getElementById('grafikPengunjung');
      const gambar = canvas.toDataURL('image/png');

      const form = document.createElement('form');
      form.method = "POST";
      form.action = "laporan_pdf.php";

      const input = document.createElement('input');
      input.type = "hidden";
      input.name = "gambar_chart";
      input.value = gambar;

      form.appendChild(input);
      document.body.appendChild(form);

      form.submit();
  }
  </script>
</body>
</html>