<?php

require_once 'koneksi.php';

$query = "SELECT * FROM tabel_siswa";
$data = mysqli_query($koneksi, $query);

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Siswa</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous">
</head>

<body>
    <!-- CONTAINER -->
    <div class="mx-auto p-4" style="width: 1000px;">
        <!-- CARD -->
        <div class="card">
            <!-- JUDUL -->
            <h1 class="card-header text-center pt-4">
                TABEL SISWA
            </h1>
            <!-- CARD BODY -->
            <div class="card-body">
                <!-- TOMBOL TAMBAH -->
                <a href="tambah.php" class="btn btn-primary mb-3">
                    TAMBAH DATA
                </a>
                <!-- TABLE -->
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">NO</th>
                            <th scope="col">NIS</th>
                            <th scope="col">NAMA</th>
                            <th scope="col">UMUR</th>
                            <th scope="col">EMAIL</th>
                            <th scope="col">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        while ($siswa = mysqli_fetch_assoc($data)) {
                        ?>
                            <tr>
                                <td>
                                    <?php echo $i++; ?>
                                </td>
                                <td>
                                    <?php echo $siswa['NIS']; ?>
                                </td>
                                <td>
                                    <?php echo $siswa['NAMA']; ?>
                                </td>
                                <td>
                                    <?php echo $siswa['UMUR']; ?>
                                </td>
                                <td>
                                    <?php echo $siswa['EMAIL']; ?>
                                </td>
                                <td>
                                    <!-- TOMBOL EDIT -->
                                    <a href="edit.php?id=<?php echo $siswa['ID']; ?>"
                                        class="btn btn-warning btn-sm">
                                        Edit
                                    </a>
                                    <!-- TOMBOL HAPUS -->
                                    <a href="hapus.php?id=<?php echo $siswa['ID']; ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>