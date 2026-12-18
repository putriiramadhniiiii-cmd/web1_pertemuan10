
<?php
include 'koneksi.php';

// Mengambil ID dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id < 1) {
    die("ID jenis pelanggan tidak valid.");
}

// Mengambil data berdasarkan ID
$query = mysqli_query($koneksi, "SELECT * FROM jenis_pelanggan WHERE id_jenis = $id");

if (!$query) {
    die("Gagal mengambil data: " . mysqli_error($koneksi));
}

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data jenis pelanggan tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Jenis Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Edit Jenis Pelanggan</h1>
    <p>Praktikum Pemrograman Web I - Pertemuan 10</p>

    <form action="update_jenis.php" method="POST">

        <input type="hidden" name="id_jenis"
               value="<?php echo $data['id_jenis']; ?>">

        <label>Nama Jenis Pelanggan</label>

        <input type="text"
               name="nama_jenis"
               value="<?php echo htmlspecialchars($data['nama_jenis'], ENT_QUOTES, 'UTF-8'); ?>"
               required>

        <button type="submit" class="btn">
            Update Jenis Pelanggan
        </button>

    </form>

    <br>

    <a href="jenis_pelanggan.php">Kembali ke Jenis Pelanggan</a>

</div>

</body>
</html>
