<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
  header("Location: ../login.php");
  exit;
}

$id = (int) $_GET['id'];
$gedung = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM gedung_admin WHERE id = $id"));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = mysqli_real_escape_string($conn, $_POST['nama']);
  $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

  // Gambar baru jika diupload
  if (!empty($_FILES['gambar']['name'])) {
    $gambar = basename($_FILES['gambar']['name']);
    $tmp = $_FILES['gambar']['tmp_name'];
    $folder = "gambar/";
    if (!is_dir($folder)) {
      mkdir($folder, 0777, true);
    }
    $target = $folder . $gambar;

    if (move_uploaded_file($tmp, $target)) {
      mysqli_query($conn, "UPDATE gedung_admin SET nama='$nama', deskripsi='$deskripsi', gambar='$gambar' WHERE id=$id");
    } else {
      echo "<script>alert('Gagal upload gambar. Pastikan folder gambar/ tersedia dan bisa ditulis.');</script>";
    }
  } else {
    mysqli_query($conn, "UPDATE gedung_admin SET nama='$nama', deskripsi='$deskripsi' WHERE id=$id");
  }

  header("Location: gedung.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Gedung</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
<div class="container mt-5">
  <h3>Edit Gedung</h3>
  <form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label class="form-label">Nama Gedung</label>
      <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($gedung['nama']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Deskripsi</label>
      <textarea name="deskripsi" class="form-control" rows="4" required><?= htmlspecialchars($gedung['deskripsi']) ?></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Gambar Baru (Opsional)</label>
      <input type="file" name="gambar" class="form-control">
      <small class="text-muted">Gambar saat ini: <?= htmlspecialchars($gedung['gambar']) ?></small>
    </div>
    <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
    <a href="gedung.php" class="btn btn-secondary">Batal</a>
  </form>
</div>
</body>
</html>
