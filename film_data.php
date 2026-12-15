<?php
//film_data.php - Menampilkan data film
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
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Film</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #1f3864; }
        table { border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #999; padding: 6px 12px; text-align: left; }
        th { background: #1f3864; color: #fff; }
        .sukses { background: #e6f4ea; border-left: 5px solid #2e7d32; padding: 10px; }
        .gagal { background: #fdecea; border-left: 5px solid #c0392b; padding: 10px; }
        form.inline { display: inline; }
    </style>
</head>
<body>
    <h1>Data Film</h1>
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
</body>
</html>
<?php mysqli_close($koneksi); ?>