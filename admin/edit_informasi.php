<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
  header("Location: ../login.php");
  exit;
}

$id = (int) $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM informasi_admin WHERE id = $id"));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $judul = mysqli_real_escape_string($conn, $_POST['judul']);
  $isi = mysqli_real_escape_string($conn, $_POST['isi']);

  mysqli_query($conn, "UPDATE informasi_admin SET judul='$judul', isi='$isi' WHERE id=$id");
  header("Location: informasi.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Informasi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
<div class="container mt-5">
  <h3>Edit Informasi</h3>
  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Judul Informasi</label>
      <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($data['judul']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Isi Informasi</label>
      <textarea name="isi" class="form-control" rows="4" required><?= htmlspecialchars($data['isi']) ?></textarea>
    </div>
    <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
    <a href="informasi.php" class="btn btn-secondary">Batal</a>
  </form>
</div>
</body>
</html>
