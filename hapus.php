<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    require_once 'koneksi.php';
    $id = $_GET['id'];
    $query = "DELETE FROM tabel_siswa WHERE ID = '$id'";
    mysqli_query($koneksi, $query);
    header("Location: index.php");
    exit
    ?>
</body>
</html>