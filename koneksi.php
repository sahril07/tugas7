<?php
$host = "localhost";
$user = "xiirpl3-31"; // ganti jika ada user lain
$pass = "0082996505";     // ganti jika pakai password
$db   = "db_xiirpl3-31_1";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
