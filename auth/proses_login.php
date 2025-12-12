<?php
session_start();
include('../config/config.php');

if (isset($_POST['login'])) {
  $username = mysqli_real_escape_string($conn, $_POST['username']);
  $password = mysqli_real_escape_string($conn, $_POST['password']);

  // Query untuk mengecek username dan password
  $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
  $result = mysqli_query($conn, $sql);

  if (mysqli_num_rows($result) == 1) {
    // Login sukses
    $user = mysqli_fetch_assoc($result);
    // Mengecek apakah password yang dimasukkan cocok dengan yang ada di database
    if (password_verify($password, $user['password'])) {
      // Login sukses, simpan session
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['username'] = $user['username'];
    }

    // Arahkan ke dashboard atau halaman sesuai role
    if ($user['role'] == 'admin') {
      header('Location: ../admin/dashboard.php');
    } else {
      header('Location: ../user/konsultasi.php');
    }
  } else {
    echo "Username atau password salah.";
  }
}
