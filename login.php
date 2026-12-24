<?php
// login.php - Form login
session_start();

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

$error = isset($_SESSION["login_error"]) ? $_SESSION["login_error"] : "";
unset($_SESSION["login_error"]);

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Dakota Cinema</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="halaman-login">
    <div class="kotak">
        <h1>Login - Dakota Cinema</h1>

        <?php if ($error !== "") { ?>
            <p class="gagal"><?php echo htmlspecialchars($error); ?></p>
        <?php } elseif ($status === "logout") { ?>
            <p class="sukses">Anda berhasil logout.</p>
        <?php } elseif ($status === "harus_login") { ?>
            <p class="gagal">Silakan login terlebih dahulu.</p>
        <?php } elseif ($status === "terdaftar") { ?>
            <p class="sukses">Pendaftaran berhasil, silakan login.</p>
        <?php } ?>

        <form action="proses_login.php" method="post">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" maxlength="50" required autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" maxlength="100" required>

            <button type="submit" name="login">Login</button>
        </form>

        <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    </div>
</body>
</html>