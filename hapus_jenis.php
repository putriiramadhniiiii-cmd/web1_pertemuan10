<?php
include 'koneksi.php';

// Mengambil ID jenis pelanggan dari URL
$id = isset($_GET['id']) ? $_GET['id'] : '';

// Memeriksa ID
if ($id == '') {
    echo "<script>
        alert('ID jenis pelanggan tidak ditemukan!');
        window.location='jenis-pelanggan.php';
    </script>";
    exit;
}

// Mengamankan ID
$id = mysqli_real_escape_string($koneksi, $id);

// Query hapus data
$query = "DELETE FROM jenis_pelanggan
          WHERE id_jenis='$id'";

$result = mysqli_query($koneksi, $query);

// Mengecek hasil hapus
if ($result) {
    echo "<script>
        alert('Data jenis pelanggan berhasil dihapus!');
        window.location='jenis-pelanggan.php';
    </script>";
} else {
    echo "<script>
        alert('Data gagal dihapus!');
        window.location='jenis-pelanggan.php';
    </script>";
}
?>