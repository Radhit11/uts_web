<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}

$user = $_SESSION['user'];
$user_id = $user['id'];

// Ambil data gedung
$id = $_GET['id'] ?? 0;
$gedung = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM gedung_admin WHERE id = $id"));

if (!$gedung) {
  echo "<h3>Gedung tidak ditemukan.</h3>";
  exit;
}

// Proses pengajuan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $tanggal_mulai   = $_POST['tanggal'];
  $tanggal_selesai = $_POST['tanggal_selesai'];
  $keperluan       = mysqli_real_escape_string($conn, $_POST['keperluan']);
  $nama_peminjam   = mysqli_real_escape_string($conn, $_POST['nama_peminjam']);
  $no_wa           = mysqli_real_escape_string($conn, $_POST['no_wa']);

  // Simpan pengajuan
  $query = "INSERT INTO pengajuan_admin 
            (user_id, gedung_id, tanggal, tanggal_selesai, keperluan, nama_peminjam, no_wa, status)
            VALUES ($user_id, $id, '$tanggal_mulai', '$tanggal_selesai', '$keperluan', '$nama_peminjam', '$no_wa', 'pending')";
  mysqli_query($conn, $query);

  // Tambahkan notifikasi untuk admin
  $pesan = "Pengajuan baru dari $nama_peminjam untuk gedung {$gedung['nama']}";
  mysqli_query($conn, "INSERT INTO notifikasi_admin (user_id, pesan) VALUES ($user_id, '$pesan')");

  echo "<script>alert('Pengajuan berhasil dikirim!'); window.location='riwayat.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Form Peminjaman - <?= $gedung['nama'] ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root { --pnp-orange: #f57c00; --pnp-orange-dark: #e65100; }
    body { background: linear-gradient(to right, #212529, #343a40); color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
    .navbar { background: linear-gradient(90deg, var(--pnp-orange), var(--pnp-orange-dark)); }
    .navbar-brand { font-weight: bold; color: #fff !important; }
    .nav-link { color: #fff !important; }
    .nav-link:hover { color: #000 !important; background-color: #fff; border-radius: 6px; }
    .card { background-color: #2c3034; border: none; border-radius: 12px; color: #f8f9fa; box-shadow: 0 8px 20px rgba(0,0,0,0.3); }
    .card-title { color: var(--pnp-orange); font-weight: bold; }
    .btn-warning { background-color: var(--pnp-orange); border: none; }
    .btn-warning:hover { background-color: var(--pnp-orange-dark); }
    footer { background: var(--pnp-orange); color: #fff; padding: 20px; text-align: center; margin-top: 40px; }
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
<div class="container mt-5">
  <div class="card p-4">
    <div class="row">
      <div class="col-md-5">
        <img src="admin/gambar/<?= $gedung['gambar'] ?>" class="img-fluid rounded" alt="<?= $gedung['nama'] ?>">
      </div>
      <div class="col-md-7">
        <h3 class="card-title"><?= $gedung['nama'] ?></h3>
        <p><strong>Deskripsi:</strong><br><?= $gedung['deskripsi'] ?></p>
        <p><strong>Kapasitas:</strong> 500 orang</p>
        <p><strong>Fasilitas:</strong> AC, Wifi, Sound system, Genset</p>
        <p><strong>Kontak Pengelola:</strong><br>
          Admin Gedung: <em>Admin <?= $gedung['nama'] ?></em><br>
          Penjaga: Radit<br>
          Teknisi: Taufik
        </p>
      </div>
    </div>

    <hr class="my-4">

    <h4>Form Pengajuan Peminjaman</h4>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Nama Peminjam</label>
        <input type="text" name="nama_peminjam" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Nomor WhatsApp</label>
        <input type="text" name="no_wa" class="form-control" placeholder="08xxxxxxxxxx" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Tanggal Mulai</label>
        <input type="date" name="tanggal" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Tanggal Selesai</label>
        <input type="date" name="tanggal_selesai" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Keperluan</label>
        <textarea name="keperluan" class="form-control" rows="3" required></textarea>
      </div>
      <button type="submit" class="btn btn-warning">Kirim Pengajuan</button>
    </form>
  </div>
</div>

<!-- Footer -->
<footer>
  <span>© 2025 Sistem Informasi Peminjaman PNP</span>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
