<?php
include "config/koneksi.php";
$data = mysqli_query($conn, "SELECT COUNT(*) as total FROM voting");
$row = mysqli_fetch_assoc($data);
echo $row['total'];
