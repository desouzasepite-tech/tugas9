<?php
$host = "localhost";
$user = "xirpl2-8"; // sesuaikan
$pass = "0081749319";     // sesuaikan
$db   = "db_xirpl2-8_1";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
