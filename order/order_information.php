<?php
session_start();
include '../crud/connection.php';

if (!isset($_SESSION['id_pengguna'])) {
    header("location: ../form/login.php");
    exit();
}

$id_layanan = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_layanan == 0) {
    echo "Layanan tidak ditemukan.";
    exit();
}

$query = "SELECT * FROM layanan WHERE id_layanan = $id_layanan";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    echo "Layanan tidak ditemukan.";
    exit();
}

$layanan = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);

    $id_pengguna = $_SESSION['id_pengguna'];

    $query_insert = "INSERT INTO pesanan (id_pengguna, id_layanan, catatan) VALUES ($id_pengguna, $id_layanan, '$catatan')";
    $insert = mysqli_query($conn, $query_insert);

    if ($insert) {
        echo "<script>alert('Pesanan berhasil dibuat!'); window.location.href='index.php';</script>";
        exit();
    } else {
        echo "Gagal membuat pesanan: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="order_information.css">
</head>

<body>
    <h2>Pesan Layanan: <?= $layanan['nama_layanan'] ?></h2>
    <p>Harga: Rp <?= number_format($layanan['harga'], 0, ',', '.') ?> / <?= $layanan['satuan'] ?></p>
    <p><?= $layanan['deskripsi'] ?></p>

    <form method="POST">
        <label for="catatan">Catatan Tambahan (opsional):</label><br>
        <textarea name="catatan" id="catatan" rows="4" cols="50"></textarea><br><br>

        <button type="submit">Kirim Pesanan</button>
    </form>

    <p><a href="index.php">Kembali ke Daftar Layanan</a></p>
</body>

</html>