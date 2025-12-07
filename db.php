<?php
$host     = "localhost";
$user     = "root";
$password = ""; // default XAMPP biasanya kosong
$database = "db_pinjamin";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
