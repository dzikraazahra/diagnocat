<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>DiagnoCat - Sistem Pakar Penyakit Kucing</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
  <div class="container">
    <div class="branding">
      <img src="assets/img/logo.png" alt="DiagnoCat" class="logo">
      <h1>DiagnoCat</h1>
      <p>Sistem Pakar Penyakit Kucing</p>
    </div>

    <div class="form-box">
      <div class="tab">
        <button class="tab-btn active" onclick="showForm('login')">Login</button>
        <button class="tab-btn" onclick="showForm('register')">Register</button>
      </div>

      <div id="login-form" class="form active">
        <form action="auth/proses_login.php" method="POST">
          <label>Username:</label>
          <input type="text" name="username" required>
          <label>Password:</label>
          <input type="password" name="password" required>
          <label>Login sebagai:</label>
          <select name="role" required>
            <option value="admin">Admin</option>
            <option value="pasien">Pasien</option>
          </select>
          <button type="submit" name="submit">Login</button>
        </form>
      </div>

      <div id="register-form" class="form">
        <form action="auth/register.php" method="POST">
          <label>Username:</label>
          <input type="text" name="username" required>
          <label>Password:</label>
          <input type="password" name="password" required>
          <button type="submit" name="submit">Register</button>
        </form>
      </div>
    </div>
  </div>

  <script src="assets/js/script.js"></script>
</body>

</html>