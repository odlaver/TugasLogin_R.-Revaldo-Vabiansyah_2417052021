<?php
session_start();

if (!isset($_SESSION['nama']) || $_SESSION['nama'] != "admin" || !isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

require 'koneksi.php';

$id = $_GET['id'];
$pesan = "";

$result = mysqli_query($conn, "SELECT id, nama FROM users WHERE id=$id");
$user = mysqli_fetch_assoc($result);

if (!$user) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama']);
    $password = $_POST['password'];

    if ($nama == "" || $password == "") {
        $pesan = "Nama dan password wajib diisi.";
    } elseif (strlen($password) < 6) {
        $pesan = "Password minimal 6 karakter.";
    } else {
        $password_baru = password_hash($password, PASSWORD_BCRYPT);

        mysqli_query($conn, "UPDATE users SET nama='$nama', password='$password_baru' WHERE id=$id");

        header("Location: dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Pengguna</title>
</head>

<body>
    <h2>Edit Pengguna</h2>

    <?php if ($pesan != "") echo "<h3>$pesan</h3>"; ?>

    <form method="POST" action="">
        <label>Nama:</label><br>
        <input type="text" name="nama" value="<?php echo $user['nama']; ?>" required><br><br>

        <label>Password Baru:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Update</button>
        <a href="dashboard.php"><button type="button">Kembali</button></a>
    </form>
</body>

</html>
