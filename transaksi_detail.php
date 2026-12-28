<?php
// transaksi_detail.php - Detail satu transaksi (JOIN detail_transaksi, jadwal, film, users)
require_once "auth.php";
require_once "koneksi.php";

$id = isset($_GET["id"]) ? trim($_GET["id"]) : "";
$status = isset($_GET["status"]) ? $_GET["status"] : "";
$role = $_SESSION["role"];
$user_id = (int) $_SESSION["user_id"];
$trx = null;
$rincian = array();

if ($id !== "" && ctype_digit($id)) {
    $id_angka = (int) $id;

    // Data utama transaksi. Pelanggan hanya boleh melihat miliknya sendiri.
    $sql = "SELECT t.kode_transaksi, t.tanggal, FORMAT(t.total, 0) AS total, u.nama_lengkap AS pelanggan "
         . "FROM transaksi t JOIN users u ON t.user_id = u.id WHERE t.id = ?";
    if ($role !== "admin") {
        $sql .= " AND t.user_id = ?";
    }
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        if ($role === "admin") {
            mysqli_stmt_bind_param($stmt, "i", $id_angka);
        } else {
            mysqli_stmt_bind_param($stmt, "ii", $id_angka, $user_id);
        }
        mysqli_stmt_execute($stmt);
        $trx = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);
    }

    // Rincian item, hanya diambil kalau transaksinya boleh dilihat
    if ($trx) {
        $sql = "SELECT f.judul, j.studio, j.tanggal_tayang, j.jam_tayang, d.jumlah, "
             . "FORMAT(d.harga_satuan, 0) AS harga_satuan, FORMAT(d.subtotal, 0) AS subtotal "
             . "FROM detail_transaksi d JOIN jadwal j ON d.jadwal_id = j.id "
             . "JOIN film f ON j.film_id = f.id WHERE d.transaksi_id = ?";
        $stmt = mysqli_prepare($koneksi, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id_angka);
            mysqli_stmt_execute($stmt);
            $hasil = mysqli_stmt_get_result($stmt);
            while ($b = mysqli_fetch_assoc($hasil)) {
                $rincian[] = $b;
            }
            mysqli_stmt_close($stmt);
        }
    }
}
mysqli_close($koneksi);

$kembali = ($role === "admin") ? "transaksi_data.php" : "riwayat_saya.php";

$judul_halaman = "Detail Transaksi";
require_once "header.php";
?>
<?php if ($status === "sukses") { ?>
    <p class="sukses">Transaksi berhasil disimpan.</p>
<?php } ?>

<?php if (!$trx) { ?>
    <p class="gagal">Transaksi tidak ditemukan.</p>
<?php } else { ?>
    <p>Kode: <strong><?php echo htmlspecialchars($trx["kode_transaksi"]); ?></strong><br>
       Tanggal: <?php echo htmlspecialchars($trx["tanggal"]); ?><br>
       Pelanggan: <?php echo htmlspecialchars($trx["pelanggan"]); ?></p>

    <table>
        <tr><th>No</th><th>Film</th><th>Studio</th><th>Tayang</th><th>Jumlah</th><th>Harga (Rp)</th><th>Subtotal (Rp)</th></tr>
        <?php $no = 1; foreach ($rincian as $r) { ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($r["judul"]); ?></td>
            <td><?php echo htmlspecialchars($r["studio"]); ?></td>
            <td><?php echo htmlspecialchars($r["tanggal_tayang"] . " " . substr($r["jam_tayang"], 0, 5)); ?></td>
            <td><?php echo (int) $r["jumlah"]; ?></td>
            <td><?php echo htmlspecialchars($r["harga_satuan"]); ?></td>
            <td><?php echo htmlspecialchars($r["subtotal"]); ?></td>
        </tr>
        <?php } ?>
        <tr><th colspan="6">Total</th><th><?php echo htmlspecialchars($trx["total"]); ?></th></tr>
    </table>
<?php } ?>

<p><a href="<?php echo $kembali; ?>">&laquo; Kembali</a></p>
<?php require_once "footer.php"; ?>