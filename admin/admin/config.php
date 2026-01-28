<?php
date_default_timezone_set('Asia/Jakarta');

$host = "localhost";
$user = "pkke3676_dodolnanaswonosari";
$pass = "dodolnanaswonosari";
$db   = "pkke3676_dodolnanaswonosari";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
