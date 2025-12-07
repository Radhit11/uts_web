<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}

$user = $_SESSION['user'];
$user_id = $user['id'];

// Ambil riwayat peminjaman user
$query = "SELECT p.*, g.nama AS nama_gedung 
          FROM pengajuan_admin p 
          JOIN gedung_admin g ON p.gedung_id = g.id 
          WHERE p.user_id = $user_id 
          ORDER BY p.tanggal DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Riwayat Peminjaman Anda</title>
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
    .badge-warning { background-color: #f57c00; }
    .badge-success { background-color: #2e7d32; }
    .badge-secondary { background-color: #6c757d; }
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

<!-- Navbar User -->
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

<!-- Konten -->
<div class="container mt-5 pt-5">
  <div class="card">
    <h3>Riwayat Peminjaman Anda</h3>
    <hr>
    <?php if (mysqli_num_rows($result) > 0): ?>
      <table class="table table-dark table-hover">
        <thead>
          <tr>
            <th>Tanggal Mulai</th>
            <th>Tanggal Selesai</th>
            <th>Gedung</th>
            <th>Keperluan</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
              <td><?= htmlspecialchars($row['tanggal']) ?></td>
              <td><?= htmlspecialchars($row['tanggal_selesai']) ?></td>
              <td><?= htmlspecialchars($row['nama_gedung']) ?></td>
              <td><?= htmlspecialchars($row['keperluan']) ?></td>
              <td>
                <?php
                  $status = $row['status'];
                  if ($status === 'pending') {
                    echo '<span class="badge badge-warning">Menunggu</span>';
                  } elseif ($status === 'disetujui') {
                    echo '<span class="badge badge-success">Disetujui</span>';
                  } elseif ($status === 'ditolak') {
                    echo '<span class="badge badge-secondary">Ditolak</span>';
                  } else {
                    echo '<span class="badge bg-dark">Tidak diketahui</span>';
                  }
                ?>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <div class="alert alert-info">Belum ada riwayat peminjaman.</div>
    <?php endif; ?>
  </div>
</div>

<footer>
  © 2025 Sistem Informasi Peminjaman PNP
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
