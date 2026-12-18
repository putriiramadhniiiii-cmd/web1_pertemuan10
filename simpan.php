
<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $merek = mysqli_real_escape_string($koneksi, $_POST['merek']);
    $kategori = (int) $_POST['id_kategori'];
    $harga = (float) $_POST['harga'];
    $stok = (int) $_POST['stok'];

    $sql = "INSERT INTO produk
            (nama_produk, merek, id_kategori, harga, stok)
            VALUES
            ('$nama', '$merek', $kategori, $harga, $stok)";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        die("Gagal menyimpan: " . mysqli_error($koneksi));
    }
}
?>
