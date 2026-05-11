<?php
session_start();

if (isset($_SESSION['nama'])) {
    header("Location: dashboard.php");
    exit();
}

require 'koneksi.php';
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['register'])) {
        $nama = trim($_POST['nama']);
        $password = $_POST['password'];

        if (empty($nama) || empty($password)) {
            $pesan = "Nama dan password wajib diisi.";
        } elseif (strlen($password) < 6) {
            $pesan = "Password minimal 6 karakter.";
        } else {
            $cek = mysqli_query($conn, "SELECT id FROM users WHERE nama='$nama'");

            if (mysqli_num_rows($cek) > 0) {
                $pesan = "Nama sudah terdaftar.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                $simpan = mysqli_query($conn, "INSERT INTO users (nama, password) VALUES ('$nama', '$hashed_password')");

                if ($simpan) {
                    $pesan = "Registrasi berhasil, silakan login.";
                } else {
                    $pesan = "Registrasi gagal.";
                }
            }
        }
    }

    if (isset($_POST['login'])) {
        $nama = trim($_POST['nama']);
        $password = $_POST['password'];

        if (empty($nama) || empty($password)) {
            $pesan = "Nama dan password wajib diisi.";
        } else {
            $result = mysqli_query($conn, "SELECT password FROM users WHERE nama='$nama'");

            if (mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                $hashed_password = $row['password'];

                if (password_verify($password, $hashed_password)) {
                    $_SESSION['nama'] = $nama;
                    header("Location: dashboard.php");
                    exit();
                } else {
                    $pesan = "Password salah.";
                }
            } else {
                $pesan = "Pengguna tidak ditemukan.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login dan Register</title>
</head>

<body>
    <?php if ($pesan != "") echo "<h3>$pesan</h3>"; ?>

    <h2>Registrasi</h2>
    <form method="POST" action="">
        <input type="text" name="nama" placeholder="Nama Pengguna" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit" name="register">Register</button>
    </form>

    <hr>

    <h2>Login</h2>
    <form method="POST" action="">
        <input type="text" name="nama" placeholder="Nama Pengguna" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit" name="login">Login</button>
    </form>
</body>

</html>
