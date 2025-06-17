<?php
session_start();
include '../crud/connection.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 4;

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
                <li>Layanan ini merupakan pembersihan secara mendalam yang dilakukan untuk rumah pasca-renovasi atau
                    banjir. Rapiin juga menghadirkan <em>deep cleaning</em> layanan untuk kamar mandi atau toilet.</li>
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
                <li>Pembersihan secara menyeluruh untuk membuang debu dari atas sampai bawah.</li>
                <li>Meliputi kamar mandi, dapur, kamar ruang makan dan gudang.</li>
                <li>Mengunakan cairan disinfektan untuk mengangkat kuman dan bakteri.</li>
                <li>Mengangkat noda yang membandel.</li>
                <li>Pengerjaan menggunakan cairan pembersih dan alat khusus yang disediakan oleh Rapiin.</li>
                <li>Akan dilakukan survey terlebih dahulu oleh Tim Rapiin sebelum pengerjaan dimulai.</li>
            </ul>
        </div>

        <div class="info-column">
            <h3>Alur Kerja:</h3>
            <ul>
                <li>Survei lokasi oleh tenaga kerja kami.</li>
                <li>Penawaran harga dan persetujuan.</li>
                <li>Penandatanganan surat persetujuan dan melakukan pembayaran.</li>
                <li>Penjadwalan pengerjaan.</li>
                <li>Pengakhiran pembersihan mendalam dengan serah terima kerja.</li>
            </ul>
        </div>

        <div class="info-column">
            <h3>Informasi Lainnya:</h3>
            <ul>
                <li>Luas ruangan minimal 50m2.</li>
                <li>Estimasi pengerjaan 8 jam dengan minimal 2 helper.</li>
                <li>Terdapat beberapa pilihan layanan seperti pembersihan umum, toilet dan pasca banjir.</li>
                <li>Jam operasional mulai pukul 08.00-19.00 WIB.</li>
                <li>Harga ditentukan setelah survei luas dan kondisi tempat yang akan melalui proses dari tim kami.</li>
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