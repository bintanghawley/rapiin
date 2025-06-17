<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['id_pengguna'])) {
    echo "<script>
            alert('Anda harus login terlebih dahulu!');
            window.location.href = '../home_page/home.php';
          </script>";
    exit;
}

$id_pengguna = $_SESSION['id_pengguna'];

$query = "
    SELECT p.id_pesanan, p.nomor_telepon, p.jalan, p.kecamatan, c.nama_kota, 
           p.kode_pos, p.total_harga, p.tanggal_dipesan, p.status_pesanan
    FROM pesanan p
    JOIN cabang_kota c ON p.id_kota = c.id_kota
    WHERE p.id_pengguna = $id_pengguna
    ORDER BY p.tanggal_dipesan DESC
";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Riwayat Pesanan</title>
    <link rel="stylesheet" href="order_information.css">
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

        <div class="main-content">
            <h1>Riwayat Pesanan Anda</h1>
            <table>
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>No. Telepon</th>
                        <th>Jalan</th>
                        <th>Kecamatan</th>
                        <th>Kota</th>
                        <th>Kode Pos</th>
                        <th>Total Harga</th>
                        <th>Tanggal Dipesan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id_pesanan'] ?></td>
                                <td><?= $row['nomor_telepon'] ?></td>
                                <td><?= $row['jalan'] ?></td>
                                <td><?= $row['kecamatan'] ?></td>
                                <td><?= $row['nama_kota'] ?></td>
                                <td><?= $row['kode_pos'] ?></td>
                                <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                                <td><?= date('d-m-Y H:i', strtotime($row['tanggal_dipesan'])) ?></td>
                                <td class="status-<?= $row['status_pesanan'] ?>">
                                    <?= $row['status_pesanan'] ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" style="text-align: center;">Belum ada pesanan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
</body>

</html>