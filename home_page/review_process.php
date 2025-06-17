<?php
session_start();
include '../crud/connection.php';

if (!isset($_SESSION['id_pengguna'])) {
    echo "<script>
            alert('Anda harus login terlebih dahulu!');
            window.location.href = 'review.php';
          </script>";
    exit;
}

$id_pengguna = $_SESSION['id_pengguna'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['rating']) && isset($_POST['komentar'])) {
        $rating = (int) $_POST['rating'];
        $komentar = mysqli_real_escape_string($conn, $_POST['komentar']);
        $id_layanan = isset($_POST['id_layanan']) && $_POST['id_layanan'] !== '' ? (int) $_POST['id_layanan'] : "NULL";

        if ($rating < 1 || $rating > 5) {
            echo "Rating harus antara 1 sampai 5.";
            exit;
        }

        $sql = "INSERT INTO ulasan (id_pengguna, id_layanan, rating, komentar, tanggal_ulasan)
                VALUES ($id_pengguna, $id_layanan, $rating, '$komentar', NOW())";

        if (mysqli_query($conn, $sql)) {
            header("location: review.php");
            exit;
        } else {
            echo "Gagal mengirim ulasan: " . mysqli_error($conn);
        }
    } else {
        echo "Data ulasan tidak lengkap.";
    }
} else {
    echo "Metode request salah.";
}
?>