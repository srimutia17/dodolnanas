<?php
// includes/tracking.php
function trackVisitor($conn) {
    $tanggal = date('Y-m-d');
    
    // Cek apakah sudah ada data hari ini
    $check = $conn->query("SELECT id, jumlah_pengunjung FROM visitor_logs WHERE tanggal = '$tanggal'");
    
    if ($check && $check->num_rows > 0) {
        // Update jumlah pengunjung hari ini
        $conn->query("UPDATE visitor_logs SET jumlah_pengunjung = jumlah_pengunjung + 1 WHERE tanggal = '$tanggal'");
    } else {
        // Insert data baru untuk hari ini
        $conn->query("INSERT INTO visitor_logs (tanggal, jumlah_pengunjung) VALUES ('$tanggal', 1)");
    }
}
?>