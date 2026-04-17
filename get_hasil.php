<?php
include "config/koneksi.php";
$k1 = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM voting WHERE pilihan='1'"));
$k2 = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM voting WHERE pilihan='2'"));
echo json_encode(["kandidat1"=>$k1,"kandidat2"=>$k2]);
