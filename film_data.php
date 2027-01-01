<?php
//film_data.php - Menampilkan data film
require_once "auth_admin.php";
require_once 'koneksi.php';

$status = isset($_GET['status']) ? $_GET['status'] : '';

$sql = "SELECT id, judul, genre, durasi_menit, rating_usia FROM film ORDER BY id DESC";
$hasil = mysqli_query($koneksi, $sql);

$pesan_db = '';
$jumlah = 0;
if ($hasil) {
    $jumlah = mysqli_num_rows($hasil);
} else {
    $pesan_db = mysqli_error($koneksi);
}

$judul_halaman = "Data Film";
require_once "header.php";
?>

    <?php if ($status === 'tersimpan') { ?>
        <p class="sukses">Data film berhasil disimpan.</p>
    <?php } elseif ($status === 'terhapus') { ?>
        <p class="sukses">Data film berhasil dihapus.</p>
    <?php } elseif ($status === 'dipakai') { ?>
        <p class="gagal">Film tidak bisa dihapus karena masih dipakai pada jadwal tayang.</p>
    <?php } elseif ($status === 'tidak_ditemukan') { ?>
        <p class="gagal">Data tidak ditemukan atau sudah dihapus.</p>
    <?php } elseif ($status === 'id_tidak_valid') { ?>
        <p class="gagal">ID data tidak valid.</p>
    <?php } ?>

    <p><a href="film_form.php">+ Tambah Film</a></p>

    <?php if (!$hasil) { ?>
        <p class="gagal">Data gagal dibaca: <?php echo htmlspecialchars($pesan_db); ?></p>
    <?php } elseif ($jumlah === 0) { ?>
        <p>Belum ada data film.</p>
    <?php } else { ?>
        <p>Jumlah data: <?php echo $jumlah; ?></p>
        <table>
            <tr><th>No</th><th>Judul</th><th>Genre</th><th>Durasi</th><th>Rating Usia</th><th>Aksi</th></tr>
            <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($baris['judul']); ?></td>
                <td><?php echo htmlspecialchars($baris['genre']); ?></td>
                <td><?php echo (int) $baris['durasi_menit']; ?> menit</td>
                <td><?php echo htmlspecialchars($baris['rating_usia']); ?></td>
                <td>
                    <a href="film_form.php?id=<?php echo (int) $baris['id']; ?>">Ubah</a>
                    <form class="inline" action="film_hapus.php" method="post"
                            onsubmit="return confirm('Yakin ingin menghapus film ini?');">
                        <input type="hidden" name="id" value="<?php echo (int) $baris['id']; ?>">
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php } ?>
        </table>
    <?php mysqli_free_result($hasil); } ?>
<?php mysqli_close($koneksi); require_once "footer.php"; ?>