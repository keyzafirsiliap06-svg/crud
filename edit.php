<?php

require_once 'koneksi.php';

// Cek ID dari URL
if (!isset($_GET['id'])) {
    echo "ID siswa tidak ditemukan.";
    exit;
}

$id = $_GET['id'];

// Ambil data siswa
$query = "SELECT * FROM tabel_siswa WHERE ID = '$id'";
$data = mysqli_query($koneksi, $query);

if (!$data) {
    echo "Query gagal: " . mysqli_error($koneksi);
    exit;
}

$siswa = mysqli_fetch_assoc($data);

if (!$siswa) {
    echo "Data siswa tidak ditemukan.";
    exit;
}

// Proses UPDATE
if (isset($_POST['update'])) {

    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $umur = $_POST['umur'];
    $email = $_POST['email'];

    $query = "UPDATE tabel_siswa SET
                NIS = '$nis',
                NAMA = '$nama',
                UMUR = '$umur',
                EMAIL = '$email'
              WHERE ID = '$id'";

    $hasil = mysqli_query($koneksi, $query);

    if ($hasil) {
        header("Location: index.php");
        exit;
    } else {
        echo "Data gagal diupdate: " . mysqli_error($koneksi);
    }
}

?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Edit Data Siswa</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous">

</head>

<body>

    <div class="mx-auto p-4" style="width: 700px;">

        <div class="card">

            <h1 class="card-header text-center">
                EDIT SISWA
            </h1>

            <div class="card-body">

                <form method="post">

                    <!-- NIS -->
                    <div class="mb-3">

                        <label for="nis" class="form-label">
                            NIS
                        </label>

                        <input type="text"
                            class="form-control"
                            name="nis"
                            id="nis"
                            value="<?= $siswa['NIS']; ?>"
                            required>

                    </div>

                    <!-- NAMA -->
                    <div class="mb-3">

                        <label for="nama" class="form-label">
                            NAMA
                        </label>

                        <input type="text"
                            class="form-control"
                            name="nama"
                            id="nama"
                            value="<?= $siswa['NAMA']; ?>"
                            required>

                    </div>

                    <!-- UMUR -->
                    <div class="mb-3">

                        <label for="umur" class="form-label">
                            UMUR
                        </label>

                        <input type="number"
                            class="form-control"
                            name="umur"
                            id="umur"
                            value="<?= $siswa['UMUR']; ?>"
                            required>

                    </div>

                    <!-- EMAIL -->
                    <div class="mb-3">

                        <label for="email" class="form-label">
                            EMAIL
                        </label>

                        <input type="email"
                            class="form-control"
                            name="email"
                            id="email"
                            value="<?= $siswa['EMAIL']; ?>"
                            required>

                    </div>

                    <!-- TOMBOL UPDATE -->
                    <button type="submit"
                        name="update"
                        class="btn btn-warning">

                        UPDATE

                    </button>

                    <!-- TOMBOL KEMBALI -->
                    <a href="index.php"
                        class="btn btn-secondary">

                        KEMBALI

                    </a>

                </form>

            </div>

        </div>

    </div>

</body>

</html>