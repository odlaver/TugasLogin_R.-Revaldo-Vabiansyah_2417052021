<?php

session_start();

if (!isset($_SESSION['nama'])) {
    header("Location: auth.php");
    exit();
}

require 'koneksi.php';

$admin = $_SESSION['nama'] == "admin" || $_SESSION['nama'] == "Admin";

if ($admin && isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM users WHERE id=$id");

    header("Location: dashboard.php");
    exit();
}

if ($admin) {
    $data_user = mysqli_query($conn, "SELECT id, nama FROM users");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>

<body>
    <h2>Selamat Datang, <?php echo $_SESSION['nama']; ?>!</h2>
    <a href="logout.php"><button>Logout</button></a>

    <?php if ($admin): ?>
        <hr>
        <h2>Data Pengguna</h2>

        <table border="1" cellpadding="7">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($data_user)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['nama']; ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['id']; ?>">
                            <button>Edit</button>
                        </a>

                        <a href="dashboard.php?hapus=<?php echo $row['id']; ?>" onclick="return confirm('Yakin hapus?')">
                            <button>Hapus</button>
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php endif; ?>
</body>

</html>
