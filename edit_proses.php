<?php
include 'koneksi.php';

$id   = $_POST['id_sopir'];
$nama = $_POST['nama_sopir'];
$tgl  = $_POST['tgl_lahir'];
$nohp = $_POST['no_hp'];

$query = "UPDATE sopir SET nama_sopir='$nama', tgl_lahir='$tgl', no_hp='$nohp' WHERE id_sopir='$id'";
mysqli_query($koneksi, $query);

header("Location: index.php");
?>
