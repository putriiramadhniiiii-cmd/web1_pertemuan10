
<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Jenis Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Tambah Jenis Pelanggan</h1>
    <p>Praktikum Pemrograman Web I - Pertemuan 10</p>

    <form action="simpan_jenis.php" method="POST">

        <label>Nama Jenis Pelanggan</label>

        <input
            type="text"
            name="nama_jenis"
            placeholder="Contoh: Member atau Biasa"
            required
        >

        <button type="submit" class="btn">
            Simpan Jenis Pelanggan
        </button>

    </form>

    <a href="jenis_pelanggan.php">Kembali ke Jenis Pelanggan</a>

</div>

</body>
</html>
