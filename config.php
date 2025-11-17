<?php
// config.php - Koneksi Database
$host = "localhost";
$dbname = "demo_login";
$db_username = "root";
$db_password = "";

$conn = mysqli_connect($host, $db_username, $db_password, $dbname);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>