<?php
// riwayat_saya.php - Pelanggan melihat riwayat pembeliannya sendiri
require_once "auth_pelanggan.php";
require_once "koneksi.php";

$user_id = (int) $_SESSION["user_id"];

$sql = "SELECT id, kode_transaksi, tanggal, FORMAT(total, 0) AS total "
     . "FROM transaksi WHERE user_id = ? ORDER BY id DESC";
$stmt = mysqli_prepare($koneksi, $sql);
$hasil = false;

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
}

$judul_halaman = "Riwayat Saya";
require_once "header.php";
?>
<?php if (!$hasil) { ?>
    <p class="gagal">Data gagal dibaca.</p>
<?php } elseif (mysqli_num_rows($hasil) === 0) { ?>
    <p>Kamu belum pernah membeli tiket.</p>
    <a class="tombol" href="transaksi_form.php">Beli Tiket Sekarang</a>
<?php } else { ?>
    <table>
        <tr><th>No</th><th>Kode</th><th>Tanggal</th><th>Total (Rp)</th><th>Aksi</th></tr>
        <?php $no = 1; while ($b = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($b["kode_transaksi"]); ?></td>
            <td><?php echo htmlspecialchars($b["tanggal"]); ?></td>
            <td><?php echo htmlspecialchars($b["total"]); ?></td>
            <td><a href="transaksi_detail.php?id=<?php echo (int) $b["id"]; ?>">Detail</a></td>
        </tr>
        <?php } ?>
    </table>
<?php mysqli_free_result($hasil); } ?>
<?php
if ($stmt) {
    mysqli_stmt_close($stmt);
}
mysqli_close($koneksi);
require_once "footer.php";
?>