<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Informasi Booking - Sistem Peminjaman PNP</title>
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
    footer { background: var(--pnp-orange); color: #fff; padding: 20px; text-align: center; margin-top: 40px; }
    ol li { margin-bottom: 10px; }
  </style>
</head>
<body>

<!-- Navbar sama seperti index.php -->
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
        <li class="nav-item"><a class="nav-link" href="riwayat.php">Riwayat</a></li>
        <li class="nav-item"><a class="nav-link active" href="informasi.php">Informasi</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Konten -->
<div class="container mt-5 pt-5">
  <div class="card p-4">
    <h2 class="card-title">📢 Panduan Cara Booking Gedung</h2>
    <p>Ikuti langkah-langkah berikut untuk melakukan peminjaman gedung melalui website:</p>
    <ol>
      <li><strong>Login</strong> ke akun Anda. Jika belum punya akun, silakan daftar terlebih dahulu.</li>
      <li>Pilih menu <strong>Peminjaman</strong> untuk melihat daftar gedung yang tersedia.</li>
      <li>Klik pada gedung yang ingin dipinjam untuk melihat detail fasilitas dan deskripsi.</li>
      <li>Isi <strong>Form Pengajuan</strong> dengan data lengkap:
        <ul>
          <li>Nama Peminjam</li>
          <li>Nomor WhatsApp</li>
          <li>Tanggal Mulai & Tanggal Selesai</li>
          <li>Keperluan Peminjaman</li>
        </ul>
      </li>
      <li>Klik tombol <strong>Kirim Pengajuan</strong>. Data akan masuk ke sistem.</li>
      <li>Tunggu persetujuan admin. Status pengajuan bisa dilihat di menu <strong>Riwayat</strong>.</li>
      <li>Jika disetujui, Anda akan menerima notifikasi di dashboard.</li>
      <li>Selesai! Gedung bisa digunakan sesuai jadwal yang disetujui.</li>
    </ol>
    <p>Jika ada kendala, hubungi admin melalui kontak yang tersedia di halaman gedung.</p>
  </div>
</div>

<!-- Footer -->
<footer>
  <span>© 2025 Sistem Informasi Peminjaman PNP</span>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
