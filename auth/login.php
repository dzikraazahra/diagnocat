<?php
session_start();
if (isset($_SESSION['status']) && $_SESSION['status'] == "y") {
  if ($_SESSION['role'] == "admin") {
    header("Location: admin/dashboard.php");
    exit;
  } else {
    header("Location: user/konsultasi.php");
    exit;
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Login - DiagnoCat</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #fffbe6;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .login-container {
      background-color: #fff;
      padding: 30px;
      border: 2px solid #ffd700;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(255, 204, 0, 0.3);
      width: 320px;
    }

    h2 {
      text-align: center;
      color: #f1a500;
    }

    input,
    select {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ddd;
      border-radius: 5px;
    }

    button {
      background-color: #f1a500;
      color: white;
      border: none;
      padding: 10px;
      width: 100%;
      border-radius: 5px;
      cursor: pointer;
    }

    button:hover {
      background-color: #e0a800;
    }

    .msg {
      text-align: center;
      color: red;
      font-size: 14px;
    }
  </style>
</head>

<body>

  <div class="login-container">
    <h2>Login DiagnoCat 🐱</h2>

    <?php
    if (isset($_GET['msg']) && $_GET['msg'] == "n") {
      echo "<div class='msg'>Username atau password salah!</div>";
    }

    ?>

    <form action="auth/proses_login.php" method="POST">
      <input type="text" name="username" placeholder="Username" required>

      <input type="password" name="password" placeholder="Password" required>

      <select name="role" required>
        <option value="">Pilih Role</option>
        <option value="admin">Admin</option>
        <option value="pasien">Pasien</option>
      </select>

      <button type="submit" name="submit">Login</button>
    </form>
  </div>

</body>

</html>