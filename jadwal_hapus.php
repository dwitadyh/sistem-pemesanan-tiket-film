<?php
// jadwal_hapus.php - Menghapus satu jadwal tayang (DELETE)
require_once "auth_admin.php";
// Hanya boleh dibuka lewat pengiriman form (POST)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: jadwal_data.php");
    exit;
}

$id = isset($_POST["id"]) ? trim($_POST["id"]) : "";
if ($id === "" || !ctype_digit($id)) {
    header("Location: jadwal_data.php?status=id_tidak_valid");
    exit;
}
$id_angka = (int) $id;

require_once "koneksi.php";
$status = "tidak_ditemukan";

$stmt = mysqli_prepare($koneksi, "DELETE FROM jadwal WHERE id = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $id_angka);
    if (mysqli_stmt_execute($stmt)) {
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            $status = "terhapus";
        } else {
            $status = "tidak_ditemukan";
        }
    } else {
        $status = "dipakai";
    }
    mysqli_stmt_close($stmt);
}
mysqli_close($koneksi);

header("Location: jadwal_data.php?status=" . $status);
exit;