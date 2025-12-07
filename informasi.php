<?php
session_start();
if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}
require 'db.php';

$query = "SELECT judul, isi, tanggal FROM informasi_admin ORDER BY tanggal DESC";
$result = mysqli_query($conn, $query);
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Informasi Terbaru - SewaGedung PNP</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --pnp-orange: #f57c00;
      --pnp-orange-dark: #e65100;
    }
    body {
      background: linear-gradient(to right, #212529, #343a40);
      color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .navbar {
      background: linear-gradient(90deg, var(--pnp-orange), var(--pnp-orange-dark));
      backdrop-filter: blur(8px);
    }
    .navbar-brand {
      font-weight: bold;
      color: #fff !important;
      letter-spacing: 1px;
    }
    .nav-link {
      color: #fff !important;
      transition: 0.3s;
    }
    .nav-link:hover {
      color: #000 !important;
      background-color: #fff;
      border-radius: 6px;
      padding: 4px 8px;
    }
    .card {
      background-color: #2c3034;
      border: none;
      border-radius: 12px;
      color: #f8f9fa;
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
      transition: transform 0.3s;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    .card-title {
      color: var(--pnp-orange);
      font-weight: bold;
    }
    footer {
      position: relative;
      background: var(--pnp-orange);
      color: #fff;
      padding: 40px 0 20px;
      text-align: center;
    }
    footer::before {
      content: "";
      position: absolute;
      top: -40px;
      left: 0;
      width: 100%;
      height: 40px;
      background: url('wave.svg') repeat-x;
      background-size: cover;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="index.php">PNP P nya Pinjamin</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="pinjam.php">Peminjaman</a></li>
        <li class="nav-item"><a class="nav-link active" href="riwayat.php">Riwayat</a></li>
        <li class="nav-item"><a class="nav-link" href="informasi.php">Informasi</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<div class="hero mt-5">
  <div class="hero-bg" id="heroBg"></div>
  <div class="hero-overlay"></div>
  <div class="hero-content text-center">
    <h1>Informasi Terbaru untuk Peminjam</h1>
    <p class="lead mt-3">Pantau pengumuman penting seputar peminjaman sarana dan prasarana kampus.</p>
  </div>
</div>

<!-- Informasi Terbaru -->
<div class="container mt-5">
  <h3 class="mb-4">📢 Daftar Informasi</h3>
  <div class="row row-cols-1 row-cols-md-2 g-4">
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
      <div class="col">
        <div class="card h-100 shadow-sm p-3">
          <h5 class="card-title"><?= htmlspecialchars($row['judul']) ?: 'Tanpa Judul' ?></h5>
          <p class="card-text"><?= nl2br(htmlspecialchars($row['isi'])) ?></p>
          <p class="text-muted"><small>Diterbitkan: <?= htmlspecialchars($row['tanggal']) ?></small></p>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<!-- Footer -->
<footer>
  <span>© 2025 Sistem Informasi Peminjaman PNP</span>
</footer>

<!-- Slideshow Script -->
<script>
  const images = ['gedung asbn.jpg', 'gedungPKM.jpg'];
  let index = 0;
  const heroBg = document.getElementById('heroBg');

  function changeBackground() {
    heroBg.style.backgroundImage = `url('${images[index]}')`;
    index = (index + 1) % images.length;
  }

  changeBackground();
  setInterval(changeBackground, 5000);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
