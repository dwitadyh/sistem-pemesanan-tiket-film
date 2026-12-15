<?php
// jadwal form
require_once "koneksi.php";

$daftar_studio = array("Studio 1", "Studio 2", "Studio 3");

// M
$id = isset($_POST["id"]) ? trim($_POST["id"]) : (isset($_GET["id"]) ? trim($_GET["id"]) : "");
$edit = ($id !== "" && ctype_digit($id));
$id_angka = $edit ? (int) $id : 0;

$film_id = $tanggal = $jam = $harga = $kursi = "";
$studio = "Studio 1";
$errors = array();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $film_id = isset($_POST["film_id"]) ? trim($_POST["film_id"]) : "";
    $studio = isset($_POST["studio"]) ? trim($_POST["studio"]) : "";
    $tanggal = isset($_POST["tanggal"]) ? trim($_POST["tanggal"]) : "";
    $jam = isset($_POST["jam"]) ? trim($_POST["jam"]) : "";
    $harga = isset($_POST["harga"]) ? trim($_POST["harga"]) : "";
    $kursi = isset($_POST["kursi"]) ? trim($_POST["kursi"]) : "";

    if ($film_id === "" || !ctype_digit($film_id)) {
        $errors[] = "Film wajib dipilih.";
    }
    if (!in_array($studio, $daftar_studio, true)) {
        $errors[] = "Studio tidak valid.";
    }
    if (strlen($tanggal) !== 10) {
        $errors[] = "Tanggal tayang wajib diisi.";
    }
    if (strlen($jam) < 5) {
        $errors[] = "Jam tayang wajib diisi.";
    }
    if ($harga === "" || !ctype_digit($harga) || (int) $harga < 1) {
        $errors[] = "Harga harus berupa angka lebih dari 0.";
    }
    if ($kursi === "" || !ctype_digit($kursi)) {
        $errors[] = "Sisa kursi harus berupa angka (0 atau lebih).";
    }

    if (empty($errors)) {
        $film_angka = (int) $film_id;
        $harga_angka = (int) $harga;
        $kursi_angka = (int) $kursi;

        if ($edit) {
            $sql = "UPDATE jadwal SET film_id = ?, studio = ?, tanggal_tayang = ?, jam_tayang = ?, harga = ?, sisa_kursi = ? WHERE id = ?";
            $stmt = mysqli_prepare($koneksi, $sql);
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "isssiii", $film_angka, $studio, $tanggal, $jam, $harga_angka, $kursi_angka, $id_angka);
            }
        } else {
            $sql = "INSERT INTO jadwal (film_id, studio, tanggal_tayang, jam_tayang, harga, sisa_kursi) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($koneksi, $sql);
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "isssii", $film_angka, $studio, $tanggal, $jam, $harga_angka, $kursi_angka);
            }
        }

        if ($stmt) {
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                mysqli_close($koneksi);
                header("Location: jadwal_data.php?status=tersimpan");
                exit;
            }
            $errors[] = "Gagal menyimpan: " . mysqli_stmt_error($stmt);
        } else {
            $errors[] = "Gagal menyiapkan query: " . mysqli_error($koneksi);
        }
    }
} elseif ($edit) {
    // Mengisi form dengan data lama
    $stmt = mysqli_prepare($koneksi, "SELECT film_id, studio, tanggal_tayang, jam_tayang, harga, sisa_kursi FROM jadwal WHERE id = ?");
    $lama = null;
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id_angka);
        mysqli_stmt_execute($stmt);
        $lama = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);
    }
    if (!$lama) {
        mysqli_close($koneksi);
        header("Location: jadwal_data.php?status=tidak_ditemukan");
        exit;
    }
    $film_id = $lama["film_id"];
    $studio  = $lama["studio"];
    $tanggal = $lama["tanggal_tayang"];
    $jam     = $lama["jam_tayang"];
    $harga   = $lama["harga"];
    $kursi   = $lama["sisa_kursi"];
}

$daftar_film = mysqli_query($koneksi, "SELECT id, judul FROM film ORDER BY judul ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo $edit ? "Ubah Jadwal" : "Tambah Jadwal"; ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #1f3864; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type="number"], input[type="date"], input[type="time"], select { width: 320px; padding: 6px; }
        button { margin-top: 16px; padding: 8px 20px; }
        .gagal { background: #fdecea; border-left: 5px solid #c0392b; padding: 10px; width: 400px; }
    </style>
</head>
<body>
    <h1><?php echo $edit ? "Ubah Jadwal" : "Tambah Jadwal"; ?></h1>

    <?php if (!empty($errors)) { ?>
        <div class="gagal">
            <ul>
                <?php foreach ($errors as $pesan) { ?>
                    <li><?php echo htmlspecialchars($pesan); ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <form action="jadwal_form.php" method="post">
        <input type="hidden" name="id" value="<?php echo $edit ? $id_angka : ""; ?>">

        <label for="film_id">Film</label>
        <select id="film_id" name="film_id">
            <option value="">-- Pilih Film --</option>
            <?php if ($daftar_film) { while ($f = mysqli_fetch_assoc($daftar_film)) { ?>
                <option value="<?php echo (int) $f["id"]; ?>" <?php if ((string) $film_id === (string) $f["id"]) { echo "selected"; } ?>>
                    <?php echo htmlspecialchars($f["judul"]); ?>
                </option>
            <?php } } ?>
        </select>

        <label for="studio">Studio</label>
        <select id="studio" name="studio">
            <?php foreach ($daftar_studio as $s) { ?>
                <option value="<?php echo $s; ?>" <?php if ($studio === $s) { echo "selected"; } ?>><?php echo $s; ?></option>
            <?php } ?>
        </select>

        <label for="tanggal">Tanggal Tayang</label>
        <input type="date" id="tanggal" name="tanggal" value="<?php echo htmlspecialchars($tanggal); ?>">

        <label for="jam">Jam Tayang</label>
        <input type="time" id="jam" name="jam" value="<?php echo htmlspecialchars($jam); ?>">

        <label for="harga">Harga Tiket (Rp)</label>
        <input type="number" id="harga" name="harga" min="1" value="<?php echo htmlspecialchars($harga); ?>">

        <label for="kursi">Sisa Kursi</label>
        <input type="number" id="kursi" name="kursi" min="0" value="<?php echo htmlspecialchars($kursi); ?>">

        <button type="submit">Simpan</button>
        <a href="jadwal_data.php">Batal</a>
    </form>
</body>
</html>
<?php mysqli_close($koneksi); ?>