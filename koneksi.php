<?php
// Koneksi ke database
define('HOST_NAME', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_sekolah');

$koneksi = mysqli_connect(HOST_NAME, DB_USER, DB_PASS, DB_NAME);

//Cek kondisi
if (!$koneksi){
    die ("Koneksi gagal: " . 
    mysqli_connect_error());
} else{
    echo("Koneksi Berhasil");
}
?>