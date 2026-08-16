<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>TAMBAH SISWA</h1>
    <form method="post" action="">
        <label for="nis">NIS:</label>
        <input type="text" name="nis" id="nis" required>
        <br><br>
        <label for="nama">NAMA:</label>
        <input type="text" name="nama" id="nama" required>
        <br><br>
        <label for="umur">UMUR:</label>
        <input type="text" name="umur" id="umur" required>
        <br><br>
        <label for="email">EMAIL:</label>
        <input type="text" name="email" id="email" required>
        <br><br>
        <input type="submit" name="simpan" value="SIMPAN">
    </form>   
    <?php
    require_once 'koneksi.php';

    if (isset($_POST['simpan'])){
        $nis = $_POST['nis'];
        $nama = $_POST['nama'];
        $umur = $_POST['umur'];
        $email = $_POST['email'];  
        $query = "INSERT INTO tabel_siswa (NIS, NAMA, UMUR, EMAIL) VALUES('$nis', '$nama', '$umur', '$email')";
        mysqli_query($koneksi, $query);
        header("Location: index.php");
        exit;
    }
    ?>
</body>
</html>