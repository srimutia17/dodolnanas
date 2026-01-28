<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Logout</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>
Swal.fire({
  title: "Yakin ingin logout?",
  text: "Sesi admin kamu akan berakhir.",
  icon: "warning",
  showCancelButton: true,
  confirmButtonColor: "#3085d6",
  cancelButtonColor: "#d33",
  confirmButtonText: "Ya, logout",
  cancelButtonText: "Batal"
}).then((result) => {
  if (result.isConfirmed) {
    // kalau dikonfirmasi, hapus session dan redirect ke login.php
    window.location.href = "logout_proses.php";
  } else {
    // kalau dibatalkan, kembali ke dashboard
    window.location.href = "dashboard.php";
  }
});
</script>

</body>
</html>
