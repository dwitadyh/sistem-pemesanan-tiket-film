<?php
// transaksi_data.php - Admin melihat semua transaksi (JOIN transaksi dengan users)
require_once "auth_admin.php";

$sql = "SELECT t.id, t.kode_transaksi, t.tanggal, u.nama_lengkap AS pelanggan, "
    . "FORMAT(t.total, 0) AS total "
    . "FROM transaksi t JOIN users u ON t.user_id = u.id"
    . "ORDER BY t.id DESC";
$hasil = mysqli_query($koneksi, $sql);

$judul_halaman = "Semua Transaksi";
require_once "header.php";
?>

<?php if (!$hasil) { ?>
    <p class="gagal">Data gagal dibaca: <?php echo htmlspecialchars(mysqli_error($koneksi)); ?></p>
<?php } elseif (mysqli_num_rows($hasil) === 0) { ?>
    <p>Belum ada transaksi.</p>
<?php } else { ?>
    <p>Jumlah transaksi: <?php echo mysqli_num_rows($hasil); ?></p>
    <table>
        <tr><th>No</th><th>Kode</th><th>Tanggal</th><th>Pelanggan</th><th>Total (Rp)</th><th>Aksi</th></tr>
        <?php $no = 1; while ($b = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($b["kode_transaksi"]); ?></td>
            <td><?php echo htmlspecialchars($b["tanggal"]); ?></td>
            <td><?php echo htmlspecialchars($b["pelanggan"]); ?></td>
            <td><?php echo htmlspecialchars($b["total"]); ?></td>
            <td><a href="transaksi_detail.php?id=<?php echo (int) $b["id"]; ?>">Detail</a></td>
        </tr>
        <?php } ?>
    </table>
<?php mysqli_free_result($hasil); } ?>
<?php mysqli_close($koneksi); require_once "footer.php"; ?>