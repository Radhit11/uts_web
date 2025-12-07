<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
  header("Location: ../login.php");
  exit;
}

require '../db.php';

// Ambil data langsung dari tabel booking_admin
$query = "SELECT id, tanggal, status FROM booking_admin ORDER BY tanggal DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
  die("Query gagal: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Booking - SewaGedung PNP</title>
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
    table {
      color: #f8f9fa;
    }
    .table-light {
      background-color: var(--pnp-orange);
      color: #fff;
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
  <div class="card">
    <h3 class="mb-3">Daftar Booking</h3>
    <table class="table table-bordered table-dark table-hover">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Tanggal</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['tanggal']) ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<footer>
  © 2025 Sistem Informasi Peminjaman PNP
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
