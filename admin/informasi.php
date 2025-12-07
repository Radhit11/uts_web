<?php
session_start();
include '../db.php';

// Cek apakah user admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
  header("Location: ../login.php");
  exit;
}

// Hapus informasi
if (isset($_GET['hapus'])) {
  $id = (int) $_GET['hapus'];
  mysqli_query($conn, "DELETE FROM informasi_admin WHERE id = $id");
  header("Location: informasi.php");
  exit;
}

// Tambah informasi baru
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $judul = mysqli_real_escape_string($conn, $_POST['judul']);
  $isi = mysqli_real_escape_string($conn, $_POST['isi']);
  $tanggal = date('Y-m-d');

  $query = "INSERT INTO informasi_admin (judul, isi, tanggal) VALUES ('$judul', '$isi', '$tanggal')";
  mysqli_query($conn, $query);
  header("Location: informasi.php");
  exit;
}

// Ambil semua informasi
$result = mysqli_query($conn, "SELECT * FROM informasi_admin ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Informasi - Admin</title>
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
    .btn-warning {
      background-color: var(--pnp-orange);
      border: none;
    }
    .btn-warning:hover {
      background-color: var(--pnp-orange-dark);
    }
    .btn-danger { border: none; }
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
    .table-warning {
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
        <li class="nav-item"><a class="nav-link active" href="informasi.php">Informasi</a></li>
        <li class="nav-item"><a class="nav-link" href="gedung.php">Kelola Gedung</a></li>
        <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Konten -->
<div class="container mt-5 pt-5">
  <div class="card mb-4">
    <h4 class="mb-3">Tambah Informasi Baru</h4>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Judul Informasi</label>
        <input type="text" name="judul" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Isi Informasi</label>
        <textarea name="isi" class="form-control" rows="4" required></textarea>
      </div>
      <button type="submit" class="btn btn-warning">Tambah Informasi</button>
    </form>
  </div>

  <div class="card">
    <h4 class="mb-3">Daftar Informasi</h4>
    <table class="table table-bordered table-dark table-hover">
      <thead class="table-warning">
        <tr>
          <th>Judul</th>
          <th>Isi</th>
          <th>Tanggal</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($info = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= htmlspecialchars($info['judul']) ?: '<em>(Tanpa Judul)</em>' ?></td>
            <td><?= nl2br(htmlspecialchars($info['isi'])) ?></td>
            <td><?= htmlspecialchars($info['tanggal']) ?></td>
            <td>
              <a href="edit_informasi.php?id=<?= $info['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
              <a href="informasi.php?hapus=<?= $info['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus informasi ini?')">Hapus</a>
            </td>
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
