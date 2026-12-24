<?php
// register.php - Pendaftaran akun pelanggan (form dan proses dalam satu file)
session_start();

// Yang sudah login tidak perlu daftar lagi
if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

require_once "koneksi.php";

$nama = $username = "";
$errors = array();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama       = isset($_POST["nama_lengkap"]) ? trim($_POST["nama_lengkap"]) : "";
    $username   = isset($_POST["username"])     ? trim($_POST["username"])     : "";
    $password   = isset($_POST["password"])     ? $_POST["password"]           : "";
    $konfirmasi = isset($_POST["konfirmasi"])   ? $_POST["konfirmasi"]         : "";

    // 1. Validasi isian
    if (empty($nama)) {
        $errors[] = "Nama lengkap tidak boleh kosong.";
    } elseif (strlen($nama) > 100) {
        $errors[] = "Nama lengkap maksimal 100 karakter.";
    }

    if (empty($username)) {
        $errors[] = "Username tidak boleh kosong.";
    } elseif (strlen($username) < 4 || strlen($username) > 50) {
        $errors[] = "Username harus 4 sampai 50 karakter.";
    }

    if ($password === "") {
        $errors[] = "Password tidak boleh kosong.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password minimal 6 karakter.";
    } elseif ($password !== $konfirmasi) {
        $errors[] = "Konfirmasi password tidak sama.";
    }

    // 2. Cek username sudah dipakai atau belum
    if (empty($errors)) {
        $stmt = mysqli_prepare($koneksi, "SELECT id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        $sudah_ada = mysqli_num_rows($hasil) > 0;
        mysqli_stmt_close($stmt);

        if ($sudah_ada) {
            $errors[] = "Username sudah dipakai, pilih username lain.";
        }
    }

    // 3. Simpan akun baru (role selalu pelanggan, ditentukan oleh server)
    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, 'pelanggan')";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $nama);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($koneksi);
            header("Location: login.php?status=terdaftar");
            exit;
        }
        $errors[] = "Gagal mendaftar: " . mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
    }
}
mysqli_close($koneksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - CineTix</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="halaman-login">
    <div class="kotak">
        <h1>Daftar Akun</h1>

        <?php if (!empty($errors)) { ?>
            <div class="gagal">
                <ul>
                    <?php foreach ($errors as $pesan) { ?>
                        <li><?php echo htmlspecialchars($pesan); ?></li>
                    <?php } ?>
                </ul>
            </div>
        <?php } ?>

        <form action="register.php" method="post">
            <label for="nama_lengkap">Nama Lengkap</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="100"
                   value="<?php echo htmlspecialchars($nama); ?>">

            <label for="username">Username</label>
            <input type="text" id="username" name="username" maxlength="50"
                   value="<?php echo htmlspecialchars($username); ?>">

            <label for="password">Password (minimal 6 karakter)</label>
            <input type="password" id="password" name="password" maxlength="100">

            <label for="konfirmasi">Ulangi Password</label>
            <input type="password" id="konfirmasi" name="konfirmasi" maxlength="100">

            <button type="submit">Daftar</button>
        </form>

        <p>Sudah punya akun? <a href="login.php">Login</a></p>
    </div>
</body>
</html>