<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['peran'])) {
    header("Location: ../form/login.php");
    exit();
}

$peran = $_SESSION['peran'];

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM cabang_kota WHERE id_kota = $id");
    header("Location: city_panel.php");
    exit();
}

$result = $conn->query("SELECT * FROM cabang_kota");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapiin</title>
    <link rel="stylesheet" href="city_panel.css">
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
        <h1>Data Kota</h1>
        <a href="add_city.php" class="button">Tambah Kota</a>
        <table>
            <tr>
                <th>ID</th>
                <th>Nama Kota</th>
                <th>Aksi</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id_kota'] ?></td>
                <td><?= $row['nama_kota'] ?></td>
                <td>
                    <a class="edit-button" href="edit_city.php?id=<?= $row['id_kota'] ?>">✏️</a>
                    <a class="delete-button" href="?delete=<?= $row['id_kota'] ?>" onclick="return confirm('Hapus kota ini?')">🗑️</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </main>
</div>
</body>
</html>