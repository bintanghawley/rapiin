<?php
session_start();
include '../crud/connection.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 8;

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
                <li>Layanan profesional pencucian mobil yang bisa dipanggil rumah.</li>
                <li>Peralatan lengkap.</li>
                <li>Tenaga kerja berpengalaman dan terpercaya.</li>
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
            <h3>Cakupan Kerja:</h3>
            <ul>
                <li>Karpet mobil akan dibersihkan dengan sabun dan disikat hingga bersih.</li>
                <li>Vakum area sela-sela yang sulit dijangkau.</li>
                <li>Pembersihan seluruh area <em>body</em> mobil.</li>
                <li>Semir ban mobil dan <em>wax</em> antijamur.</li>
                <li>Terdapat opsi minim <em>air/dry wash.</em></li>
                <li>Pastikan tempat cuci mobil luas, teduh dan tidak terpapar matahari secara langsung.</li>
                <li>Memiliki saluran air yang baik disekitar tempat atau area untuk dilakukan pencucian mobil.</li>
                <li>Jam operasional mulai pukul 08.00 - 18.00 WIB.</li>
            </ul>
        </div>

        <div class="info-column">
            <h3>Peralatan Tim Kami:</h3>
            <ul>
                <li><em>Vacuum.</em></li>
                <li>Kuas.</li>
                <li>Lap <em>microfiber.</em></li>
                <li><em>Sponge.</em></li>
                <li>Ember lipat.</li>
                <li><em>Window Squeeze.</em></li>
                <li><em>Hand Brush.</em></li>
                <li>Kanebo.</li>
                <li>Botol <em>gun sprayer.</em></li>
            </ul>
        </div>

        <div class="info-column">
            <h3>Car Fogging:</h3>
            <ul>
                <li>Layanan fogging seluruh interior mobil.</li>
                <li>Menggunakan cairan disinfektan khusus untuk membasmi kuman, virus dan binatang kecil.</li>
                <li>Estimasi pengerjaan 1 jam per mobil.</li>
                <li>Pastikan barang-barang berharga yang berada di dalam mobil sudah disimpan oleh pelanggan.</li>
                <li>Mesin kendaraan dan AC harus dalam keadaan hidup selama proses fogging disinfektan pada mobil.</li>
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