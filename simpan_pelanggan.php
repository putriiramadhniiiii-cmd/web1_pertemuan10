
<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    $sql = "INSERT INTO pelanggan
            (nama_pelanggan, email, no_hp, alamat)
            VALUES
            ('$nama', '$email', '$no_hp', '$alamat')";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: pelanggan.php");
        exit;
    } else {
        die("Gagal menyimpan pelanggan: " . mysqli_error($koneksi));
    }
}
?>
