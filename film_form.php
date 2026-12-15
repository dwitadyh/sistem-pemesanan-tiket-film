<?php
// film_form.php - form tambah film (CREATE), form dan proses dalam satu file
require_once 'koneksi.php';

$daftar_rating = array('SU', '13+', '17+', '21+');
$id = isset($_POST['id']) ? trim($_POST['id']) : (isset($_GET['id']) ? trim($_GET['id']) : '');
$edit = ($id !== '' && ctype_digit($id));
$id_angka = $edit ? (int) $id : 0;

$judul = $genre = $durasi_menit = $sinopsis = '';
$rating = 'SU';
$errors = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul          = isset($_POST['judul'])        ? trim($_POST['judul'])         : '';
    $genre          = isset($_POST['genre'])        ? trim($_POST['genre'])         : '';
    $durasi_menit   = isset($_POST['durasi_menit']) ? trim($_POST['durasi_menit'])  : '';
    $rating         = isset($_POST['rating'])       ? trim($_POST['rating'])        : '';
    $sinopsis       = isset($_POST['sinopsis'])     ? trim($_POST['sinopsis'])      : '';

    // Validasi input
    if (empty($judul)) {
        $errors[] = 'Judul film harus diisi.';
    } elseif (strlen($judul) > 100) {
        $errors[] = 'Judul film maksimal 100 karakter.';
    }
    if (empty($genre)) {
        $errors[] = 'Genre film harus diisi.';
    } elseif (strlen($genre) > 50) {
        $errors[] = 'Genre film maksimal 50 karakter.';
    }
    if ($durasi_menit === '' || !ctype_digit($durasi_menit) || (int) $durasi_menit < 1) {
        $errors[] = 'Durasi film harus berupa angka lebih dari 0.';
    }
    if (!in_array($rating, $daftar_rating, true)) {
        $errors[] = 'Rating usia tidak valid.';
    }
    if (empty($sinopsis)) {
        $errors[] = 'Sinopsis film harus diisi.';
    }

    // Jika tidak ada error, simpan ke database
    if (empty($errors)) {
        $durasi_menit = (int) $durasi_menit; // Pastikan durasi_menit adalah integer

        if ($edit) {
            // Update data film
            $sql = "UPDATE film SET judul = ?, genre = ?, durasi_menit = ?, rating_usia = ?, sinopsis = ? WHERE id = ?";
            $stmt = mysqli_prepare($koneksi, $sql);
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'ssissi', $judul, $genre, $durasi_menit, $rating, $sinopsis, $id_angka);
            }
        } else {
            // Insert data film baru
            $sql = "INSERT INTO film (judul, genre, durasi_menit, rating_usia, sinopsis) VALUES (?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($koneksi, $sql);
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'ssiss', $judul, $genre, $durasi_menit, $rating, $sinopsis);
            }
        }

        if (isset($stmt) && $stmt) {
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                mysqli_close($koneksi);
                header('Location: film_data.php?status=tersimpan');
                exit;
            }
            $errors[] = 'Gagal menyimpan data: ' . mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
        } else {
            $errors[] = 'Gagal menyimpan data: ' . mysqli_error($koneksi);
        }
    }
}

elseif ($edit) {
    $stmt = mysqli_prepare($koneksi, "SELECT judul, genre, durasi_menit, rating_usia, sinopsis FROM film WHERE id = ?");
    $lama = null;
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'i', $id_angka);
        mysqli_stmt_execute($stmt);
        $lama = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);
    }
    if (!$lama) {
        mysqli_close($koneksi);
        header('Location: film_data.php?status=tidak_ditemukan');
        exit;
    }
    $judul = $lama['judul'];
    $genre = $lama['genre'];
    $durasi_menit = $lama['durasi_menit'];
    $rating = $lama['rating_usia'];
    $sinopsis = $lama['sinopsis'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Film</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #1f3864; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type="text"], input[type="number"], select, textarea { width: 320px; padding: 6px; }
        button { margin-top: 16px; padding: 8px 20px; }
        .gagal { background: #fdecea; border-left: 5px solid #c0392b; padding: 10px; width: 400px; }
    </style>
</head>
<body>
    <h1>Tambah Film</h1>
    <?php if (!empty($errors)) { ?>
        <div class="gagal">
            <ul>
                <?php foreach ($errors as $pesan) { ?>
                    <li><?php echo htmlspecialchars($pesan); ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>
    <form action="film_form.php" method="post">
        <input type="hidden" name="id" value="<?php echo $edit ? $id_angka : ''; ?>">

        <label for="judul">Judul Film:</label>
        <input type="text" id="judul" name="judul" maxlength="100" value="<?php echo htmlspecialchars($judul); ?>">
        
        <label for="genre">Genre:</label>
        <input type="text" id="genre" name="genre" maxlength="50" value="<?php echo htmlspecialchars($genre); ?>">

        <label for="durasi_menit">Durasi (menit):</label>
        <input type="number" id="durasi_menit" name="durasi_menit" min="1" value="<?php echo htmlspecialchars($durasi_menit); ?>">

        <label for="rating">Rating Usia:</label>
        <select id="rating" name="rating">
            <?php foreach ($daftar_rating as $r) { ?>
                <option value="<?php echo $r; ?>" <?php if ($rating === $r) { echo 'selected'; } ?>><?php echo $r; ?></option>
            <?php } ?>
        </select>

        <label for="sinopsis">Sinopsis:</label>
        <textarea id="sinopsis" name="sinopsis" rows="4"><?php echo htmlspecialchars($sinopsis); ?></textarea>

        <button type="submit">Simpan</button>
        <a href="film_data.php">Batal</a>
    </form>
</body>
</html>
<?php mysqli_close($koneksi); ?>