
<?php
session_start();
include 'koneksi.php';

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($koneksi,
        "SELECT id_login, username, password_hash
         FROM login
         WHERE username = ?
         LIMIT 1"
    );

    if ($stmt) {

        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);

        mysqli_stmt_bind_result(
            $stmt,
            $id_login,
            $nama_user,
            $password_hash
        );

        if (mysqli_stmt_fetch($stmt)) {

            if (password_verify($password, $password_hash)) {

                session_regenerate_id(true);

                $_SESSION['id_login'] = $id_login;
                $_SESSION['username'] = $nama_user;

                mysqli_stmt_close($stmt);

                header("Location: index.php");
                exit;

            } else {
                $pesan = "Password salah!";
            }

        } else {
            $pesan = "Username tidak ditemukan!";
        }

        mysqli_stmt_close($stmt);

    } else {
        $pesan = "Query database gagal!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <style>
        body {
            font-family: Arial;
            background: #ffe0ed;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login {
            background: white;
            padding: 30px;
            width: 320px;
            border-radius: 15px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #d63384;
            color: white;
            border: none;
            cursor: pointer;
        }

        h2 {
            text-align: center;
            color: #d63384;
        }

        .pesan {
            color: red;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="login">

    <h2>Login Admin</h2>

    <p class="pesan">
        <?php echo htmlspecialchars($pesan); ?>
    </p>

    <form method="post">

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Masuk</button>

    </form>

</div>

</body>
</html>
