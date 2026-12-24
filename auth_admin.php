<?php
// auth_admin.php - Halaman khusus admin
require_once "auth.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: dashboard.php?status=akses_ditolak");
    exit;
}