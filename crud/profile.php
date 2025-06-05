<?php
session_start();
include 'connection.php';
if (!isset($_SESSION['id_pengguna'])) {
    echo "Email tidak ditemukan di URL.";
    exit;
}
$id_pengguna = $_SESSION['id_pengguna'];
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
                <a href="profile.php?id=<?= $_SESSION['id_pengguna'] ?>" class="menu-item">Profil</a>
                <a href="admin_panel.php" class="menu-item">Pengguna</a>
                <a href="term_panel.php" class="menu-item">Syarat & Ketentuan</a>
                <a href="career_panel.php" class="menu-item">Karir</a>
            </nav>
        </aside>
    <div class="profile-container">
        <h2>Profil Pengguna</h2>
        <div class="profile-info">
            <div class="label">Nama:</div>
            <div class="value"><?= $user['nama_pengguna'] ?></div>

            <div class="label">Email:</div>
            <div class="value"><?= $user['email'] ?></div>

            <div class="label">Jenis Kelamin:</div>
            <div class="value"><?= $user['jenis_kelamin'] ?: '-' ?></div>

            <div class="label">Peran:</div>
            <div class="value"><?= $user['peran'] ?></div>

            <div class="label">Tanggal Dibuat:</div>
            <div class="value"><?= $user['tanggal_dibuat'] ?></div>
        </div>
    </div>
</div>
</body>
</html>
