
<?php
include 'koneksi.php';

$query = mysqli_query($koneksi, "
    SELECT * FROM jenis_pelanggan
    ORDER BY id_jenis ASC
");

if (!$query) {
    die("Gagal mengambil data: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Jenis Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Daftar Jenis Pelanggan</h1>
    <p>Praktikum Pemrograman Web I - Pertemuan 10</p>

    <a href="tambah_jenis.php" class="btn">
        + Tambah Jenis Pelanggan
    </a>

    <a href="pelanggan.php" class="btn">
        Data Pelanggan
    </a>

    <a href="index.php" class="btn">
        Daftar Produk
    </a>

    <table>
        <tr>
            <th>No</th>
            <th>ID Jenis</th>
            <th>Nama Jenis Pelanggan</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        while ($data = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>

            <td><?php echo $data['id_jenis']; ?></td>

            <td>
                <?php echo htmlspecialchars($data['nama_jenis']); ?>
            </td>

            <td>
                <a class="edit"
                   href="edit_jenis.php?id=<?php echo $data['id_jenis']; ?>">
                   Edit
                </a>

                <a class="hapus"
                   href="hapus_jenis.php?id=<?php echo $data['id_jenis']; ?>"
                   onclick="return confirm('Yakin ingin menghapus data ini?')">
                   Hapus
                </a>
            </td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>
