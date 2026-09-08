<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="d-flex flex-column min-hv-100">
    <!--NAVBAR-->
    <nav class="navbar navbar-expand-lg bg-dark border-bottom border-body" data-bs-theme="dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Aplikasi</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Pricing</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" aria-disabled="true">Disabled</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!--END OF NAVBAR-->

    <!--MAIN CONTENT-->
    <div class="container">
        <div class="card my-5">
            <div class="card-header">
                Data Siswa
            </div>
            <div class="card-body">
                <a href="tambah.php" class="btn btn-primary">Tambah Siswa</a>
                <table class="table table-hover table-bordered mt-3">
                    <thead>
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
                        require_once 'koneksi.php';

                        $query = "SELECT * FROM tabel_siswa";
                        $data = mysqli_query($koneksi, $query);

                        while ($siswa = mysqli_fetch_assoc($data)) {
                        ?>

                            <tr>
                                <th scope="row">
                                    <?php echo isset($i) ? ++$i : ($i = 1) ?>
                                </th>
                                <td>
                                    <?php echo $siswa['NIS'] ?>
                                </td>
                                <td>
                                    <?php echo $siswa['NAMA'] ?>
                                </td>
                                <td>
                                    <?php echo $siswa['UMUR'] ?>
                                </td>
                                <td>
                                    <?php echo $siswa['EMAIL'] ?>
                                </td>
                                <td>
                                    <a href="edit.php?id=<?php echo $siswa['ID'] ?>" class="btn btn-success">Edit</a>
                                    <a href="hapus.php?id=<?php echo $siswa['ID'] ?>" class=" btn btn-danger">Hapus</a>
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
    <!-- END OF MAIN CONTENT -->
    <!-- FOOTER -->
    <footer class="bg-dark text-white text-center text-lg-start mt-auto">
        <div class="container p-4">
            <p>&copy; 2026 EVOSYN. All rights reserved.</p>
        </div>
    </footer>
    <!-- END OF FOOTER -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>