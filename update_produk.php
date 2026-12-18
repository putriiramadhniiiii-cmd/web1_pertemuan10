<?php
include 'koneksi.php';

if (isset($_POST['update'])) {

    $id_produk = isset($_POST['id_produk'])
        ? intval($_POST['id_produk']) : 0;

    $nama_produk = isset($_POST['nama_produk'])
        ? trim($_POST['nama_produk']) : '';

    $harga = isset($_POST['harga'])
        ? intval($_POST['harga']) : 0;

    $stok = isset($_POST['stok'])
        ? intval($_POST['stok']) : 0;

    if ($id_produk <= 0 || $nama_produk == '') {
        die("Data produk tidak valid.");
    }

    $stmt = mysqli_prepare($koneksi,
        "UPDATE produk
         SET nama_produk = ?, harga = ?, stok = ?
         WHERE id_produk = ?");

    if (!$stmt) {
        die("Query error: " . mysqli_error($koneksi));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "siii",
        $nama_produk,
        $harga,
        $stok,
        $id_produk
    );

    if (mysqli_stmt_execute($stmt)) {

        echo "<script>
            alert('Data produk berhasil diupdate!');
            window.location='produk.php';
        </script>";

    } else {
        echo "Gagal update produk: "
            . mysqli_stmt_error($stmt);
    }

} else {
    echo "Form update belum dikirim.";
}
?>