<?php
// transaksi_proses.php - Memeriksa dan menyimpan transaksi + detail_transaksi

// Hanya boleh dibuka lewat pengiriman form (POST)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: transaksi_form.php");
    exit;
}

// SEMENTARA: ganti dengan $_SESSION["user_id"] setelah login jadi
$user_id = 1;

// Ambil data dari form
$nama = isset($_POST["nama_pelanggan"]) ? trim($_POST["nama_pelanggan"]) : "";
$ids  = isset($_POST["jadwal_id"]) ? (array) $_POST["jadwal_id"] : array();
$jmls = isset($_POST["jumlah"]) ? (array) $_POST["jumlah"] : array();

$errors = array();
$items  = array();
$sudah  = array();

// Validasi nama pelanggan
if ($nama === "") {
    $errors[] = "Nama pelanggan tidak boleh kosong.";
} elseif (strlen($nama) > 100) {
    $errors[] = "Nama pelanggan maksimal 100 karakter.";
}

// Validasi tiap baris item
foreach ($ids as $i => $jid) {
    $jid = trim($jid);
    $jml = isset($jmls[$i]) ? trim($jmls[$i]) : "";
    $baris = "Item " . ($i + 1) . ": ";

    if ($jid === "" || !ctype_digit($jid)) {
        $errors[] = $baris . "jadwal wajib dipilih.";
    } elseif ($jml === "" || !ctype_digit($jml) || (int) $jml < 1 || (int) $jml > 10) {
        $errors[] = $baris . "jumlah tiket harus 1 sampai 10.";
    } elseif (in_array($jid, $sudah, true)) {
        $errors[] = $baris . "jadwal sudah dipilih pada item lain.";
    } else {
        $sudah[] = $jid;
        $items[] = array("id" => (int) $jid, "jumlah" => (int) $jml);
    }
}

if (empty($items) && empty($errors)) {
    $errors[] = "Minimal satu item tiket harus dipilih.";
}

$total = 0;

if (empty($errors)) {
    require_once "koneksi.php";

    foreach ($items as $k => $it) {
        $stmt = mysqli_prepare($koneksi, "SELECT harga, sisa_kursi FROM jadwal WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $it["id"]);
        mysqli_stmt_execute($stmt);
        $data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        if (!$data) {
            $errors[] = "Item " . ($k + 1) . ": jadwal tidak ditemukan.";
        } elseif ((int) $data["sisa_kursi"] < $it["jumlah"]) {
            $errors[] = "Item " . ($k + 1) . ": kursi tidak cukup (sisa " . (int) $data["sisa_kursi"] . ").";
        } else {
            $items[$k]["harga"] = (int) $data["harga"];
            $items[$k]["subtotal"] = (int) $data["harga"] * $it["jumlah"];
            $total = $total + $items[$k]["subtotal"];
        }
    }
}

$trx_id = 0;
$kode = "";

if (empty($errors)) {
    $kode = "TKT" . time() . $user_id;

    $stmt = mysqli_prepare($koneksi, "INSERT INTO transaksi (kode_transaksi, user_id, nama_pelanggan, total) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sisi", $kode, $user_id, $nama, $total);
    $ok = mysqli_stmt_execute($stmt);
    if (!$ok) {
        $errors[] = "Gagal menyimpan transaksi: " . mysqli_stmt_error($stmt);
    }
    mysqli_stmt_close($stmt);

    if ($ok) {
        $stmt = mysqli_prepare($koneksi, "SELECT id FROM transaksi WHERE kode_transaksi = ?");
        mysqli_stmt_bind_param($stmt, "s", $kode);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);
        $trx_id = (int) $row["id"];
    }
}

if (empty($errors) && $trx_id > 0) {
    foreach ($items as $it) {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO detail_transaksi (transaksi_id, jadwal_id, jumlah, harga_satuan, subtotal) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iiiii", $trx_id, $it["id"], $it["jumlah"], $it["harga"], $it["subtotal"]);
        $ok1 = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        $stmt = mysqli_prepare($koneksi, "UPDATE jadwal SET sisa_kursi = sisa_kursi - ? WHERE id = ? AND sisa_kursi >= ?");
        mysqli_stmt_bind_param($stmt, "iii", $it["jumlah"], $it["id"], $it["jumlah"]);
        mysqli_stmt_execute($stmt);
        $ok2 = (mysqli_stmt_affected_rows($stmt) > 0);
        mysqli_stmt_close($stmt);

        if (!$ok1 || !$ok2) {
            $errors[] = "Gagal menyimpan salah satu item. Transaksi dibatalkan.";
        }
    }

    // Kalau ada yang gagal, hapus transaksi (detail ikut terhapus karena ON DELETE CASCADE)
    if (!empty($errors)) {
        $stmt = mysqli_prepare($koneksi, "DELETE FROM transaksi WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $trx_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

if (isset($koneksi)) {
    mysqli_close($koneksi);
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Transaksi</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #1f3864; }
        .sukses { background: #e6f4ea; border-left: 5px solid #2e7d32; padding: 10px; }
        .gagal { background: #fdecea; border-left: 5px solid #c0392b; padding: 10px; }
    </style>
</head>
<body>
<?php if (empty($errors)) { ?>
    <h1>Transaksi Berhasil</h1>
    <p class="sukses">Kode transaksi: <strong><?php echo htmlspecialchars($kode); ?></strong></p>
    <p>Total: Rp <?php echo (int) $total; ?></p>
<?php } else { ?>
    <h1>Transaksi Gagal</h1>
    <p class="gagal">Perbaiki kesalahan berikut:</p>
    <ul>
        <?php foreach ($errors as $pesan) { ?>
            <li><?php echo htmlspecialchars($pesan); ?></li>
        <?php } ?>
    </ul>
<?php } ?>
<p><a href="transaksi_form.php">&laquo; Kembali ke form transaksi</a></p>
</body>
</html>