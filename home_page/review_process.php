<?php
session_start();
include '../crud/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pengguna = $_SESSION['id_pengguna'];

    if (isset($_POST['rating']) && isset($_POST['komentar'])) {
        $rating = (int) $_POST['rating'];
        $komentar = mysqli_real_escape_string($conn, $_POST['komentar']);

        if ($rating < 1 || $rating > 5) {
            echo "Rating harus antara 1 sampai 5.";
            exit;
        }

        $sql = "INSERT INTO ulasan (id_pengguna, rating, komentar) VALUES ($id_pengguna, $rating, '$komentar')";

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
