<?php

require_once 'koneksi.php';

if (isset($_POST['simpan'])) {

    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $umur = $_POST['umur'];
    $email = $_POST['email'];

    $query = "INSERT INTO tabel_siswa 
              (NIS, NAMA, UMUR, EMAIL) 
              VALUES 
              ('$nis', '$nama', '$umur', '$email')";

    $hasil = mysqli_query($koneksi, $query);

    if ($hasil) {

        header("Location: index.php");
        exit;
    } else {

        echo "Data gagal ditambahkan: " . mysqli_error($koneksi);
    }
}

?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Tambah Data Siswa</title>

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
                TAMBAH SISWA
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
                            required>

                    </div>

                    <!-- TOMBOL -->

                    <button type="submit"
                        name="simpan"
                        class="btn btn-primary">

                        SIMPAN

                    </button>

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