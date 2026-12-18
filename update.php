
<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = (int) $_POST['id'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $merek = mysqli_real_escape_string($koneksi, $_POST['merek']);
    $kategori = (int) $_POST['id_kategori'];
    $harga = (float) $_POST['harga'];
    $stok = (int) $_POST['stok'];

    $sql = "UPDATE produk SET
            nama_produk='$nama',
            merek='$merek',
            id_kategori=$kategori,
            harga=$harga,
            stok=$stok
            WHERE id_produk=$id";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        die("Gagal update: " . mysqli_error($koneksi));
    }
}
?>
