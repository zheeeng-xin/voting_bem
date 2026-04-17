<?php
include "config/koneksi.php";

$nama = $_POST['nama'];
$nim = $_POST['nim'];
$jurusan = $_POST['jurusan'];
$pilihan = $_POST['pilihan'];

$cek = mysqli_query($conn, "SELECT * FROM voting WHERE nim='$nim'");
if(mysqli_num_rows($cek) > 0){
    echo "<script>alert('NIM sudah voting!'); window.location='index.php';</script>";
    exit;
}

mysqli_query($conn, "INSERT INTO voting (nama,nim,jurusan,pilihan) 
VALUES ('$nama','$nim','$jurusan','$pilihan')");

header("Location: selesai.php");
