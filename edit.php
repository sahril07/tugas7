<?php
include 'koneksi.php';
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM sopir WHERE id_sopir='$id'");
$data = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Sopir</title>
</head>
<body>
    <h2>Edit Sopir</h2>
    <form method="POST" action="edit_proses.php">
        <input type="hidden" name="id_sopir" value="<?= $data['id_sopir']; ?>">
        Nama Sopir: <input type="text" name="nama_sopir" value="<?= $data['nama_sopir']; ?>" required><br><br>
        Tanggal Lahir: <input type="date" name="tgl_lahir" value="<?= $data['tgl_lahir']; ?>" required><br><br>
        No HP: <input type="text" name="no_hp" value="<?= $data['no_hp']; ?>" required><br><br>
        <input type="submit" value="Update">
    </form>
</body>
</html>
