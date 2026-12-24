<?php
// index.php - Pintu masuk aplikasi: arahkan ke login atau dashboard
session_start();

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
} else {
    header("Location: login.php");
}
exit;