
<?php
include 'koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM pelanggan");

if (!$query) {
    die("Gagal menampilkan data: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Data Pelanggan</h1>
<p>Praktikum Pemrograman Web I - Pertemuan 10</p>

<a href="index.php" class="btn">Kembali ke Produk</a>

<table>
<tr>
    <th>ID</th>
    <th>Nama Pelanggan</th>
    <th>Email</th>
    <th>No HP</th>
    <th>Alamat</th>
</tr>

<?php while ($data = mysqli_fetch_assoc($query)) { ?>
<tr>
    <td><?php echo $data['id_pelanggan']; ?></td>
    <td><?php echo htmlspecialchars($data['nama_pelanggan']); ?></td>
    <td><?php echo htmlspecialchars($data['email']); ?></td>
    <td><?php echo htmlspecialchars($data['no_hp']); ?></td>
    <td><?php echo htmlspecialchars($data['alamat']); ?></td>
</tr>
<?php } ?>

</table>
</div>

</body>
</html>
