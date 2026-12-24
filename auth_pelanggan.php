<?php
// auth_pelanggan.php - Halaman khusus pelanggan
require_once "auth.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "pelanggan") {
    header("Location: dashboard.php?status=akses_ditolak");
    exit;
}