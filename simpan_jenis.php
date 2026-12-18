
<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama = mysqli_real_escape_string(
        $koneksi,
        trim($_POST['nama_jenis'])
    );

    if ($nama == '') {
        die("Nama jenis pelanggan tidak boleh kosong.");
    }

    $cek = mysqli_query(
        $koneksi,
        "SELECT * FROM jenis_pelanggan
         WHERE nama_jenis = '$nama'"
    );

    if (mysqli_num_rows($cek) > 0) {
        die("Jenis pelanggan sudah tersedia!");
    }

    $sql = mysqli_query(
        $koneksi,
        "INSERT INTO jenis_pelanggan (nama_jenis)
         VALUES ('$nama')"
    );

    if ($sql) {
        header("Location: jenis_pelanggan.php");
        exit;
    } else {
        die("Gagal menyimpan: " . mysqli_error($koneksi));
    }
}
?>
