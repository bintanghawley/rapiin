<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['peran'])) {
    header("Location: ../form/login.php");
    exit();
}

$peran = $_SESSION['peran'];

if (!isset($_SESSION['id_pengguna'])) {
    echo "Email tidak ditemukan di URL.";
    exit;
}

$id_pengguna = $_SESSION['id_pengguna'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama_pengguna'];
    $email = $_POST['email'];
    $jenis_kelamin = $_POST['jenis_kelamin'];

    $sql = "UPDATE pengguna SET 
            nama_pengguna = '$nama',
            email = '$email',
            jenis_kelamin = '$jenis_kelamin'
            WHERE id_pengguna = '$id_pengguna'";

    if ($conn->query($sql)) {
        echo "<script>alert('Profil berhasil diperbarui!');</script>";
        header("Refresh:0");
    } else {
        echo "<script>alert('Gagal memperbarui profil: " . $conn->error . "');</script>";
    }
}

$sql = "SELECT * FROM pengguna WHERE id_pengguna = '$id_pengguna'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "Pengguna tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna</title>
    <link rel="stylesheet" href="profile.css">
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

        <div class="profile-container">
            <h2>Profil Pengguna</h2>
            <div class="profile-info">
                <div class="label">Nama:</div>
                <div class="value"><?= $user['nama_pengguna'] ?></div>

                <div class="label">Email:</div>
                <div class="value"><?= $user['email'] ?></div>

                <div class="label">Password:</div>
                <div class="value"><?= $user['password'] ?: '-' ?></div>

                <div class="label">Jenis Kelamin:</div>
                <div class="value"><?= $user['jenis_kelamin'] ?: '-' ?></div>

                <div class="label">Peran:</div>
                <div class="value"><?= $user['peran'] ?></div>

                <div class="label">Tanggal Dibuat:</div>
                <div class="value"><?= $user['tanggal_dibuat'] ?></div>
            </div>
            <div class="button-group">
                <a class="button" href="../home_page/home.php">Beranda</a>
                <a class="button" href="edit.php?id=<?= $user['id_pengguna'] ?>">Ubah</a>
            </div>
        </div>
    </div>
</body>

</html>