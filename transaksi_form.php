<?php
// transaksi_form.php - Form input transaksi tiket
require_once "koneksi.php";

$sql = "SELECT j.id, f.judul, j.studio, j.tanggal_tayang, j.jam_tayang, j.harga, j.sisa_kursi
        FROM jadwal j JOIN film f ON j.film_id = f.id
        WHERE j.sisa_kursi > 0
        ORDER BY j.tanggal_tayang ASC, j.jam_tayang ASC";
$hasil = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Baru</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #1f3864; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type="text"] { width: 320px; padding: 6px; }
        table { border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #999; padding: 6px 12px; text-align: left; }
        th { background: #1f3864; color: #fff; }
        button { margin-top: 12px; padding: 6px 16px; }
    </style>
    <script src="assets/js/validasi.js"></script>
</head>
<body>
    <h1>Transaksi Baru</h1>

    <form action="transaksi_proses.php" method="post" onsubmit="return validasiTransaksi(this)">
        <label for="nama_pelanggan">Nama Pelanggan</label>
        <input type="text" id="nama_pelanggan" name="nama_pelanggan" maxlength="100">

                <table id="tabel-item">
            <tr>
                <th>Jadwal Film</th><th>Harga (Rp)</th><th>Jumlah Tiket</th><th>Subtotal (Rp)</th><th>Aksi</th>
            </tr>
            <tr class="baris-item">
                <td>
                    <select name="jadwal_id[]" onchange="hitung()">
                        <option value="">-- Pilih jadwal --</option>
                        <?php while ($j = mysqli_fetch_assoc($hasil)) { ?>
                            <option value="<?php echo (int) $j["id"]; ?>" data-harga="<?php echo (int) $j["harga"]; ?>">
                                <?php echo htmlspecialchars($j["judul"] . " | " . $j["studio"] . " | " . $j["tanggal_tayang"] . " | sisa " . $j["sisa_kursi"]); ?>
                            </option>
                        <?php } ?>
                    </select>
                </td>
                <td class="harga">0</td>
                <td><input type="number" name="jumlah[]" value="1" min="1" max="10" oninput="hitung()"></td>
                <td class="sub">0</td>
                <td><button type="button" onclick="hapusBaris(this)">Hapus</button></td>
            </tr>
        </table>

        <p><button type="button" onclick="tambahBaris()">+ Tambah Item</button></p>
        <p>Total: Rp <strong id="total">0</strong></p>

        <button type="submit">Simpan Transaksi</button>
    </form>
</body>
</html>

<?php mysqli_close($koneksi); ?>