<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}

// Ambil kata kunci pencarian
$keyword = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Query gedung berdasarkan pencarian
if ($keyword) {
  $query = "SELECT * FROM gedung_admin WHERE nama LIKE '%$keyword%' OR deskripsi LIKE '%$keyword%' ORDER BY id DESC";
} else {
  $query = "SELECT * FROM gedung_admin ORDER BY id DESC";
}
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Gedung - Peminjaman</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root { --pnp-orange: #f57c00; --pnp-orange-dark: #e65100; }
    body {
      background: linear-gradient(to right, #212529, #343a40);
      color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .navbar {
      background: linear-gradient(90deg, var(--pnp-orange), var(--pnp-orange-dark));
    }
    .navbar-brand { font-weight: bold; color: #fff !important; }
    .nav-link { color: #fff !important; transition: 0.3s; }
    .nav-link:hover { color: #000 !important; background-color: #fff; border-radius: 6px; padding: 4px 8px; }
    .card-img-top { height: 200px; object-fit: cover; }
    .card {
      background-color: #2c3034;
      border: none;
      border-radius: 12px;
      color: #f8f9fa;
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    }
    .card-title { color: var(--pnp-orange); font-weight: bold; }
    .sidebar {
      background-color: #2c3034;
      color: #f8f9fa;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    }
    .btn-warning { background-color: var(--pnp-orange); border: none; }
    .btn-warning:hover { background-color: var(--pnp-orange-dark); }
    footer {
      background: var(--pnp-orange);
      color: #fff;
      padding: 20px;
      text-align: center;
      margin-top: 40px;
    }
    .form-control::placeholder {
      color: #ccc;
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

<!-- Konten -->
<div class="container mt-5 pt-4">
  <h2 class="mb-4">Daftar Sarana & Prasarana</h2>

  <!-- Form Pencarian -->
  <form method="GET" class="mb-4">
    <div class="input-group">
      <input type="text" name="search" class="form-control" placeholder="Cari gedung atau deskripsi..." value="<?= htmlspecialchars($keyword) ?>">
      <button class="btn btn-warning" type="submit">Cari</button>
    </div>
  </form>

  <div class="row">
    <div class="col-md-9">
      <div class="row row-cols-1 row-cols-md-2 g-4">
        <?php if (mysqli_num_rows($result) > 0): ?>
          <?php while ($g = mysqli_fetch_assoc($result)): ?>
            <div class="col">
              <div class="card h-100 shadow-sm">
                <img src="admin/gambar/<?= htmlspecialchars($g['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($g['nama']) ?>">
                <div class="card-body">
                  <h5 class="card-title"><?= htmlspecialchars($g['nama']) ?></h5>
                  <p class="card-text"><?= nl2br(htmlspecialchars($g['deskripsi'])) ?></p>
                  <a href="form_peminjaman.php?id=<?= $g['id'] ?>" class="btn btn-warning">Ajukan Peminjaman</a>
                </div>
              </div>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <div class="alert alert-warning">Gedung tidak ditemukan untuk kata kunci: <strong><?= htmlspecialchars($keyword) ?></strong></div>
        <?php endif; ?>
      </div>
    </div>
    <div class="col-md-3">
      <div class="sidebar">
        <h5>📢 Pengumuman</h5>
        <ul>
          <li><strong>Booking Sarana:</strong> Dilakukan minimal H-1.</li>
          <li><strong>Peminjaman:</strong> Gratis untuk kegiatan internal.</li>
          <li><strong>Peminjaman:</strong> Tidak diperkenankan untuk kegiatan berbayar.</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<footer>
  <span>© 2025 Sistem Informasi Peminjaman PNP</span>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
