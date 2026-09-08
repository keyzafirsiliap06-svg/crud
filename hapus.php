<?php

require_once 'koneksi.php';

$id = $_GET['id'];

$query = "DELETE FROM tabel_siswa WHERE ID = '$id'";

$hasil = mysqli_query($koneksi, $query);

if ($hasil) {

    header("Location: index.php");
    exit;
} else {

    echo "Data gagal dihapus: " . mysqli_error($koneksi);
}
