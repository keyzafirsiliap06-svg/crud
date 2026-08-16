<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>
</head>
<body>

    <h1>TABEL SISWA</h1>

    <a href = "tambah.php">TAMBAH DATA</a>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>NO</th>
            <th>NIS</th>
            <th>NAMA</th>
            <th>UMUR</th>
            <th>EMAIL</th>
            <th>AKSI</th>
        </tr>

        <?php
        // Memanggil file koneksi.php
        require_once 'koneksi.php';

        $query = "SELECT * FROM tabel_siswa";
        $data = mysqli_query($koneksi, $query);

        $i = 1;

        while ($siswa = mysqli_fetch_assoc($data)) {
        ?>

        <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo $siswa['NIS']; ?></td>
            <td><?php echo $siswa['NAMA']; ?></td>
            <td><?php echo $siswa['UMUR']; ?></td>
            <td><?php echo $siswa['EMAIL']; ?></td>
            <td>
                <a href="edit.php?id=<?php  echo $siswa['ID'];?>">Edit</a> |
                <a href="hapus.php?id=<?php echo $siswa['ID'];?>" onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')">
                    Hapus
                </a>
            </td>
        </tr>

        <?php
        }
        ?>

    </table>
</body>
</html>