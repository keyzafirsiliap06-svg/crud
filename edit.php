<?php
require_once 'koneksi.php';

$id= $_GET['id'];
$query = "SELECT * FROM tabel_siswa WHERE ID = '$id'";
$data = mysqli_query($koneksi, $query);
$siswa = mysqli_fetch_assoc($data);

if(isset($_POST['ubah'])){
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

mysqli_query($koneksi, $query);
header("Location: index.php");
exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>EDIT TABEL</h1>
    <form method="post">
        <label for="nis">NIS:</label>
        <input type="text" name="nis" id="nis" 
        value  = "<?php echo $siswa['NIS']; ?>"required>
        <br><br>
        <label for="nama">NAMA:</label>
        <input type="text" name="nama" id="nama" 
        value  = "<?php echo $siswa['NAMA']; ?>"required>
        <br><br>
        <label for="umur">UMUR:</label>
        <input type="text" name="umur" id="umur" 
        value  = "<?php echo $siswa['UMUR']; ?>"required>
        <br><br>
        <label for="email">EMAIL:</label>
        <input type="text" name="email" id="email" 
        value  = "<?php echo $siswa['EMAIL']; ?>"required>
        <br><br>
        <input type="submit" name="ubah" value="UBAH">
    </form>  
</body>
</html>