<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'includes/db.php';
require 'includes/tracking.php';

echo "<h2>Testing Tracking System</h2>";

// Test koneksi database
if ($conn->connect_error) {
    die("❌ Koneksi database gagal: " . $conn->connect_error);
} else {
    echo "✅ Koneksi database berhasil<br><br>";
}

// Panggil fungsi tracking
echo "Memanggil trackVisitor()...<br>";
trackVisitor($conn);
echo "✅ trackVisitor() selesai<br><br>";

// Cek data di database
echo "<h3>Data di Tabel visitor_logs:</h3>";
$result = $conn->query("SELECT * FROM visitor_logs ORDER BY tanggal DESC LIMIT 10");

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
    echo "<tr style='background: #f0ce7a;'><th>ID</th><th>Tanggal</th><th>Jumlah Pengunjung</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['tanggal']}</td>";
        echo "<td><strong>{$row['jumlah_pengunjung']}</strong></td>";
        echo "</tr>";
    }
    
    echo "</table>";
} else {
    echo "❌ Tidak ada data di tabel visitor_logs";
}

echo "<br><br>";
echo "<button onclick='location.reload()'>🔄 Refresh untuk Test Lagi</button>";
?>