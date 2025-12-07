<?php
session_start();
include '../db.php';

// Proteksi: hanya admin yang boleh akses
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
  header("Location: ../login.php");
  exit;
}

// Hapus gedung
if (isset($_GET['hapus'])) {
  $id = (int) $_GET['hapus'];
  mysqli_query($conn, "DELETE FROM gedung_admin WHERE id = $id");
  header("Location: gedung.php");
  exit;
}

// Proses tambah gedung
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = mysqli_real_escape_string($conn, $_POST['nama']);
  $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
  $gambar = $_FILES['gambar']['name'];
  $tmp = $_FILES['gambar']['tmp_name'];

  $folder = "gambar/";
  if (!is_dir($folder)) {
    mkdir($folder, 0777, true);
  }

  $target = $folder . basename($gambar);

  if (move_uploaded_file($tmp, $target)) {
    $query = "INSERT INTO gedung_admin (nama, deskripsi, gambar) VALUES ('$nama', '$deskripsi', '$gambar')";
    mysqli_query($conn, $query);
  } else {
    echo "<script>alert('Gagal upload gambar. Pastikan folder gambar/ tersedia dan bisa ditulis.');</script>";
  }
}

// Ambil semua gedung
$result = mysqli_query($conn, "SELECT * FROM gedung_admin ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Gedung - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root { --pnp-orange: #f57c00; --pnp-orange-dark: #e65100; }
    body { background: linear-gradient(to right, #212529, #343a40); color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
    .navbar { background: linear-gradient(90deg, var(--pnp-orange), var(--pnp-orange-dark)); }
    .navbar-brand { font-weight: bold; color: #fff !important; }
    .nav-link { color: #fff !important; }
    .nav-link:hover { color: #000 !important; background-color: #fff; border-radius: 6px; }
    .card { background-color: #2c3034; border: none; border-radius: 12px; color: #f8f9fa; }
    .card-title { color: var(--pnp-orange); font-weight: bold; }
    .btn-warning { background-color: var(--pnp-orange); border: none; }
    .btn-warning:hover { background-color: var(--pnp-orange-dark); }
    .btn-danger { border: none; }
    footer { background: var(--pnp-orange); color: #fff; padding: 20px; text-align: center; margin-top: 40px; }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">Admin Panel</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="pengajuan.php">Pengajuan Booking</a></li>
        <li class="nav-item"><a class="nav-link" href="informasi.php">Informasi</a></li>
        <li class="nav-item"><a class="nav-link active" href="gedung.php">Kelola Gedung</a></li>
        <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Konten -->
<div class="container mt-5">
  <h2 class="mb-4">Tambah Gedung Baru</h2>
  <form method="POST" enctype="multipart/form-data" class="mb-5">
    <div class="mb-3">
      <label class="form-label">Nama Gedung</label>
      <input type="text" name="nama" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Deskripsi</label>
      <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Gambar</label>
      <input type="file" name="gambar" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-warning">Tambah Gedung</button>
  </form>

  <h3 class="mb-3">Daftar Gedung</h3>
  <div class="row row-cols-1 row-cols-md-3 g-4">
    <?php while ($g = mysqli_fetch_assoc($result)): ?>
      <div class="col">
        <div class="card h-100 shadow-sm">
          <img src="gambar/<?= htmlspecialchars($g['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($g['nama']) ?>">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($g['nama']) ?></h5>
            <p class="card-text"><?= nl2br(htmlspecialchars($g['deskripsi'])) ?></p>
            <a href="edit_gedung.php?id=<?= $g['id'] ?>" class="btn btn-warning btn-sm mt-2">Edit</a>
            <a href="gedung.php?hapus=<?= $g['id'] ?>" class="btn btn-danger btn-sm mt-2" onclick="return confirm('Yakin ingin menghapus gedung ini?')">Delete</a>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<!-- Footer -->
<footer>
  <span>© 2025 Admin Panel - Sistem Informasi Peminjaman PNP</span>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
