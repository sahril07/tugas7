<?php
include 'koneksi.php';

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM sopir WHERE id_sopir='$id'");

header("Location: index.php");
?>
