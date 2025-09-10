<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Sopir</title>
</head>
<body>
    <h2>Data Sopir</h2>
    <a href="tambah.php">+ Tambah Sopir</a><br><br>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama Sopir</th>
            <th>Tanggal Lahir</th>
            <th>No HP</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        $query = mysqli_query($koneksi, "SELECT * FROM sopir ORDER BY id_sopir ASC");
        while ($row = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama_sopir']; ?></td>
            <td><?= $row['tgl_lahir']; ?></td>
            <td><?= $row['no_hp']; ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id_sopir']; ?>">Edit</a> | 
                <a href="hapus.php?id=<?= $row['id_sopir']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
