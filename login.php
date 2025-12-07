<?php
session_start();
include 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $query = "SELECT * FROM users WHERE email = '$email'";
  $result = mysqli_query($conn, $query);

  if (mysqli_num_rows($result) == 1) {
    $user = mysqli_fetch_assoc($result);

    if (password_verify($password, $user['password'])) {
      $_SESSION['user'] = $user;

      // Arahkan sesuai role
      if ($user['role'] == 'admin') {
        header("Location: admin/dashboard.php");
      } elseif ($user['role'] == 'user') {
        header("Location: index.php");
      } else {
        $error = "Role tidak dikenali.";
      }
      exit;
    } else {
      $error = "Password salah!";
    }
  } else {
    $error = "Email tidak ditemukan!";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login - SewaGedung PNP</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #ffcc80, #f57c00);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', sans-serif;
      overflow: hidden;
    }

    .login-card {
      background-color: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      animation: fadeIn 1s ease-in-out;
      width: 100%;
      max-width: 400px;
      z-index: 2;
    }

    .btn-orange {
      background-color: #f57c00;
      color: white;
      font-weight: bold;
      border: none;
    }

    .btn-orange:hover {
      background-color: #e65100;
    }

    .logo-ti {
      position: absolute;
      top: 100px;
      width: 100%;
      text-align: center;
      z-index: 2;
    }

    .logo-ti h1 {
      font-size: 2.5rem;
      font-weight: bold;
      color: #fff;
      letter-spacing: 2px;
      animation: glow 2s ease-in-out infinite, slideIn 1s ease-out;
    }

    @keyframes glow {
      0%, 100% {
        text-shadow: 0 0 10px #f57c00, 0 0 20px #ff9800, 0 0 30px #f57c00;
      }
      50% {
        text-shadow: 0 0 5px #f57c00, 0 0 10px #ff9800, 0 0 15px #f57c00;
      }
    }

    @keyframes slideIn {
      from { opacity: 0; transform: translateY(-30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .banner-container {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 80px;
      overflow: hidden;
      background-color: #fff3e0;
      z-index: 3;
      border-bottom: 2px solid #f57c00;
    }

    .banner-slide {
      position: absolute;
      height: 80px;
      animation: slideBanner 20s linear infinite;
    }

    @keyframes slideBanner {
      0% { left: 100%; }
      100% { left: -100%; }
    }
  </style>
</head>
<body>

<!-- Banner Berjalan -->
<div class="banner-container">
  <img src="bannerpnp1.png" alt="Banner PNP" class="banner-slide">
</div>

<!-- Logo TI -->
<div class="logo-ti">
  <h1>PINJAMIN GEDUNGNYA DONG PNP</h1>
</div>

<!-- Form Login -->
<div class="login-card">
  <h3 class="text-center mb-4">Login SewaGedung PNP</h3>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-orange w-100">Login</button>
  </form>
</div>

</body>
</html>
