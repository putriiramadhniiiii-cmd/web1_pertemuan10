
<?php
require 'koneksi.php';

// Proses hapus produk
if (isset($_POST['hapus'])) {
    $id = intval($_POST['id_produk']);

    $hapus = mysqli_query($koneksi, "
        DELETE FROM produk
        WHERE id_produk = '$id'
    ");

    if ($hapus) {
        echo "<script>
            alert('Produk berhasil dihapus!');
            window.location='produk.php';
        </script>";
        exit;
    } else {
        echo "<script>
            alert('Gagal menghapus produk!');
            window.location='produk.php';
        </script>";
        exit;
    }
}

// Pencarian produk
$cari = isset($_GET['cari']) ?
    mysqli_real_escape_string($koneksi, $_GET['cari']) : '';

$query = mysqli_query($koneksi, "
    SELECT produk.*, kategori.nama_kategori
    FROM produk
    LEFT JOIN kategori
    ON produk.id_kategori = kategori.id_kategori
    WHERE produk.nama_produk LIKE '%$cari%'
       OR produk.merek LIKE '%$cari%'
       OR kategori.nama_kategori LIKE '%$cari%'
    ORDER BY produk.id_produk DESC
");

if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Produk</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4f7;
            margin: 0;
            padding: 30px;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 15px;
            max-width: 1200px;
            margin: auto;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h1 {
            color: #e47483;
        }

        .tambah {
            display: inline-block;
            background: #e47483;
            color: white;
            padding: 11px 17px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .tambah:hover {
            background: #e47483;
        }

        .search {
            margin-bottom: 20px;
        }

        .search input {
            padding: 10px;
            width: 250px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .search button {
            padding: 10px 15px;
            background: #e47483;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #e47483;
            color: white;
            padding: 13px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        tr:hover {
            background: #f1f8fa;
        }

        .edit {
            background: #e5a000;
            color: white;
            padding: 7px 12px;
            text-decoration: none;
            border-radius: 4px;
        }

        .hapus {
            background: #dc3545;
            color: white;
            padding: 7px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .kosong {
            padding: 20px;
            color: #777;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Data Produk</h1>

    <p>Kelola data produk yang tersedia.</p>

    <a href="tambah.php" class="tambah">
        + Tambah Produk
    </a>

    <form method="GET" class="search">
        <input type="text" name="cari"
            placeholder="Cari nama, merek, kategori..."
            value="<?php echo htmlspecialchars($cari); ?>">

        <button type="submit">Cari</button>

    </form>

    
<table>

    <tr>
        <th>No</th>
        <th>Nama Produk</th>
        <th>Merek</th>
        <th>Kategori</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Satuan</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;

    if (mysqli_num_rows($query) > 0) {

        while ($data = mysqli_fetch_assoc($query)) {
    ?>

    <tr>
        <td><?php echo $no++; ?></td>

        <td>
            <?php echo htmlspecialchars($data['nama_produk']); ?>
        </td>

        <td>
            <?php echo htmlspecialchars($data['merek']); ?>
        </td>

        <td>
            <?php
            echo htmlspecialchars(
                $data['nama_kategori'] ?
                $data['nama_kategori'] : '-'
            );
            ?>
        </td>

        <td>
            Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?>
        </td>

        <td>
            <?php echo htmlspecialchars($data['stok']); ?>
        </td>

        <td>
            <?php echo htmlspecialchars($data['satuan']); ?>
        </td>

        <td>
            <a href="edit.php?id=<?php echo $data['id_produk']; ?>"
               class="edit">Edit</a>

            <form method="POST" style="display:inline;"
                onsubmit="return confirm('Yakin ingin menghapus produk ini?');">

                <input type="hidden" name="id_produk"
                    value="<?php echo $data['id_produk']; ?>">

                <button type="submit" name="hapus" class="hapus">
                    Hapus
                </button>

            </form>
        </td>
    </tr>

    <?php
        }

    } else {
    ?>

    <tr>
        <td colspan="8" class="kosong">
            Data produk belum tersedia.
        </td>
    </tr>

    <?php } ?>

</table>

        <?php
$no = 1;

if (mysqli_num_rows($query) > 0) {

    while ($data = mysqli_fetch_assoc($query)) {
?>

        if (mysqli_num_rows($query) > 0) {

            while ($data = mysqli_fetch_assoc($query)) {
        ?>

        <tr>
            <td><?php echo $no++; ?></td>

            <td>
                <?php echo htmlspecialchars($data['nama_produk']); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($data['merek']); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($data['nama_kategori'] ? $data['nama_kategori'] : '-'); ?>
            </td>

            <td>
                Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($data['stok']); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($data['satuan']); ?>
            </td>

            <td>
                <a href="edit.php?id=<?php echo $data['id_produk']; ?>"
                   class="edit">Edit</a>

                <form method="POST" style="display:inline;"
                    onsubmit="return confirm('Yakin ingin menghapus produk ini?');">

                    <input type="hidden" name="id_produk"
                        value="<?php echo $data['id_produk']; ?>">

                    <button type="submit" name="hapus" class="hapus">
                        Hapus
                    </button>

                </form>
            </td>
        </tr>

        <?php
            }

        } else {
        ?>

        <?php } ?>

    </table>

</div>

</body>
</html>
