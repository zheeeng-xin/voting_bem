<?php
// ======================
// KONFIG DATABASE
// ======================
$host = "localhost";
$user = "root";
$pass = "";
$db   = "voting_bem";

// koneksi
$conn = new mysqli($host, $user, $pass, $db);

// cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// ======================
// DOWNLOAD JO
// ======================
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=rekap_voting.csv');

// buka output
$output = fopen("php://output", "w");

// ======================
// KOLOM GOGHIYA
// ======================
fputcsv($output, ['Nama', 'NIM', 'Pilihan']);

// ======================
// SENSOR
// ======================
function sensorNama($nama){
    $nama = trim($nama);
    $len = strlen($nama);

    if($len <= 1) return "*";

    return substr($nama, 0, 1) . str_repeat("*", $len - 1);
}

function sensorNim($nim){
    $nim = trim($nim);
    $len = strlen($nim);

    if($len <= 4) return str_repeat("*", $len);

    return substr($nim, 0, 2) . str_repeat("*", $len - 4) . substr($nim, -2);
}

// ======================
// AMBIL DATA
// ======================
$sql = "SELECT nama, nim, pilihan FROM voting";
$result = $conn->query($sql);

// ======================
// LOOP DATA
// ======================
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()){

        $nama = sensorNama($row['nama']);
        $nim  = sensorNim($row['nim']);
        $pilihan = ($row['pilihan'] == 1) ? "01" : "02";

        fputcsv($output, [$nama, $nim, $pilihan]);
    }
}

// ======================
// CLOSE
// ======================
fclose($output);
$conn->close();
exit;
?>