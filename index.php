<?php
session_start();
if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>SewaGedung PNP</title>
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

    /* Navbar kreatif */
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

    /* Hero kreatif */
    .hero {
      position: relative;
      height: 450px;
      overflow: hidden;
      color: white;
    }
    .hero-bg {
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background-size: cover;
      background-position: center;
      transition: background-image 1s ease-in-out;
      z-index: 0;
    }
    .hero-overlay {
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.5) url('pattern.png');
      background-size: cover;
      z-index: 1;
    }
    .hero-content {
      position: relative;
      z-index: 2;
      text-align: center;
      padding: 120px 20px;
    }
    .hero-content h1 {
      font-size: 2.5rem;
      font-weight: bold;
      color: var(--pnp-orange);
      animation: typing 4s steps(40, end), blink 0.75s step-end infinite;
      white-space: nowrap;
      overflow: hidden;
      border-right: 3px solid var(--pnp-orange);
      display: inline-block;
    }
    @keyframes typing {
      from { width: 0 }
      to { width: 100% }
    }
    @keyframes blink {
      50% { border-color: transparent }
    }

    .btn-start {
      background-color: var(--pnp-orange);
      color: white;
      font-weight: bold;
      border: none;
    }
    .btn-start:hover {
      background-color: var(--pnp-orange-dark);
    }

    /* Card kreatif */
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

    /* Footer wave */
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
  <div class="hero-content">
    <h1>Sistem Informasi Peminjaman Sarana & Prasarana</h1>
    <p class="lead mt-3">Peminjaman gedung kampus dengan mudah dan efisien. Sistem modern untuk manajemen fasilitas.</p>
    <a href="pinjam.php" class="btn btn-start btn-lg mt-3">Mulai Sekarang</a>
  </div>
</div>

<!-- Informasi Terbaru -->
<div class="container mt-5">
  <h3 class="mb-4">Informasi Terbaru</h3>
  <div class="row row-cols-1 row-cols-md-2 g-4">
    <div class="col">
      <div class="card h-100 shadow-sm p-3">
        <h5 class="card-title">📅 Booking Sarpras</h5>
        <p class="card-text">Informasi peminjaman sarana dan prasarana online. Cek ketersediaan dan lakukan peminjaman dari dashboard.</p>
        <a href="informasi.php" class="btn btn-outline-success btn-sm">Lihat Detail</a>
      </div>
    </div>
    <div class="col">
      <div class="card h-100 shadow-sm p-3">
        <h5 class="card-title">📘 Panduan Penggunaan</h5>
        <p class="card-text">Panduan tentang sistem peminjaman ruangan dan sarana prasarana secara online.</p>
        <a href="informasi_booking.php" class="btn btn-outline-success btn-sm">Baca Panduan</a>
      </div>
    </div>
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
