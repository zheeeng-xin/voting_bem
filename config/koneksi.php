<?php
$conn = mysqli_connect("localhost", "root", "", "voting_bem");
if(!$conn){
    die("Koneksi gagal");
}
