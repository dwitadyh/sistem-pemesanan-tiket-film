<?php
// katalog.php - Pelanggan melihat jadwal tayang (hanya baca, ada pencarian judul)
require_once "auth_pelanggan.php";
require_once "koneksi.php";

$cari = isset($_GET["cari"]) ? trim($_GET["cari"]) : "";
$kata = "%" . $cari . "%";

$sql = "SELECT f.judul, f.genre, f.durasi_menit, f.rating_usia, j.studio," . "j.tanggal_tayang, j.jam_tayang, FORMAT(j.harga, 0) AS harga, j.sisa_kursi"
    . "FROM jadwal j JOIN film f ON j.film_id = f.id" . "WHERE f.judul LIKE ?" . "ORDER BY j.tanggal_tayang ASC, j.jam_tayang ASC";
$stmt = mysqli_prepare($koneksi, $sql);
$hasil = false;

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $kata);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
}

$judul_halaman = "Jadwal Tayang";
require_once "header.php";
?>

<form action="katalog.php" method="get">
    <label for="cari">Cari judul film</label>
    <input type="text" id="cari" name="cari" placeholder="Ketik judul film"
            value="<?php echo htmlspecialchars($cari); ?>">
    <button type="submit">Cari</button>
    <a href="katalog.php">Reset</a>
</form>

<?php if (!$hasil) { ?>
    <p class="gagal">Data gagal dibaca.</p>
<?php } elseif (mysqli_num_rows($hasil) === 0) { ?>
    <p>Tidak ada jadwal yang cocok.</p>
<?php } else { ?>
    <table>
        <tr>
            <th>Film</th><th>Genre</th><th>Durasi</th><th>Rating</th><th>Studio</th>
            <th>Tanggal</th><th>Jam</th><th>Harga (Rp)</th><th>Sisa Kursi</th><th>Aksi</th>
        </tr>
        <?php while ($b = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($b["judul"]); ?></td>
            <td><?php echo htmlspecialchars($b["genre"]); ?></td>
            <td><?php echo (int) $b["durasi_menit"]; ?> menit</td>
            <td><?php echo htmlspecialchars($b["rating_usia"]); ?></td>
            <td><?php echo htmlspecialchars($b["studio"]); ?></td>
            <td><?php echo htmlspecialchars($b["tanggal_tayang"]); ?></td>
            <td><?php echo htmlspecialchars(substr($b["jam_tayang"], 0, 5)); ?></td>
            <td><?php echo htmlspecialchars($b["harga"]); ?></td>
            <td><?php echo (int) $b["sisa_kursi"]; ?></td>
            <td>
                <?php if ((int) $b["sisa_kursi"] > 0) { ?>
                    <a href="transaksi_form.php">Beli</a>
                <?php } else { ?>
                    Habis
                <?php } ?>
            </td>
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