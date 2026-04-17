<?php
$nama = $_POST['nama'];
$nim = $_POST['nim'];
$jurusan = $_POST['jurusan'];
?>
<!DOCTYPE html>
<html>

<head>
    <title>Pilih Kandidat</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <h2>Pilih Kandidat</h2>

    <div class="grid">

        <!-- Kandidat 1 -->
        <form action="proses_vote.php" method="POST">
            <input type="hidden" name="nama" value="<?= $nama ?>">
            <input type="hidden" name="nim" value="<?= $nim ?>">
            <input type="hidden" name="jurusan" value="<?= $jurusan ?>">
            <input type="hidden" name="pilihan" value="1">

            <div class="card kandidat">
                <img src="./assets/01.jpeg" class="foto">
                <h3>01</h3>
                <h5>ADIN & FAHRI</h5>
                <br>
                <button type="submit">Pilih</button>
            </div>
        </form>

        <!-- Kandidat 2 -->
        <form action="proses_vote.php" method="POST">
            <input type="hidden" name="nama" value="<?= $nama ?>">
            <input type="hidden" name="nim" value="<?= $nim ?>">
            <input type="hidden" name="jurusan" value="<?= $jurusan ?>">
            <input type="hidden" name="pilihan" value="2">

            <div class="card kandidat">
                <img src="./assets/02.jpeg" class="foto">
                <h3>02</h3>
                <h5>TENO & ANGGUN</h5>
                <br>
                <button type="submit">Pilih</button>
            </div>
        </form>

    </div>
</div>
</body>
</html>