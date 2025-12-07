<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
  header("Location: ../login.php");
  exit;
}

require '../db.php';

// Proses aksi setujui/ditolak
if (isset($_GET['aksi']) && isset($_GET['id'])) {
  $id = (int) $_GET['id'];
  $aksi = $_GET['aksi'];

  if ($aksi === 'setujui') {
    mysqli_query($conn, "UPDATE pengajuan_admin SET status = 'disetujui' WHERE id = $id");
  } elseif ($aksi === 'tolak') {
    mysqli_query($conn, "UPDATE pengajuan_admin SET status = 'ditolak' WHERE id = $id");
  }

  header("Location: pengajuan.php");
  exit;
}

// Ambil data pengajuan (tambahkan nama_peminjam dan no_wa)
$query = "SELECT id, tanggal, tanggal_selesai, keperluan, nama_peminjam, no_wa, status 
          FROM pengajuan_admin 
          ORDER BY tanggal DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pengajuan Booking - SewaGedung PNP</title>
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

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">Admin Panel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="pengajuan.php">Pengajuan Booking</a></li>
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
    <h3 class="mb-4">Daftar Pengajuan Booking</h3>
    <?php if (mysqli_num_rows($result) > 0): ?>
      <table class="table table-bordered table-dark table-hover">
        <thead class="table-light">
          <tr>
            <th>ID</th>
            <th>Nama Peminjam</th>
            <th>No WhatsApp</th>
            <th>Tanggal Mulai</th>
            <th>Tanggal Selesai</th>
            <th>Keperluan</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
              <td><?= htmlspecialchars($row['id']) ?></td>
              <td><?= htmlspecialchars($row['nama_peminjam']) ?></td>
              <td>
                <?php if (!empty($row['no_wa'])): ?>
                  <a href="https://wa.me/<?= htmlspecialchars($row['no_wa']) ?>" target="_blank" class="text-success">
                    <?= htmlspecialchars($row['no_wa']) ?>
                  </a>
                <?php else: ?>
                  <em>-</em>
                <?php endif; ?>
              </td>
              <td><?= htmlspecialchars($row['tanggal']) ?></td>
              <td><?= htmlspecialchars($row['tanggal_selesai']) ?></td>
              <td><?= htmlspecialchars($row['keperluan']) ?></td>
              <td>
                <?php
                  if ($row['status'] === 'pending') {
                    echo '<span class="badge badge-warning">Menunggu</span>';
                  } elseif ($row['status'] === 'disetujui') {
                    echo '<span class="badge badge-success">Disetujui</span>';
                  } elseif ($row['status'] === 'ditolak') {
                    echo '<span class="badge badge-secondary">Ditolak</span>';
                  } else {
                    echo '<span class="badge bg-dark">Tidak Diketahui</span>';
                  }
                ?>
              </td>
              <td>
                <?php if ($row['status'] === 'pending'): ?>
                  <a href="?aksi=setujui&id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Setujui</a>
                  <a href="?aksi=tolak&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Tolak</a>
                <?php else: ?>
                  <em>-</em>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <div class="alert alert-info">Belum ada pengajuan booking.</div>
    <?php endif; ?>
  </div>
</div>

<footer>
  © 2025 Sistem Informasi Peminjaman PNP
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
