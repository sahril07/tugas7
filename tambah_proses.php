<?php
include 'koneksi.php';

$nama = $_POST['nama_sopir'];
$tgl  = $_POST['tgl_lahir'];
$nohp = $_POST['no_hp'];

$query = "INSERT INTO sopir (nama_sopir, tgl_lahir, no_hp) VALUES ('$nama', '$tgl', '$nohp')";
mysqli_query($koneksi, $query);

header("Location: index.php");
?>
