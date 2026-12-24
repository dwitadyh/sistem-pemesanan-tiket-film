<?php
// header.php - Kepala halaman dan menu sesuai role (dipanggil setelah auth)
$judul = isset($judul) ? $judul : "Dakota Cinema";
$role  = $_SESSION["role"];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($judul); ?> - Dakota Cinema</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav>
    <span class="logo">Dakota Cinema</span>
    <a href="dashboard.php">Dashboard</a>

    <?php if ($role === "admin") { ?>
        <a href="film_data.php">Kelola Film</a>
        <a href="jadwal_data.php">Kelola Jadwal</a>
        <a href="transaksi_data.php">Semua Transaksi</a>
    <?php } else { ?>
        <a href="katalog.php">Jadwal Tayang</a>
        <a href="transaksi_form.php">Beli Tiket</a>
        <a href="riwayat_saya.php">Riwayat Saya</a>
    <?php } ?>

    <span class="kanan">
        <?php echo htmlspecialchars($_SESSION["nama_lengkap"]); ?> (<?php echo htmlspecialchars($role); ?>)
        <form class="inline" action="logout.php" method="post">
            <button type="submit">Logout</button>
        </form>
    </span>
</nav>
<main>
<h1><?php echo htmlspecialchars($judul); ?></h1>