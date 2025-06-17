<?php
session_start();
include '../crud/connection.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 5;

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
                <li>Jasa <em>Wet Vacuum</em> adalah layanan cuci kasur, karpet dan sofa yang dilakukan secara
                    profesional oleh <em>helper</em> kami.</li>
                <li>Tenaga kerja berpengalaman dan terpercaya.</li>
                <li>Peralatan yang lengkap.</li>
                <li>Layanan cuci kasur, karpet, dan sofa tersedia untuk apartemen, kantor dan rumah Anda.</li>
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
            <h3>Cakupan Kerja Jasa Wet Vacuum:</h3>
            <ul>
                <li>Mengunakan cairan <em>chemical</em> pada objek yang akan dibersihkan.</li>
                <li>Permukaan akan disikat dengan <em>hand-polisher</em> untuk mengangkat noda.</li>
                <li>Pembersihan dengan <em>Vacuum Cleaner</em> berteknologi modern.</li>
                <li>Mengangkat debu yang tidak terlihat dan terjangkau dengan mesin <em>vacuum</em> biasa.</li>
                <li>Pengeringan dengan <em>blower.</em></li>
            </ul>
        </div>

        <div class="info-column">
            <h3>Soft Furniture Yang Dibersihkan Dengan Wet Vacuum:</h3>
            <ul>
                <li>Sofa (kecuali bahan kulit).</li>
                <li>Bantal sofa.</li>
                <li>Karpet.</li>
                <li>Kasur.</li>
            </ul>
        </div>

        <div class="info-column">
            <h3>Informasi Lain Tentang Jasa Wet Vacuum:</h3>
            <ul>
                <li>Minimal pemesanan Rp. 300.000.</li>
                <li>Estimasi pengerjaan 30-45 menit per item.</li>
                <li>Pengeringan maksimal hanya 70%.</li>
                <li>Khusus untuk pencucian kasur dilakukan di luar ruangan.</li>
                <li>Jika pencucian dilakukan di apartemen, pastikan ruangan memiliki ventilasi udara yang baik & AC
                    harus dinyalakan.</li>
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