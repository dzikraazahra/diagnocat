<?php
session_start();
if ($_SESSION['status'] != "y" || $_SESSION['role'] != "admin") {
  header("Location: ../index.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin - DiagnoCat</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
    }

    .sidebar {
      position: fixed;
      width: 220px;
      height: 100vh;
      background-color: #ffcc00;
      padding-top: 30px;
      box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
    }

    .sidebar h2 {
      text-align: center;
      color: #333;
      margin-bottom: 30px;
    }

    .sidebar a {
      display: block;
      padding: 12px 20px;
      color: #333;
      text-decoration: none;
      transition: 0.2s;
    }

    .sidebar a:hover {
      background-color: #fff5b3;
    }

    .content {
      margin-left: 220px;
      padding: 30px;
    }
  </style>
</head>

<body>

  <div class="sidebar">
    <h2>DiagnoCat 🐱</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="gejala.php">Gejala</a>
    <a href="penyakit.php">Penyakit</a>
    <a href="basis_pengetahuan.php">Basis Pengetahuan</a>
    <a href="riwayat.php">Riwayat Konsultasi</a>
    <a href="../auth/logout.php">Logout</a>
  </div>

  <div class="content">
    <h1>Selamat Datang, <?php echo $_SESSION['username']; ?>!</h1>
    <p>Ini adalah halaman dashboard admin DiagnoCat. Silakan pilih menu di samping kiri.</p>
  </div>

</body>

</html>