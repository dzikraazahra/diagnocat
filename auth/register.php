<?php
include '../config/config.php';

$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role = 'pasien';

// Cek apakah username sudah ada
$cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
if (mysqli_num_rows($cek) > 0) {
  echo "<script>alert('Username sudah terdaftar!'); window.location.href='../index.php';</script>";
  exit;
}

// Simpan ke database
$query = mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')");
if ($query) {
  echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location.href='../index.php';</script>";
} else {
  echo "<script>alert('Registrasi gagal!'); window.location.href='../index.php';</script>";
}
