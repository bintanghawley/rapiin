<?php
session_start();
include '../crud/connection.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapiin</title>
    <link rel="stylesheet" href="about_us.css">
</head>

<body>
    <header class="navbar">
        <img src="logo.png" alt="Logo Website" class="logo" />
        <nav class="navbar-link">
            <a href="home.php">Beranda</a>
            <a href="about_us.php">Tentang Kami</a>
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
            <a href="term_condition.php">Syarat & Ketentuan</a>
            <a href="review.php">Ulasan</a>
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

    <div class="content-wrapper">
        <div class="content">
            <span class="bold">
                <h1>Rapiin Indonesia</h1>
            </span>
            <p>Rapiin Indonesia adalah Start Up yang bergerak dibidang Jasa Cleaning Service Online. Kami berdiri pada
                tahun 2017 dan tersebar di Kota-Kota Besar Indonesia, seperti Jakarta, Surabaya, Jogja dan masih banyak
                lagi. Kami mempunyai visi dan misi membantu di bidang kebersihan untuk masyarakat Indonesia. Rapiin
                Indonesia mempunyai mimpi menjadi jasa cleaning service online No.1 di Indonesia. Untuk itu kami selalu
                memberikan pelayanan terbaik, berkualitas dan terjamin. Kami mempunyai alat kebersihan yang cukup
                lengkap dan SDM yang terlatih, profesional dan terpercaya.</p>

            <span class="bold">
                <h1>Visi</h1>
            </span>
            <p>Menjadi perusahan penyedia layanan kebersihan terbaik dan terpercaya di Indonesia.</p>

            <span class="bold">
                <h1>Misi</h1>
            </span>
            <p>Memberikan pelayanan kebersihan terbaik, terjamin, dan memuaskan Melakukan pembinaan SDM secara kontinyu
                dan komprehensif untuk mencetak tenaga kerja yang handal, berintegritas dan profesional Menyediakan
                peralatan yang memadai sebagai sarana pendukung kegiatan serta mengembangkan kerjasama yang baik dan
                saling menguntungkan.</p>

        </div>
        <div class="image-wrapper">
            <img src="about_us.jpg" class="side-image" alt="Cleaning Character">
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
    <script src="arrow.js"></script>
</body>

</html>