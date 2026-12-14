<?php
// koneksi.php - Menghubungkan PHP dengan database MySQL

$host     = "localhost";
$username = "root";
$password = "";
$database = "db_tiket_film";

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi gagal: " . htmlspecialchars(mysqli_connect_error()));
}

mysqli_set_charset($koneksi, "utf8mb4");