<?php
session_start();
include '../crud/connection.php';

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$sql = "SELECT u.rating, u.komentar, u.tanggal_ulasan, p.nama_pengguna 
        FROM ulasan u 
        JOIN pengguna p ON u.id_pengguna = p.id_pengguna
        ORDER BY u.tanggal_ulasan DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Daftar Ulasan</title>
    <link rel="stylesheet" href="review.css">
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

    <div class="button-container">
        <a href="review_form.php" class="button">Berikan Ulasan</a>
    </div>

    <div class="ulasan-list">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="ulasan-item">
                    <div>
                        <span class="nama-user"><?php echo htmlspecialchars($row['nama_pengguna']); ?></span>
                        <span class="tanggal-ulasan"><?php echo date('d M Y, H:i', strtotime($row['tanggal_ulasan'])); ?></span>
                    </div>
                    <div class="rating">Rating: <?php echo $row['rating']; ?> / 5</div>
                    <div class="komentar"><?php echo nl2br(htmlspecialchars($row['komentar'])); ?></div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Tidak ada ulasan yang tersedia.</p>
        <?php endif; ?>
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

<?php
mysqli_close($conn);
?>