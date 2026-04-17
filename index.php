<!DOCTYPE html>
<html>
<head>
    <title>Voting BEM</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <div class="card">
        <img src="./assets/logo-kampus.jpg" alt="" class="img-form">
        <h2>FORM</h2>
        <form action="voting.php" method="POST">
            <input type="text" name="nama" placeholder="Nama" required>
            <input type="text" name="nim" placeholder="NIM" required>
            <select name="jurusan" required>
                <option value="">-- Pilih Prodi --</option>
                <option value="Keperawatan">Keperawatan</option>
                <option value="Kesehatan Masyarakat">Kesehatan Masyarakat</option>
                <option value="Farmasi">Farmasi</option>
                <option value="Bidan">Bidan</option>
                <option value="Teknologi Informasi">Teknologi Informasi</option>
                <option value="Teknik Sipil">Teknik Sipil</option>
                <option value="Ners">Ners</option>
            </select>
            <button type="submit">Lanjut</button>
        </form>
    </div>
</div>
</body>
</html>