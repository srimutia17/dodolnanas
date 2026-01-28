<?php
session_start();
require 'db.php';
date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Ambil nama produk sebelum dihapus
    $result = $conn->query("SELECT nama_produk FROM produk WHERE id = '$id'");
    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc();
        $nama = $data['nama_produk'];

        // Simpan waktu lengkap (tanggal + jam)
        $tanggal = date('Y-m-d H:i:s');

        // Catat ke tabel laporan dengan jam lengkap
        $conn->query("INSERT INTO laporan (aktivitas, deskripsi, jenis, tanggal) VALUES (
            'Hapus Produk',
            'Admin menghapus produk bernama $nama',
            'hapus',
            '$tanggal'
        )");

        // Hapus produk
        $conn->query("DELETE FROM produk WHERE id='$id'");

        echo "
        <script>
            window.location.href='produk.php';
        </script>";
    } else {
        echo "
        <script>
            window.location.href='produk.php';
        </script>";
    }
} else {
    header('Location: produk.php');
    exit;
}
?>
