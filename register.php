<?php
// register.php - Daftar akun pelanggan (form dan proses dalam satu file)
session_start();
if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}
require_once "koneksi.php";

$nama = $username = $pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama       = trim($_POST["nama_lengkap"] ?? "");
    $username   = trim($_POST["username"] ?? "");
    $password   = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || $username === "" || $password === "") {
        $pesan = "Semua kolom wajib diisi.";
    } elseif (strlen($password) < 6) {
        $pesan = "Password minimal 6 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        $stmt = mysqli_prepare($koneksi, "SELECT id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);

        if (mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0) {
            $pesan = "Username sudah dipakai.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($koneksi, "INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, 'pelanggan')");
            mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $nama);

            if (mysqli_stmt_execute($stmt)) {
                header("Location: login.php?status=terdaftar");
                exit;
            }
            $pesan = "Pendaftaran gagal, coba lagi.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - Tiket Film</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="kotak">
        <h1>Daftar Akun</h1>
        <?php if ($pesan !== "") { ?>
            <p class="gagal"><?php echo htmlspecialchars($pesan); ?></p>
        <?php } ?>
        <form action="register.php" method="post">
            <label for="nama_lengkap">Nama Lengkap</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="100" value="<?php echo htmlspecialchars($nama); ?>">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" maxlength="50" value="<?php echo htmlspecialchars($username); ?>">
            <label for="password">Password (minimal 6 karakter)</label>
            <input type="password" id="password" name="password">
            <label for="konfirmasi">Ulangi Password</label>
            <input type="password" id="konfirmasi" name="konfirmasi">
            <button type="submit">Daftar</button>
        </form>
        <p>Sudah punya akun? <a href="login.php">Login</a></p>
    </div>
</body>
</html>