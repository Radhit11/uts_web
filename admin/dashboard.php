<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
  header("Location: ../login.php");
  exit;
}

// Proses tandai dibaca atau hapus notifikasi
if (isset($_GET['aksi']) && isset($_GET['id'])) {
  $id = (int) $_GET['id'];
  if ($_GET['aksi'] === 'baca') {
    mysqli_query($conn, "UPDATE notifikasi_admin SET dibaca = TRUE WHERE id = $id");
  } elseif ($_GET['aksi'] === 'hapus') {
    mysqli_query($conn, "DELETE FROM notifikasi_admin WHERE id = $id");
  }
  header("Location: dashboard.php");
  exit;
}

// Ambil notifikasi terbaru
$notif_result = mysqli_query($conn, "SELECT * FROM notifikasi_admin ORDER BY waktu DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - SewaGedung PNP</title>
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
      padding: 24px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
      color: #f8f9fa;
    }
    .list-group-item {
      background-color: #2c3034;
      color: #f8f9fa;
      border: none;
    }
    .list-group-item small {
      color: #ccc;
    }
    footer {
      background-color: var(--pnp-orange);
      color: #fff;
      text-align: center;
      padding: 16px;
      margin-top: 40px;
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
    <a class="navbar-brand" href="dashboard.php">Admin Panel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="bookings.php">Daftar Booking</a></li>
        <li class="nav-item"><a class="nav-link" href="pengajuan.php">Pengajuan Booking</a></li>
        <li class="nav-item"><a class="nav-link" href="informasi.php">Informasi</a></li>
        <li class="nav-item"><a class="nav-link" href="gedung.php">Kelola Gedung</a></li>
        <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Konten -->
<div class="container mt-5 pt-5">
  <div class="card mb-4">
    <h2 class="mb-2">Selamat datang, Admin!</h2>
    <p>Gunakan menu di atas untuk mengelola sistem peminjaman.</p>
  </div>

  <div class="card">
    <h5 class="card-title mb-3">📢 Notifikasi Terbaru</h5>
    <ul class="list-group list-group-flush">
      <?php if (mysqli_num_rows($notif_result) > 0): ?>
        <?php while ($notif = mysqli_fetch_assoc($notif_result)): ?>
          <li class="list-group-item">
            <?= htmlspecialchars($notif['pesan']) ?>
            <br><small><?= date('d M Y H:i', strtotime($notif['waktu'])) ?></small>
            <div class="mt-2">
              <?php if (!$notif['dibaca']): ?>
                <a href="dashboard.php?aksi=baca&id=<?= $notif['id'] ?>" class="btn btn-sm btn-success">Tandai Dibaca</a>
              <?php endif; ?>
              <a href="dashboard.php?aksi=hapus&id=<?= $notif['id'] ?>" class="btn btn-sm btn-danger"
                 onclick="return confirm('Yakin hapus notifikasi ini?')">Hapus</a>
            </div>
          </li>
        <?php endwhile; ?>
      <?php else: ?>
        <li class="list-group-item"><em>Tidak ada notifikasi.</em></li>
      <?php endif; ?>
    </ul>
  </div>
</div>

<!-- Footer -->
<footer>
  © 2025 Sistem Informasi Peminjaman PNP
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
