<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['peran'])) {
    header("Location: ../form/login.php");
    exit();
}

$peran = $_SESSION['peran'];
$id_pengguna = isset($_SESSION['id_pengguna']) ? $_SESSION['id_pengguna'] : '';

if (isset($_GET['id_pengguna'])) {
    $id = $_GET['id_pengguna'];

    $conn->query("DELETE FROM ulasan WHERE id_pengguna = $id");

    $sql = "DELETE FROM pengguna WHERE id_pengguna = $id";
    if ($conn->query($sql) === TRUE) {
        header('location: admin_panel.php');
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD</title>
    <link rel="stylesheet" href="admin_panel.css">
</head>

<body>
    <div class="container">
        <aside class="sidebar">
            <div class="logo-container">
                <img src="../home_page/logo.png" alt="Logo Website" class="logo">
            </div>
            <nav class="menu">
                <a href="profile.php" class="menu-item">Profil</a>

                <?php if ($_SESSION['peran'] == 'Admin'): ?>
                    <a href="admin_panel.php" class="menu-item">Panel Pengguna</a>
                    <a href="service_panel.php" class="menu-item">Panel Layanan</a>
                    <a href="city_panel.php" class="menu-item">Panel Kota</a>
                    <a href="staff_panel.php" class="menu-item">Kelola Pesanan</a>

                <?php elseif ($_SESSION['peran'] == 'Karyawan'): ?>
                    <a href="staff_panel.php" class="menu-item">Kelola Pesanan</a>

                <?php elseif ($_SESSION['peran'] == 'Pelanggan'): ?>
                    <a href="order_information.php" class="menu-item"> Detail Pesanan</a>
                <?php endif; ?>
            </nav>
        </aside>

        <main class="main-content">
            <h1>Data Pengguna</h1>
            <a class="button" href="add.php">Tambah Data</a>
            <br><br>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Password</th>
                    <th>Jenis Kelamin</th>
                    <th>Peran</th>
                    <th>Tanggal Dibuat</th>
                    <th>Tanggal Diubah</th>
                    <th>Aksi</th>
                </tr>
                <?php
                $sql = "SELECT * FROM pengguna";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>{$row['id_pengguna']}</td>
                            <td>{$row['nama_pengguna']}</td>
                            <td>{$row['email']}</td>
                            <td>{$row['password']}</td>
                            <td>{$row['jenis_kelamin']}</td>
                            <td>{$row['peran']}</td>
                            <td>{$row['tanggal_dibuat']}</td>
                            <td>" . ($row['tanggal_diubah'] ? $row['tanggal_diubah'] : '-') . "</td>
                            <td>
                                <a href='edit.php?id={$row['id_pengguna']}' class='edit-button'>✏️</a>
                                <br>
                                <a href='admin_panel.php?id_pengguna={$row['id_pengguna']}' class='delete-button' onclick='return confirm(\"Apakah Anda yakin ingin menghapus data ini?\")'>🗑️</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='9'>Tidak ada data</td></tr>";
                }
                ?>
            </table>
        </main>
    </div>
</body>

</html>