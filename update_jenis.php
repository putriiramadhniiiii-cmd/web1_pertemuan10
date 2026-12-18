<?php
session_start();
include 'koneksi.php';

// Cek login admin
if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

// Memastikan data dikirim melalui POST
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: dashboard.php?jenis=kategori");
    exit;
}

// Mengambil data dari form
$id = isset($_POST['id_kategori'])
    ? $_POST['id_kategori'] : '';

$nama = isset($_POST['nama_kategori'])
    ? trim($_POST['nama_kategori']) : '';

$keterangan = isset($_POST['keterangan'])
    ? trim($_POST['keterangan']) : '';

// Validasi input
if ($id == '' || $nama == '') {
    echo "<script>
        alert('ID dan nama kategori harus diisi!');
        window.location='dashboard.php?jenis=kategori';
    </script>";
    exit;
}

// Menghindari SQL Injection
$id = mysqli_real_escape_string($koneksi, $id);
$nama = mysqli_real_escape_string($koneksi, $nama);
$keterangan = mysqli_real_escape_string(
    $koneksi,
    $keterangan
);

// Query update kategori
$query = "UPDATE kategori SET
          nama_kategori='$nama',
          keterangan='$keterangan'
          WHERE id_kategori='$id'";

$result = mysqli_query($koneksi, $query);

// Cek hasil update
if ($result) {
    echo "<script>
        alert('Data kategori berhasil diperbarui!');
        window.location='dashboard.php?jenis=kategori';
    </script>";
} else {
    echo "<script>
        alert('Gagal memperbarui data kategori!');
        window.location='dashboard.php?jenis=kategori';
    </script>";
}
?>