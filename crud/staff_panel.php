<?php
session_start();
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_pesanan'], $_POST['status'])) {
    $id_pesanan = $_POST['id_pesanan'];
    $status = $_POST['status'];

    $update = $conn->prepare("UPDATE pesanan SET status_pesanan = ? WHERE id_pesanan = ?");
    $update->bind_param("si", $status, $id_pesanan);
    $update->execute();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kelola Pesanan</title>
    <link rel="stylesheet" href="staff_panel.css">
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
                    <a href="order_information.php" class="menu-item">Detail Pesanan</a>
                <?php endif; ?>
            </nav>
        </aside>

        <div class="main-content">
            <h1>Kelola Status Pesanan</h1>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pengguna</th>
                        <th>Telepon</th>
                        <th>Jalan</th>
                        <th>Kecamatan</th>
                        <th>Kota</th>
                        <th>Total</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("
                        SELECT p.*, u.nama_pengguna AS nama_pengguna, k.nama_kota
                        FROM pesanan p
                        JOIN pengguna u ON p.id_pengguna = u.id_pengguna
                        JOIN cabang_kota k ON p.id_kota = k.id_kota
                        ORDER BY p.tanggal_dipesan DESC
                    ");

                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <form method='POST'>
                                <input type='hidden' name='id_pesanan' value='" . htmlspecialchars($row['id_pesanan']) . "'>
                                <td>" . htmlspecialchars($row['id_pesanan']) . "</td>
                                <td>" . htmlspecialchars($row['nama_pengguna']) . "</td>
                                <td>" . htmlspecialchars($row['nomor_telepon']) . "</td>
                                <td>" . htmlspecialchars($row['jalan']) . "</td>
                                <td>" . htmlspecialchars($row['kecamatan']) . "</td>
                                <td>" . htmlspecialchars($row['nama_kota']) . "</td>
                                <td>Rp " . number_format($row['total_harga'], 0, ',', '.') . "</td>
                                <td>" . date("d-m-Y", strtotime($row['tanggal_dipesan'])) . "</td>
                                <td class='status-{$row['status_pesanan']}'>
                                    <select name='status'>
                                        <option value='Menunggu'" . ($row['status_pesanan'] == 'Menunggu' ? ' selected' : '') . ">Menunggu</option>
                                        <option value='Diterima'" . ($row['status_pesanan'] == 'Diterima' ? ' selected' : '') . ">Diterima</option>
                                        <option value='Dibatalkan'" . ($row['status_pesanan'] == 'Dibatalkan' ? ' selected' : '') . ">Dibatalkan</option>
                                    </select>
                                </td>
                                <td><button type='submit' class='button'>Update</button></td>
                            </form>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>