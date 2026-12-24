<?php
// dashboard.php - Halaman utama setelah login, isinya beda per role
require_once "auth.php";
require_once "koneksi.php";

$status = isset($_GET["status"]) ? $_GET["status"] : "";
$role = $_SESSION["role"];
$n = array("film" => 0, "jadwal" => 0, "transaksi" => 0);

if ($role === "admin") {
    $sql = "SELECT (SELECT COUNT(*) FROM film) AS film, "
            . "(SELECT COUNT(*) FROM jadwal) AS jadwal, "
            . "(SELECT COUNT(*) FROM transaksi) AS transaksi";
    $hasil = mysqli_query($koneksi, $sql);
    if ($hasil) {
        $n = mysqli_fetch_assoc($hasil);
    }
}
mysqli_close($koneksi);

$judul = "Dashboard";
require_once "header.php";
?>
<?php if ($status === "akses_ditolak") { ?>
    <p class="gagal">Anda tidak punya akses ke halaman tersebut.</p>
<?php } ?>

<p>Selamat datang, <strong><?php echo htmlspecialchars($_SESSION["nama_lengkap"]); ?></strong>.</p>

<?php if ($role === "admin") { ?>
    <div class="kartu-wrap">
        <div class="kartu"><span><?php echo (int) $n["film"]; ?></span>Film</div>
        <div class="kartu"><span><?php echo (int) $n["jadwal"]; ?></span>Jadwal Tayang</div>
        <div class="kartu"><span><?php echo (int) $n["transaksi"]; ?></span>Transaksi</div>
    </div>
    <p>Gunakan menu di atas untuk mengelola film, jadwal, dan melihat semua transaksi.</p>
<?php } else { ?>
    <p>Lihat jadwal tayang, beli tiket, atau cek riwayat pembelianmu lewat menu di atas.</p>
    <a class="tombol" href="transaksi_form.php">Beli Tiket Sekarang</a>
<?php } ?>

<?php require_once "footer.php"; ?>