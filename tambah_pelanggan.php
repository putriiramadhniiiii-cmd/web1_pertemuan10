
<?php
include 'koneksi.php';

if (isset($_POST['tambah'])) {

    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    $query = "INSERT INTO pelanggan
              (nama_pelanggan, email, no_hp, alamat)
              VALUES
              ('$nama', '$email', '$no_hp', '$alamat')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Data pelanggan berhasil ditambahkan!');
                window.location='pelanggan.php';
              </script>";
    } else {
        echo "Gagal menambahkan data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Pelanggan</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            width: 450px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px #ccc;
        }

        h2 {
            text-align: center;
            color: #2563eb;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .kembali {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #2563eb;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Tambah Data Pelanggan</h2>

    <form method="POST">

        <label>Nama Pelanggan</label>
        <input type="text" name="nama_pelanggan" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Nomor HP</label>
        <input type="text" name="no_hp" required>

        <label>Alamat</label>
        <textarea name="alamat" rows="4" required></textarea>

        <button type="submit" name="tambah">
            Simpan Data
        </button>

    </form>

    <a href="pelanggan.php" class="kembali">
        Kembali ke Data Pelanggan
    </a>

</div>

</body>
</html>
