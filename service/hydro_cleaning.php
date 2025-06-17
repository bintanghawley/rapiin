<?php
session_start();
include '../crud/connection.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 2;

$query = mysqli_query($conn, "SELECT * FROM layanan WHERE id_layanan = $id");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Layanan tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapiin</title>
    <link rel="stylesheet" href="cleaning.css">
</head>

<body>
    <header class="navbar">
        <img src="../home_page/logo.png" alt="Logo Website" class="logo" />
        <nav class="navbar-link">
            <a href="../home_page/home.php">Beranda</a>
            <a href="../home_page/about_us.php">Tentang Kami</a>
            <div class="dropdown layanan-dropdown">
                <span class="dropdown-toggle" id="dropdownToggle">
                    <span class="label">Layanan</span> <span id="arrow" class="arrow">▾</span>
                </span>
                <div class="dropdown-menu" id="layananMenu">
                    <?php
                    $query = mysqli_query($conn, "SELECT * FROM layanan");
                    while ($row = mysqli_fetch_array($query)) {
                        echo '<a href="../service/' . strtolower(str_replace(" ", "_", $row["nama_layanan"])) . '.php">' . $row["nama_layanan"] . '</a>';
                    }
                    ?>
                </div>
            </div>
            <a href="../home_page/term_condition.php">Syarat & Ketentuan</a>
            <a href="../home_page/review.php">Ulasan</a>
            <?php if (isset($_SESSION['email'])): ?>
                <div class="dropdown user-dropdown">
                    <span class="dropdown-toggle" id="userToggle">
                        <span class="label">Halo, <?= $_SESSION['nama_pengguna'] ?>!</span>
                        <span id="userArrow" class="arrow">▾</span>
                    </span>
                    <div class="dropdown-menu" id="userMenu">
                        <a href="../crud/profile.php">Profil</a>
                        <a href="../crud/logout.php" onclick="return confirm('Yakin ingin logout?')">Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="../form/login.php">Bergabung!</a>
            <?php endif; ?>
        </nav>
    </header>

    <div class="container">
        <div class="content">
            <h1><?= $data['nama_layanan'] ?></h1>
            <p><?= $data['deskripsi'] ?> <strong>Rp
                    <?= number_format($data['harga'], 0, ',', '.') ?></strong>/<?= $data['satuan'] ?>.</p>
            <hr>
            <ul>
                <li>Layanan <em>Hydro cleaning</em> ini dikhususkan untuk vakum tungau untuk membersihkan debu hingga
                    tungau dari kasur hingga sofa yang dilakukan secara profesional.</li>
                <li><em>Helper</em> memiliki pengalaman, keterampilan, berpengalaman, dan terpercaya.</li>
            </ul>
            <a href="../order/order_form.php" class="button">Pesan Sekarang</a>
        </div>
        <div class="image-container">
            <img src="../crud/uploads/<?= $data['gambar'] ?>" alt="<?= $data['nama_layanan'] ?>">
        </div>
    </div>

    <div class="detail-separator">
        <hr>
        <h2>Detail</h2>
        <hr>
    </div>

    <div class="info-section">
        <div class="info-column">
            <h3>Cakupan Kerja Hydro Cleaning:</h3>
            <ul>
                <li>Pembersihan dengan <em>Vacuum Cleaner</em> berteknologi modern.</li>
                <li>Mengangkat dan membersihkan debu, serta tungau yang tidak terlihat dan terjangkau dengan mesin vakum
                    biasa.</li>
                <li>Daya isap mesin sebesar 26. 300rpm.</li>
                <li>Proses vakum tungau dilakukan hingga air mendekati jernih (minimal 2x proses vakum).</li>
                <li>Pembersihan dilakukan dengan mesin hydro berkekuatan 1000 watt untuk mengangkat debu dan tungau
                    secara maksimal.</li>
                <li>Layanan vakum debu dan tungau tidak dapat mengangkat noda.</li>
            </ul>
        </div>

        <div class="info-column">
            <h3>Item yang Dibersihkan:</h3>
            <ul>
                <li>Sofa (kecuali bahan kulit).</li>
                <li>Gorden.</li>
                <li>Karpet.</li>
                <li>Kasur.</li>
                <li>Bantal dan Guling.</li>
                <li>Kursi Kantor/Kursi Makan.</li>
                <li>Jok Mobil (kecuali bahan kulit dan suede).</li>
            </ul>
        </div>

        <div class="info-column">
            <h3>Informasi Lainnya Tentang Hydro Cleaning:</h3>
            <ul>
                <li>Minimal pemesanan Rp 200.000.</li>
                <li>Estimasi pengerjaan 30 menit/item.</li>
                <li>Layanan vakum debu dan tungau tidak dapat mengangkat noda.</li>
                <li>Jam operasional mulai pukul 08.00 - 18.00 WIB.</li>
            </ul>
        </div>
    </div>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-left">
                <h2 class="footer-title">Cabang Rapiin</h2>
                <p class="footer-text">
                    Bandung, Bogor, Bekasi, Tangerang, Jakarta, Jogja, Solo, Klaten,
                    Semarang, Sidoarjo, Surabaya, Gresik, Malang, Bojonegoro, Kediri,
                    Balikpapan, Denpasar, Tabanan, Makassar
                </p>
            </div>
            <div class="footer-right">
                <h2 class="footer-title">Hubungi Kami</h2>
                <p class="footer-text">📧: rapiin.indonesia@gmail.com</p>
                <p class="footer-text">📱: 0812-3022-0688</p>
            </div>
        </div>
        <hr class="footer-divider" />
        <p class="footer-copy">
            Copyright © 2025 Rapiin Indonesia Group. All Rights Reserved.
        </p>
    </footer>
    <script src="../home_page/arrow.js"></script>
</body>

</html>