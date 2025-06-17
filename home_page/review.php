<?php
session_start();
include '../crud/connection.php';

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$sql = "SELECT u.rating, u.komentar, u.tanggal_ulasan, p.nama_pengguna, l.nama_layanan
        FROM ulasan u
        JOIN pengguna p ON u.id_pengguna = p.id_pengguna
        LEFT JOIN layanan l ON u.id_layanan = l.id_layanan
        ORDER BY u.tanggal_ulasan DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapiin</title>
    <link rel="stylesheet" href="review.css">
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

    <div class="review-container">
        <div class="form-section">
            <h2>Berikan Ulasanmu!</h2>
            <form action="review_process.php" method="POST">
                <label for="id_layanan">Ulasan untuk:</label>
                <select name="id_layanan">
                    <option value="">Umum</option>
                    <?php
                    $layananQuery = mysqli_query($conn, "SELECT * FROM layanan");
                    while ($layanan = mysqli_fetch_assoc($layananQuery)) {
                        echo "<option value='{$layanan['id_layanan']}'>{$layanan['nama_layanan']}</option>";
                    }
                    ?>
                </select>

                <label for="rating">Rating (1-5):</label>
                <input type="number" name="rating" min="1" max="5" required>

                <label for="komentar">Komentar:</label>
                <textarea name="komentar" rows="4" required></textarea>

                <button type="submit">Kirim</button>
            </form>
        </div>

        <div class="ulasan-list">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php
                $ulasanData = [];
                while ($row = mysqli_fetch_assoc($result)) {
                    $ulasanData[] = $row;
                }
                $ulasanData = array_reverse($ulasanData);
                ?>

                <?php foreach ($ulasanData as $row): ?>
                    <div class="ulasan-item">
                        <div>
                            <span class="nama-user"><?= htmlspecialchars($row['nama_pengguna']) ?></span>
                            <span class="tanggal-ulasan"><?= date('d M Y', strtotime($row['tanggal_ulasan'])) ?></span>
                        </div>
                        <div class="ulasan-layanan">
                            Untuk: <?= $row['nama_layanan'] ? htmlspecialchars($row['nama_layanan']) : "Umum" ?>
                        </div>
                        <div class="rating">Rating: <?= $row['rating'] ?> / 5</div>
                        <div class="komentar"><?= nl2br(htmlspecialchars($row['komentar'])) ?></div>
                    </div>
                <?php endforeach; ?>

            <?php else: ?>
                <p>Tidak ada ulasan yang tersedia.</p>
            <?php endif; ?>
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

<?php
mysqli_close($conn);
?>