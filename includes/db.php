<?php
// $host = "localhost";
// $user = "pkke3676_dodolnanaswonosari";
// $pass = "dodolnanaswonosari";
// $db   = "pkke3676_dodolnanaswonosari"; // pastikan ini sama dengan di phpMyAdmin kamu


$host = "localhost";
$user = "root";
$pass = "";
$db   = "dodolnanas_db"; // pastikan ini sama dengan di phpMyAdmin kamu

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}
?>
