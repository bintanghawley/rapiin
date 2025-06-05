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
    <link rel="stylesheet" href="term_condition.css">
</head>

<body>
    <header class="navbar">
        <img src="logo.png" alt="Logo Website" class="logo" />
        <nav class="navbar-link">
            <a href="home.php">Beranda</a>
            <a href="about_us.php">Tentang Kami</a>
            <div class="dropdown">
                <span class="dropdown-toggle">
                    Layanan <span class="arrow">▾</span>
                </span>
                <div class="dropdown-menu" style="display: none;">
                    <?php
                    $query = mysqli_query($conn, "SELECT * FROM layanan");
                    while ($row = mysqli_fetch_array($query)) {
                        echo '<a href="../service/' . strtolower(str_replace(' ', '_', $row['nama_layanan'])) . '.php">' . $row['nama_layanan'] . '</a>';
                    }
                    ?>
                </div>
            </div>
            <a href="term_condition.php">Syarat & Ketentuan</a>
            <a href="review.php">Ulasan</a>
            <?php if (isset($_SESSION['email'])): ?>
                <a href="#">Halo, <?= $_SESSION['nama_pengguna'] ?>!</a>
                <a href="../crud/logout.php">Logout</a>
            <?php else: ?>
                <a href="../form/register.php">Daftar</a>
                <a href="../form/login.php">Masuk</a>
            <?php endif; ?>
        </nav>
    </header>

    <div class="content">
        <p>Rapiin adalah perusahan penyedia layanan kebersihan cleaning service panggilan yang menyediakan solusi
            masalah kebersihan secara tepat, cepat, mudah dan terpercaya. Segala bentuk pesanan bisa dipesan. Namun jika
            ada permintaan khusus, bisa langsung menghubungi Customers Service di nomer <span
                class="bold">0812-3022-0688.</span> Jika pesanan dibatalkan setelah cleaner kami telah pergi ke rumah
            pelanggan, konsumen akan dikenakan biaya pembatalan sebesar <span class="bold">Rp. 20.000,-</span> (dua
            puluh ribu Rupiah).</p>

        <p>Untuk klaim barang yang hilang, konsumen <span class="bold">diwajibkan</span> untuk menyajikan dokumen
            kerugian, seperti:</p>

        <ul>
            <li>Surat klaim kerugian yang dikeluarkan oleh polisi setempat sebagai bukti.</li>
            <li>Faktur barang yang dibeli dan/atau harga pasar yang dikutip sesuai dengan tanggal kerusakan/kerugian
                yang dilaporkan dari pemimpin pasar e-commerce yang relevan di Indonesia.</li>
        </ul>

        <p>Rapiin tidak dapat mengganti klaim konsumen, jika konsumen tidak dapat memenuhi persyaratan dokumentasi
            lengkap. Konsumen harus melaporkan kasus kerusakan/kehilangan properti ke <span class="bold">Call Center
                Rapiin</span> di <span class="bold">0812-3022-0688</span> dalam waktu 24 jam setelah layanan selesai.
            Konsumen akan dikenakan biaya administrasi sebesar <span class="bold">Rp. 100.000.-</span> (seratus ilma
            puluh ribu Rupiah) untuk setiap klaim yang diajukan.</p>

        <p>Syarat dan ketentuan dapat berubah sewaktu-waktu tanga pembertiahuan terlebih dahulu.</p>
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